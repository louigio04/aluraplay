<?php

$dbPath = __DIR__ . '/banco.sqlite';
$pdo = new PDO("sqlite:$dbPath");

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id === false){
    header('Location: /?sucesso=0');
    exit();
}
$repository = new Louigio04\aluraplay\Repository\VideoRepository($pdo);

if ( $repository->remove($id) === false) {
    header('Location: /?sucesso=0');
} else {
    header('Location: /?sucesso=1');
}
