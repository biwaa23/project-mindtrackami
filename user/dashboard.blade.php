<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <!-- Tambahkan link Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        
/* Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background-color: #f4f8fb;
    color: #333;
}

.dashboard {
    display: flex;
    height: 100vh;
}

/* Sidebar */
.sidebar {
    background-color: #00a7b3;
    width: 80px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 25px 0;
    color: white;
    align-items: center;
}

.logo {
    font-size: 22px;
    font-weight: bold;
    margin-bottom: 60px;
    /* Logo lebih jauh dari menu */
}

.menu a,
.logout a {
    display: flex;
    flex-direction: column;
    align-items: center;
    font-size: 14px;
    color: white;
    text-decoration: none;
    transition: 0.2s;
    padding: 8px 0;
}

.menu a:hover,
.logout a:hover,
.menu a.active {
    color: #e0f7fa;
}

.menu i,
.logout i {
    font-size: 24px;
    margin-bottom: 6px;
    /* jarak ikon ke teks */
}

.menu span,
.logout span {
    font-size: 12px;
}


/* Main Content */
.main-content {
    flex: 1;
    padding: 20px;
    overflow-y: auto;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    background: linear-gradient(135deg, #00a7b3, #A7C4D9);
    color: white;
    padding: 20px 25px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.header-left {
    max-width: 70%;
}

.app-title {
    display: flex;
    align-items: center;
    gap: 10px;
}

.app-title i {
    font-size: 28px;
    color: #F7E3A3;
}

.app-title h2 {
    font-size: 24px;
    font-weight: 700;
}

.app-desc {
    margin: 8px 0 15px;
    font-size: 14px;
    line-height: 1.4;
}

.feature-icons {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.feature-icons span {
    display: flex;
    align-items: center;
    gap: 6px;
    background-color: rgba(255, 255, 255, 0.15);
    padding: 5px 10px;
    border-radius: 8px;
    font-size: 13px;
}

.feature-icons i {
    color: #F7E3A3;
}

.header-right {
    display: flex;
    align-items: center;
    gap: 15px;
}

.btn-primary {
    background-color: #F7E3A3;
    color: #1F2C4C;
    border: none;
    padding: 8px 15px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: 0.2s;
}

.btn-primary:hover {
    background-color: #E9B7B3;
}

.btn-primary i {
    color: #1F2C4C;
}

.profile-img {
    border-radius: 50%;
    border: 2px solid white;
}


.btn-primary {
    background-color: #00a7b3;
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 5px;
    cursor: pointer;
}

.profile-img {
    border-radius: 50%;
}

/* Stats Cards */
.stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin: 20px 0;
}

.stat-card {
    background-color: white;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
}

.stat-card .icon {
    font-size: 28px;
    color: #00a7b3;
    margin-bottom: 8px;
}

.stat-card h3 {
    font-size: 16px;
    font-weight: 500;
}

.stat-card .number {
    font-size: 24px;
    font-weight: bold;
    margin-top: 10px;
    color: #00a7b3;
}

/* Lower Content */
.lower {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 15px;
}

.appointments,
.reports {
    background-color: white;
    padding: 15px;
    border-radius: 10px;
}

.appointment-item {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #f0f0f0;
}

.chart-placeholder {
    height: 200px;
    background-color: #e0f7fa;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* ==================== */
/* RESPONSIVE DESIGN */
/* ==================== */
@media (max-width: 1024px) {
  .stats {
    grid-template-columns: repeat(2, 1fr); /* tablet: 2 kolom */
  }

  .lower {
    grid-template-columns: 1fr; /* laporan & catatan jadi 1 kolom */
  }
}

@media (max-width: 768px) {
  .dashboard {
    flex-direction: column; /* sidebar pindah ke atas */
  }

  .sidebar {
    flex-direction: row;
    justify-content: space-around;
    width: 100%;
    height: auto;
    padding: 10px;
  }

  .sidebar .logo {
    display: none; /* logo disembunyiin biar gak makan tempat */
  }

  .menu, .logout {
    flex-direction: row;
    display: flex;
    gap: 20px;
  }

  .menu a, .logout a {
    flex-direction: column;
    font-size: 12px;
  }

  .main-content {
    padding: 15px;
  }

  .header {
    flex-direction: column;
    align-items: flex-start;
    text-align: left;
    gap: 15px;
  }

  .header-left {
    max-width: 100%;
  }

  .stats {
    grid-template-columns: 1fr 1fr; /* 2 kolom di HP */
  }
}

@media (max-width: 480px) {
  .stats {
    grid-template-columns: 1fr; /* 1 kolom di layar kecil */
  }

  .feature-icons {
    flex-direction: column;
    align-items: flex-start;
  }

  .btn-primary {
    width: 100%; /* tombol full width */
    text-align: center;
    justify-content: center;
  }
}

    </style>
</head>

<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo">
                <i class="fas fa-brain"></i>
            </div>

            <nav class="menu">
                <a href="dashboard.html" class="active">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
                <a href="jurnal.html">
                    <i class="fas fa-book"></i>
                    <span>Catat</span>
                </a>
                <a href="artikel.html">
                    <i class="fas fa-newspaper"></i>
                    <span>Artikel</span>
                </a>
                <a href="curhat.html">
                    <i class="fas fa-robot"></i>
                    <span>Curhat AI</span>
                </a>
            </nav>

            <div class="logout">
                <a href="logout.html">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </aside>


        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="header">
                <div class="header-left">
                    <div class="app-title">
                        <i class="fas fa-brain"></i>
                        <h2>MindTrack</h2>
                    </div>
                    <p class="app-desc">
                        Kelola kesehatan mental Anda dengan mudah. Catat jurnal & mood harian, baca artikel & tips
                        bermanfaat,
                        dan berbagi cerita dengan AI pendengar yang siap membantu.
                    </p>
                    <div class="feature-icons">
                        <span><i class="fas fa-book"></i> Catat Jurnal & Mood</span>
                        <span><i class="fas fa-newspaper"></i> Artikel & Tips</span>
                        <span><i class="fas fa-robot"></i> Curhat AI</span>
                    </div>
                </div>
            </header>


            <!-- Stats -->
            <section class="stats">
                <div class="stat-card">
                    <i class="fas fa-smile-beam icon"></i>
                    <h3>Mood Dicatat</h3>
                    <p class="number">45</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-book icon"></i>
                    <h3>Jurnal Ditulis</h3>
                    <p class="number">28</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-newspaper icon"></i>
                    <h3>Artikel Dibaca</h3>
                    <p class="number">63</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-robot icon"></i>
                    <h3>Sesi Curhat AI</h3>
                    <p class="number">17</p>
                </div>
            </section>

            <!-- Lower Content -->
            <section class="lower">
                <div class="appointments">
                    <h3>Catatan Jurnal Terbaru</h3>
                    <div class="appointment-item">
                        <span>🌤 Hari yang Tenang</span>
                        <span>12 Agu 2025</span>
                    </div>
                    <div class="appointment-item">
                        <span>🌧 Sedikit Lelah</span>
                        <span>11 Agu 2025</span>
                    </div>
                    <div class="appointment-item">
                        <span>🌈 Bersyukur Hari Ini</span>
                        <span>10 Agu 2025</span>
                    </div>
                </div>
                <div class="reports">
                    <h3>Grafik Mood Bulanan</h3>
                    <div class="chart-placeholder">📈 Grafik Mood</div>
                </div>
            </section>
        </main>
    </div>
</body>

</html>