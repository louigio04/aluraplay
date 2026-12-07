<?php

declare(strict_types=1);

$pdo = new PDO('mysql:host=localhost;dbname=aluraplay', 'root', '1234');

$email = $argv[1];
$password = $argv[2];
$hash = password_hash($password, PASSWORD_ARGON2ID);

$sql = 'INSERT INTO users (email, password) VALUES (?,? )';
$statement = $pdo->prepare($sql);
$statement->bindValue(1, $email);
$statement->bindValue(2, $hash);
$statement->execute();