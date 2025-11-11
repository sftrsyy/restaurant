<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Dashboard - Restaurant App</title>
  <style>
    * {
      margin: 0; padding: 0; box-sizing: border-box;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    body, html {
      height: 100%;
      background: #f7f9f9;
    }

    /* Logout Button */
    .logout-btn {
      position: absolute;
      top: 20px;
      right: 30px;
    }

    .logout-btn form button {
      background-color: #7aba3a;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      font-size: 14px;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s ease;
      box-shadow: 0 2px 6px rgba(122, 186, 58, 0.3);
    }

    .logout-btn form button:hover {
      background-color: #649d1a;
    }

    /* Header */
    .header {
      width: 100%;
      background-color: #7aba3a;
      color: white;
      text-align: center;
      padding: 25px 0;
      font-size: 30px;
      font-weight: bold;
      letter-spacing: 2px;
    }

    /* Welcome Text */
    .welcome-text {
      margin-top: 20px;
      text-align: center;
      font-size: 20px;
      color: #4a752c;
      font-weight: 500;
      letter-spacing: 0.5px;
    }

    /* Container */
    .container {
      margin-top: 40px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      animation: fadeIn 0.6s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Menu Buttons */
    .menu-buttons {
      display: flex;
      gap: 40px;
      margin-top: 40px;
      flex-wrap: wrap;
      justify-content: center;
    }

    .menu-button {
      position: relative;
      background-color: #7aba3a;
      color: white;
      width: 180px;
      height: 180px;
      border-radius: 20px;
      text-decoration: none;
      font-size: 20px;
      font-weight: bold;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      box-shadow: 0 6px 14px rgba(122, 186, 58, 0.35);
      transition: all 0.3s ease;
      text-align: center;
      padding: 15px;
      overflow: hidden;
    }

    .menu-button:hover {
      background-color: #649d1a;
      transform: translateY(-6px);
      box-shadow: 0 10px 22px rgba(122, 186, 58, 0.45);
    }

    .menu-button span.icon {
      font-size: 46px;
      margin-bottom: 12px;
    }

    .menu-button small {
      font-size: 13px;
      font-weight: normal;
      margin-top: 6px;
      color: #f1f1f1;
    }

    /* Background pattern on button */
    .menu-button::after {
      content: "🍴";
      position: absolute;
      bottom: -10px;
      right: -10px;
      font-size: 80px;
      opacity: 0.08;
      transform: rotate(-20deg);
      pointer-events: none;
    }

    .menu-button.pesanan::after {
      content: "🧾";
    }

    /* Responsive */
    @media (max-width: 500px) {
      .menu-button {
        width: 140px;
        height: 140px;
        font-size: 16px;
        border-radius: 16px;
        padding: 10px;
      }

      .menu-button span.icon {
        font-size: 32px;
      }

      .menu-button small {
        font-size: 11px;
      }

      .header {
        font-size: 22px;
        padding: 18px 0;
      }

      .logout-btn form button {
        font-size: 12px;
        padding: 8px 16px;
      }

      .welcome-text {
        font-size: 16px;
        margin-top: 16px;
      }
    }
  </style>
</head>
<body>

  <!-- Logout Button -->
  <div class="logout-btn">
    <form method="POST" action="{{ route('auth.destroy') }}">
      @csrf
      <button type="submit">Logout</button>
    </form>
  </div>

  <!-- Header -->
  <div class="header">RESTAURANT</div>

  <!-- Welcome Text -->
  <div class="welcome-text">Selamat Datang, Admin!</div>

  <!-- Menu Buttons -->
  <div class="container">
    <div class="menu-buttons">
       <a href="{{ route('meja.index') }}" class="menu-button pesanan">
         <span class="icon">🍴</span>
         Entri Meja
         <small>Kelola meja pesanan</small>
       </a>
       <a href="{{ route('pelanggan.index') }}" class="menu-button pesanan">
         <span class="icon">👤</span>
         Pelanggan
         <small>Kelola daftar pelanggan</small>
       </a>
      <a href="{{ route('menu.index') }}" class="menu-button">
        <span class="icon">🍽</span>
        Menu
        <small>Atur dan ubah menu</small>
      </a>
    </div>
  </div>

</body>
</html>
