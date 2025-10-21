<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Navbar</title>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">

  <style>
    body {
      margin: 0;
      padding: 0;
      background-color: #f5f5f5;
      font-family: sans-serif;
    }

    nav {
      padding: 12px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      transition: background 0.3s ease;
    }

    nav.light-mode {
      background: linear-gradient(90deg, #3498db, #00c6ff);
    }

    nav.dark-mode {
      background: #121212;
      /* background: linear-gradient(90deg, #1e1e1e, #121212); */
    }

    .logo {
      display: flex;
      align-items: center;
    }

    .logo img {
      height: 55px;
      margin-right: 12px;
      animation: pulse 2s infinite ease-in-out;
    }

    #brandNameWrapper {
      overflow: hidden;
    }

    #brandName {
      font-family: "Bebas Neue", sans-serif;
      font-size: 28px;
      color: #fff;
      white-space: nowrap;
      border-right: 2px solid #fff;
      padding-right: 5px;
      display: inline-block;
    }

    #brandName:hover {
      text-shadow: 0 0 12px #ffffff, 0 0 20px #acb6e5;
      color: #ffffff;
      transition: all 0.3s ease;
    }

    ul.nav-right {
      list-style: none;
      display: flex;
      gap: 18px;
      margin: 0;
      padding: 0;
      align-items: center;
    }

    ul.nav-right li {
      display: flex;
      align-items: center;
    }

    ul.nav-right li a {
      font-family: "Bebas Neue", sans-serif;
      font-size: 22px;
      color: #fff;
      text-decoration: none;
      transition: 0.3s ease;
      padding: 8px 14px;
      border-radius: 8px;
    }

    ul.nav-right li a:hover {
      background-color: rgba(255, 255, 255, 0.2);
      backdrop-filter: blur(4px);
    }

    /* Toggle Switch */
    .switch {
      position: relative;
      display: inline-block;
      width: 50px;
      height: 26px;
      margin-left: 8px;
    }
    .mode-toggle-box {
    display: flex;
    align-items: center;
    background-color: rgba(255, 255, 255, 0.1);
    padding: 6px 12px;
    border-radius: 10px;
    backdrop-filter: blur(6px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    gap: 10px;
    margin-left: 25px;
    transition: background 0.3s ease, transform 0.3s ease;
}
    /* .gap-span{
      margin-left: 50px;
    } */
    .switch input {
      opacity: 0;
      width: 0;
      height: 0;
      position: absolute;
    }

    .slider {
      position: absolute;
      cursor: pointer;
      top: 0; left: 0; right: 0; bottom: 0;
      background-color: #ccc;
      transition: 0.4s;
      border-radius: 34px;
    }

    .slider:before {
      position: absolute;
      content: "";
      height: 18px;
      width: 18px;
      left: 4px;
      bottom: 4px;
      background-color: white;
      transition: 0.4s;
      border-radius: 50%;
    }

    input:checked + .slider {
      background-color: rgb(56, 56, 56);
    }

    input:checked + .slider:before {
      transform: translateX(24px);
    }

    .hamburger {
      display: none;
      font-size: 26px;
      cursor: pointer;
      color: white;
    }

    @media (max-width: 768px) {
      .hamburger {
        display: block;
      }

      ul.nav-right {
        display: none;
        flex-direction: column;
        position: absolute;
        top: 70px;
        right: 0;
        background-color: rgba(0, 0, 0, 0.95);
        width: 100%;
        padding: 5px;
        z-index: 999;
      }

      ul.nav-right.active {
        display: flex;
      }

      ul.nav-right li {
        width: 90%;
        justify-content: space-between;
      }

      ul.nav-right li a {
        width: 100%;
        font-size: 20px;
        padding: 10px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      }

      nav {
        flex-wrap: wrap;
      }
    }

    @keyframes pulse {
      0% { transform: scale(1); opacity: 1; }
      50% { transform: scale(1.1); opacity: 0.8; }
      100% { transform: scale(1); opacity: 1; }
    }
  </style>
</head>
<body>

<nav id="navbar">
  <div class="logo">
    <img src="yamato.jpg" alt="Logo">
    <div id="brandNameWrapper"><span id="brandName"></span></div>
  </div>

  <div class="hamburger" id="menuToggle">&#9776;</div>

  <ul class="nav-right" id="navMenu">
    <?php
      require_once __DIR__ . '/user/user.php';
      $user = new User();
      $user->role = $_SESSION['role'] ?? '';

      if (!isset($_SESSION['id'])) {
          $log = 'Login';
          $href = 'index.php?page=login';
      } else {
          $log = 'Logout';
          $href = 'user/user_action.php?action=logout';
      }
    ?>
    <?php if ($user->role === 'admin') : ?>
      <li><a href="index.php">Home</a></li>
      <li><a href="index.php?page=product-list">Products</a></li>
      <li><a href="index.php?page=customer-list">Customers</a></li>
      <li><a href="index.php?page=transaction-list">Transactions</a></li>
    <?php else : ?>
      <li><a href="index.php">Home</a></li>
      <li><a href="about.php">About</a></li>
      <li><a href="index.php">Category</a></li>
    <?php endif; ?>
    <li><a href="<?= $href ?>" <?= isset($_SESSION['id']) ? 'onclick="return confirm(\'Apakah yakin anda akan LogOut?\')"' : '' ?>><?= $log ?></a></li>
    <li  class="mode-toggle-box">
      <span id="modeLabel" class="gap-span" style="color: #fff; font-family: 'Bebas Neue'; font-size: 20px;"></span>
      <label class="switch">
        <input type="checkbox" id="darkToggle" />
        <span class="slider"></span>
      </label>
    </li>
  </ul>
</nav>

<script>
  const brandText = "Market Food";
  const brandEl = document.getElementById("brandName");
  let i = 0;
  let isDeleting = false;

  function animateBrand() {
    brandEl.textContent = isDeleting
      ? brandText.substring(0, i--)
      : brandText.substring(0, i++);

    if (!isDeleting && i === brandText.length) {
      isDeleting = true;
      setTimeout(animateBrand, 1000);
    } else if (isDeleting && i === 0) {
      isDeleting = false;
      setTimeout(animateBrand, 400);
    } else {
      setTimeout(animateBrand, isDeleting ? 100 : 150);
    }
  }

 window.addEventListener("DOMContentLoaded", () => {
  animateBrand();

  const nav = document.getElementById("navbar");
  const darkToggle = document.getElementById("darkToggle");
  const modeLabel = document.getElementById("modeLabel");
  const theme = localStorage.getItem("theme");

  function updateTheme(isDark) {
    nav.classList.toggle("dark-mode", isDark);
    nav.classList.toggle("light-mode", !isDark);
    localStorage.setItem("theme", isDark ? "dark" : "light");
    modeLabel.textContent = isDark ? "Dark" : "Light";
  }

  const isDarkInitial = theme === "dark";
  darkToggle.checked = isDarkInitial;
  updateTheme(isDarkInitial);

  darkToggle.addEventListener("change", () => {
    updateTheme(darkToggle.checked);
  });

  const menuToggle = document.getElementById("menuToggle");
  const navMenu = document.getElementById("navMenu");
  menuToggle.addEventListener("click", () => {
    navMenu.classList.toggle("active");
  });
});

</script>

</body>
</html>
