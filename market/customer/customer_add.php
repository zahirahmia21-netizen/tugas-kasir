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
    <title>Add Customer</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
            transition: background-color 0.3s, color 0.3s;
        }

        .dark-mode {
            background-color: #1e1e1e;
            color: #f1f1f1;
        }

        .container {
            max-width: 400px;
            margin: 60px auto;
            background: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
            transition: background-color 0.3s, color 0.3s;
        }

        .dark-mode .container {
            background-color: #2c2c2c;
        }

        h2 {
            text-align: center;
            margin-bottom: 24px;
            font-size: 24px;
            color: #3498db;
        }

        .dark-mode h2 {
            color: #7ebeff;
        }

        .form {
            display: flex;
            flex-direction: column;
        }

        .form input {
            padding: 12px 16px;
            margin-bottom: 16px;
            border-radius: 8px;
            border: 1.5px solid #ccc;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .form input:focus {
            border-color: #3498db;
            outline: none;
        }

        .dark-mode .form input {
            background-color: #3a3a3a;
            border-color: #666;
            color: #fff;
        }

        .btn {
            padding: 12px;
            background-color: #3498db;
            border: none;
            color: #fff;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #2980b9;
        }

        .dark-mode .btn {
            background-color: #6a5acd;
        }

        .dark-mode .btn:hover {
            background-color: #7b68ee;
        }
    </style>
</head>
<body>
<?php require_once __DIR__ . '/../navbar.php'; ?>

<div class="container">
    <h2>Add Customer</h2>
    <form action="customer/customer_action.php?action=add" method="post" class="form">
        <input type="text" name="name" placeholder="type customer name..." required>
        <input type="email" name="email" placeholder="type customer email..." required>
        <input type="password" name="pwd" placeholder="type customer password..." required>
        <input type="text" name="addr" placeholder="type customer address..." required>
        <button type="submit" class="btn">Add</button>
    </form>
</div>

<script>
    const toggle = document.getElementById('darkToggle');
    const body = document.body;

    if (localStorage.getItem('theme') === 'dark') {
        body.classList.add('dark-mode');
        toggle.checked = true;
    }

    toggle.addEventListener('change', () => {
        if (toggle.checked) {
            body.classList.add('dark-mode');
            localStorage.setItem('theme', 'dark');
        } else {
            body.classList.remove('dark-mode');
            localStorage.setItem('theme', 'light');
        }
    });
</script>
</body>
</html>
