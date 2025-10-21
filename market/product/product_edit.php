<?php
require_once __DIR__ . '/../product/product.php';
require_once __DIR__ . '/../category/category.php';
require_once __DIR__ . '/../product/product_update.php';

$product = new Product();
$product->id = $_GET['id'];
$data = $product->getProductById()->fetch_assoc();

$category = new Category();
$categories = $category->read();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Edit Product</title>
  <link rel="stylesheet" href="css/styles.css" />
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

    .image-preview {
      margin-top: 10px;
      text-align: center;
    }

    .image-preview img {
      max-width: 120px;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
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

<div class="container">
  <h2>Edit Product</h2>
  <form action="/market/product/product_update.php" method="post" enctype="multipart/form-data" class="form">

    <input type="hidden" name="id" value="<?= $data['id'] ?>">

    <select name="category_id" required>
      <option disabled>Choose category...</option>
      <?php while ($cat = $categories->fetch_assoc()) { ?>
        <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $data['category_id'] ? 'selected' : '' ?>>
          <?= $cat['name'] ?>
        </option>
      <?php } ?>
    </select>

    <input type="text" name="name" value="<?= $data['name'] ?>" placeholder="Type product name..." required>
    <input type="number" name="price" value="<?= $data['price'] ?>" placeholder="Type product price..." required>

    <div class="image-preview">
      <label>Current Image:</label><br>
      <img src="../product/uploads/<?= $data['image_file'] ?>" alt="Current Image">
    </div>

    <div class="file-wrap">
      <label for="image_file" class="file-label">Change Image</label>
      <input type="file" id="image_file" name="image_file">
    </div>

    <button type="submit" class="btn">Update Product</button>
  </form>
</div>

<script>
  const toggle = document.getElementById('darkToggle');
  const body = document.body;

  if (localStorage.getItem('theme') === 'dark') {
    body.classList.add('dark-mode');
    if (toggle) toggle.checked = true;
  }

  if (toggle) {
    toggle.addEventListener('change', () => {
      if (toggle.checked) {
        body.classList.add('dark-mode');
        localStorage.setItem('theme', 'dark');
      } else {
        body.classList.remove('dark-mode');
        localStorage.setItem('theme', 'light');
      }
    });
  }
</script>

</body>
</html>
