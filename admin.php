<?php
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Handle actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = $_GET['id'];

    if ($action == 'confirm') {
        $updateQuery = "UPDATE bookings SET status = 'confirmed' WHERE id = :id";
        $stmt = $pdo->prepare($updateQuery);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    } elseif ($action == 'cancel') {
        $updateQuery = "UPDATE bookings SET status = 'cancelled' WHERE id = :id";
        $stmt = $pdo->prepare($updateQuery);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    } elseif ($action == 'mark_paid') {
        // Admin melakukan pembayaran untuk user
        $updateQuery = "UPDATE bookings SET payment_status = 'paid' WHERE id = :id";
        $stmt = $pdo->prepare($updateQuery);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        $success = "Status pembayaran berhasil diubah menjadi Lunas.";
    } elseif ($action == 'mark_pending') {
        // Mengubah status pembayaran menjadi pending
        $updateQuery = "UPDATE bookings SET payment_status = 'pending' WHERE id = :id";
        $stmt = $pdo->prepare($updateQuery);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        $success = "Status pembayaran berhasil diubah menjadi Menunggu.";
    }

    header("Location: admin.php");
    exit();
}

// Proses upload bukti pembayaran oleh admin
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['admin_payment'])) {
    $booking_id = $_POST['booking_id'];
    
    // Validasi file upload
    if (isset($_FILES['payment_proof']) && $_FILES['payment_proof']['error'] == UPLOAD_ERR_OK) {
        // Validasi tipe file
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $file_type = $_FILES['payment_proof']['type'];
        
        if (!in_array($file_type, $allowed_types)) {
            $error = "Hanya file gambar (JPG, PNG, GIF) yang diizinkan.";
        } 
        // Validasi ukuran file (maks 2MB)
        elseif ($_FILES['payment_proof']['size'] > 2097152) {
            $error = "Ukuran file terlalu besar. Maksimal 2MB.";
        } 
        else {
            // Buat direktori jika belum ada
            $upload_dir = 'payment_proofs/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            // Generate nama file unik
            $file_extension = pathinfo($_FILES['payment_proof']['name'], PATHINFO_EXTENSION);
            $file_name = 'admin_payment_' . $booking_id . '_' . time() . '.' . $file_extension;
            $upload_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['payment_proof']['tmp_name'], $upload_path)) {
                // Update status pembayaran
                $updateQuery = "UPDATE bookings SET payment_status = 'paid', payment_proof = :payment_proof WHERE id = :booking_id";
                $stmt = $pdo->prepare($updateQuery);
                $stmt->bindParam(':payment_proof', $upload_path);
                $stmt->bindParam(':booking_id', $booking_id);
                
                if ($stmt->execute()) {
                    $success = "Pembayaran berhasil dikonfirmasi!";
                } else {
                    $error = "Terjadi kesalahan. Silakan coba lagi.";
                    // Hapus file yang sudah diupload jika query gagal
                    unlink($upload_path);
                }
            } else {
                $error = "Gagal mengupload file. Silakan coba lagi.";
            }
        }
    } else {
        $error = "Silakan pilih bukti pembayaran.";
    }
}

// Ambil semua booking
$bookingQuery = "SELECT b.*, g.name as gor_name, u.username 
                 FROM bookings b 
                 JOIN gor g ON b.gor_id = g.id 
                 JOIN users u ON b.user_id = u.id 
                 ORDER BY b.created_at DESC";
$stmt = $pdo->prepare($bookingQuery);
$stmt->execute();
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil data lapangan
$gorQuery = "SELECT * FROM gor";
$gorStmt = $pdo->query($gorQuery);
$gorList = $gorStmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil jadwal operasional
$scheduleQuery = "SELECT * FROM operational_schedule";
$scheduleStmt = $pdo->query($scheduleQuery);
$schedules = $scheduleStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Badminton Booking</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .gor-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        
        .gor-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }
    </style>
</head>

