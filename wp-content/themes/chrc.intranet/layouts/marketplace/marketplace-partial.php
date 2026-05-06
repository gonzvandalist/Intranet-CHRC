<?php

// Categories
//------------------------------

$category = [];

$postType = get_post_type();

if ($showCategories = get_field('show_categories', 'option')) {

    $taxonomyTerm = '';

    if ($postType == \LambAgency\PostTypes\NEWS_ARTICLES_POST_TYPE) {
        $taxonomyTerm = \LambAgency\PostTypes\NEWS_ARTICLES_TAXONOMY;
    }
    elseif ($postType == \LambAgency\PostTypes\BLOG_POST_TYPE) {
        $taxonomyTerm = \LambAgency\PostTypes\BLOG_TAXONOMY;
    }

    if ($taxonomyTerm && $categories = get_the_terms(get_the_ID(), $taxonomyTerm)) {
        $firstCategory = array_pop($categories);
        $category['name'] = $firstCategory->name;
    }
}


// Post Image
//------------------------------


$summary = strip_tags (get_the_content());

if ($summary && strlen($summary) > 200) {
    $summary = substr($summary, 0, 200);
    $summary = substr($summary,0,strrpos($summary," "));
    $etc = "...";
    $summary = $summary.$etc;
}

$featuredImage = has_post_thumbnail() ? get_the_post_thumbnail_url() : false;
$price         = get_field('price');

?>


<div class="blog-post marketplace-post col col-1-1 col-l-1-1 col-m-1-1 col-s-1-1<?php echo !empty($featuredImage) ? ' with-image' : ''; ?>">

    <div class="inner">
        <div class="date">
            <span><?php echo get_the_date('d'); ?></span>
            <?php echo get_the_date('M Y'); ?>
        </div>
        <div class="post-details">

            <?php if (!empty($featuredImage)) : ?>
                <div class="post-image lazy-image" data-src="<?php echo $featuredImage;?>"></div>
            <?php endif; ?>

            <div class="post-detail">

                <h4><?php the_title(); ?><?php if (!empty($price)) : ?> <span class="price"><?php echo $price; ?></span><?php endif; ?></h4>

                <?php if (!empty($summary)) : ?>
                <div class="summary">
                    <?php echo $summary; ?>
                </div>
                <?php endif; ?>

                <?php if ($showCategories && $category) : ?>
                    <span class="category"><?php echo $category['name']; ?></span>
                <?php endif; ?>
            </div>

            <a href="<?php the_permalink(); ?>" class="link"></a>

        </div>
    </div>
</div>
