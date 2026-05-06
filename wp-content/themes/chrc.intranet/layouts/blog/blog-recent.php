<?php
$module = new \LambAgency\Module\Module();
$fields = $module->getFields();


// Posts
//--------------------------

$postArgs = [
    'posts_per_page' => 8
];

$posts = LambAgency\Ajax\blogPosts($postArgs, [], 'post', '', '', false, true);

?>

<?php if (isset($posts['maxPages']) && $posts['maxPages'] != 0) : ?>
    <div class="module mod-blog mod-blog-recent">
        <?php include(locate_template('layouts/blog/blog-recent-related-partial.php')); ?>
    </div>
<?php endif; ?>