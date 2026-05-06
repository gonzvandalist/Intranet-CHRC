<?php
$module = new \LambAgency\Module\Module();
$fields = $module->getFields();
?>

<div data-module="accordion" class="module mod-accordion padded <?php echo $module->getModuleClasses(); ?>">

    <?php $module->getBackgroundImage(); ?>

    <?php $module->getTitleBlock(); ?>

    <?php $module->getContent(); ?>

    <?php include(locate_template('layouts/accordion/accordion-' . $module->getType() . '-partial.php')); ?>

    <?php \LambAgency\Util\getButton(array('buttons' => $fields['buttons'])); ?>

</div>