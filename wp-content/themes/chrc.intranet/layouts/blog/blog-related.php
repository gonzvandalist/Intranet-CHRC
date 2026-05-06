<?php

global $post;

$additionalOptionsFields = array(
    'subtitle'  => 'blog_related_posts_subtitle',
    'title'     => 'blog_related_posts_title'
);

$module = new \LambAgency\Module\Module();
$fields = $module->getFields([], $additionalOptionsFields);


// Posts
//--------------------------

$postArgs = [
    'posts_per_page' => 4
];

// Exclude self from related
$postArgs['post__not_in'] = array($post->ID);

// Get Post categories
$relatedCategories = wp_get_post_categories($post->ID);

if (is_array($relatedCategories) && count($relatedCategories) > 0) {
    $postArgs['category__in'] = $relatedCategories;
}

$posts = LambAgency\Ajax\blogPosts($postArgs, [], 'post', '', '', false, true);

?>

<?php if (isset($posts['maxPages']) && $posts['maxPages'] != 0) : ?>
    <div class="module mod-blog mod-blog-related">
        <?php include(locate_template('layouts/blog/blog-recent-related-partial.php')); ?>
    </div>
<?php endif; ?>
