<?php   
    session_start();
    
    if(!isset($_SESSION['id'])){
        $log = 'Login';
        $href = 'index.php?page=login';
    } else {
        $log = 'Logout';
        $href = 'user/user_action.php?action=logout';
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Register</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
@import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Montserrat', sans-serif;
}

body {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    height: 100vh;
    transition: background 0.5s ease;
}

body.light-mode {
    background-color: #c9d6ff;
    background: linear-gradient(to right, #e2e2e2, rgb(185, 216, 236));
}

body.dark-mode {
    background-color: #1e1e1e;
    color: #f1f1f1;
}

.dark-mode .container,
.dark-mode .container form {
    background: #2c2c2c;
    color: #fff;
}

.dark-mode .form-container a {
    color: #fff;
}

.dark-mode input {
    background-color: #333;
    color: #888;
}


.container {
    border-radius: 30px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.35);
    position: relative;
    overflow: hidden;
    width: 768px;
    max-width: 100%;
    min-height: 480px;
    background-color: #fff;
}

.container p {
    font-size: 14px;
    line-height: 20px;
    letter-spacing: 0.3px;
    margin: 20px 0;
}

.container span {
    font-size: 12px;
}

.container a {
    color: #333;
    font-size: 13px;
    text-decoration: none;
    margin: 15px 0 10px;
}

.container button {
    background-color: #3498db;
    color: #fff;
    font-size: 12px;
    padding: 10px 45px;
    border: 1px solid transparent;
    border-radius: 8px;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    margin-top: 10px;
    cursor: pointer;
}

.container button.hidden {
    background-color: transparent;
    border-color: #fff;
}

.container form {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    padding: 0 40px;
    height: 100%;
    background-color: inherit;
}

.container input {
    background-color: #eee;
    border: none;
    margin: 8px 0;
    padding: 10px 15px;
    font-size: 13px;
    border-radius: 8px;
    width: 100%;
    outline: none;
}

.form-container {
    position: absolute;
    top: 0;
    height: 100%;
    width: 50%;
    transition: all 0.6s ease-in-out;
    z-index: 1;
    opacity: 0;
    transform: translateX(0%);
}

.container .sign-in {
    left: 0;
    z-index: 2;
    opacity: 1;
}

.container.active .sign-in {
    transform: translateX(100%);
    opacity: 0;
    z-index: 1;
}

.container .sign-up {
    left: 0;
    opacity: 0;
    z-index: 1;
}

.container.active .sign-up {
    transform: translateX(100%);
    opacity: 1;
    z-index: 2;
}

.social-icons {
    margin: 20px 0;
}

.social-icons a {
    border: 1px solid #ccc;
    border-radius: 20%;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    margin: 0 3px;
    width: 40px;
    height: 40px;
}

.toggle-container {
    position: absolute;
    top: 0;
    left: 50%;
    width: 50%;
    height: 100%;
    overflow: hidden;
    transition: all 0.6s ease-in-out;
    border-radius: 150px 0 0 100px;
    z-index: 1000;
}

.container.active .toggle-container {
    transform: translateX(-100%);
    border-radius: 0 150px 100px 0;
}

.toggle {
    background-color: #512da8;
    height: 100%;
    background: linear-gradient(to right, #3498db, rgb(18, 125, 196));
    color: #fff;
    position: relative;
    left: -100%;
    width: 200%;
    transform: translateX(0);
    transition: all 0.6s ease-in-out;
}

.container.active .toggle {
    transform: translateX(50%);
}

.toggle-panel {
    position: absolute;
    width: 50%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    padding: 0 30px;
    text-align: center;
    top: 0;
    transform: translateX(0);
    transition: all 0.6s ease-in-out;
}

.toggle-left {
    transform: translateX(-200%);
}

.container.active .toggle-left {
    transform: translateX(0);
}

.toggle-right {
    right: 0;
    transform: translateX(0);
}

.container.active .toggle-right {
    transform: translateX(200%);
}
    </style>
</head>
<body>

<div class="container" id="container">
    <div class="form-container sign-up">
        <form action="user/user_action.php?action=register" method="post">
            <h1>Buat Akun</h1>
            <span>Pakai Email Mu Untuk Daftar</span>
            <input type="text" name="cust_name" placeholder="tulis nama loe" required>
            <input type="email" name="email" placeholder="tulis email loe" required>
            <input type="password" name="pwd" placeholder="tulis password loe" required>
            <input type="text" name="addr" placeholder="tulis address loe" required>
            <button type="submit">Register</button>
        </form>
    </div>

    <div class="form-container sign-in">
        <form action="user/user_action.php?action=login" method="post">
            <h1>LOGIN</h1>
            <span>Email Dan Password Mu</span>
            <input type="email" name="email" placeholder="Tulis Email-Mu" required>
            <input type="password" name="pwd" placeholder="Type your password" required>
            <a href="user/forgot-password.php?action=reset">lupa password?</a>
            <button type="submit" class="btn">LOGIN</button>
        </form>
    </div>

    <div class="toggle-container">
        <div class="toggle">
            <div class="toggle-panel toggle-left">
                <h1>SILAHKAN DAFTAR AKUN ANDA!</h1>
                <p>Sudah punya akun? sign in sekarang dengan mengklik tombol dibawah!</p>
                <button class="hidden" id="login">LOGIN</button>
            </div>
            <div class="toggle-panel toggle-right">
                <h1>SELAMAT DATANG, SILAHKAN SIGN IN!</h1>
                <p>Tidak Punya akun? Daftar Tombol Dibawah!</p>
                <button class="hidden" id="register">REGISTER</button>
            </div>
        </div>
    </div>
</div>

<script>
    const container = document.getElementById('container');
    const registerBtn = document.getElementById('register');
    const loginBtn = document.getElementById('login');

    registerBtn.addEventListener('click', () => {
        container.classList.add("active");
    });

    loginBtn.addEventListener('click', () => {
        container.classList.remove("active");
    });

    document.addEventListener('DOMContentLoaded', () => {
        const toggle = document.getElementById('darkToggle');
        const body = document.body;

        const currentTheme = localStorage.getItem('theme');

        if (currentTheme === 'dark') {
            body.classList.remove('light-mode');
            body.classList.add('dark-mode');
            if (toggle) toggle.checked = true;
        } else {
            body.classList.remove('dark-mode');
            body.classList.add('light-mode');
            if (toggle) toggle.checked = false;
        }

        if (toggle) {
            toggle.addEventListener('change', () => {
                if (toggle.checked) {
                    body.classList.remove('light-mode');
                    body.classList.add('dark-mode');
                    localStorage.setItem('theme', 'dark');
                } else {
                    body.classList.remove('dark-mode');
                    body.classList.add('light-mode');
                    localStorage.setItem('theme', 'light');
                }
            });
        }
    });
</script>
</body>
</html>
