<?php

$dbPath = __DIR__ . '/banco.sqlite';
$pdo = new PDO("sqlite:$dbPath");

$url = filter_input(INPUT_POST, 'url', FILTER_VALIDATE_URL);
if ($url === false || $url != str_contains($url, 'https://www.youtu')){
    header('Location: /?sucesso=0');
    exit();
}
$title = filter_input(INPUT_POST, 'title');
if ($title === false){
    header('Location: /?sucesso=0');
    exit();
}

$repository = new Louigio04\aluraplay\Repository\VideoRepository($pdo);

if ($repository->add(new Louigio04\aluraplay\Entity\Video($url, $title)) === false) {
    header('Location: /?sucesso=0');
} else {
    header('Location: /?sucesso=1');
}