<?php

// Number of posts to load per call
$postsPerPage = get_option('posts_per_page');

$postArgs = array(
    'posts_per_page' => $postsPerPage
);



// Get Posts
$postType   = 'post';
$taxonomy   = '';
$term       = '';
$category   = '';
$pageLink   = '';

if ( is_post_type_archive() ) {
    $postType = get_query_var('post_type');
    if (is_array($postType)) {
        $postType = reset($postType);
    }
} else if (get_sub_field('post_type')) {
    $postType = get_sub_field('post_type');

} else if ( is_tax() || is_tag() || is_category() ) {
    $term = get_queried_object();

    if ( $term ) {
        $category   = $term->name;
        $pageLink   = get_term_link($term);
        $taxonomy   = $term->taxonomy;
        $termDescription = $term->description;
        $term       = $term->term_id;
        $tax        = get_taxonomy($taxonomy);
        $postType   = $tax->object_type[0];
        $postArgs['taxonomy']   = $taxonomy;
        $postArgs['term']       = $term;
    }
}

$pageLink = $pageLink ? : get_post_type_archive_link($postType);

$postArgs['post_type'] = $postType;


$posts          = LambAgency\Ajax\blogPosts($postArgs, [], true);

$postsHTML      = $posts['html'];        // HTML of first page of posts
$postsMaxPages  = $posts['maxPages'];    // The max pages to load
$postsNextPage  = $posts['nextPage'];    // The next posts page to load

$postData  = $postArgs['posts_per_page'] ? 'data-posts-per-page="' . $postArgs['posts_per_page'] . '"' : '';
$postData .= ' data-post-type="' . $postType . '"';
$postData .= ' data-max-pages="' . $postsMaxPages . '"';
$postData .= ' data-page="' . $postsNextPage . '"';
$postData .= ' data-next-page="' . $postsNextPage . '"';
$postData .= $taxonomy ? ' data-taxonomy="' . $taxonomy . '"' : '';
$postData .= $term ? ' data-term="' . $term . '"' : '';

$postData .= isset($_GET['my-department']) ? ' data-my-department="1"' : '';

$postCreationFields = get_field('post_creation', 'option');
?>

<div data-module="bloglist" class="module mod-blog mod-blog-list shadow">

    <div class="blog-list" <?php echo $postData; ?>>
        <div class="layoutwidth">

            <div class="term-description row center">
                <?php echo $termDescription ?>
            </div>

            <div class="inner-container row grid-no-side-gutter center">
                <?php if($posts) : ?>
                    <?php echo $postsHTML; ?>
                <?php endif; ?>
            </div>

        </div>
    </div>

</div>
