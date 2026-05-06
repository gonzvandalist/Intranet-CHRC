<?php

// Number of posts to load per call
$postsPerPage = get_option('posts_per_page');

$postArgs = array(
    'posts_per_page' => $postsPerPage,
);

// Get Posts
$postType   = 'post';
$taxonomy   = '';
$term       = '';
$category   = '';
$pageLink   = '';
$week       = isset($_GET['week']) ? sanitize_text_field(wp_unslash($_GET['week'])) : '';

if (is_post_type_archive()) {
    $postType = get_query_var('post_type');
    if (is_array($postType)) {
        $postType = reset($postType);
    }
} else if (get_sub_field('post_type')) {
    $postType = get_sub_field('post_type');
} else if (is_tax() || is_tag() || is_category()) {
    $termObject = get_queried_object();

    if ($termObject) {
        $category   = $termObject->name;
        $pageLink   = get_term_link($termObject);
        $taxonomy   = $termObject->taxonomy;
        $term       = $termObject->term_id;
        $tax        = get_taxonomy($taxonomy);
        $postType   = $tax->object_type[0];

        $postArgs['taxonomy'] = $taxonomy;
        $postArgs['term']     = $term;
    }
}

$pageLink = $pageLink ?: get_post_type_archive_link($postType);

$postArgs['post_type'] = $postType;

// Apply weekly date filter if ?week=YYYY-MM-DD is present
if (!empty($week) && strtotime($week)) {
    $to   = date('Y-m-d', strtotime($week));
    $from = date('Y-m-d', strtotime('-1 week', strtotime($to)));

    $postArgs['date_query'] = array(
        array(
            'after'     => $from,
            'before'    => $to,
            'inclusive' => true,
        ),
    );
}

$posts = LambAgency\Ajax\blogPosts($postArgs, [], true);

$postsHTML      = $posts['html'];      // HTML of first page of posts
$postsMaxPages  = $posts['maxPages'];  // The max pages to load
$postsNextPage  = $posts['nextPage'];  // The next posts page to load

$postData  = $postArgs['posts_per_page'] ? 'data-posts-per-page="' . esc_attr($postArgs['posts_per_page']) . '"' : '';
$postData .= ' data-post-type="' . esc_attr($postType) . '"';
$postData .= ' data-max-pages="' . esc_attr($postsMaxPages) . '"';
$postData .= ' data-page="' . esc_attr($postsNextPage) . '"';
$postData .= ' data-next-page="' . esc_attr($postsNextPage) . '"';
$postData .= $taxonomy ? ' data-taxonomy="' . esc_attr($taxonomy) . '"' : '';
$postData .= $term ? ' data-term="' . esc_attr($term) . '"' : '';
$postData .= isset($_GET['my-department']) ? ' data-my-department="1"' : '';
$postData .= $week ? ' data-week="' . esc_attr($week) . '"' : '';

$postCreationFields = get_field('post_creation', 'option');
?>

<div data-module="bloglist" class="module mod-blog mod-blog-list shadow">
   
    <div class="blog-list" <?php echo $postData; ?>>
        <div class="layoutwidth">


            <div class="inner-container row grid-no-side-gutter center">
                <?php if ($posts) : ?>
                    <?php echo $postsHTML; ?>
                <?php endif; ?>
            </div>

        </div>
    </div>

</div>