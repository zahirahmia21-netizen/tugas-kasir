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
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Transaction List</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #ecf0f3;
      margin: 0;
      padding: 0;
      transition: background 0.3s, color 0.3s;
    }

    .dark-mode {
      background-color: #1e1e1e;
      color: #f1f1f1;
    }

    .container {
      max-width: 1100px;
      margin: 40px auto;
      padding: 20px;
    }

    h2 {
      text-align: center;
      margin-bottom: 30px;
      color: #2c3e50;
    }

    .dark-mode h2 {
      color: #7ebeff;
    }

    table {
      width: 100%;
      border-spacing: 0;
    }

    table tr {
      background-color: #fff;
      margin-bottom: 20px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.08);
      border-radius: 16px;
      overflow: hidden;
      display: flex;
      flex-direction: row;
      justify-content: space-between;
      padding: 20px;
      transition: background-color 0.3s;
    }

    .dark-mode table tr {
      background-color: #2c2c2c;
    }

    table tr th {
      display: none;
    }

    table td {
      width: 33.33%;
      padding: 10px 20px;
      vertical-align: top;
    }

    table td p {
      margin: 6px 0;
      color: #34495e;
    }

    .dark-mode table td p {
      color: #ddd;
    }

    .status span {
      font-weight: bold;
      text-transform: uppercase;
      padding: 4px 8px;
      border-radius: 6px;
      display: inline-block;
    }

    table td a {
      display: inline-block;
      margin-top: 10px;
      padding: 8px 16px;
      background-color: #3498db;
      color: #fff;
      text-decoration: none;
      border-radius: 8px;
      font-size: 14px;
      transition: background 0.3s ease;
    }

    table td a:hover {
      background-color: #2980b9;
    }

    @media screen and (max-width: 768px) {
      table tr {
        flex-direction: column;
        padding: 15px;
      }

      table td {
        width: 100%;
        padding: 10px 0;
        border-bottom: 1px solid #ddd;
      }

      .dark-mode table td {
        border-color: #555;
      }

      table td:last-child {
        border-bottom: none;
      }

      table td a {
        width: 100%;
        text-align: center;
      }
    }
  </style>
</head>
<body>

<?php require_once __DIR__ . '/../navbar.php'; ?>

<div class="container">
  <h2>Transaction List</h2>
  <table>
    <tr>
      <th>User Detail</th>
      <th>Transaction Detail</th>
      <th>Product Detail</th>
    </tr>
    <?php 
      require_once __DIR__ . '/../transaction/transaction.php';
      $trans = new Transaction(); 
      foreach ($trans->getTransactionProduct() as $result) {
    ?>
    <tr>
      <td>
        <p><strong>Customer Name:</strong> <?= htmlspecialchars($result['name']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($result['email']) ?></p>
        <p><strong>Address:</strong> <?= htmlspecialchars($result['address']) ?></p>
      </td>
      <td>
        <p><strong>Transaction ID:</strong> <?= htmlspecialchars($result['transaction_id']) ?></p>
        <p><strong>Transaction Date:</strong> <?= htmlspecialchars($result['date']) ?></p>
        <p class="status"><strong>Payment Status:</strong>
          <span><?= htmlspecialchars($result['payment_status']) ?></span>
        </p>
      </td>
      <td>
        <a href="index.php?page=transaction-detail&id=<?= urlencode($result['transaction_id']) ?>">View Detail</a>
      </td>
    </tr>
    <?php } ?>
  </table>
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
