<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Register — Clean & Modern</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
   /* ✅ Responsive untuk mobile */ @media (max-width: 480px) { body { padding: 12px; } .card { width: 100%; border-radius: 14px; } .card-header { padding: 20px 20px 12px; } h1 { font-size: 18px; } .subtitle { font-size: 13px; } form { padding: 0 20px 20px; } input[type="text"], input[type="email"], input[type="password"] { font-size: 13px; padding: 10px 12px; } .btn { font-size: 13px; padding: 10px 12px; } .btn-ghost { font-size: 13px; padding: 9px 11px; } .row { flex-direction: column; align-items: flex-start; gap: 8px; } .footnote { font-size: 12px; margin-top: 12px; } } :root{ --primary:#1F2C4C; --primary-600:#A7C4D9; --primary-700:#A6D0C2; --bg:#F7E3A3; --card:#ffffff; --text:#4A4A4A; --muted:#E9B7B3; --ring: 0 0 0 4px rgba(31,44,76,.15); } *{box-sizing:border-box} html,body{height:100%} body{ margin:0; font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Cantarell,Noto Sans,sans-serif; color:var(--text); background: radial-gradient(1000px 500px at 10% 10%, rgba(0,167,179,.15), transparent 60%), radial-gradient(800px 400px at 90% 20%, rgba(0,167,179,.12), transparent 60%), linear-gradient(180deg,#f8fafc, #eefafe); display:grid; place-items:center; padding:24px; } .card{ width:min(100%, 420px); background:var(--card); border:1px solid #e5e7eb; border-radius:20px; box-shadow:0 10px 30px rgba(2,8,23,.06), 0 2px 10px rgba(2,8,23,.04); overflow:hidden; transition:all .3s ease; } .card-header{padding:28px 28px 16px} .brand{display:flex;align-items:center;gap:12px} .logo{ width:40px;height:40px;border-radius:10px; background: linear-gradient(135deg, var(--primary), #00bcc8); display:grid;place-items:center;color:white;font-weight:700; box-shadow:0 6px 16px rgba(0,167,179,.35); } h1{font-size:20px;line-height:1.2;margin:0} .subtitle{color:var(--muted);font-size:14px;margin-top:6px} form{padding:0 28px 28px} .field{margin-top:16px} label{display:block;font-size:13px;font-weight:600;margin-bottom:8px} .control{position:relative} input[type="text"],input[type="email"],input[type="password"]{ width:100%; border:1px solid #e5e7eb; background:#fff; border-radius:12px; padding:12px 14px; font-size:14px; outline:none; transition:border .2s, box-shadow .2s, background .2s; } input::placeholder{color:#9ca3af} input:focus{ border-color:var(--primary); box-shadow:var(--ring); } .toggle-eye{ position:absolute;right:10px;top:50%;transform:translateY(-50%); border:none;background:transparent;cursor:pointer;padding:6px;border-radius:8px; color:#64748b;font-size:14px; } .toggle-eye:focus{outline:none;box-shadow:var(--ring)} .row{ margin-top:14px;display:flex;align-items:center;justify-content:space-between;gap:12px; } .checkbox{display:flex;align-items:center;gap:10px;font-size:13px;color:#334155} .checkbox input{width:16px;height:16px} .link{font-size:13px;color:var(--primary);text-decoration:none;font-weight:600;cursor:pointer} .link:hover{color:var(--primary-600)} .btn{ margin-top:18px;width:100%; border:none;border-radius:12px;cursor:pointer; padding:12px 14px;font-weight:700;font-size:14px;color:white; background: linear-gradient(135deg, var(--primary), #00bcc8); box-shadow:0 10px 18px rgba(0,167,179,.25); transition:transform .08s ease, box-shadow .2s ease, opacity .2s; } .btn:hover{box-shadow:0 12px 22px rgba(0,167,179,.35)} .btn:active{transform:translateY(1px)} .divider{display:flex;align-items:center;gap:10px;margin:20px 0;color:#94a3b8;font-size:12px} .divider::before,.divider::after{content:"";flex:1;height:1px;background:#e5e7eb} .oauth{display:grid;gap:12px} .btn-ghost{ width:100%;background:white;border:1px solid #e5e7eb;color:#0f172a; border-radius:12px;padding:10px 12px;font-weight:600;font-size:14px;cursor:pointer; transition:box-shadow .2s, border-color .2s, transform .08s ease; } .btn-ghost:hover{border-color:#d1d5db;box-shadow:0 8px 16px rgba(2,8,23,.06)} .btn-ghost:active{transform:translateY(1px)} .footnote{margin-top:16px;font-size:13px;color:#64748b;text-align:center} .footnote a{color:var(--primary);text-decoration:none;font-weight:600;cursor:pointer} .footnote a:hover{color:var(--primary-600)} .hidden{display:none}</style>
</head>
<body>
  <main class="card">
    <header class="card-header">
      <div class="brand">
        <div class="logo">⟡</div>
        <div>
          <h1 id="form-title">Daftar Akun</h1>
          <p class="subtitle" id="form-subtitle">Bergabung dengan kami 🚀</p>
        </div>
      </div>
    </header>

    <!-- Login Form (disembunyikan default) -->
    <form id="login-form" class="hidden">
      <div class="field">
        <label>Email</label>
        <div class="control">
          <input type="email" placeholder="kamu@email.com" required />
        </div>
      </div>
      <div class="field">
        <label>Kata Sandi</label>
        <div class="control">
          <input type="password" placeholder="••••••••" minlength="6" required />
          <button class="toggle-eye" type="button">👁</button>
        </div>
      </div>
      <div class="row">
        <label class="checkbox"><input type="checkbox" /> Ingat saya</label>
        <a class="link">Lupa kata sandi?</a>
      </div>
      <button class="btn" type="submit">Masuk</button>
      <div class="divider">atau</div>
      <div class="oauth">
        <button class="btn-ghost" type="button">Masuk dengan Google</button>
        <button class="btn-ghost" type="button">Masuk dengan GitHub</button>
      </div>
      <p class="footnote">Belum punya akun? <a id="show-register">Daftar</a></p>
    </form>

    <!-- Register Form (default tampil) -->
    <form id="register-form">
      <div class="field">
        <label>Nama Lengkap</label>
        <div class="control">
          <input type="text" placeholder="Nama kamu" required />
        </div>
      </div>
      <div class="field">
        <label>Email</label>
        <div class="control">
          <input type="email" placeholder="kamu@email.com" required />
        </div>
      </div>
      <div class="field">
        <label>Kata Sandi</label>
        <div class="control">
          <input type="password" placeholder="••••••••" minlength="6" required />
          <button class="toggle-eye" type="button">👁</button>
        </div>
      </div>
      <div class="field">
        <label>Konfirmasi Kata Sandi</label>
        <div class="control">
          <input type="password" placeholder="••••••••" minlength="6" required />
          <button class="toggle-eye" type="button">👁</button>
        </div>
      </div>
      <button class="btn" type="submit">Daftar</button>
      <p class="footnote">Sudah punya akun? <a id="show-login">Masuk</a></p>
    </form>
  </main>

  <script>
    const loginForm = document.getElementById('login-form');
    const registerForm = document.getElementById('register-form');
    const showRegister = document.getElementById('show-register');
    const showLogin = document.getElementById('show-login');
    const formTitle = document.getElementById('form-title');
    const formSubtitle = document.getElementById('form-subtitle');

    if(showRegister){
      showRegister.addEventListener('click', () => {
        loginForm.classList.add('hidden');
        registerForm.classList.remove('hidden');
        formTitle.textContent = 'Daftar Akun';
        formSubtitle.textContent = 'Bergabung dengan kami 🚀';
      });
    }

    if(showLogin){
      showLogin.addEventListener('click', () => {
        registerForm.classList.add('hidden');
        loginForm.classList.remove('hidden');
        formTitle.textContent = 'Masuk Akun';
        formSubtitle.textContent = 'Selamat datang kembali 👋';
      });
    }

    document.querySelectorAll('.toggle-eye').forEach(btn => {
      btn.addEventListener('click', () => {
        const input = btn.previousElementSibling;
        const isPwd = input.type === 'password';
        input.type = isPwd ? 'text' : 'password';
        btn.textContent = isPwd ? '🙈' : '👁';
      });
    });
  </script>
</body>
</html>
