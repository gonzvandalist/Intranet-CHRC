<?php
$module     = new LambAgency\Module\Form('subscribe');
$formType   = $module->getType();

include(locate_template('layouts/form/form-partial.php'));