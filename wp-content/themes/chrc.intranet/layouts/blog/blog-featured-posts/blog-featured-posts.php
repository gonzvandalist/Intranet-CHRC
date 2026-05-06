<?php
$module = new \LambAgency\Module\Module();
$fields = $module->getFields();


// Posts
//--------------------------

$postArgs = [
    'posts_per_page' => 3
];

$posts = LambAgency\Ajax\featuredPosts($postArgs, [], true);

?>

<?php if (isset($posts['maxPages']) && $posts['maxPages'] > 0) : ?>
    <div data-module="blog-featured" class="module mod-blog-featured shadow <?php echo $module->getModuleClasses(); ?>">

        <div class="slider<?php if ($posts['count'] > 1) { echo ' multiple-slides'; } ?>">
            <?php if (!empty($posts['html'])) : ?>
                <?php echo $posts['html']; ?>
            <?php endif; ?>
        </div>

    </div>
<?php endif; ?>