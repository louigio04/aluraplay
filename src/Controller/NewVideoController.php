<?php

namespace Louigio04\aluraplay\Controller;

use Louigio04\aluraplay\Repository\VideoRepository;
use Louigio04\aluraplay\Entity\Video;

class NewVideoController implements Controller
{
    public function __construct(private VideoRepository $videoRepository) {}

    public function processaRequisicao(): void
    {

        $url = \filter_input(INPUT_POST, 'url', FILTER_VALIDATE_URL);
        if ($url === false || $url === null) {
            \header('Location: /?sucesso=0');
            exit();
        }
        $title = \filter_input(INPUT_POST, 'title');
        if ($title === false) {
            \header('Location: /?sucesso=0');
            exit();
        }
        $video = new Video($url, $title);
        if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
            move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../../public/img/uploads/' . $_FILES['image']['name']);
            $video->setFilePath($_FILES['image']['name']);
        } else {
            $success = false;
        }

        $success = $this->videoRepository->add($video);

        if ($success === false) {
            \header('Location: /?sucesso=0');
        } else {
            \header('Location: /?sucesso=1');
        }
    }
}
