<?php

if (isset($templateData)) :

    global $layoutIndex;

    if ($templateData['subtitle'] || $templateData['title'] || $templateData['intro'] ) : ?>

        <div class="title-block">
            <?php if ($templateData['subtitle']) : ?>
                <div class="subtitle"><?php echo $templateData['subtitle']; ?></div>
            <?php endif; ?>

            <?php if ($templateData['title']) : ?>

                <?php if ($layoutIndex == 0) : ?>
                    <h1 class="title"><?php echo $templateData['title']; ?></h1>
                <?php else : ?>
                    <h2 class="title"><?php echo $templateData['title']; ?></h2>
                <?php endif; ?>

            <?php endif; ?>

            <?php if ($templateData['intro']) : ?>
                <div class="intro"><?php echo $templateData['intro']; ?></div>
            <?php endif; ?>
        </div>

    <?php endif;

endif;