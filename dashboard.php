<?php 
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Ambil data booking user
if ($role == 'user') {
    $bookingQuery = "SELECT b.*, g.name as gor_name 
                     FROM bookings b 
                     JOIN gor g ON b.gor_id = g.id 
                     WHERE b.user_id = :user_id 
                     ORDER BY b.created_at DESC";
    $stmt = $pdo->prepare($bookingQuery);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    // Admin - ambil semua booking
    $bookingQuery = "SELECT b.*, g.name as gor_name, u.username 
                     FROM bookings b 
                     JOIN gor g ON b.gor_id = g.id 
                     JOIN users u ON b.user_id = u.id 
                     ORDER BY b.created_at DESC";
    $stmt = $pdo->prepare($bookingQuery);
    $stmt->execute();
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Badminton Booking</title>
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
                    <a href="booking.php" class="nav-link">Booking</a>
                    <?php if($role == 'admin'): ?>
                        <a href="admin.php" class="nav-link">Admin Panel</a>
                    <?php endif; ?>
                    <a href="logout.php" class="nav-link">Logout</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="dashboard-container">
        <div class="dashboard-header">
            <h1>Selamat datang, <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'User'; ?>!</h1>
            <p>Role: <?php echo ucfirst($role); ?></p>
        </div>

        <div class="dashboard-content">
            <h2>Riwayat Booking</h2>
            
            <?php if(count($bookings) > 0): ?>
                <div class="bookings-table">
                    <table>
                        <thead>
                            <tr>
                                <th>ID Booking</th>
                                <th>Lapangan</th>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Durasi</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                                <th>Pembayaran</th>
                                <?php if($role == 'admin'): ?>
                                    <th>User</th>
                                    <th>Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($bookings as $booking): ?>
                                <tr>
                                    <td>#<?php echo $booking['id']; ?></td>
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
                                    <?php if($role == 'admin'): ?>
                                        <td><?php echo $booking['username']; ?></td>
                                        <td>
                                            <?php if($booking['status'] == 'pending'): ?>
                                                <a href="admin.php?action=confirm&id=<?php echo $booking['id']; ?>" class="btn-small btn-success">Konfirmasi</a>
                                                <a href="admin.php?action=cancel&id=<?php echo $booking['id']; ?>" class="btn-small btn-danger">Batalkan</a>
                                            <?php endif; ?>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <p>Anda belum memiliki riwayat booking.</p>
                    <a href="booking.php" class="btn-primary">Booking Sekarang</a>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>