<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik Mood - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #f4f8fb;
            color:#00a7b3;;
        }
        .dashboard {
            display: flex;
            height: 100vh;
        }
        /* Sidebar */
        .sidebar {
            background-color: #00a7b3;;
            width: 80px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 25px 0;
            align-items: center;
            color: white;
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
            color: #E9B7B3;
        }
        /* Main Content */
        .main-content {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }
        .header {
            background: linear-gradient(135deg, #E9B7B3, #A7C4D9);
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
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }
        .stat-card {
            background: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
        }
        .stat-card .icon {
            font-size: 26px;
            margin-bottom: 5px;
            color: #A6D0C2;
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
        /* Chart Container */
        .chart-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
        }
        canvas {
            max-height: 350px;
        }

        /* === Mobile Friendly === */
@media (max-width: 768px) {
    .dashboard {
        flex-direction: column; /* Sidebar jadi di atas */
        height: auto;
    }

    .sidebar {
        flex-direction: row;
        width: 100%;
        height: auto;
        padding: 10px;
        justify-content: space-between;
    }

    .menu, .logout {
        flex-direction: row;
        gap: 15px;
    }

    .menu i, .logout i {
        font-size: 18px;
    }

    .main-content {
        padding: 10px;
    }

    .header {
        text-align: center;
        padding: 15px;
    }

    .stats {
        grid-template-columns: repeat(2, 1fr); /* jadi 2 kolom di tablet/HP */
    }

    .stat-card {
        padding: 12px;
    }

    .stat-card h3 {
        font-size: 13px;
    }

    .stat-card .number {
        font-size: 20px;
    }

    .chart-container {
        padding: 12px;
    }

    canvas {
        max-height: 250px; /* biar grafik tidak kepotong di HP */
    }
}

@media (max-width: 480px) {
    .stats {
        grid-template-columns: 1fr; /* full 1 kolom di HP kecil */
    }
}

/* === Hamburger Menu Mobile === */
.hamburger {
    display: none;
    flex-direction: column;
    cursor: pointer;
    margin-left: 10px;
}
.hamburger span {
    height: 3px;
    width: 25px;
    background: white;
    margin: 4px 0;
    border-radius: 5px;
}

@media (max-width: 768px) {
    .menu, .logout {
        display: none; /* Sembunyikan menu asli */
    }

    .hamburger {
        display: flex; /* Muncul di HP */
    }

    .menu.active, .logout.active {
        display: flex;
        flex-direction: column;
        position: absolute;
        top: 60px;
        left: 0;
        width: 100%;
        background: #00a7b3;
        padding: 15px 0;
        align-items: center;
        gap: 20px;
    }
}

    </style>
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo"><i class="fas fa-brain"></i></div>
            <!-- Hamburger muncul di mobile -->
    <div class="hamburger" onclick="toggleMenu()">
        <span></span>
        <span></span>
        <span></span>
    </div>

            <nav class="menu">
                <a href="#"><i class="fas fa-home"></i></a>
                <a href="#"><i class="fas fa-chart-line"></i></a>
                <a href="#"><i class="fas fa-newspaper"></i></a>
            </nav>
            <div class="logout">
                <a href="#"><i class="fas fa-sign-out-alt"></i></a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="header">
                <h2>Statistik Mood Pengguna</h2>
                <p>Data mood harian seluruh pengguna, untuk memantau tren kesehatan mental.</p>
            </div>

            <!-- Stats Cards -->
            <section class="stats">
                <div class="stat-card">
                    <i class="fas fa-smile icon"></i>
                    <h3>Bahagia</h3>
                    <p class="number">120</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-meh icon"></i>
                    <h3>Netral</h3>
                    <p class="number">75</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-frown icon"></i>
                    <h3>Sedih</h3>
                    <p class="number">45</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-tired icon"></i>
                    <h3>Lelah</h3>
                    <p class="number">30</p>
                </div>
            </section>

            <!-- Chart -->
            <div class="chart-container">
                <canvas id="moodChart"></canvas>
            </div>
        </main>
    </div>

    <script>
        const ctx = document.getElementById('moodChart').getContext('2d');
        const moodChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['1 Aug', '5 Aug', '10 Aug', '15 Aug', '20 Aug', '25 Aug'],
                datasets: [
                    {
                        label: 'Bahagia',
                        data: [10, 15, 12, 18, 20, 22],
                        borderColor: '#A6D0C2',
                        backgroundColor: 'rgba(166, 208, 194, 0.2)',
                        fill: true
                    },
                    {
                        label: 'Netral',
                        data: [8, 7, 9, 6, 8, 7],
                        borderColor: '#F7E3A3',
                        backgroundColor: 'rgba(247, 227, 163, 0.2)',
                        fill: true
                    },
                    {
                        label: 'Sedih',
                        data: [5, 4, 6, 5, 3, 4],
                        borderColor: '#E9B7B3',
                        backgroundColor: 'rgba(233, 183, 179, 0.2)',
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'top' }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
        function toggleMenu() {
    document.querySelector(".menu").classList.toggle("active");
    document.querySelector(".logout").classList.toggle("active");
}

    </script>
</body>
</html>