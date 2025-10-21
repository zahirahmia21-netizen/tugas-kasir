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
    <title>Product List</title>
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
            max-width: 1000px;
            margin: 40px auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: background-color 0.3s, color 0.3s;
        }

        .dark-mode .container {
            background-color: #2c2c2c;
            color: #f1f1f1;
        }

        h2 {
            margin-bottom: 20px;
            font-size: 24px;
            color: #333;
            text-align: center;
        }

        .dark-mode h2 {
            color: #7ebeff;
        }

        .btn-add {
            display: inline-block;
            margin: 0 10px 20px 0;
            padding: 10px 18px;
            background-color: #3498db;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }
        .dark-mode .btn-add {
            display: inline-block;
            margin: 0 10px 20px 0;
            padding: 10px 18px;
            background-color: #444;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .btn-add:hover {
            background-color: #2980b9;
        }
        .dark-mode .btn-add:hover {
            background-color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 12px;
            overflow: hidden;
            background-color: #fff;
            box-shadow: 0 0 5px rgba(0,0,0,0.05);
        }

        .dark-mode table {
            background-color: #3a3a3a;
            color: #f1f1f1;
        }

        table th,
        table td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        .dark-mode table th,
        .dark-mode table td {
            border-color: #555;
            color: #f5f5f5;
        }

        table th {
            background-color: #3498db;
            color: white;
            font-weight: 600;
        }

        .dark-mode table th {
            background-color: #2c5aa0;
        }

        table tr:hover {
            background-color: #f1f1f1;
        }

        .dark-mode table tr:hover {
            background-color: #444;
        }

        .center {
            text-align: center;
        }

        img {
            border-radius: 8px;
            max-height: 80px;
            object-fit: cover;
        }

        .btn-edit,
        .btn-del {
            padding: 8px 14px;
            border-radius: 6px;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            margin: 2px;
            display: inline-block;
        }

        .btn-edit {
            background-color: #f39c12;
        }

        .btn-edit:hover {
            background-color: #e67e22;
        }

        .btn-del {
            background-color: #e74c3c;
        }

        .btn-del:hover {
            background-color: #c0392b;
        }

        @media screen and (max-width: 768px) {
            .container {
                padding: 15px;
            }

            table, thead, tbody, th, td, tr {
                display: block;
                width: 100%;
            }

            thead {
                display: none;
            }

            tr {
                margin-bottom: 20px;
                background: #fff;
                padding: 15px;
                border-radius: 12px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            }
            .dark-mode table thead tr th {
            color: #f5f5f5;
        }
            .dark-mode tr {
                background-color: #3a3a3a;
            }

            td {
                text-align: left;
                padding: 8px 10px;
                border-bottom: none;
                position: relative;
            }

            td::before {
                content: attr(data-label);
                font-weight: bold;
                display: block;
                color: #555;
                margin-bottom: 4px;
            }

            .btn-edit, .btn-del {
                width: 48%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
<?php require_once __DIR__ . '/../navbar.php'; ?>

<div class="container">
    <h2>Product List</h2>
    <a href="index.php?page=product-add" class="btn-add">Tambahkan Produk</a>
    <a href="index.php?page=product-report" class="btn-add" target="__blank">Print Report</a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Product Name</th>
                <th>Category Name</th>
                <th>Price</th>
                <th>Image</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
                require_once __DIR__ . '/product.php';
                $no = 1;
                $product = new Product();
                foreach ($product->getProducts() as $data) {
            ?>
            <tr>
                <td data-label="No"><?= $no++ ?></td>
                <td data-label="Product Name"><?= $data['name'] ?></td>
                <td data-label="Category"><?= $data['cat_name'] ?></td>
                <td data-label="Price">Rp <?= number_format($data['price'], 2, ",", ".") ?></td>
                <td data-label="Image" class="center">
                    <img src="product/uploads/<?= $data['image_file'] ?>" alt="<?= $data['name'] ?>">
                </td>
                <td data-label="Action" class="center">
                    <a href="product/product_edit.php?page=product-update&id=<?= $data['id'] ?>" class="btn-edit">Edit</a>
                    <a href="product/product_action.php?action=delete&id=<?= $data['id'] ?>" class="btn-del" onclick="return confirm('Yakin ingin menghapus produk ini?');">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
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
