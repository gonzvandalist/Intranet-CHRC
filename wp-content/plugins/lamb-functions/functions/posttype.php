<?php

namespace LambAgency\PostTypes
{

    // Departments Constants
    const DEPARTMENTS_POST_TYPE = 'departments';

    // Blog Constants
    const BLOG_POST_TYPE = 'post';
    const BLOG_TAXONOMY = 'category';


    // News Articles Constants
    const NEWS_ARTICLES_POST_TYPE = 'news_articles';
    const NEWS_ARTICLES_TAXONOMY = 'news_articles_category';


    // Resources Constants
    const RESOURCES_POST_TYPE = 'resources';
    const RESOURCES_TAXONOMY = 'resources_category';


    // Marketplaces Constants
    const MARKETPLACES_POST_TYPE = 'marketplaces';
    const MARKETPLACES_TAXONOMY = 'marketplaces_category';


    // Jobs Constants
    const JOBS_POST_TYPE = 'jobs';


    // Event Constants
    const EVENT_POST_TYPE = 'tribe_events';
    const EVENT_TAXONOMY = 'tribe_events_cat';


    // Corporate Contacts
    const CORPORATE_CONTACTS_POST_TYPE = 'corporate_contacts';


    // Galleries
    const GALLERIES_POST_TYPE = 'galleries';


    /**
     * Return a complete list of post types for this application
     *
     * @return array
     */
    function allPostTypes()
    {
        return [
            BLOG_POST_TYPE,
            NEWS_ARTICLES_POST_TYPE,
            RESOURCES_POST_TYPE,
            DEPARTMENTS_POST_TYPE,
            EVENT_POST_TYPE,
            MARKETPLACES_POST_TYPE,
            JOBS_POST_TYPE,
        ];
    }


    /**
     * Return a complete list of user editable post types for this application
     *
     * @return array
     */
    function userEditablePostTypes()
    {
        return [
            MARKETPLACES_POST_TYPE,
        ];
    }


    /**
     * Get the taxonomy of a matching post_type for this application
     *
     * @param string $postType
     *
     * @return string
     */
    function postTypeTaxonomy($postType = '')
    {

        $taxonomy = '';
        switch ($postType) {

            case BLOG_POST_TYPE:
                $taxonomy = BLOG_TAXONOMY;
                break;

            case NEWS_ARTICLES_POST_TYPE:
                $taxonomy = NEWS_ARTICLES_TAXONOMY;
                break;

            case RESOURCES_POST_TYPE:
                $taxonomy = RESOURCES_TAXONOMY;
                break;

            case EVENT_POST_TYPE:
                $taxonomy = EVENT_TAXONOMY;
                break;

            case MARKETPLACES_POST_TYPE:
                $taxonomy = MARKETPLACES_TAXONOMY;
                break;
        }

        return $taxonomy;
    }


    /**
     * Get the url of the create post_type page.
     *
     * @param string $postType
     *
     * @return string
     */
    function postTypeCreatePageUrl($postType = '')
    {

        $page = '';
        switch ($postType) {

            case BLOG_POST_TYPE:
            case NEWS_ARTICLES_POST_TYPE:
            case EVENT_POST_TYPE:
            case JOBS_POST_TYPE:
            case MARKETPLACES_POST_TYPE:
                $page = get_field('create_' . $postType . '_page', 'options');
                break;
        }

        return $page;
    }


    /**
     * Get the url of the create post_type page.
     *
     * @param string $postType
     * @param int    $postID
     *
     * @return string
     */
    function postTypeEditPageUrl($postType = '', $postID = null)
    {
        $postID = (int)$postID;


        // Can this post type be editable?
        if (!$postID || !$postType || !in_array($postType, userEditablePostTypes())) {
            return '';
        }


        // Is there a create link we can use?
        $url = postTypeCreatePageUrl($postType);
        if (!$url) {
            return '';
        }


        // Is the author of this page the current user?
        $post = get_post($postID);
        if (!$post || is_wp_error($post) || $post->post_type != $postType || (int)$post->post_author != (int)wp_get_current_user()->ID) {
            return '';
        }


        return $url . '?item=' . $postID;
    }


