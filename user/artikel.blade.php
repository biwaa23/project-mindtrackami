artikel

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MindTrack - Artikel & Tips</title>
    <link rel="stylesheet" href="artikel.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* Import font */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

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

/* Layout */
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
    font-size: 24px;
    margin-bottom: 50px;
}

.menu,
.logout {
    display: flex;
    flex-direction: column;
    gap: 30px;
}

.menu a,
.logout a {
    display: flex;
    flex-direction: column;
    align-items: center;
    font-size: 12px;
    color: white;
    text-decoration: none;
    transition: 0.2s;
}

.menu a:hover,
.logout a:hover,
.menu a.active {
    color: #e0f7fa;
}

.menu i,
.logout i {
    font-size: 22px;
    margin-bottom: 5px;
}


/* Main Content */
.main-content {
    flex: 1;
    padding: 20px 30px;
    overflow-y: auto;
}

.header h2 {
    font-size: 22px;
    font-weight: 600;
    color: #00a7b3;
}

.header p {
    font-size: 14px;
    color: #666;
}

/* Content Grid */
.content-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.card {
    background-color: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    display: flex;
    flex-direction: column;
}

.card img,
.card iframe {
    width: 100%;
    height: 160px;
    object-fit: cover;
}

.card-body {
    padding: 15px;
}

.card-body h3 {
    font-size: 16px;
    color: #333;
    margin-bottom: 8px;
}

.card-body p {
    font-size: 13px;
    color: #666;
    margin-bottom: 12px;
}

.btn-read {
    display: inline-block;
    padding: 6px 12px;
    background-color: #00a7b3;
    color: white;
    text-decoration: none;
    font-size: 12px;
    border-radius: 5px;
    transition: background 0.2s;
}

.btn-read:hover {
    background-color: #008c95;
}

/* === Mobile Friendly === */
@media (max-width: 768px) {
    .dashboard {
        flex-direction: column; /* Sidebar pindah ke atas */
        height: auto;
    }

    .sidebar {
        flex-direction: row;
        width: 100%;
        height: auto;
        padding: 10px;
        justify-content: space-between;
    }

    .logo {
        margin-bottom: 0;
    }

    .menu, .logout {
        flex-direction: row;
        gap: 15px;
    }

    .menu a, .logout a {
        font-size: 10px;
    }

    .menu i, .logout i {
        font-size: 18px;
    }

    .main-content {
        padding: 15px;
    }

    .header h2 {
        font-size: 18px;
        text-align: center;
    }

    .header p {
        font-size: 13px;
        text-align: center;
    }

    .content-grid {
        grid-template-columns: 1fr 1fr; /* jadi 2 kolom di tablet */
        gap: 15px;
    }

    .card img, .card iframe {
        height: 140px;
    }

    .card-body h3 {
        font-size: 14px;
    }

    .card-body p {
        font-size: 12px;
    }
}

@media (max-width: 480px) {
    .content-grid {
        grid-template-columns: 1fr; /* jadi 1 kolom di HP kecil */
    }

    .sidebar {
        flex-wrap: wrap;
        justify-content: center;
    }

    .menu, .logout {
        gap: 10px;
    }

    .card img, .card iframe {
        height: 160px;
    }

    .card-body {
        padding: 12px;
    }

    .btn-read {
        font-size: 11px;
        padding: 5px 10px;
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
                <div>
                    <h2>📚 Artikel & 🎥 Tips Video</h2>
                    <p>Kumpulan informasi dan panduan untuk kesehatan mental yang lebih baik</p>
                </div>
            </header>

            <!-- Artikel Section -->
            <section class="content-grid">
                <!-- Artikel Card -->
                <div class="card">
                    <img src="https://via.placeholder.com/300x150" alt="Artikel 1">
                    <div class="card-body">
                        <h3>5 Cara Mengurangi Stres Sehari-hari</h3>
                        <p>Pelajari teknik sederhana untuk mengurangi stres dan menjaga pikiran tetap tenang.</p>
                        <a href="#" class="btn-read">Baca Selengkapnya</a>
                    </div>
                </div>

                <!-- Artikel Card -->
                <div class="card">
                    <img src="https://via.placeholder.com/300x150" alt="Artikel 2">
                    <div class="card-body">
                        <h3>Tips Tidur Nyenyak di Malam Hari</h3>
                        <p>Temukan cara untuk mendapatkan kualitas tidur yang lebih baik dan segar di pagi hari.</p>
                        <a href="#" class="btn-read">Baca Selengkapnya</a>
                    </div>
                </div>

                <!-- Video Card -->
                <div class="card">
                    <iframe src="https://www.youtube.com/embed/2LzZRM8GZJc" frameborder="0" allowfullscreen></iframe>
                    <div class="card-body">
                        <h3>Meditasi Singkat 5 Menit</h3>
                        <p>Ikuti panduan meditasi ini untuk membantu mengurangi kecemasan.</p>
                    </div>
                </div>

                <!-- Video Card -->
                <div class="card">
                    <iframe src="https://www.youtube.com/embed/ZToicYcHIOU" frameborder="0" allowfullscreen></iframe>
                    <div class="card-body">
                        <h3>Latihan Pernapasan untuk Relaksasi</h3>
                        <p>Teknik pernapasan yang bisa dilakukan di mana saja untuk menenangkan pikiran.</p>
                    </div>
                </div>
            </section>
        </main>
    </div>
</body>

</html>

