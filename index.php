<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Badminton Booking System</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <div class="nav-logo">
                    <h2>Badminton<span> Dashboard</span></h2>
                </div>
                <div class="nav-menu">
                    <a href="index.php" class="nav-link active">Home</a>
                    <a href="booking.php" class="nav-link" id="booking-link">Booking</a>
                    <a href="#about" class="nav-link">About</a>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="dashboard.php" class="nav-link">Dashboard</a>
                        <a href="logout.php" class="nav-link">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="nav-link">Login</a>
                        <a href="register.php" class="nav-link">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section class="hero">
            <div class="hero-content">
                <h1>Pesan Lapangan Bulu Tangkis Anda dengan Mudah</h1>
                <p>Pesan lapangan Anda secara online dan nikmati permainan Anda tanpa repot</p>
                <a href="booking.php" class="cta-button" id="cta-booking">Booking Now</a>
            </div>
        </section>

        <section class="features">
            <h2>Why Choose Us?</h2>
            <div class="features-container">
                <div class="feature-card">
                    <div class="feature-icon">⏰</div>
                    <h3>Easy Booking</h3>
                    <p>Book your court in just a few clicks, anytime and anywhere.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">💰</div>
                    <h3>Affordable Prices</h3>
                    <p>High-quality courts at competitive prices for all players.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">⭐</div>
                    <h3>Professional Courts</h3>
                    <p>International standard courts with premium equipment.</p>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Badminton Booking System. All rights reserved.</p>
    </footer>

    <!-- Alert Modal -->
    <div id="login-alert" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); z-index: 10000; justify-content: center; align-items: center;">
        <div style="background: white; padding: 2rem; border-radius: 12px; text-align: center; max-width: 400px; width: 90%;">
            <h3 style="color: #333; margin-bottom: 1rem;">Perhatian</h3>
            <p style="margin-bottom: 1.5rem; color: #555;">Anda perlu login untuk melakukan booking.</p>
            <div style="display: flex; justify-content: center; gap: 1rem;">
                <button onclick="window.location.href='login.php'" style="background: #4f8cff; color: white; border: none; padding: 0.5rem 1.5rem; border-radius: 6px; cursor: pointer;">Login</button>
                <button onclick="document.getElementById('login-alert').style.display = 'none'" style="background: #e0e0e0; color: #333; border: none; padding: 0.5rem 1.5rem; border-radius: 6px; cursor: pointer;">Tutup</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Cek apakah user sudah login
            const isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
            
            // Fungsi untuk menampilkan alert
            function showLoginAlert() {
                document.getElementById('login-alert').style.display = 'flex';
            }
            
            // Tambahkan event listener untuk link booking di navbar
            document.getElementById('booking-link').addEventListener('click', function(e) {
                if (!isLoggedIn) {
                    e.preventDefault();
                    showLoginAlert();
                }
            });
            
            // Tambahkan event listener untuk CTA button booking
            document.getElementById('cta-booking').addEventListener('click', function(e) {
                if (!isLoggedIn) {
                    e.preventDefault();
                    showLoginAlert();
                }
            });
        });
    </script>
</body>
</html>