<?php   
    session_start();

    if(!isset($_SESSION['id'])){
        $log = 'Login';
        $href = 'index.php?page=login';
    } else {
        $log = 'Logout';
        $href = 'user/user_action.php?action=logout';
    }

    require_once __DIR__ . '/product/product.php';
    $product = new Product();
    $product->category_id = $_GET['category_id'] ?? null;

    if($product->category_id){
        $showProduct = $product->getProductbyCategory();
    } else {
        $showProduct = $product->getProducts();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Produk</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
            margin: 0;
            transition: background-color 0.3s, color 0.3s;
        }

        .dark-mode {
            background-color: #1e1e1e;
            color: #f1f1f1;
        }

        .dark-mode .card {
            background: #2c2c2c;
            color: #fff;
        }

        .dark-mode .card-price {
            color: #00e676;
        }

        .dark-mode .card-button {
            background-color: #6a5acd;
        }

        .dark-mode .card-button:hover {
            background-color: #7b68ee;
        }

        .dark-mode .category-buttons button {
            background-color: #444;
            color: #fff;
        }

        .dark-mode .category-buttons button:hover {
            background-color:rgb(107, 107, 107) ;
        }
        .dark-mode .category-buttons .active {
            background-color:rgb(44, 44, 44) ;
        }
        .category-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 20px;
            margin-top: 20px;
            justify-content: center;
        }

        .category-buttons form {
            margin: 0;
        }

        .category-buttons button {
            padding: 8px 16px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .category-buttons button:hover {
            background-color: #2980b9;
        }

        .category-buttons .active {
            background-color: rgb(0, 62, 104);
        }

        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
            gap: 20px;
            margin: 30px;
        }

        .card {
            background-color:rgb(255, 255, 255);
            background: linear-gradient(to right,rgb(255, 255, 255),rgb(185, 216, 236));
            border-radius: 6px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.3s, background-color 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .card-content {
            padding: 20px;
        }

        .card-title {
            font-size: 18px;
            margin: 0 0 10px;
        }

        .card-price {
            color: #2ecc71;
            font-size: 16px;
            margin-bottom: 15px;
        }

        .card-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background-color: #3498db;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .card-button svg{
            display: inline-block;
            gap: 15px;
        }
        .card-button:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .theme-toggle {
            /* position: fixed; */
            top: 75px;
            left: 15px;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 26px; width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked + .slider {
            background-color: #3498db;
        }

        input:checked + .slider:before {
            transform: translateX(26px);
        }
    </style>
</head>
<body>
<?php require_once __DIR__ . '/navbar.php'; ?>


<div class="category-buttons">
    <?php 
        require_once __DIR__ . '/category/category.php';
        $cat = new Category();
        $result = $cat->read();
    ?>
    <form method="get" action="">
        <input type="hidden" name="category_id" value="">
        <button type="submit" class="<?= !isset($_GET['category_id']) || $_GET['category_id'] === '' ? 'active' : '' ?>">All</button>
    </form>

    <?php while($catdata = $result->fetch_assoc()) {
        $active = (isset($_GET['category_id']) && $_GET['category_id'] == $catdata['id']) ? 'active' : '';
    ?>
    <form method="get" action="">
        <input type="hidden" name="category_id" value="<?= $catdata['id'] ?>">
        <button type="submit" class="<?= $active ?>"><?= $catdata['name'] ?></button>
    </form>
    <?php } ?>
</div>

<div class="grid-container">
    <?php foreach ($showProduct as $data) { ?>
    <div class="card">
        <img src="product/uploads/<?=$data['image_file']?>" alt="<?=$data['name']?>">
        <div class="card-content">
            <p class="card-title"><?=$data['name']?></p>
            <p class="card-price">Rp <?=number_format($data['price'],2,",",".")?></p>
            <form action="index.php?page=producttransaction-action&action=add-to-cart" method="post">
                <input type="hidden" name="id" value="<?=$data['id']?>">
                <button type="submit" class="card-button"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M19.5 3c-2.485 0-4.5 2.015-4.5 4.5s2.015 4.5 4.5 4.5 4.5-2.015 4.5-4.5-2.015-4.5-4.5-4.5zm-.5 7v-2h-2v-1h2v-2l3 2.5-3 2.5zm-11.248-2l-.564-2h5.993c-.115.482-.181.983-.181 1.5l.025.5h-5.273zm6.248 11.5c0 .829.672 1.5 1.5 1.5s1.5-.671 1.5-1.5c0-.828-.672-1.5-1.5-1.5s-1.5.672-1.5 1.5zm-14-16.5l.743 2h1.929l3.474 12h13.239l1.307-3.114c-.387.072-.785.114-1.192.114-.338 0-.666-.034-.99-.083l-.455 1.083h-10.428l-3.432-12h-4.195zm9 16.5c0 .829.672 1.5 1.5 1.5s1.5-.671 1.5-1.5c0-.828-.672-1.5-1.5-1.5s-1.5.672-1.5 1.5z"/></svg>BUY</button>
            </form>
        </div>
    </div>
    <?php } ?>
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