    /**
     * Register all post types and taxonomies
     */
    function registerPostTypesAndTaxonomies()
    {

        // News Articles
        register_post_type(NEWS_ARTICLES_POST_TYPE, [
            'labels'             => [
                'name'               => __('Updates'),
                'singular_name'      => __('Update'),
                'add_new'            => __('Add Update'),
                'add_new_item'       => __('Add Update'),
                'edit_item'          => __('Edit Update'),
                'new_item'           => __('New Update'),
                'all_items'          => __('All Updates'),
                'view_item'          => __('View Update'),
                'search_items'       => __('Search Updates'),
                'not_found'          => __('No Updates found'),
                'not_found_in_trash' => __('No Updates found in Trash'),
                'parent_item_colon'  => '',
                'menu_name'          => 'Updates'
            ],
            'publicly_queryable' => true,
            'public'             => true,
            'show_ui'            => true,
            'hierarchical'       => false,
            'menu_position'      => null,
            'query_var'          => true,
            'rewrite'            => ['slug' => 'updates', 'with_front' => false],
            'supports'           => ['title', 'thumbnail', 'editor', 'author', 'comments'],
            'taxonomies'         => [],
            'has_archive'        => true
        ]);

        register_taxonomy(NEWS_ARTICLES_TAXONOMY, ['news_articles'], [
            'labels'            => [
                'name'              => __('Categories'),
                'singular_name'     => __('Category'),
                'search_items'      => __('Search Categories'),
                'all_items'         => __('All Categories'),
                'parent_item'       => __('Parent Category'),
                'parent_item_colon' => __('Parent Category:'),
                'edit_item'         => __('Edit Category'),
                'update_item'       => __('Update Category'),
                'add_new_item'      => __('Add New Category'),
                'new_item_name'     => __('New Category Name'),
                'menu_name'         => __('Categories'),
            ],
            'hierarchical'      => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => ['slug' => 'articles-categories', 'with_front' => false],
        ]);


        // Resources
        register_post_type(RESOURCES_POST_TYPE, [
            'labels'             => [
                'name'               => __('Resources'),
                'singular_name'      => __('Resource'),
                'add_new'            => __('Add New'),
                'add_new_item'       => __('Add New Resource'),
                'edit_item'          => __('Edit Resource'),
                'new_item'           => __('New Resource'),
                'all_items'          => __('All Resources'),
                'view_item'          => __('View Resource'),
                'search_items'       => __('Search Resources'),
                'not_found'          => __('No Resources found'),
                'not_found_in_trash' => __('No Resources found in Trash'),
                'parent_item_colon'  => '',
                'menu_name'          => 'Resources'
            ],
            'publicly_queryable' => false,
            'public'             => false,
            'show_ui'            => true,
            'hierarchical'       => true,
            'menu_position'      => null,
            'query_var'          => true,
            'rewrite'            => [
                'slug'       => 'resources/%taxonomy_term%',
                'with_front' => false
            ],
            'supports'           => ['title', 'author'],
            'taxonomies'         => [RESOURCES_TAXONOMY],
            'has_archive'        => false
        ]);

        register_taxonomy(RESOURCES_TAXONOMY, ['resources'], [
            'labels'            => [
                'name'              => __('Categories'),
                'singular_name'     => __('Category'),
                'search_items'      => __('Search Categories'),
                'all_items'         => __('All Categories'),
                'parent_item'       => __('Parent Category'),
                'parent_item_colon' => __('Parent Category:'),
                'edit_item'         => __('Edit Category'),
                'update_item'       => __('Update Category'),
                'add_new_item'      => __('Add New Category'),
                'new_item_name'     => __('New Category Name'),
                'menu_name'         => __('Categories'),
            ],
            'publicly_queryable' => true,
            'hierarchical'      => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => [
                'slug'         => 'resources',
                'with_front'   => false,
                'hierarchical' => false
            ],
        ]);


        // Departments
        register_post_type(DEPARTMENTS_POST_TYPE, [
            'labels'             => [
                'name'               => __('Departments'),
                'singular_name'      => __('Department'),
                'add_new'            => __('Add New'),
                'add_new_item'       => __('Add New Department'),
                'edit_item'          => __('Edit Department'),
                'new_item'           => __('New Department'),
                'all_items'          => __('All Departments'),
                'view_item'          => __('My Department'),
                'search_items'       => __('Search Departments'),
                'not_found'          => __('No Departments found'),
                'not_found_in_trash' => __('No Departments found in Trash'),
                'parent_item_colon'  => '',
                'menu_name'          => 'Departments'
            ],
            'publicly_queryable' => true,
            'public'             => true,
            'show_ui'            => true,
            'hierarchical'       => false,
            'menu_position'      => null,
            'query_var'          => true,
            'rewrite'            => ['slug' => 'department', 'with_front' => false],
            'supports'           => ['title', 'thumbnail', 'editor', 'author'],
            'taxonomies'         => [],
            'has_archive'        => true
        ]);


        // Marketplaces
        register_post_type(MARKETPLACES_POST_TYPE, [
            'labels'             => [
                'name'               => __('Marketplace'),
                'singular_name'      => __('Marketplace'),
                'add_new'            => __('Add New'),
                'add_new_item'       => __('Add New Marketplace Item'),
                'edit_item'          => __('Edit Marketplace Item'),
                'new_item'           => __('New Marketplace Item'),
                'all_items'          => __('All Marketplace Items'),
                'view_item'          => __('View Marketplace'),
                'search_items'       => __('Search Marketplace Items'),
                'not_found'          => __('No Marketplace Items found'),
                'not_found_in_trash' => __('No Marketplace Items found in Trash'),
                'parent_item_colon'  => '',
                'menu_name'          => 'Marketplaces'
            ],
            'publicly_queryable' => true,
            'public'             => true,
            'show_ui'            => true,
            'hierarchical'       => false,
            'menu_position'      => null,
            'query_var'          => true,
            'rewrite'            => ['slug' => 'marketplace', 'with_front' => false],
            'supports'           => ['title', 'thumbnail', 'editor', 'author', 'comments'],
            'taxonomies'         => [],
            'has_archive'        => true
        ]);

        register_taxonomy(MARKETPLACES_TAXONOMY, ['marketplaces'], [
            'labels'            => [
                'name'              => __('Categories'),
                'singular_name'     => __('Category'),
                'search_items'      => __('Search Categories'),
                'all_items'         => __('All Categories'),
                'parent_item'       => __('Parent Category'),
                'parent_item_colon' => __('Parent Category:'),
                'edit_item'         => __('Edit Category'),
                'update_item'       => __('Update Category'),
                'add_new_item'      => __('Add New Category'),
                'new_item_name'     => __('New Category Name'),
                'menu_name'         => __('Categories'),
            ],
            'hierarchical'      => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => ['slug' => 'marketplace-categories', 'with_front' => false],
        ]);


        // Corporate Contacts
        register_post_type(CORPORATE_CONTACTS_POST_TYPE, [
            'labels'             => [
                'name'               => __('Corporate Contacts'),
                'singular_name'      => __('Corporate Contact'),
                'add_new'            => __('Add New'),
                'add_new_item'       => __('Add New Corporate Contact'),
                'edit_item'          => __('Edit Corporate Contact'),
                'new_item'           => __('New Corporate Contact'),
                'all_items'          => __('All Corporate Contacts'),
                'view_item'          => __('View Corporate Contact'),
                'search_items'       => __('Search Corporate Contacts'),
                'not_found'          => __('No Corporate Contacts found'),
                'not_found_in_trash' => __('No Corporate Contacts found in Trash'),
                'parent_item_colon'  => '',
                'menu_name'          => 'Corporate Contacts'
            ],
            'publicly_queryable' => false,
            'public'             => true,
            'show_ui'            => true,
            'hierarchical'       => false,
            'menu_position'      => null,
            'query_var'          => true,
            'rewrite'            => ['slug' => 'corporate-contacts', 'with_front' => false],
            'supports'           => ['title', 'thumbnail', 'editor', 'author'],
            'taxonomies'         => [],
            'has_archive'        => false
        ]);


        // Jobs
        register_post_type(JOBS_POST_TYPE, [
            'labels'             => [
                'name'               => __('Job'),
                'singular_name'      => __('Job'),
                'add_new'            => __('Add New'),
                'add_new_item'       => __('Add New Job'),
                'edit_item'          => __('Edit Job'),
                'new_item'           => __('New Job'),
                'all_items'          => __('All Jobs'),
                'view_item'          => __('My Job'),
                'search_items'       => __('Search Jobs'),
                'not_found'          => __('No Jobs found'),
                'not_found_in_trash' => __('No Jobs found in Trash'),
                'parent_item_colon'  => '',
                'menu_name'          => 'Jobs'
            ],
            'publicly_queryable' => false,
            'public'             => false,
            'show_ui'            => true,
            'hierarchical'       => false,
            'menu_position'      => null,
            'query_var'          => true,
            'rewrite'            => ['slug' => 'jobs', 'with_front' => false],
            'supports'           => ['title', 'editor', 'author'],
            'taxonomies'         => [],
            'has_archive'        => true
        ]);


        // Galleries
        register_post_type(GALLERIES_POST_TYPE, [
            'labels'             => [
                'name'               => __('Gallery'),
                'singular_name'      => __('Gallery'),
                'add_new'            => __('Add New'),
                'add_new_item'       => __('Add New Gallery'),
                'edit_item'          => __('Edit Gallery'),
                'new_item'           => __('New Gallery'),
                'all_items'          => __('All Galleries'),
                'view_item'          => __('My Gallery'),
                'search_items'       => __('Search Galleries'),
                'not_found'          => __('No Galleries found'),
                'not_found_in_trash' => __('No Galleries found in Trash'),
                'parent_item_colon'  => '',
                'menu_name'          => 'Galleries'
            ],
            'publicly_queryable' => true,
            'public'             => true,
            'show_ui'            => true,
            'hierarchical'       => false,
            'menu_position'      => null,
            'query_var'          => true,
            'rewrite'            => ['slug' => 'galleries', 'with_front' => false],
            'supports'           => ['title', 'editor', 'author'],
            'taxonomies'         => [],
            'has_archive'        => true
        ]);
    }

    add_action('init', __NAMESPACE__ . '\registerPostTypesAndTaxonomies');
}