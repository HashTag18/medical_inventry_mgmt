<?php
$passwordToHash = 'admin123';
$hashedPassword = password_hash($passwordToHash, PASSWORD_DEFAULT);
echo 'Copy this hash: <br><br>';
echo $hashedPassword;
?>