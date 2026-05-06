<?php
$module = new LambAgency\Module\Module();
$fields = $module->getFields();
?>

<div data-module="gallery" class="module mod-gallery padded <?php echo $module->getModuleClasses(); ?>">

    <?php $module->getBackgroundImage(); ?>

    <?php $module->getTitleBlock(); ?>

    <?php $module->getContent(); ?>

    <?php LambAgency\Util\getGallery($fields); ?>

    <?php \LambAgency\Util\getButton(array('buttons' => $fields['buttons'])); ?>

</div>