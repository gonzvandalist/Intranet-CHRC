<?php

/**
 * Dynamically populates post type options for any field with the name 'post_type'
 *
 * @param array $field
 *
 * @return array
 */
function postTypeOptions(array $field)
{
    $field['choices'] = array();


    $postTypes = get_post_types( ['public' => true], 'names' );

    foreach ($postTypes as $postType) {

        if(!in_array($postType, ['page'])) {
            $field['choices'][$postType] = $postType;
        }

    }

    return $field;
}

add_filter('acf/load_field/name=post_type', __NAMESPACE__ . '\postTypeOptions');

/**
 * Dynamically populates post type options for any field with the name 'post_types'
 *
 * @param array $field
 *
 * @return array
 */

function postTypeChoices(array $field)
{
    $field['choices'] = array();
    $newsArticlesTaxonomy = \LambAgency\PostTypes\NEWS_ARTICLES_TAXONOMY;


    $postTypes = get_post_types( ['public' => true], 'names' );

    foreach ($postTypes as $postType) {

        if(!in_array($postType, ['page'])) {
            $field['choices'][$postType] = $postType;
        }

    }
    $field['choices'][$newsArticlesTaxonomy] = $newsArticlesTaxonomy;


    return $field;
}

add_filter('acf/load_field/name=post_types', __NAMESPACE__ . '\postTypeChoices');