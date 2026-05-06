<?php
$obj = get_queried_object();

$taxonomy = !empty($obj->taxonomy) ? $obj->taxonomy : false;

if ($taxonomy && $taxonomy == 'resources_category') : ?>
    <a href="<?php echo LambAgency\Util\getLink('resources'); ?>" class="back-button button bg-dark-grey bg-hover">
        <i class="licon licon-angle-left"></i>
        Back to resources
    </a>
<?php endif; ?>