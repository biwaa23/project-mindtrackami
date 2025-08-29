<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mood Tracker with Calendar</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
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
    background: linear-gradient(135deg, #e0f7fa, #f1f8f9); /* soft blue toska */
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
      display: flex;
      justify-content: center;
      align-items: center;
    }

    /* Wrapper */
    .wrapper {
      display: flex;
      gap: 25px;
      padding: 20px;
      flex-wrap: nowrap;
      overflow-x: auto;
    }

    /* Card */
    .card {
      background: white;
      padding: 20px;
      border-radius: 16px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.08);
      width: 320px;
      flex-shrink: 0;
      display: flex;
      flex-direction: column;
    }

    /* Calendar */
    .calendar-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 15px;
    }

    .calendar-header h3 {
      margin: 0;
      font-size: 1.1rem;
      color: #00a7b3;
      font-weight: 600;
    }

    .nav-btn {
      background: none;
      border: none;
      font-size: 1.3rem;
      cursor: pointer;
      color: #00a7b3;
      padding: 4px 8px;
      border-radius: 8px;
      transition: background 0.3s ease;
    }

    .nav-btn:hover {
      background: rgba(0,167,179,0.1);
    }

    .calendar-grid {
      display: grid;
      grid-template-columns: repeat(7, 1fr);
      gap: 6px;
      text-align: center;
      font-size: 0.85rem;
    }

    .calendar-grid div {
      padding: 8px 0;
      border-radius: 8px;
      background: #f9f9f9;
    }

    .day-name {
      font-weight: bold;
      background: none;
      color: #00a7b3;
    }

    .today {
      background: #00a7b3 !important;
      color: white !important;
      font-weight: bold;
    }

    .calendar-grid div:hover:not(.empty):not(.day-name) {
      background: rgba(0,167,179,0.15);
      cursor: pointer;
    }

    /* Mood Tracker */
    .container h2 {
      font-size: 1.2rem;
      margin-bottom: 6px;
      color: #333;
    }
    
    .date {
      color: #666;
      margin-bottom: 15px;
      font-size: 0.85rem;
    }

    .emoji-grid {
      display: flex;
      gap: 10px;
      margin-bottom: 15px;
      overflow-x: auto;
    }

    .emoji-card {
      background: #f9f9f9;
      border-radius: 10px;
      padding: 14px;
      cursor: pointer;
      transition: all 0.25s ease;
      border: 2px solid transparent;
      flex-shrink: 0;
      text-align: center;
      min-width: 80px;
    }

    .emoji-card:hover {
      border-color: #00a7b3;
      transform: translateY(-2px);
    }

    .emoji-card.selected {
      border-color: #00a7b3;
      background: rgba(0,167,179,0.08);
    }

    .emoji-card span {
      font-size: 1.8rem;
      display: block;
      margin-bottom: 4px;
    }

    .emoji-card p {
      margin: 0;
      font-weight: 500;
      font-size: 0.85rem;
      color: #333;
    }

    label {
      display: block;
      text-align: left;
      margin-bottom: 6px;
      font-weight: 600;
      color: #333;
      font-size: 0.85rem;
    }

    textarea {
      width: 100%;
      height: 50px;
      border-radius: 8px;
      border: 1px solid #ccc;
      padding: 16px;
      font-size: 0.85rem;
      resize: none;
      margin-bottom: 12px;
      background: #fdfdfd;
      box-sizing: border-box;
    }

    textarea:focus {
      border-color: #00a7b3;
      outline: none;
      background: #ffffff;
    }

    .submit-btn {
      background-color: #00a7b3;
      color: white;
      padding: 10px;
      border: none;
      border-radius: 8px;
      font-size: 0.9rem;
      cursor: pointer;
      width: 100%;
      transition: background 0.3s ease;
    }

    .submit-btn:hover {
      background-color: #008c97;
    }
  </style>
</head>
<body>
    <div class="bg-shape one"></div>
  <div class="bg-shape two"></div>
  <div class="dashboard">
    <!-- Sidebar -->
    <aside class="sidebar">
      <div class="logo">
        <i class="fas fa-brain"></i>
      </div>
      <nav class="menu">
        <a href="dashboard.html">
          <i class="fas fa-home"></i>
          <span>Dashboard</span>
        </a>
        <a href="jurnal.html" class="active">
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
      <div class="wrapper">
        <!-- Calendar -->
        <div class="calendar-container card">
          <div class="calendar-header">
            <button class="nav-btn">‹</button>
            <h3>August 2025</h3>
            <button class="nav-btn">›</button>
          </div>
          <div class="calendar-grid">
            <div class="day-name">Sun</div>
            <div class="day-name">Mon</div>
            <div class="day-name">Tue</div>
            <div class="day-name">Wed</div>
            <div class="day-name">Thu</div>
            <div class="day-name">Fri</div>
            <div class="day-name">Sat</div>
            <div class="empty"></div><div class="empty"></div><div class="empty"></div>
            <div>1</div><div>2</div><div>3</div><div>4</div><div>5</div><div>6</div><div>7</div>
            <div>8</div><div>9</div><div>10</div><div>11</div><div>12</div><div>13</div>
            <div class="today">14</div>
            <div>15</div><div>16</div><div>17</div><div>18</div><div>19</div><div>20</div><div>21</div>
            <div>22</div><div>23</div><div>24</div><div>25</div><div>26</div><div>27</div><div>28</div>
            <div>29</div><div>30</div><div>31</div>
          </div>
        </div>

        <!-- Mood Tracker -->
        <div class="container card">
          <h2>How are you feeling today? 🌱</h2>
          <p class="date">14th August 2025</p>
          <div class="emoji-grid">
            <div class="emoji-card"><span>😊</span><p>Happy</p></div>
            <div class="emoji-card"><span>😔</span><p>Sad</p></div>
            <div class="emoji-card"><span>😡</span><p>Angry</p></div>
            <div class="emoji-card"><span>😰</span><p>Anxious</p></div>
            <div class="emoji-card"><span>😐</span><p>Neutral</p></div>
            <div class="emoji-card"><span>😍</span><p>Excited</p></div>
          </div>
          <label for="notes">Your Journal</label>
          <textarea id="notes" placeholder="Write about your day..."></textarea>
          <button class="submit-btn">Save Mood</button>
        </div>
      </div>
    </main>
  </div>

  <script>
    document.querySelectorAll(".emoji-card").forEach(card => {
      card.addEventListener("click", () => {
        document.querySelectorAll(".emoji-card").forEach(c => c.classList.remove("selected"));
        card.classList.add("selected");
      });
    });
  </script>
</body>
</html>
