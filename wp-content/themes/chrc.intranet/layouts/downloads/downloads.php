<?php
$module = new \LambAgency\Module\Module();
$fields = $module->getFields();
?>

<div data-module="downloads" class="module mod-downloads padded <?php echo $module->getModuleClasses(); ?>">

    <?php $module->getBackgroundImage(); ?>

    <?php $module->getTitleBlock(); ?>

    <?php $module->getContent(); ?>


    <?php if ($fields['downloads']) : ?>
        <div class="downloads">

            <?php foreach ($fields['downloads'] as $key => $download) : ?>

                <?php
                $fileTitle = '';

                if (!empty($download['type']) && $download['type'] == 'url') {
                    $fileUrl = $download['url'];
                }
                else {
                    $file       = $download['file'];
                    $fileTitle  = $file['title'];
                    $fileUrl    = $file['url'];
                    $fileType   = $file['mime_type'];
                }

                $fileTitle  = $download['title'] ? $download['title'] : $fileTitle;

                // Classes
                $downloadItemClass = $key == 0 ? ' first' : '';
                ?>

                <a href="<?php echo $fileUrl; ?>" target="_blank" rel="noopener noreferrer" download="<?php echo $fileTitle; ?>" class="download<?php echo $downloadItemClass; ?>">
                    <?php echo $fileTitle; ?>

                    <span class="download-icon"><?php echo \LambAgency\SVG\svgIcon('download'); ?></span>
                </a>

            <?php endforeach; ?>

        </div>
    <?php endif; ?>

</div>