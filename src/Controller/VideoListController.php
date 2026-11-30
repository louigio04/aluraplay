<?php

namespace Louigio04\aluraplay\Controller;

use Louigio04\aluraplay\Repository\VideoRepository;

class VideoListController
{
    public function __construct(private VideoRepository $videoRepository)
    {
    }

    public function processaRequisicao(): void
    {
        $videoList = $this->videoRepository->all();
        require_once __DIR__ . '\..\..\inicio-html.php' ?>
        <ul class="videos__container" alt="videos alura">
            <?php foreach ($videoList as $video): ?>
                <?php
                if (!str_starts_with($video->url, 'https')) {
                    $video->url = 'https://www.youtube.com/embed/jNQXAC9IVRw';
                }
                ?>
                <li class="videos__item">
                    <iframe width="100%" height="72%" src="<?= $video->url; ?>"
                        title="YouTube video player"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                    <div class="descricao-video">
                        <img src="./img/logo.png" alt="logo canal">
                        <h3><?= $video->title; ?></h3>
                        <div class="acoes-video">
                            <a href="./editar-video?id=<?= $video->id; ?>">Editar</a>
                            <a href="./remover-video?id=<?= $video->id; ?>">Excluir</a>
                        </div>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
<?php require_once __DIR__ . '/../../fim-html.php';
    }
}
