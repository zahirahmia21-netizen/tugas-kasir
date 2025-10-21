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
    <title>Product Report</title>
    <link rel="stylesheet" href="../css/styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
            background-color: #f5f5f5;
            color: #222;
            transition: background-color 0.3s, color 0.3s;
        }

        body.dark-mode {
            background-color: #121212;
            color: #eee;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }

        body.dark-mode .container {
            background-color: #1f1f1f;
        }

        h2 {
            text-align: center;
            color: #3498db;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
        }

        body.dark-mode table {
            background-color: #2a2a2a;
            color: #eee;
        }

        th, td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #3498db;
            color: white;
        }

        body.dark-mode th {
            background-color: #1a73e8;
        }

        tr:hover {
            background-color: #f0f8ff;
        }

        body.dark-mode tr:hover {
            background-color: #3b3b3b;
        }

        img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 6px;
        }

        #printButton {
            display: block;
            margin: 0 auto 30px;
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        #printButton:hover {
            background-color: #2980b9;
        }

        @media print {
            #printButton {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Report of Product List</h2>
    <button id="printButton" onclick="window.print();">Print Report</button>

    <table>
        <tr>
            <th>No</th>
            <th>Product Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Image</th>
        </tr>
        <?php
            require_once __DIR__ . '/product.php';
            $no = 1;
            $product = new Product();
            foreach ($product->getProducts() as $data) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $data['name']; ?></td>
            <td><?= $data['cat_name']; ?></td>
            <td>Rp <?= number_format($data['price'], 2, ',', '.') ?></td>
            <td><img src="product/uploads/<?= $data['image_file']; ?>" alt="Product Image"></td>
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
