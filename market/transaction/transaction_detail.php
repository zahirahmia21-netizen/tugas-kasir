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
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Transaction Detail</title>
  <link rel="stylesheet" href="css/styles.css" />
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f9fbff;
      color: #333;
      margin: 0;
      padding: 0;
    }
    .dark-mode{
      background-color: #1e1e1e;
    }
    .popup-status {
  display: inline-block;
  padding: 10px 20px;
  margin-top: 10px;
  border-radius: 12px;
  font-weight: 700;
  font-size: 16px;
  animation: slideFade 0.6s ease-out;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  letter-spacing: 1px;
}

.popup-status.paid {
  background-color: #2ecc71;
  color: #fff;
  border: 2px solid #27ae60;
}

.popup-status.unpaid {
  background-color: #e74c3c;
  color: #fff;
  border: 2px solid #c0392b;
}

@keyframes slideFade {
  from {
    transform: translateY(-10px);
    opacity: 0;
  }
  to {
    transform: translateY(0);
    opacity: 1;
  }
}

    .container {
      max-width: 900px;
      margin: 40px auto;
      background: white;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 8px 25px rgb(0 0 0 / 0.07);
    }
    .dark-mode .container {
      max-width: 900px;
      margin: 40px auto;
      background-color: #2c2c2c;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 8px 25px rgb(0 0 0 / 0.07);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 30px;
    }
    table tr:first-child td {
      font-weight: 700;
      font-size: 18px;
      color: #3498db;
      padding-bottom: 10px;
      border-bottom: 2px solid #3498db;
    }
    .dark-mode table tr:first-child td {
      font-weight: 700;
      font-size: 18px;
      color: white;
      padding-bottom: 10px;
      border-bottom: 2px solid #e0e7ff;
      /* border-bottom: 2px solid #3498db; */
    }
    table tr td {
      padding: 15px 12px;
      vertical-align: top;
      font-size: 16px;
      border-bottom: 1px solid #3498db;
    }
    .dark-mode table tr td {
      padding: 15px 12px;
      vertical-align: top;
      font-size: 16px;
      color: white;
      border-bottom: 1px solid #e0e7ff;
    }
    table tr td p {
      margin: 8px 0;
    }

    .status span {
      font-weight: 700;
      color: #e74c3c; /* merah */
    }

    h2 {
      font-family: 'Bebas Neue', cursive;
      color: #3498db;
      font-size: 32px;
      margin-bottom: 25px;
    }
    .dark-mode h2 {
      font-family: 'Bebas Neue', cursive;
      color: white;
      font-size: 32px;
      margin-bottom: 25px;
    }

    .prod-detail {
      display: flex;
      flex-wrap: wrap;
      gap: 25px;
      margin-bottom: 30px;
    }
    .prod-detail > div {
      background-color: #f0f7ff;
      border-radius: 12px;
      padding: 15px;
      width: calc(33% - 20px);
      box-shadow: 0 4px 12px rgb(0 0 0 / 0.05);
      text-align: center;
      transition: transform 0.3s ease;
    }
    .dark-mode .prod-detail > div {
      background-color: #444;
      border-radius: 12px;
      padding: 15px;
      width: calc(33% - 20px);
      box-shadow: 0 4px 12px rgb(0 0 0 / 0.05);
      text-align: center;
      transition: transform 0.3s ease;
    }
    .prod-detail > div:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgb(0 0 0 / 0.12);
    }
    .prod-detail img {
      max-width: 100px;
      border-radius: 8px;
      margin-bottom: 12px;
    }
    .dark-mode .hitam{
      color: #f5f5f5;
    }
    .prod-detail p {
      margin: 6px 0;
      color: #5a7d9a;
      font-weight: 600;
    }
    .dark-mode .prod-detail p {
      margin: 6px 0;
      color: white;
      font-weight: 600;
    }
    .prod-detail strong {
      color: #2c3e50;
      font-weight: 700;
    }
    .dark-mode .prod-detail strong {
      color: #39FF14;
      font-weight: 700;
    }

    a.btn-secondary, a.btn-log {
      display: inline-block;
      padding: 10px 20px;
      border-radius: 10px;
      font-weight: 600;
      font-size: 16px;
      margin-right: 15px;
      text-align: center;
      cursor: pointer;
      transition: background-color 0.3s ease;
      text-decoration: none;
    }
    a.btn-secondary {
      background-color: #3498db;
      color: white;
    }
    .dark-mode a.btn-secondary {
      background-color: #444;
      color: white;
    }
    a.btn-secondary:hover {
      background-color: #1d6fa5;
    }
    .dark-mode a.btn-secondary:hover {
      background-color: #666;
    }
    a.btn-log {
      background-color: #2ecc71;
      color: white;
    }
    a.btn-log:hover {
      background-color: #239b56;
    }

    /* Responsive */
    @media (max-width: 850px) {
      .prod-detail > div {
        width: calc(50% - 15px);
      }
    }
    @media (max-width: 550px) {
      .prod-detail {
        flex-direction: column;
      }
      .prod-detail > div {
        width: 100%;
      }
      table tr:first-child td, table tr td {
        font-size: 14px;
      }
      h2 {
        font-size: 26px;
      }
    }
    .custom-popup {
  position: fixed;
  top: 25px;
  left: 50%;
  transform: translateX(-50%);
  background-color: #2ecc71;
  color: #fff;
  padding: 14px 28px;
  border-radius: 12px;
  font-weight: 600;
  font-size: 16px;
  z-index: 9999;
  box-shadow: 0 8px 20px rgba(0,0,0,0.1);
  animation: slideDown 0.5s ease-out;
  transition: opacity 0.5s ease;
}

