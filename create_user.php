<?php
require 'vendor/autoload.php';
$user = new App\Models\User;
$user->name = 'Test User';
$user->email = 'test@example.com';
$user->password = password_hash('password', PASSWORD_DEFAULT);
$user->save();
echo 'User created';
?>