<body>
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <div class="nav-logo">
                    <h2>Badminton<span>Center</span></h2>
                </div>
                <div class="nav-menu">
                    <a href="index.php" class="nav-link">Home</a>
                    <a href="dashboard.php" class="nav-link">Dashboard</a>
                    <a href="logout.php" class="nav-link">Logout</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="admin-container">
        <div class="admin-header">
            <h1>Admin Panel</h1>
            <p>Kelola booking dan jadwal operasional</p>
        </div>

        <?php if(isset($error)): ?>
            <div class="alert error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if(isset($success)): ?>
            <div class="alert success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="admin-tabs">
            <div class="tab active" data-tab="bookings">Kelola Booking</div>
            <div class="tab" data-tab="gor">Kelola Lapangan</div>
            <div class="tab" data-tab="schedule">Jadwal Operasional</div>
        </div>

        <div class="admin-content">
            <!-- Tab Kelola Booking -->
            <div id="bookings-tab" class="tab-content active">
                <h2>Semua Booking</h2>

                <div class="bookings-table">
                    <table>
                        <thead>
                            <tr>
                                <th>ID Booking</th>
                                <th>User</th>
                                <th>Lapangan</th>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Durasi</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                                <th>Pembayaran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $booking): ?>
                                <tr>
                                    <td>#<?php echo $booking['id']; ?></td>
                                    <td><?php echo $booking['username']; ?></td>
                                    <td><?php echo $booking['gor_name']; ?></td>
                                    <td><?php echo date('d M Y', strtotime($booking['booking_date'])); ?></td>
                                    <td><?php echo date('H:i', strtotime($booking['start_time'])) . ' - ' . date('H:i', strtotime($booking['end_time'])); ?></td>
                                    <td><?php echo $booking['total_hours']; ?> jam</td>
                                    <td>Rp <?php echo number_format($booking['total_price'], 0, ',', '.'); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $booking['status']; ?>">
                                            <?php
                                            $statusText = [
                                                'pending' => 'Menunggu',
                                                'confirmed' => 'Dikonfirmasi',
                                                'cancelled' => 'Dibatalkan',
                                                'completed' => 'Selesai'
                                            ];
                                            echo $statusText[$booking['status']];
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status-badge status-<?php echo $booking['payment_status']; ?>">
                                            <?php
                                            $paymentText = [
                                                'pending' => 'Menunggu',
                                                'paid' => 'Lunas',
                                                'failed' => 'Gagal'
                                            ];
                                            echo $paymentText[$booking['payment_status']];
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($booking['status'] == 'pending'): ?>
                                            <a href="admin.php?action=confirm&id=<?php echo $booking['id']; ?>" class="btn-small btn-success">Konfirmasi</a>
                                            <a href="admin.php?action=cancel&id=<?php echo $booking['id']; ?>" class="btn-small btn-danger">Batalkan</a>
                                        <?php endif; ?>

                                        <?php if ($booking['payment_status'] == 'pending' && $booking['status'] != 'cancelled'): ?>
                                            <button onclick="openPaymentModal(<?php echo $booking['id']; ?>)" class="btn-small btn-primary">Bayar Sekarang</button>
                                            <a href="admin.php?action=mark_paid&id=<?php echo $booking['id']; ?>" class="btn-small btn-success" onclick="return confirm('Yakin ingin menandai sebagai lunas?')">Tandai Lunas</a>
                                        <?php elseif ($booking['payment_status'] == 'paid'): ?>
                                            <a href="admin.php?action=mark_pending&id=<?php echo $booking['id']; ?>" class="btn-small btn-warning" onclick="return confirm('Yakin ingin mengubah status menjadi menunggu?')">Ubah Status</a>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($booking['payment_proof']) && file_exists($booking['payment_proof'])): ?>
                                            <button onclick="viewProof(<?php echo $booking['id']; ?>, '<?php echo $booking['payment_proof']; ?>')" class="btn-small btn-info">Lihat Bukti</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab Kelola Lapangan -->
            <div id="gor-tab" class="tab-content">
                <h2>Daftar Lapangan</h2>

                <div class="gor-list">
                    <?php foreach ($gorList as $gor): ?>
                        <div class="gor-card">
                            <?php if (!empty($gor['image_url'])): ?>
                                <img src="<?php echo $gor['image_url']; ?>" alt="<?php echo $gor['name']; ?>">
                            <?php endif; ?>
                            <h3><?php echo $gor['name']; ?></h3>
                            <p><?php echo $gor['description']; ?></p>
                            <p class="price">Rp <?php echo number_format($gor['price_per_hour'], 0, ',', '.'); ?> / jam</p>
                            <span class="status-badge status-<?php echo $gor['status']; ?>">
                                <?php echo $gor['status'] == 'available' ? 'Tersedia' : 'Tidak Tersedia'; ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Tab Jadwal Operasional -->
            <div id="schedule-tab" class="tab-content">
                <h2>Jadwal Operasional</h2>

                <div class="schedule-list">
                    <?php foreach ($schedules as $schedule): ?>
                        <div class="schedule-item">
                            <span class="day"><?php echo $schedule['day']; ?></span>
                            <span class="time"><?php echo date('H:i', strtotime($schedule['open_time'])) . ' - ' . date('H:i', strtotime($schedule['close_time'])); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Pembayaran Admin -->
    <div id="paymentModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); z-index: 10000; justify-content: center; align-items: center;">
        <div style="background: white; padding: 2rem; border-radius: 12px; max-width: 500px; width: 90%;">
            <h3 style="color: #333; margin-bottom: 1rem;">Konfirmasi Pembayaran</h3>
            <form method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="booking_id" id="modal_booking_id">
                <input type="hidden" name="admin_payment" value="1">
                
                <div class="form-group">
                    <label for="payment_proof">Upload Bukti Pembayaran</label>
                    <input type="file" id="payment_proof" name="payment_proof" accept="image/jpeg,image/jpg,image/png,image/gif" required>
                    <small>Format: JPG, PNG, GIF (Maks. 2MB)</small>
                </div>
                
                <div style="display: flex; justify-content: space-between; margin-top: 1.5rem;">
                    <button type="button" onclick="closePaymentModal()" style="background: #e0e0e0; color: #333; border: none; padding: 0.5rem 1.5rem; border-radius: 6px; cursor: pointer;">Batal</button>
                    <button type="submit" style="background: #4f8cff; color: white; border: none; padding: 0.5rem 1.5rem; border-radius: 6px; cursor: pointer;">Konfirmasi Pembayaran</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Lihat Bukti -->
    <div id="proofModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.8); z-index: 10000; justify-content: center; align-items: center;">
        <div style="background: white; padding: 1rem; border-radius: 12px; max-width: 90%; max-height: 90%;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h3 style="color: #333; margin: 0;">Bukti Pembayaran</h3>
                <button onclick="closeProofModal()" style="background: #e0e0e0; color: #333; border: none; padding: 0.25rem 0.75rem; border-radius: 4px; cursor: pointer;">X</button>
            </div>
            <img id="proofImage" src="" alt="Bukti Pembayaran" style="max-width: 100%; max-height: 70vh; display: block; margin: 0 auto;">
        </div>
    </div>

    <script>
        // Tab functionality
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('.tab');
            const tabContents = document.querySelectorAll('.tab-content');

            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const tabId = this.getAttribute('data-tab');

                    // Remove active class from all tabs and contents
                    tabs.forEach(t => t.classList.remove('active'));
                    tabContents.forEach(c => c.classList.remove('active'));

                    // Add active class to current tab and content
                    this.classList.add('active');
                    document.getElementById(tabId + '-tab').classList.add('active');
                });
            });
        });

        // Modal functions
        function openPaymentModal(bookingId) {
            document.getElementById('modal_booking_id').value = bookingId;
            document.getElementById('paymentModal').style.display = 'flex';
        }

        function closePaymentModal() {
            document.getElementById('paymentModal').style.display = 'none';
        }

        function viewProof(bookingId, proofPath) {
            document.getElementById('proofImage').src = proofPath;
            document.getElementById('proofModal').style.display = 'flex';
        }

        function closeProofModal() {
            document.getElementById('proofModal').style.display = 'none';
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            const paymentModal = document.getElementById('paymentModal');
            const proofModal = document.getElementById('proofModal');
            
            if (event.target == paymentModal) {
                closePaymentModal();
            }
            if (event.target == proofModal) {
                closeProofModal();
            }
        }
    </script>
</body>

</html>