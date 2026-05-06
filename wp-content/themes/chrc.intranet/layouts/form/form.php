<?php
$module     = new LambAgency\Module\Form();
$formType   = $module->getType();

include(locate_template('layouts/form/form-partial.php'));