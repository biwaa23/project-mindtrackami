<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Video Artikel - Admin</title>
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
      display: flex;
      align-items: center;
      gap: 8px;
      justify-content: center;
    }
    .menu i, .logout i {
      font-size: 22px;
    }
    .menu a span, .logout a span {
      display: none; /* default desktop: sembunyi */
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
    /* Video Cards */
    .video-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 15px;
    }
    .video-card {
      background: white;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      overflow: hidden;
      display: flex;
      flex-direction: column;
    }
    .video-card iframe {
      width: 100%;
      height: 180px;
      border: none;
    }
    .video-card .content {
      padding: 10px;
      flex: 1;
    }
    .video-card h3 {
      font-size: 16px;
      margin: 0 0 8px;
    }
    .video-card .actions {
      display: flex;
      justify-content: space-between;
      padding: 10px;
      border-top: 1px solid #eee;
    }
    .video-card .actions button {
      background: #00a7b3;
      color: white;
      border: none;
      padding: 6px 10px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 12px;
    }
    .video-card .actions button.delete {
      background: #e74c3c;
    }
    .video-card .actions button:hover {
      opacity: 0.85;
    }
    /* Add Form */
    .add-form {
      background: white;
      padding: 15px;
      border-radius: 10px;
      margin-bottom: 20px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .add-form input {
      padding: 8px;
      margin-right: 8px;
      border-radius: 5px;
      border: 1px solid #ccc;
      width: 40%;
    }
    .add-form button {
      padding: 8px 12px;
      background: #00a7b3;
      border: none;
      color: white;
      border-radius: 5px;
      cursor: pointer;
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

    /* === Mobile Friendly === */
    @media (max-width: 768px) {
      .dashboard {
        flex-direction: column;
      }
      .sidebar {
        flex-direction: row;
        width: 100%;
        height: auto;
        padding: 10px;
        justify-content: space-between;
        align-items: center;
      }
      .menu, .logout {
        display: none; /* default hidden */
      }
      .hamburger {
        display: flex; /* aktif di HP */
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
        border-bottom-left-radius: 12px;
        border-bottom-right-radius: 12px;
      }
      /* tampilkan label di mobile */
      .menu a span, .logout a span {
        display: inline;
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
      <a href="#"><i class="fas fa-home"></i> <span>Home</span></a>
      <a href="#"><i class="fas fa-chart-line"></i> <span>Statistik</span></a>
      <a href="#"><i class="fas fa-newspaper"></i> <span>Artikel</span></a>
    </nav>
    <div class="logout">
      <a href="#"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="main-content">
    <div class="header">
      <h2>Manajemen Video Artikel</h2>
      <p>Tambah, ubah, dan hapus video YouTube dengan mudah</p>
    </div>

    <!-- Add Video Form -->
    <div class="add-form">
      <input type="text" id="videoTitle" placeholder="Judul Video">
      <input type="text" id="videoURL" placeholder="YouTube Embed URL">
      <button onclick="addVideo()">Tambah Video</button>
    </div>

    <!-- Video List -->
    <div class="video-grid" id="videoGrid"></div>
  </main>
</div>

<script>
  let videos = [
    {title: "Contoh Video 1", url: "https://www.youtube.com/embed/dQw4w9WgXcQ"},
    {title: "Contoh Video 2", url: "https://www.youtube.com/embed/ysz5S6PUM-U"}
  ];

  function renderVideos() {
    const grid = document.getElementById("videoGrid");
    grid.innerHTML = "";
    videos.forEach((video, index) => {
      grid.innerHTML += `
        <div class="video-card">
          <iframe src="${video.url}" allowfullscreen></iframe>
          <div class="content">
            <h3>${video.title}</h3>
          </div>
          <div class="actions">
            <button onclick="editVideo(${index})">Edit</button>
            <button class="delete" onclick="deleteVideo(${index})">Hapus</button>
          </div>
        </div>
      `;
    });
  }

  function toggleMenu() {
    document.querySelector(".menu").classList.toggle("active");
    document.querySelector(".artikel").classList.toggle("active");
  }

  function addVideo() {
    const title = document.getElementById("videoTitle").value;
    const url = document.getElementById("videoURL").value;
    if(title && url) {
      videos.push({title, url});
      document.getElementById("videoTitle").value = "";
      document.getElementById("videoURL").value = "";
      renderVideos();
    } else {
      alert("Harap isi semua field!");
    }
  }

  function editVideo(index) {
    const newTitle = prompt("Masukkan judul baru:", videos[index].title);
    const newURL = prompt("Masukkan URL embed baru:", videos[index].url);
    if(newTitle && newURL) {
      videos[index] = {title: newTitle, url: newURL};
      renderVideos();
    }
  }

  function deleteVideo(index) {
    if(confirm("Yakin ingin menghapus video ini?")) {
      videos.splice(index, 1);
      renderVideos();
    }
  }

  renderVideos();
</script>
</body>
</html>
