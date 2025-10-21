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
    <link rel="stylesheet" href="css/styles.css">
    <title>Document</title>
    <style>
        @media print {
            #printButton {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Report of Customer List</h2>
    <button id="printButton" onclick="window.print();">Print Report</button>
    <table border="1">
        <tr>
            <th>No</th>
            <th>Customer Name</th>
            <th>Customer Email</th>
            <th>Address</th>
        </tr>
        <?php
            require_once __DIR__ . '/customer.php';
            $no = 1;
            $cust = new Customer();
            foreach ($cust->getCustomer() as $data) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $data['name']; ?></td>
            <td><?php echo $data['email']; ?></td>
            <td><?php echo $data['address']; ?></td>
        </tr>
        <?php } ?>
</div>


</body>
</html>