@keyframes slideDown {
  from {
    transform: translate(-50%, -20px);
    opacity: 0;
  }
  to {
    transform: translate(-50%, 0);
    opacity: 1;
  }
}

  </style>
</head>
<body>

<?php require_once __DIR__ . '/../navbar.php'; ?>

<div class="container">
<?php 
    require_once __DIR__ . '/../transaction/transaction.php';
    $trans = new Transaction();
    $trans->id = $_GET['id'];
    $transData = $trans->getTransactionUser();
    $result = $transData->fetch_assoc();    
?>

<table>
  <tr>
    <td>User Detail</td>
    <td>Transaction Detail</td>
  </tr>
  <tr>
    <td>
      <p>Customer Name: <?= htmlspecialchars($result['name']) ?></p>
      <p>Email: <?= htmlspecialchars($result['email']) ?></p>
      <p>Address: <?= htmlspecialchars($result['address']) ?></p>
    </td>
    <td>
      <p>Transaction ID: <?= htmlspecialchars($result['id']) ?></p>
      <p>Transaction Date: <?= htmlspecialchars($result['date']) ?></p>
      <div class="popup-status <?= $result['payment_status'] === 'paid' ? 'paid' : 'unpaid' ?>">
  <?= ucfirst(htmlspecialchars($result['payment_status'])) ?>
</div>

    </td>
  </tr>
</table>

<h2>Product Detail</h2>
<div class="prod-detail">
  <?php
    foreach ($trans->getTransactionProductbyId() as $data) { ?>
      <div>
        <img src="product/uploads/<?= htmlspecialchars($data['product_image']) ?>" alt="<?= htmlspecialchars($data['product_name']) ?>" />
        <p style="color:cadetblue"><?= htmlspecialchars($data['product_name']) ?></p>
        <p>Jumlah: <?= (int)$data['qty'] ?></p>
        <p>Price: Rp <?= number_format($data['product_price'], 2, ",", ".") ?></p>
        <strong>Subtotal: Rp <?= number_format($data['subtotal'], 2, ",", ".") ?></strong>
      </div>
  <?php } ?>
</div>

<a href="index.php?page=transaction-action&action=confirm&id=<?= htmlspecialchars($result['id']) ?>" class="btn-secondary" onclick="return confirm ('Apakah yakin anda akan membayar?')">Confirm Payment</a>
<a href="index.php?page=transaction-clear" class="btn-secondary">Back</a>
<a href="index.php?page=transaction-report&id=<?= htmlspecialchars($result['id']) ?>" class="btn-log" target="_blank">Print</a>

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
