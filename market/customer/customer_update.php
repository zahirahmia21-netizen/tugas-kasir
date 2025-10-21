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
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Update Customer</title>
<style>
  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  body {
    font-family: Arial, sans-serif;
    background-color: #f0f0f0;
    color: #333;
    transition: background-color 0.3s, color 0.3s;
  }

  .container {
    max-width: 500px;
    margin: 50px auto;
    background-color: #fff;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  }

  .form input[type="text"],
  .form input[type="email"],
  .form input[type="password"],
  .form input[name="addr"] {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 4px;
    transition: border-color 0.2s;
  }

  .form input:focus {
    border-color: #007BFF;
    outline: none;
  }

  .btn {
    display: block;
    width: 100%;
    padding: 10px;
    background-color: #007BFF;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-weight: bold;
    transition: background-color 0.2s;
  }

  .btn:hover {
    background-color: #0056b3;
  }

  /* Dark Mode Styles */
  body.dark-mode {
    background-color: #121212;
    color: #eee;
  }

  body.dark-mode .container {
    background-color: #1e1e1e;
    box-shadow: 0 2px 8px rgba(0,0,0,0.5);
  }

  body.dark-mode .form input[type="text"],
  body.dark-mode .form input[type="email"],
  body.dark-mode .form input[type="password"],
  body.dark-mode .form input[name="addr"] {
    background-color: #333;
    color: #eee;
    border: 1px solid #555;
  }

  body.dark-mode .form input:focus {
    border-color: #66b2ff;
  }

  body.dark-mode .btn {
    background-color: #66b2ff;
  }

  body.dark-mode .btn:hover {
    background-color: #3399ff;
  }

  /* Dark Mode Toggle */
  .dark-toggle-container {
    max-width: 500px;
    margin: 20px auto;
    text-align: right;
  }
</style>
</head>
<body>

<?php 
  require_once __DIR__ . '/../navbar.php'; 
  require_once 'customer.php';

  $cust = new Customer();
  $cust->id = $_GET['id'];
  $result = $cust->getCustomerbyId();

  while($row = $result->fetch_assoc()) { 
?>

<div class="container">
  <form action="customer/customer_action.php?action=update" method="post" class="form">
    <input type="hidden" name="id" value="<?=$row['id']?>">

    <label for="name">Name:</label>
    <input type="text" name="name" id="name" value="<?=$row['name']?>" required>

    <label for="email">Email:</label>
    <input type="email" name="email" id="email" value="<?=$row['email']?>" required>

    <label for="pwd">Password:</label>
    <input type="password" name="pwd" id="pwd" value="<?=$row['password']?>" required>

    <label for="addr">Address:</label>
    <input type="text" name="addr" id="addr" value="<?=$row['address']?>" required>

    <button type="submit" class="btn">Update</button>
  </form>
</div>
<?php } ?>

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
