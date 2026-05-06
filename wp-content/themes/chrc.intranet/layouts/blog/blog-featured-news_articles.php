<?php
$module = new \LambAgency\Module\Module();
$fields = $module->getFields();


// Posts
//--------------------------

$postArgs = [
    'posts_per_page' => 4
];

$posts      = LambAgency\Ajax\blogPosts($postArgs, [], 'news_articles', '', '', false, true);
$postType   = LambAgency\PostTypes\NEWS_ARTICLES_POST_TYPE;

?>

<?php if (isset($posts['maxPages']) && $posts['maxPages'] != 0) : ?>

    <div class="module mod-blog mod-blog-featured-news_articles">

        <?php include(locate_template('layouts/blog/blog-featured-news_articles-partial.php')); ?>

        <a href="#">View all news articles</a>
    </div>
<?php endif; ?>