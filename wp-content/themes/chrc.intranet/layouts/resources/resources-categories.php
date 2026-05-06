<?php
$module = new \LambAgency\Module\Module();

$obj            = get_queried_object();
$termID         = $obj && isset($obj->term_id) ? $obj->term_id : 0;
$termParentID   = $termID && isset($obj->parent) ? $obj->parent : 0;
$terms          = get_terms([
    'orderby'       => 'title',
    'order'         => 'ASC',
    'taxonomy'      => \LambAgency\PostTypes\RESOURCES_TAXONOMY,
    'hide_empty'    => true,
    'parent'        => $termID,
]);

?>

<div data-module="resource-categories" class="module mod-resource-categories <?php echo $module->getModuleClasses(); ?>">

    <?php if($terms) : ?>
        <div data-component="accordion" class="component comp-accordion categoryList">

            <?php
            $index = 0;
            foreach($terms as $term) : ?>
                <?php

                $subCategories = get_terms( array(
                        'orderby'   => 'title',
                        'order'     => 'ASC',
                        'taxonomy'  => $term->taxonomy,
                        'child_of'  => $term->term_id
                    )
                );

                $subCategoryList = [];

                foreach( $subCategories as $subCategory ) {

                    // Skip empty terms
                    if( $subCategory->count > 0 ) {
                        $subCategoryList[] = $subCategory;
                    }
                }

                if (count($subCategoryList) == 0) {
                    continue;
                }
                ?>
                <div class="accordion-item toggleable">
                    <h3 class="accordion-title">
                        <?php echo $term->name; ?>
                        <?php if($term->description): ?>
                            <span class="desc"><?php echo $term->description; ?></span>
                        <?php endif; ?>
                    </h3>
                    <div class="accordion-detail">
                        <?php if (!empty($subCategories)) : ?>
                            <ul class="link-list">
                                <?php foreach ($subCategoryList as $subCategory) : ?>
                                    <li>
                                        <a href="<?php echo get_term_link($subCategory, $term->taxonomy); ?>"><?php echo $subCategory -> name; ?></a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            <?php
            ++$index;
            endforeach; ?>
        </div>
    <?php endif; ?>

</div>