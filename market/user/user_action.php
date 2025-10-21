<?php

require_once __DIR__ . '/user.php';

$action = $_GET['action'];
$user = new User();

switch($action){
    case 'register':
        $user->email = $_POST['email'];
        $user->name = $_POST['cust_name'];
        $user->password = password_hash($_POST['pwd'], PASSWORD_BCRYPT);
        $user->address = $_POST['addr'];
        $user->register();
        header('location: ../index.php?page=login');  
        break;

    case 'login':
        $user->email = $_POST['email'];
        $getUser = $user->getUserbyEmail();
        $users = $getUser->fetch_assoc();

        if (!$users){
            echo "<script>
            alert('Username or Password is wrong');
            location.href = '../index.php?page=login';
          </script>";  
            die;  
        } 
        //ambil id user
        $user->user_id = $users['id'];

        //ambil role user
        $getRole = $user->getRole();
        $user->role = $getRole->fetch_assoc()['role'];
        
        //password yang diinputkan user
        $user->password = $_POST['pwd'];
        
        //ambil password yang tersimpan di database
        $user->user_pwd = $users['password'];  

        // bandingkan password yang diinputkan user dengan password yang tersimpan di database
        if(password_verify($user->password, $user->user_pwd)){
            session_start();    
            $_SESSION['id'] = $user->user_id;
            $_SESSION['role'] = $user->role;
            if ($user->role == 'customer'){ 
                header('location: ../index.php');   
            }else {
                header('location: ../index.php?page=product-list');
            }
        } else {
            echo "<script>
            alert('Username or Password is wrong');
            location.href = '../index.php?page=login';
          </script>";   
        }
        break;
        case 'logout':
            session_start();
            
            session_destroy();
            echo "<script>
            alert('Logout Success');
            location.href = '../index.php';
             </script>";   
            break;
        case 'forgot':
            $user->email = $_POST['email'];
            $getUser = $user->getUserbyEmail();
            $users = $getUser->fetch_assoc();

            if (!$users) {
                echo "<script>
                    alert('Email tidak ditemukan!');
                    location.href = '../index.php?page=forgot-password';
                </script>";
                die;
            }

            // Kalau email ada, arahkan ke halaman reset password
            header("Location: ../index.php?page=reset-password&email=".$user->email);
            break;

        case 'reset':
            $email = $_POST['email'];
            $newPwd = password_hash($_POST['pwd'], PASSWORD_BCRYPT);

            $stmt = $user->conn->prepare("UPDATE users SET password=? WHERE email=?");
            $stmt->bind_param("ss", $newPwd, $email);
            $stmt->execute();

            echo "<script>
                alert('Password berhasil direset! Silakan login kembali.');
                location.href = '../index.php?page=login';
            </script>";
            break;
 
}
        

