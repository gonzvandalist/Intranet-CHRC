<?php
    $form = $module->getForm();
    $fieldValues = $module->getFieldValues();
?>

<div data-form-id="<?php echo $form['form'] ? $form['form']['id'] : ''; ?>" class="module shadow padded mod-form mod-form-<?php echo $form['id']; ?> <?php echo $module->getModuleClasses(); ?>">
    <?= do_shortcode('[gravityform id="' . $form['form']['id'] . '" title="false" description="false"]') ?>
</div>