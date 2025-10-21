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
    <title>Transaction Report</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            color: #222;
            margin: 0;
            padding: 0;
            transition: background-color 0.3s, color 0.3s;
        }

        .dark-mode {
            background-color: #1e1e1e;
            color: #f1f1f1;
        }

        .container {
            width: 90%;
            max-width: 1000px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
            transition: background-color 0.3s, color 0.3s;
        }

        .dark-mode .container {
            background-color: #2c2c2c;
        }

        h1 {
            text-align: center;
            color: #3498db;
            margin-bottom: 30px;
        }

        .dark-mode h1 {
            color: #7ebeff;
        }

        #printButton {
            display: block;
            margin: 0 auto 20px auto;
            padding: 10px 20px;
            background-color: #3498db;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        #printButton:hover {
            background-color: #2980b9;
        }

        .dark-mode #printButton {
            background-color: #6a5acd;
        }

        .dark-mode #printButton:hover {
            background-color: #7b68ee;
        }

        @media print {
            #printButton {
                display: none;
            }
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            vertical-align: top;
            padding: 15px;
            border: 1px solid #ddd;
        }

        .prod-detail {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .prod-detail img {
            width: 100px;
            border-radius: 10px;
            margin-bottom: 8px;
        }

        .prod-detail p {
            margin: 0;
        }

        .status span {
            font-weight: bold;
        }

        .dark-mode table, .dark-mode td {
            border-color: #555;
        }

        .dark-mode .prod-detail p {
            color: #ccc;
        }
    </style>
</head>
<body>

<div class="container">
    <button id="printButton" onclick="window.print();">Print</button>

    <?php 
        require_once __DIR__ . '/../transaction/transaction.php';
        $trans = new Transaction();
        $trans->id = $_GET['id'];
        $transData = $trans->getTransactionUser();
        $result = $transData->fetch_assoc();
    ?>

    <h1>Terimakasih Telah Belanja Di Chilla Market Food</h1>

    <table>
        <tr>
            <td><strong>User Detail</strong></td>
            <td><strong>Product Detail</strong></td>
            <td><strong>Transaction Detail</strong></td>
        </tr>
        <tr>
            <td>
                <p>Customer Name: <?= $result['name']?></p>
                <p>Email: <?= $result['email']?></p>
                <p>Address: <?= $result['address']?></p>
            </td>
            <td>
                <div class="prod-detail">
                    <?php foreach ($trans->getTransactionProductbyId() as $data) { ?>
                        <div>
                            <img src="product/uploads/<?= $data['product_image']?>" alt="<?= $data['product_name'] ?>">
                            <p style="color:cadetblue"><?= $data['product_name']?></p>
                            <p>Price: Rp <?= number_format($data['product_price'],2,",",".") ?></p>
                        </div>
                    <?php } ?>
                </div>
            </td>
            <td>
                <p>Transaction ID: <?= $result['id']?></p>
                <p>Transaction Date: <?= $result['date']?></p>
                <p><strong>Grandtotal:</strong> Rp <?= number_format($result['grandtotal'],2,",",".") ?></p>
                <?php
    $status = strtolower($result['payment_status']);
    $color = ($status === 'paid') ? 'green' : 'red';
?>
<p class="status">Payment Status: <span style="color:<?= $color ?>"><?= ucfirst($status) ?></span></p>

            </td>
        </tr>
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
