<?php

$globalPost = get_sub_field('global_module');

LambAgency\Framework\getFlexibleContent('modules', false, $globalPost->ID);