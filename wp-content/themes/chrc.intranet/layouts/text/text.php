<?php
$module         = new \LambAgency\Module\Module();
$fields         = $module->getFields();
$moduleClasses  = isset($fields['content']) && $fields['content'] ? '' : ' no-content';
?>

<div data-module="text" class="module mod-text padded <?php echo $module->getModuleClasses($moduleClasses); ?>">

    <?php $module->getBackgroundImage(); ?>

    <?php $module->getTitleBlock(); ?>

    <?php $module->getContent(); ?>

    <?php \LambAgency\Util\getButton(array('buttons' => $fields['buttons'])); ?>

</div>