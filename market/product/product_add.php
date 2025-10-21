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
    <title>Add Product</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f8fa;
            margin: 0;
            padding: 20px;
            color: #222;
            transition: background-color 0.3s, color 0.3s;
        }

        body.dark-mode {
            background-color: #121212;
            color: #eee;
        }

        .container {
            max-width: 600px;
            margin: auto;
            margin-top: 80px;
            background: #ffffff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: background-color 0.3s, color 0.3s;
        }

        body.dark-mode .container {
            background-color: #1f1f1f;
            box-shadow: 0 4px 12px rgba(255, 255, 255, 0.05);
        }

        h2 {
            margin-bottom: 24px;
            color: #1b3c59;
            text-align: center;
        }

        body.dark-mode h2 {
            color: #4dabf7;
        }

        .form input[type="text"],
        .form input[type="number"],
        .form select {
            width: 100%;
            padding: 12px 16px;
            margin-bottom: 20px;
            border: 1.5px solid #3498db;
            border-radius: 12px;
            background-color: #f0f8ff;
            font-size: 16px;
            color: #222;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        body.dark-mode .form input[type="text"],
        body.dark-mode .form input[type="number"],
        body.dark-mode .form select {
            background-color: #2a2a2a;
            color: #eee;
            border-color: #1a73e8;
        }

        .form select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg fill='%233498db' height='24' viewBox='0 0 24 24' width='24' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 16px;
            padding-right: 40px;
        }

        .form input:focus,
        .form select:focus {
            border-color: #2c80d3;
            background-color: #eaf4ff;
            outline: none;
        }

        body.dark-mode .form input:focus,
        body.dark-mode .form select:focus {
            background-color: #333c4a;
        }

        .form input[type="file"] {
            display: none;
        }

        .file-label {
            display: inline-block;
            width: 100%;
            padding: 12px 16px;
            margin-bottom: 20px;
            background-color: #f0f8ff;
            color: #3498db;
            border: 2px dashed #3498db;
            border-radius: 12px;
            cursor: pointer;
            font-size: 16px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .file-label:hover {
            background-color: #e6f2fc;
        }
        .file-wrap {
            position: relative;
            width: 100%;
            margin-bottom: 20px;
        }

        .file-label {
            display: block;
            width: 100%;
            padding: 12px 16px;
            background-color: #f0f8ff;
            color: #3498db;
            border: 1.5px solid #3498db;
            border-radius: 12px;
            cursor: pointer;
            font-size: 16px;
            box-sizing: border-box;
            transition: all 0.3s ease;
            text-align: center;
        }

        body.dark-mode .file-label {
            background-color: #2a2a2a;
            color: #90caf9;
            border-color: #1a73e8;
        }

        #image_file {
            display: none;
        }

        body.dark-mode .file-label {
            background-color: #2a2a2a;
            border-color: #1a73e8;
            color: #90caf9;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #2c80d3;
        }
    </style>
</head>
<body>

<?php require_once __DIR__ . '/../navbar.php'; ?>

<div class="container">
    <h2>Add Product</h2>
    <form action="product/product_action.php?action=add" method="post" enctype="multipart/form-data" class="form">
        <select name="category_id" required>
            <option disabled selected>Choose category...</option>
            <?php 
                require_once __DIR__ . '/../category/category.php';
                $cat = new Category();
                $result = $cat->read();
                while($data = $result->fetch_assoc()){
            ?>
                <option value="<?=$data['id']?>"><?=$data['name']?></option>
            <?php } ?>
        </select>

        <input type="text" name="name" placeholder="Type product name..." required>
        <input type="number" name="price" placeholder="Type product price..." required>

        <div class="file-wrap">
            <label for="image_file" class="file-label" id="fileLabel">Choose Product Image</label>
            <input type="file" id="image_file" name="image_file" required>
        </div>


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
