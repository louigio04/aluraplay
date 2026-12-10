<?php

declare(strict_types=1);

namespace Louigio04\aluraplay\Controller;

use Louigio04\aluraplay\Controller\Controller;
use Louigio04\aluraplay\Entity\Video;
use Louigio04\aluraplay\Repository\VideoRepository;

class NewJsonVideoController implements Controller
{
    public function __construct(private VideoRepository $videoRepository) {}
    
    public function processaRequisicao(): void
    {
        $request = file_get_contents('php://input');
        $videoData = json_decode($request, true);
        $video = new Video($videoData['url'], $videoData['title']);
        if (isset($videoData['file_path'])){
            $video->setFilePath($videoData['file_path']);
        }
        $this->videoRepository->add($video);

        http_response_code(201);
    }
}
