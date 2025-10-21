<?php
session_start();

if(!isset($_SESSION['id'])){
    header('location: index.php?page=login');
    die;
} else {
    $log = 'Logout';
    $href = 'index.php?page=user_action&action=logout';
}

require_once __DIR__ . '/../product/product.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Shopping Cart</title>

<style>
    /* Reset & base */
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f0f4f8;
        margin: 0; padding: 0;
        color: #333;
    }
    .dark-mode {
        background-color: #1e1e1e;
    }
    a {
        text-decoration: none;
        color: #3498db;
        transition: color 0.3s ease;
    }
    a:hover {
        color: #1d6fa5;
    }
    .container {
        max-width: 960px;
        margin: 40px auto;
        padding: 0 20px;
    }

    /* Navbar override
    nav {
        background-color:#3498db;
        padding: 15px 35px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }
    nav ul {
        list-style: none;
        margin: 0; padding: 0;
        display: flex;
        justify-content: flex-end;
        gap: 20px;
    }
    nav ul li a {
        font-family: 'Bebas Neue', cursive;
        font-size: 22px;
        color: white;
        padding: 8px 12px;
        border-radius: 8px;
    }
    nav ul li a:hover {
        background-color: #f5f5f5;
        color: #3498db;
    } */

    .cart {
        background: white;
        border-radius: 12px;
        padding: 30px 40px;
        box-shadow: 0 8px 20px rgb(0 0 0 / 0.08);
    }
    .dark-mode .cart{
         background-color: #2c2c2c;
    }
    .cart h2 {
        font-family: 'Bebas Neue', cursive;
        font-size: 36px;
        margin-bottom: 30px;
        color: #3498db;
    }
    .dark-mode .cart h2 {
        color: #7ebeff;
    }
    .btn-secondary {
        background-color: #3498db;
        color: white;
        padding: 10px 18px;
        border-radius: 8px;
        display: inline-block;
        margin: 15px 10px 25px 0;
        font-weight: 600;
        transition: background-color 0.3s ease;
    }
    .dark-mode .btn-secondary{
        background-color: #444;
    }
    .btn-secondary:hover {
        background-color: #1d6fa5;
        color: white;
    }
    .dark-mode .btn-secondary:hover {
        background-color:rgb(107, 107, 107) ;
        color: white;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
        font-size: 16px;
    }
    th, td {
        padding: 14px 20px;
        text-align: center;
        border-bottom: 1px solid #e1e8f0;
    }
    th {
        background: #e9f0fb;
        color: #2a6ebb;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .dark-mode th{
        background-color: #444;
        color: white;
    }
    tr:hover {
        background-color: #f0f8ff;
    }
    .dark-mode tr:hover {
        background-color: #444;
        transition: all 0.5s ease;
    }
    input[type=number] {
        width: 60px;
        padding: 6px 8px;
        border-radius: 6px;
        border: 1px solid #ccc;
        text-align: center;
        font-size: 16px;
        transition: border-color 0.3s ease;
    }
    input[type=number]:focus {
        border-color: #3498db;
        outline: none;
    }
    .dark-mode input[type=number]:focus {
        border-color: #666;
        outline: none;
    }
    button[type=submit] {
        background-color: #2a6ebb;
        color: white;
        border: none;
        padding: 6px 14px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: background-color 0.3s ease;
    }
    .dark-mode button[type=submit] {
       background-color: #444;
        color: white;
        border: none;
        padding: 6px 14px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: background-color 0.3s ease;
    }
    button[type=submit]:hover {
        background-color: #1d4d7a;
    }
    .dark-mode button[type=submit]:hover {
        background-color:rgb(107, 107, 107) ;
    }
    .dark-mode .color{
        color: #f5f5f5;
    }
    /* Responsive */
    @media (max-width: 600px) {
        .cart {
            padding: 20px;
        }
        .cart h2 {
            font-size: 28px;
        }

        table, thead, tbody, th, td, tr {
            display: block;
        }
        thead tr {
            display: none;
        }
        tr {
            margin-bottom: 18px;
            border-radius: 10px;
            background: #f9fbff;
            box-shadow: 0 2px 8px rgb(0 0 0 / 0.05);
            padding: 10px;
        }
        td {
            text-align: right;
            padding-left: 50%;
            position: relative;
            border: none;
        }
        td::before {
            content: attr(data-label);
            position: absolute;
            left: 20px;
            width: 45%;
            padding-left: 15px;
            font-weight: 700;
            text-align: left;
            color: #3498db;
        }
        input[type=number] {
            width: 100%;
        }
        button[type=submit] {
            width: 100%;
            margin-top: 8px;
        }
        .dark-mode tr {
        background-color: #2c2c2c;
        box-shadow: 0 2px 8px rgba(255, 255, 255, 0.05);
        }
        .dark-mode tr:hover {
        background-color: #2c2c2c !important;
        transition: none !important;
    }
        .dark-mode td::before {
            color: #7ebeff;
        }
        .dark-mode td {
            color: #f5f5f5;
        }
        .dark-mode .cart {
            background-color: #2c2c2c;
        }
    }
</style>

<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">

</head>
<body>

<?php require_once __DIR__ . '/../navbar.php'; ?>

<div class="container">
    <div class="cart">
        <h2>Chilla Market Food</h2>
        <a href="index.php" class="btn-secondary">Add more items</a>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;
            $grandtotal = 0;
            if (!empty($_SESSION['cart'])):
                foreach($_SESSION['cart'] as $id => $jumlah):
                    $product = new Product;
                    $product->id = $id;
                    $productData = $product->getProductById();
                    $result = $productData->fetch_assoc();
                    $price = (float)$result['price'];
                    $subtotal = $price * $jumlah;
                    $grandtotal += $subtotal;
            ?>
                <tr class="color">
                    <td data-label="No"><?=$no++?></td>
                    <td data-label="Product Name"><?=$result['name']?></td>
                    <td data-label="Price">Rp <?=number_format($price, 0, ",", ".")?></td>
                    <td data-label="Qty">
                        <form action="index.php?page=producttransaction-action&action=update-qty" method="post" style="margin:0;">
                            <input type="hidden" name="id" value="<?= $id ?>" >
                            <input type="number" name="qty" value="<?= $jumlah ?>" min="1" />
                            <button type="submit">Update</button>
                        </form>
                    </td>
                    <td data-label="Subtotal">Rp <?=number_format($subtotal, 0, ",", ".")?></td>
                </tr>
            <?php 
                endforeach;
            else: ?>
                <tr><td colspan="5" style="text-align:center; padding:20px;">Your cart is empty.</td></tr>
            <?php endif; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td class="color"colspan="4" style="text-align:right; font-weight:bold; font-size:18px;">Grand Total</td>
                    <td class="color"style="font-weight:bold; font-size:18px;">Rp <?=number_format($grandtotal, 0, ",", ".")?></td>
                </tr>
            </tfoot>
        </table>
        <a href='index.php?page=transaction-action&action=checkout' class="btn-secondary">Checkout</a>
        <a href='index.php?page=transaction-clear' class="btn-secondary">Clear</a>
        <?php $_SESSION['grandtotal'] = $grandtotal; ?>
    </div>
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
