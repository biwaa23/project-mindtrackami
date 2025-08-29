<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      margin: 0;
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
      align-items: center;
      color: white;
      position: relative;
    }

    .menu, .logout {
      display: flex;
      flex-direction: column;
      gap: 30px;
    }

    .menu a, .logout a {
      color: white;
      text-decoration: none;
      text-align: center;
    }

    .menu i, .logout i {
      font-size: 22px;
    }

    .menu a:hover, .logout a:hover {
      color: #ffe9e3;
    }

    /* Main Content */
    .main-content {
      flex: 1;
      padding: 20px;
      overflow-y: auto;
    }

    .header {
      background: #00a7b3;
      color: white;
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 20px;
    }

    .header h2 {
      margin: 0;
      font-weight: 600;
    }

    /* Stats Cards */
    .stats {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 15px;
      margin-bottom: 20px;
    }

    .stat-card {
      background: white;
      padding: 15px;
      border-radius: 10px;
      text-align: center;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .stat-card i {
      font-size: 26px;
      margin-bottom: 5px;
      color: #00a7b3;
    }

    .stat-card h3 {
      font-size: 14px;
      margin-bottom: 5px;
    }

    .stat-card .number {
      font-size: 22px;
      font-weight: bold;
      color: #1F2C4C;
    }

    /* Activity List */
    .activity {
      background: white;
      border-radius: 10px;
      padding: 15px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .activity h3 {
      margin-top: 0;
    }

    .activity ul {
      list-style: none;
      padding: 0;
    }

    .activity li {
      padding: 10px 0;
      border-bottom: 1px solid #eee;
      font-size: 14px;
    }

    .activity li:last-child {
      border-bottom: none;
    }

    /* === Hamburger Menu Mobile === */
    .hamburger {
      display: none;
      flex-direction: column;
      cursor: pointer;
      margin-left: auto;
    }

    .hamburger span {
      height: 3px;
      width: 25px;
      background: white;
      margin: 4px 0;
      border-radius: 5px;
    }

    /* === Mobile Responsive === */
    @media (max-width: 768px) {
      .dashboard {
        flex-direction: column;   /* Sidebar jadi topbar */
        height: auto;
      }

      .sidebar {
        width: 100%;
        height: auto;
        padding: 10px 12px;
        flex-direction: row;       /* Logo kiri, hamburger kanan */
        justify-content: space-between;
        align-items: center;
        position: sticky;
        top: 0;
        z-index: 100;
      }

      .menu, .logout {
        display: none; /* 🔥 disembunyikan default */
      }

      .hamburger {
        display: flex; /* 🔥 tampil di mobile */
      }

      /* Dropdown menu aktif */
      .menu.active, .logout.active {
        display: flex;
        flex-direction: column;
        position: absolute;
        top: 56px;   /* muncul di bawah topbar */
        left: 0;
        right: 0;
        background: #00a7b3;
        padding: 15px 0;
        align-items: center;
        gap: 20px;
        border-bottom-left-radius: 12px;
        border-bottom-right-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,.15);
      }

      .menu a, .logout a {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 16px;
        color: white;
        text-decoration: none;
      }

      .main-content {
        padding: 12px;
      }
    }
  </style>
</head>
<body>
<div class="dashboard">
  <!-- Sidebar / Topbar -->
  <aside class="sidebar">
    <div class="logo"><i class="fas fa-brain"></i></div>

    <!-- Hamburger muncul di mobile -->
    <div class="hamburger" onclick="toggleMenu()">
      <span></span>
      <span></span>
      <span></span>
    </div>

    <!-- Menu -->
    <nav class="menu">
      <a href="#"><i class="fas fa-home"></i> <span class="label">Home</span></a>
      <a href="#"><i class="fas fa-chart-line"></i> <span class="label">Stat</span></a>
      <a href="#"><i class="fas fa-newspaper"></i> <span class="label">Artikel</span></a>
    </nav>

    <!-- Logout -->
    <div class="logout">
      <a href="#"><i class="fas fa-sign-out-alt"></i> <span class="label">Logout</span></a>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="main-content">
    <div class="header">
      <h2>Selamat Datang, Admin!</h2>
      <p>Ringkasan data dan aktivitas terbaru.</p>
    </div>

    <!-- Stats Cards -->
    <section class="stats">
      <div class="stat-card">
        <i class="fas fa-users"></i>
        <h3>Total Pengguna</h3>
        <p class="number">1,250</p>
      </div>
      <div class="stat-card">
        <i class="fas fa-newspaper"></i>
        <h3>Total Artikel</h3>
        <p class="number">45</p>
      </div>
      <div class="stat-card">
        <i class="fas fa-video"></i>
        <h3>Total Video</h3>
        <p class="number">30</p>
      </div>
      <div class="stat-card">
        <i class="fas fa-flag"></i>
        <h3>Total Laporan</h3>
        <p class="number">12</p>
      </div>
    </section>

    <!-- Recent Activity -->
    <div class="activity">
      <h3>Aktivitas Terbaru</h3>
      <ul>
        <li>Admin menambahkan artikel baru: "Tips Menjaga Mood"</li>
        <li>User Budi melaporkan konten yang tidak pantas</li>
        <li>Admin mengedit video: "Meditasi 5 Menit"</li>
        <li>User Siti mendaftar akun baru</li>
        <li>Admin menghapus komentar spam</li>
      </ul>
    </div>
  </main>
</div>

<script>
  function toggleMenu() {
    document.querySelector(".menu").classList.toggle("active");
    document.querySelector(".logout").classList.toggle("active");
  }
</script>
</body>
</html>
