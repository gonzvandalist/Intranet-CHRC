<?php
$module = new LambAgency\Module\Module();
$fields = $module->getFields();
?>

<div data-module="base" class="module mod-base <?php echo $module->getModuleClasses(); ?>">

    <?php $module->getBackgroundImage(); ?>

    <div class="layoutwidth">

        <?php $module->getTitleBlock(); ?>

        <?php $module->getContent(); ?>

        <?php \LambAgency\Util\getButton(array('buttons' => $fields['buttons'])); ?>

    </div>

</div>