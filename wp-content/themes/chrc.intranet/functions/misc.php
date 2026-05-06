<?php

namespace LambAgency\Custom
{
    function projectInit()
    {
        remove_post_type_support('page', 'editor');
    }
    add_action('init', __NAMESPACE__ . '\projectInit');
}