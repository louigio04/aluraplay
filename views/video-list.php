<?php 
require_once __DIR__ . '/inicio-html.php'; 
/** @var Louigio04\aluraplay\Entity\Video[] $videoList */ 
/** @var Louigio04\aluraplay\Entity\Video $videoList */
?>
<ul class="videos__container" alt="videos alura">
    <?php foreach ($videoList as $video): ?>
        <?php
        $iframeSrc = $video->url;
        if (
            !str_starts_with($iframeSrc, 'https://www.youtube.com/embed/')
        ) {
            $iframeSrc = 'https://www.youtube.com/embed/jNQXAC9IVRw';
        }
        ?>
        <li class="videos__item">
            <?php if ($video->getFilePath() !== null): ?>
            <a href="<?= $iframeSrc; ?>">
                <img src="/img/uploads/<?= $video->getFilePath(); ?>" alt="" style="width: 100%">
            </a>
            <?php else: ?>
            <iframe width="100%" height="72%" src="<?= $iframeSrc; ?>"
                title="Video player"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen></iframe>
            <?php endif; ?>
            <div class="descricao-video">
                <h3><?= htmlspecialchars($video->title, ENT_QUOTES, 'UTF-8'); ?></h3>
                <div class="acoes-video">
                    <a href="./editar-video?id=<?= $video->id; ?>">Editar</a>
                    <a href="./remover-video?id=<?= $video->id; ?>">Excluir</a>
                </div>
            </div>
        </li>
    <?php endforeach; ?>
</ul>
<?php require_once __DIR__ . '/fim-html.php';
