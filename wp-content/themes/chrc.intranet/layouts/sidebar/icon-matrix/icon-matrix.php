<?php

$matrixLinks = get_field('icon_matrix_links', 'option');

?>

<?php if(!empty($matrixLinks)): ?>
<section class="widget icon-matrix">

    <?php foreach ($matrixLinks as $link): ?>

        <?php
        $linkType = $link['link_type'];
        $linkURL = '';
        $newTab = '';
        if ($linkType == 'external') {
            $linkURL = $link['external_link'];
            $newTab = ' target="_blank"';
        }
        else {
            $linkURL = $link['link'];
        }
        ?>

        <a href="<?php echo $linkURL; ?>"<?php echo $newTab; ?>>

            <?php if(!empty($link['icon']['html'])) : ?>
                <?php echo $link['icon']['html']; ?>
            <?php endif; ?>

            <?php if(!empty($link['label'])) : ?>
            <span><?php echo $link['label']; ?></span>
            <?php endif; ?>
        </a>
    <?php endforeach; ?>

</section>
<?php endif; ?>