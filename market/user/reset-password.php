<?php
$email = $_GET['email'] ?? '';
if (!$email) {
    echo "Email tidak valid!";
    exit;
}
?>

<h2>Reset Password</h2>
<form action="user/user_action.php?action=reset_password" method="post">
    <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">
    <input type="password" name="pwd" placeholder="Masukkan password baru" required>
    <button type="submit">Reset Password</button>
</form>
