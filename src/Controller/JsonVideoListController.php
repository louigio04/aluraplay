<?php

declare(strict_types=1);

namespace Louigio04\aluraplay\Controller;

use Louigio04\aluraplay\Controller\Controller;
use Louigio04\aluraplay\Entity\Video;
use Louigio04\aluraplay\Repository\VideoRepository;

class JsonVideoListController implements Controller
{
    public function __construct(private VideoRepository $videoRepository) {}
    
    public function processaRequisicao(): void
    {
        $videoList = array_map(function (Video $video): array {
            return [
                'url' => $video->url,
                'title' => $video->title,
                'file_path' => '/img/uploads/' . $video->getFilePath(),
            ];
        },$this->videoRepository->all());
        echo json_encode($videoList);
    }
}
