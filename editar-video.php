<?php

$dbPath = __DIR__ . '/banco.sqlite';
$pdo = new PDO("sqlite:$dbPath");

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id === false || $id === null) {
    header('Location: /?sucesso=0');
    exit();
}

$url = filter_input(INPUT_POST, 'url', FILTER_VALIDATE_URL);
if ($url === false or $url != str_contains($url, 'https://www.youtu')){
    header('Location: /?sucesso=0');
    exit();
}

$title = filter_input(INPUT_POST, 'title');
if ($title === false or $title === null) {
    header('Location: /?sucesso=0');
    exit();
}

$sql = 'UPDATE videos SET url = :url, title = :title WHERE id = :id;';
$statement = $pdo->prepare($sql);
$statement->bindValue(':url', $url);
$statement->bindValue(':title', $title);
$statement->bindValue(':id', $id, PDO::PARAM_INT);
$video = new Louigio04\aluraplay\Entity\Video($url, $title);
$video->setId($id);

$repository = new Louigio04\aluraplay\Repository\VideoRepository($pdo);
$repository->update($video);

if ($statement->execute() === false) {
    header('Location: /?sucesso=0');
} else {
    header('Location: /?sucesso=1');
}

header('Location: /?sucesso=1');
exit();