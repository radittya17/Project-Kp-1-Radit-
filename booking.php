<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Validasi user_id dari session
$user_id = $_SESSION['user_id'];

// Cek apakah user_id valid di database
$userCheckQuery = "SELECT id FROM users WHERE id = :user_id";
$userCheckStmt = $pdo->prepare($userCheckQuery);
$userCheckStmt->bindParam(':user_id', $user_id);
$userCheckStmt->execute();

if ($userCheckStmt->rowCount() == 0) {
    // User tidak valid, redirect ke login
    session_destroy();
    header("Location: login.php");
    exit();
}

// Ambil data lapangan
$gorQuery = "SELECT * FROM gor WHERE status = 'available'";
$gorStmt = $pdo->query($gorQuery);
$gorList = $gorStmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil jadwal operasional
$scheduleQuery = "SELECT * FROM operational_schedule";
$scheduleStmt = $pdo->query($scheduleQuery);
$schedules = $scheduleStmt->fetchAll(PDO::FETCH_ASSOC);

// Proses booking
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $gor_id = $_POST['gor_id'];
    $booking_date = $_POST['booking_date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];

    // Validasi input
    if (empty($gor_id) || empty($booking_date) || empty($start_time) || empty($end_time)) {
        $error = "Semua field harus diisi!";
    } else {
        // Hitung durasi dan total harga
        $start = new DateTime($start_time);
        $end = new DateTime($end_time);
        $interval = $start->diff($end);
        $total_hours = $interval->h;

        // Validasi durasi
        if ($total_hours <= 0) {
            $error = "Waktu selesai harus setelah waktu mulai!";
        } else {
            // Ambil harga per jam
            $priceQuery = "SELECT price_per_hour FROM gor WHERE id = :gor_id";
            $stmt = $pdo->prepare($priceQuery);
            $stmt->bindParam(':gor_id', $gor_id);
            $stmt->execute();
            $gor = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$gor) {
                $error = "Lapangan tidak valid!";
            } else {
                $total_price = $total_hours * $gor['price_per_hour'];

                // Cek ketersediaan
                $availabilityQuery = "SELECT * FROM bookings 
                                  WHERE gor_id = :gor_id 
                                  AND booking_date = :booking_date 
                                  AND ((start_time <= :start_time AND end_time > :start_time) 
                                  OR (start_time < :end_time AND end_time >= :end_time)
                                  OR (start_time >= :start_time AND end_time <= :end_time))";
                $stmt = $pdo->prepare($availabilityQuery);
                $stmt->bindParam(':gor_id', $gor_id);
                $stmt->bindParam(':booking_date', $booking_date);
                $stmt->bindParam(':start_time', $start_time);
                $stmt->bindParam(':end_time', $end_time);
                $stmt->execute();

                if ($stmt->rowCount() > 0) {
                    $error = "Lapangan tidak tersedia pada waktu yang dipilih! Silakan pilih lapangan lain atau waktu yang berbeda.";
                } else {
                    // Insert booking
                    $insertQuery = "INSERT INTO bookings (user_id, gor_id, booking_date, start_time, end_time, total_hours, total_price) 
                                VALUES (:user_id, :gor_id, :booking_date, :start_time, :end_time, :total_hours, :total_price)";
                    $stmt = $pdo->prepare($insertQuery);
                    $stmt->bindParam(':user_id', $user_id);
                    $stmt->bindParam(':gor_id', $gor_id);
                    $stmt->bindParam(':booking_date', $booking_date);
                    $stmt->bindParam(':start_time', $start_time);
                    $stmt->bindParam(':end_time', $end_time);
                    $stmt->bindParam(':total_hours', $total_hours);
                    $stmt->bindParam(':total_price', $total_price);

                    if ($stmt->execute()) {
                        $last_id = $pdo->lastInsertId();
                        header("Location: payment.php?id=" . $last_id);
                        exit();
                    } else {
                        $error = "Terjadi kesalahan. Silakan coba lagi.";
                    }
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking - Badminton Booking</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .court-selection {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .court-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            padding: 1.5rem;
            transition: all 0.3s ease;
            cursor: pointer;
            border: 2px solid transparent;
        }
        
        .court-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }
        
        .court-card.selected {
            border-color: #4f8cff;
            background-color: #f0f7ff;
        }
        
        .court-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        
        .court-name {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #333;
        }
        
        .court-price {
            font-weight: 600;
            color: #4f8cff;
            margin-bottom: 0.5rem;
        }
        
        .court-description {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        
        .info-box {
            background-color: #e8f5e9;
            border-left: 4px solid #28a745;
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 4px;
        }
        
        /* Tambahan untuk gambar default */
        .default-image {
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f0f0f0;
            color: #999;
            font-size: 1.5rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            height: 200px;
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

    <main class="booking-container">
        <div class="booking-form">
            <h2>Booking Lapangan Badminton</h2>
            
            <div class="info-box">
                <strong>Sistem Booking:</strong> Setiap lapangan hanya dapat dipesan oleh satu pengguna dalam waktu yang sama. 
                Jika lapangan 1 sudah dipesan, silakan pilih lapangan 2 atau 3, atau tunggu hingga waktu booking selesai.
            </div>

            <?php if (isset($error)): ?>
                <div class="alert error"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if (isset($success)): ?>
                <div class="alert success"><?php echo $success; ?></div>
            <?php endif; ?>

            <h3>Pilih Lapangan</h3>
            <div class="court-selection">
                <?php foreach ($gorList as $gor): ?>
                    <div class="court-card" onclick="selectCourt(<?php echo $gor['id']; ?>)">
                        <?php 
                        // Tampilkan gambar berdasarkan ID lapangan
                        $image_path = '';
                        $image_alt = 'Lapangan ' . htmlspecialchars($gor['name']);
                        
                        // Tentukan gambar berdasarkan ID lapangan
                        if ($gor['id'] == 1) {
                            $image_path = 'lapangan 1.jpg';
                        } elseif ($gor['id'] == 2) {
                            $image_path = 'lapangan 2.jpg';
                        } elseif ($gor['id'] == 3) {
                            $image_path = 'lapangan 3.jpg';
                        }
                        
                        // Cek apakah file gambar ada
                        if (!empty($image_path) && file_exists($image_path)): 
                        ?>
                            <img src="<?php echo htmlspecialchars($image_path); ?>" 
                                 alt="<?php echo $image_alt; ?>" 
                                 class="court-image"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="default-image" style="display: none;">
                                🏸 <?php echo $image_alt; ?>
                            </div>
                        <?php else: ?>
                            <div class="default-image">
                                🏸 <?php echo $image_alt; ?>
                            </div>
                        <?php endif; ?>
                        <div class="court-name"><?php echo htmlspecialchars($gor['name']); ?></div>
                        <div class="court-price">Rp <?php echo number_format($gor['price_per_hour'], 0, ',', '.'); ?> / jam</div>
                        <div class="court-description"><?php echo htmlspecialchars($gor['description']); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <form method="POST" action="" id="bookingForm">
                <input type="hidden" id="gor_id" name="gor_id" required>
                
                <div class="form-group">
                    <label for="booking_date">Tanggal Booking</label>
                    <input type="date" id="booking_date" name="booking_date" min="<?php echo date('Y-m-d'); ?>" required>
                </div>

                <div class="form-group">
                    <label for="start_time">Waktu Mulai</label>
                    <input type="time" id="start_time" name="start_time" required>
                </div>

                <div class="form-group">
                    <label for="end_time">Waktu Selesai</label>
                    <input type="time" id="end_time" name="end_time" required>
                </div>

                <div class="form-group">
                    <label>Perkiraan Total Harga:</label>
                    <div id="price-display">Rp 0</div>
                </div>

                <button type="submit" class="btn-primary" id="submitBtn" disabled>Booking Sekarang</button>
            </form>
        </div>

        <div class="schedule-info">
            <h3>Jadwal Operasional</h3>
            <div class="schedule-list">
                <?php foreach ($schedules as $schedule): ?>
                    <div class="schedule-item">
                        <span class="day"><?php echo htmlspecialchars($schedule['day']); ?></span>
                        <span class="time"><?php echo date('H:i', strtotime($schedule['open_time'])) . ' - ' . date('H:i', strtotime($schedule['close_time'])); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div style="margin-top: 2rem; padding: 1rem; background: #f8f9fa; border-radius: 8px;">
                <h4>Informasi Penting:</h4>
                <ul style="font-size: 0.9rem; color: #666;">
                    <li>Setiap lapangan memiliki keunikan dan fasilitas berbeda</li>
                    <li>Satu lapangan hanya bisa dipesan oleh satu orang dalam waktu bersamaan</li>
                    <li>Pembayaran harus dilakukan dalam waktu 1 jam setelah booking</li>
                    <li>Pembatalan dapat dilakukan minimal 3 jam sebelum waktu booking</li>
                </ul>
            </div>
        </div>
    </main>

    <script>
        let selectedCourtId = null;
        let courtPrices = {};
        
        // Set harga lapangan
        <?php foreach ($gorList as $gor): ?>
            courtPrices[<?php echo $gor['id']; ?>] = <?php echo $gor['price_per_hour']; ?>;
        <?php endforeach; ?>
        
        function selectCourt(courtId) {
            selectedCourtId = courtId;
            document.getElementById('gor_id').value = courtId;
            
            // Update UI untuk menunjukkan lapangan terpilih
            document.querySelectorAll('.court-card').forEach(card => {
                card.classList.remove('selected');
            });
            
            event.currentTarget.classList.add('selected');
            document.getElementById('submitBtn').disabled = false;
            
            // Hitung ulang harga
            calculatePrice();
        }
        
        // Hitung harga otomatis saat memilih lapangan dan waktu
        function calculatePrice() {
            if (selectedCourtId && document.getElementById('start_time').value && document.getElementById('end_time').value) {
                const pricePerHour = courtPrices[selectedCourtId];
                
                // Hitung durasi
                const start = new Date('2000-01-01 ' + document.getElementById('start_time').value);
                const end = new Date('2000-01-01 ' + document.getElementById('end_time').value);
                const diffMs = end - start;
                const diffHrs = diffMs / (1000 * 60 * 60);
                
                if (diffHrs > 0) {
                    const totalPrice = diffHrs * pricePerHour;
                    document.getElementById('price-display').textContent = 'Rp ' + totalPrice.toLocaleString('id-ID');
                } else {
                    document.getElementById('price-display').textContent = 'Rp 0';
                }
            }
        }
        
        // Event listeners
        document.getElementById('start_time').addEventListener('change', calculatePrice);
        document.getElementById('end_time').addEventListener('change', calculatePrice);
        
        // Validasi form sebelum submit
        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            if (!selectedCourtId) {
                e.preventDefault();
                alert('Silakan pilih lapangan terlebih dahulu!');
                return false;
            }
            
            const startTime = document.getElementById('start_time').value;
            const endTime = document.getElementById('end_time').value;
            
            if (!startTime || !endTime) {
                e.preventDefault();
                alert('Silakan pilih waktu mulai dan selesai!');
                return false;
            }
            
            // Validasi waktu (end time harus setelah start time)
            if (startTime >= endTime) {
                e.preventDefault();
                alert('Waktu selesai harus setelah waktu mulai!');
                return false;
            }
        });
    </script>
</body>

</html>