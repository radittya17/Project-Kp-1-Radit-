<?php 
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Ambil data booking berdasarkan ID
$booking_id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$booking_id) {
    header("Location: dashboard.php");
    exit();
}

// Ambil data booking
$bookingQuery = "SELECT b.*, g.name as gor_name, g.price_per_hour 
                 FROM bookings b 
                 JOIN gor g ON b.gor_id = g.id 
                 WHERE b.id = :booking_id AND b.user_id = :user_id";
$stmt = $pdo->prepare($bookingQuery);
$stmt->bindParam(':booking_id', $booking_id);
$stmt->bindParam(':user_id', $_SESSION['user_id']);
$stmt->execute();
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    header("Location: dashboard.php");
    exit();
}

// Cek jika booking sudah dibayar
if ($booking['payment_status'] == 'paid') {
    $success = "Booking ini sudah dibayar.";
} elseif ($booking['status'] == 'cancelled') {
    $error = "Booking ini telah dibatalkan dan tidak dapat melakukan pembayaran.";
}

// Proses pembayaran
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !isset($error) && $booking['payment_status'] != 'paid') {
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
            $file_name = 'payment_' . $booking_id . '_' . time() . '.' . $file_extension;
            $upload_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['payment_proof']['tmp_name'], $upload_path)) {
                // Update status pembayaran
                $updateQuery = "UPDATE bookings SET payment_status = 'paid', payment_proof = :payment_proof WHERE id = :booking_id";
                $stmt = $pdo->prepare($updateQuery);
                $stmt->bindParam(':payment_proof', $upload_path);
                $stmt->bindParam(':booking_id', $booking_id);
                
                if ($stmt->execute()) {
                    $success = "Pembayaran berhasil! Menunggu konfirmasi admin.";
                    // Refresh data booking
                    $stmt = $pdo->prepare($bookingQuery);
                    $stmt->bindParam(':booking_id', $booking_id);
                    $stmt->bindParam(':user_id', $_SESSION['user_id']);
                    $stmt->execute();
                    $booking = $stmt->fetch(PDO::FETCH_ASSOC);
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
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Badminton Booking</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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

    <main class="payment-container">
        <div class="payment-form">
            <h2>Pembayaran Booking</h2>
            
            <?php if(isset($error)): ?>
                <div class="alert error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if(isset($success)): ?>
                <div class="alert success"><?php echo $success; ?></div>
            <?php endif; ?>

            <div class="booking-details">
                <h3>Detail Booking</h3>
                <div class="detail-item">
                    <span class="label">ID Booking:</span>
                    <span class="value">#<?php echo $booking['id']; ?></span>
                </div>
                <div class="detail-item">
                    <span class="label">Lapangan:</span>
                    <span class="value"><?php echo $booking['gor_name']; ?></span>
                </div>
                <div class="detail-item">
                    <span class="label">Tanggal:</span>
                    <span class="value"><?php echo date('d M Y', strtotime($booking['booking_date'])); ?></span>
                </div>
                <div class="detail-item">
                    <span class="label">Waktu:</span>
                    <span class="value"><?php echo date('H:i', strtotime($booking['start_time'])) . ' - ' . date('H:i', strtotime($booking['end_time'])); ?></span>
                </div>
                <div class="detail-item">
                    <span class="label">Durasi:</span>
                    <span class="value"><?php echo $booking['total_hours']; ?> jam</span>
                </div>
                <div class="detail-item">
                    <span class="label">Status Booking:</span>
                    <span class="value">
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
                    </span>
                </div>
                <div class="detail-item total">
                    <span class="label">Total Pembayaran:</span>
                    <span class="value">Rp <?php echo number_format($booking['total_price'], 0, ',', '.'); ?></span>
                </div>
                <div class="detail-item">
                    <span class="label">Status Pembayaran:</span>
                    <span class="value">
                        <span class="status-badge status-<?php echo $booking['payment_status']; ?>">
                            <?php
                            $paymentText = [
                                'pending' => 'Menunggu Pembayaran',
                                'paid' => 'Lunas',
                                'failed' => 'Gagal'
                            ];
                            echo $paymentText[$booking['payment_status']];
                            ?>
                        </span>
                    </span>
                </div>
            </div>

            <?php if ($booking['payment_status'] != 'paid' && $booking['status'] != 'cancelled'): ?>
            <div class="payment-instruction">
                <h3>Instruksi Pembayaran</h3>
                <p>Silakan transfer ke rekening berikut:</p>
                <div class="bank-details">
                    <p><strong>Bank:</strong> BCA</p>
                    <p><strong>No. Rekening:</strong> 1234 5678 9012</p>
                    <p><strong>Atas Nama:</strong> Badminton Center</p>
                </div>
                <p>Setelah transfer, upload bukti pembayaran di bawah ini.</p>
            </div>

            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="payment_proof">Bukti Pembayaran</label>
                    <input type="file" id="payment_proof" name="payment_proof" accept="image/jpeg,image/jpg,image/png,image/gif" required>
                    <small>Format: JPG, PNG, GIF (Maks. 2MB)</small>
                </div>
                
                <button type="submit" class="btn-primary">Konfirmasi Pembayaran</button>
            </form>
            <?php elseif ($booking['payment_status'] == 'paid'): ?>
            <div class="payment-instruction">
                <h3>Pembayaran Sudah Dikonfirmasi</h3>
                <p>Pembayaran untuk booking ini sudah berhasil dikonfirmasi. Terima kasih!</p>
                <?php if (!empty($booking['payment_proof']) && file_exists($booking['payment_proof'])): ?>
                <div class="proof-image">
                    <p><strong>Bukti Pembayaran:</strong></p>
                    <img src="<?php echo $booking['payment_proof']; ?>" alt="Bukti Pembayaran" style="max-width: 100%; height: auto; border-radius: 8px; margin-top: 10px; border: 1px solid #ddd;">
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            
            <div style="margin-top: 20px; text-align: center;">
                <a href="dashboard.php" class="btn-primary" style="display: inline-block; width: auto; padding: 10px 20px;">Kembali ke Dashboard</a>
            </div>
        </div>
    </main>
</body>
</html>