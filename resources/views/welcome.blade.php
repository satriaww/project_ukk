<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Web BK Antartika 1 Sidoarjo</title>
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background-color: #f5f7fa;
    }

    /* Navbar */
    nav {
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: linear-gradient(90deg, #0066ff, #0099ff);
      padding: 0.8rem 2rem;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .logo {
      color: white;
      font-size: 1.1rem;
      font-weight: 600;
      letter-spacing: 1px;
    }

    .menu {
      display: flex;
      align-items: center;
      gap: 1.5rem;
    }

    .menu a {
      color: white;
      text-decoration: none;
      font-weight: 500;
      transition: 0.3s;
    }

    .menu a:hover {
      color: #ffe600;
    }

    .search-box {
      display: flex;
      align-items: center;
      background: white;
      border-radius: 25px;
      padding: 3px 10px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .search-box input {
      border: none;
      outline: none;
      padding: 5px 10px;
      border-radius: 25px;
    }

    .search-box button {
      background: #0066ff;
      color: white;
      border: none;
      border-radius: 25px;
      padding: 6px 12px;
      cursor: pointer;
      transition: 0.3s;
    }

    .search-box button:hover {
      background: #004ecc;
    }

    /* Responsif */
    @media (max-width: 768px) {
      nav {
        flex-wrap: wrap;
      }

      .menu {
        flex-wrap: wrap;
        justify-content: center;
        margin-top: 10px;
        gap: 1rem;
      }

      .search-box {
        width: 100%;
        margin-top: 10px;
      }

      .search-box input {
        width: 100%;
      }
    }
  </style>
</head>
<body>

  <nav>
    <div class="logo">SELAMAT DATANG DI WEB BK ANTARTIKA 1 SIDOARJO</div>
    <div class="menu">
      <a href="{{ url('/') }}">Beranda</a>
      <a href="{{ url('/about') }}">Tentang Kami</a>
      <a href="{{ url('/contact') }}">Kontak Anda</a>
      <a href="#">Konseling</a>
    </div>
    <div class="search-box">
      <input type="text" placeholder="Cari...">
      <button>Cari</button>
    </div>
  </nav>

  <section style="padding: 100px; text-align: center;">
    <h1>Selamat datang di halaman utama</h1>
    <p>Website BK Antartika 1</p>
  </section>

</body>
</html>
