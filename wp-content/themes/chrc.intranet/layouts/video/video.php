<?php
$module         = new \LambAgency\Module\Module();
$fields         = $module->getFields();

$videoPoster = $fields['video_poster'] ? 'poster="' . $fields['video_poster']['sizes']['module-bg'] . '"' : '';
?>

<div data-module="video" class="module mod-video padded <?php echo $module->getModuleClasses(); ?>">

    <?php $module->getTitleBlock(); ?>

    <?php $module->getContent(); ?>

    <div class="plyr video-player">
        <?php if ($fields['video_type'] == 'youtube') : ?>
            <div data-video-id="<?php echo $fields['youtube_url']; ?>" data-type="youtube"></div>
        <?php elseif ($fields['video_type'] == 'vimeo') : ?>
            <div data-video-id="<?php echo $fields['vimeo_url']; ?>" data-type="vimeo"></div>
        <?php else : ?>
            <video <?php echo $videoPoster; ?> controls crossorigin>
                <?php if ($fields['video_mp4']) : ?>
                    <source src="<?php echo $fields['video_mp4']['url']; ?>" type="video/mp4">
                <?php endif; ?>
                <?php if ($fields['video_webm']) : ?>
                    <source src="<?php echo $fields['video_webm']['url']; ?>" type="video/webm">
                <?php endif; ?>

                <!-- Fallback for browsers that don't support the <video> element -->
                <div class="actions">
                    <a class="button bg-primary bg-hover" href="<?php echo $fields['video_mp4']['url']; ?>">Download</a>
                </div>
            </video>
        <?php endif; ?>
    </div>

</div>