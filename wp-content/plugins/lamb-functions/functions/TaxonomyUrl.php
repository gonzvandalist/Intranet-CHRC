<?php

/**
 * To use this file, all you need to do is assign the associative array for $mappedPostTypesToTaxonomies.
 *
 * @example:
 *
 *         protected $mappedPostTypesToTaxonomies = [
 *             'product' => 'product_category'
 *             'serviec' => 'service_category'
 *         ];
 */

namespace LambAgency\Taxonomy
{

    class TaxonomyUrl
    {
        /**
         * Singleton instance
         *
         * @var null
         */
        private static $instance = null;


        /**
         * @var array - Associative array defining mapping between custom post types and their taxonomy
         */
        protected $mappedPostTypesToTaxonomies = [
            \LambAgency\PostTypes\RESOURCES_POST_TYPE => \LambAgency\PostTypes\RESOURCES_TAXONOMY
        ];
        
        
        /**
         * This is map between resource-request and post-types
         * This is assigned within the constructor as long as $mappedPostTypesToTaxonomies is not empty
         *
         * @var array - Associative array [taxonomy slug] => [custom post type name]
         */
        protected $queriableCustomPostTypes;
        

        /**
         * This is a map between resource-request and taxonomy-types
         * This is assigned within the constructor as long as $mappedPostTypesToTaxonomies is not empty
         *
         * @var array - Associative array [taxonomy slug] => [taxonomy name]
         */
        protected $queriableTaxonomies;
        

        /**
         * This configures whether to make the URL hierarchical
         *
         * @example if set to true: /shop/category/sub-category/product
         * @example if set to false: /shop/sub-category/product
         *
         * @var bool
         */
        protected $taxonomyURLHierarchical;


        /**
         * TaxonomyUrl constructor.
         */
        public function __construct()
        {
            if (is_array($this->mappedPostTypesToTaxonomies) && !empty($this->mappedPostTypesToTaxonomies)) {
                
                /**
                 * Assigns the custom post types and taxonomies which we want to query
                 * 
                 * @var string $postType
                 * @var string $taxonomy
                 */
                foreach ($this->mappedPostTypesToTaxonomies as $postType => $taxonomy) {
                    $this->queriableCustomPostTypes[] = $postType;
                    $this->queriableTaxonomies[] = $taxonomy;
                }


                add_filter('post_type_link', [$this, 'filterPostTypeLink'], 10, 2);
                add_action('parse_request', [$this, 'changePostPerPage']);
            }
        }


        /**
         * Creates or returns an Singleton instance of this class.
         *
         * @return TaxonomyUrl single instance of this class.
         */
        public static function getInstance()
        {

            if (null == self::$instance) {
                self::$instance = new self;
            }

            return self::$instance;
        }


        /**
         * Specifies the taxonomy for the post type
         *
         * @param string   $link
         * @param \WP_Post $post
         *
         * @return mixed
         */
        public function filterPostTypeLink($link, \WP_Post $post)
        {
            foreach ($this->mappedPostTypesToTaxonomies as $postType => $taxonomy) {

                if ($post->post_type === $postType) {

                    if ($terms = get_the_terms($post->ID, $taxonomy)) {
                        return str_replace('%taxonomy_term%', $this->assemblePathFromTaxonomy($terms, $taxonomy), $link);
                    }
                }
            }

            return $link;
        }


        /**
         * This function will assemble a url representing the path to the content.
         *
         * @param array  $taxonomies   - an array holding stdClass objects which represent taxonomy terms assigned to the current post
         * @param string $taxonomyType - the type of taxonomy-post we are currently handling
         *
         * @return string
         */
        private function assemblePathFromTaxonomy(array $taxonomies, $taxonomyType)
        {
            $chain = [];

            // we only honor the first taxonomy we find
            $firstTaxonomy = array_pop($taxonomies);

            // if hierarchical taxonomy URLs are to be used
            if ($this->taxonomyURLHierarchical) {

                $parentID = $firstTaxonomy->parent;
                array_unshift($chain, $firstTaxonomy->slug);

                $parent = get_term($parentID, $taxonomyType);

                // while the id of the parent is > 0 we still have s.th. above us in our hierarchy
                while (($parent instanceof \WP_Error) == false) {

                    // only append taxonomy name when it is not empty
                    if (($parent->parent != $parent->term_id)) {
                        array_unshift($chain, $parent->slug);
                    }

                    $parent = get_term($parent->parent, $taxonomyType);
                }

                return implode('/', $chain);
            }
            else {

                // we may sometimes want this instead of hierarchical URLs due to term conflicts
                return $firstTaxonomy->slug;
            }
        }


        /**
         * This function reevaluates routing, and only allows access to the resources when certain urls are entered.
         *
         * @param \WP_Query $query
         *
         * @return \WP_Query
         */
        public function changePostPerPage($query)
        {
            // only spring into action if we have an actual request to work on
            if (property_exists($query, 'request')) {
                $url = explode('/', $query->request);

                // smaller urls will have to be handled by WP itself
                if (count($url) >= 2) {
                    $backupUrl = $url;
                    $postBase = array_shift($url);
                    $postSlug = array_pop($url);

                    // The resource type needs to be in the array of allowed categories otherwise we do work on the url
                    if (array_key_exists($postBase, $this->queriableTaxonomies) && array_key_exists($postBase, $this->queriableCustomPostTypes)) {

                        $taxonomySyntaxIsCorrect = $this->isValidUrl($backupUrl);

                        // we only need to handle the path if everything is correct and declare a 404 otherwise
                        if ($taxonomySyntaxIsCorrect) {
                            $query = $this->handlePath($query, $postSlug, $this->queriableTaxonomies[$postBase], $this->queriableCustomPostTypes[$postBase]);
                        } else {
                            $query->query_vars = ['error' => 404];
                        }
                    }
                }
            }

            return $query;
        }


        /**
         * This method makes sure that the url entered, is made up of an appropriate hierarchy,
         * because WP only concerns itself with the last url pattern to look after.
         * This method distinguishes between the requested resource being a taxonomy or a post
         * and takes that into account as well.
         *
         * For posts, all assigned taxonomies are considered in regards to the validation.
         *
         * Known issue: If a taxonomy term from e.g. level 3 in the hierarchy is requested / level 3
         *              it is currently not checked if this resource is allowed to be root, this will be fixed
         *              once this functionality is moved into a separate plugin.
         *
         *
         * @param array $url - the url we need to validate
         *
         * @return bool
         */
        private function isValidUrl(array $url)
        {
            /** \wpdb $wpdb */
            global $wpdb;

            $postBase = array_shift($url);
            $postSlug = array_pop($url);
            $pathIsValid = true;

            $postID = $wpdb->get_var(sprintf(
                'SELECT ID
                FROM %s
                WHERE LOWER(post_name) like "%s"',
                $wpdb->posts,
                esc_sql($postSlug)
            ));

            if (is_null($postID)) {
                // a taxonomy is requested
                $lowestTaxonomyTermId = $wpdb->get_var(sprintf(
                    'SELECT term_id
                    FROM %s
                    WHERE LOWER(slug) LIKE "%s"',
                    $wpdb->terms,
                    esc_sql($postSlug)
                ));

                $lowestTaxonomyTermObject = get_term($lowestTaxonomyTermId, $this->queriableTaxonomies[$postBase]);

                if (is_wp_error($lowestTaxonomyTermObject)) {
                    $taxonomyParent = new \WP_Error($lowestTaxonomyTermObject->get_error_code());

                } else {
                    // loading the parent for further validation
                    $taxonomyParent = get_term($lowestTaxonomyTermObject->parent, $this->queriableTaxonomies[$postBase]);
                }
            } else {

                // we are dealing with posts. we need to assess that the parent is in the assigned taxonomies as well
                // but we also need to work with it, so we need to keep it in the structure the query is getting the
                // assigned taxonomy-id from the post, this creates problems if there are more than one categories
                // assigned to a post
                $parentId = $wpdb->get_var(sprintf(
                    'SELECT term_id
                    FROM (
                    SELECT * FROM %s
                    JOIN %s ON object_id = ID
                    WHERE post_name = "%s"
                    ) AS t
                    JOIN %s ON t.term_taxonomy_id = %s.term_taxonomy_id',
                        $wpdb->posts,
                        $wpdb->term_relationships,
                        esc_sql($postSlug),
                        $wpdb->term_taxonomy,
                        $wpdb->term_taxonomy
                ));


                if (!is_null($parentId)) {
                    $postTaxonomyParent = get_term($parentId, $this->queriableTaxonomies[$postBase]);

                    // loading all terms assigned to this post
                    $terms = get_the_terms($postID, $this->queriableTaxonomies[$postBase]);
                    $contentInTaxonomyPath = false;

                    // checking if the term is assigned to the post
                    foreach ($terms as $term) {
                        if ($term->term_id == $postTaxonomyParent->term_id) {
                            $contentInTaxonomyPath = true;
                        }
                    }

                    // only invalidate the path if we actually got terms for this post, otherwise we have not terms and
                    // the url only consists of resource type and resource identifier
                    if ((empty($terms) == false) && ($contentInTaxonomyPath == false)) {
                        $pathIsValid = false;
                    }

                    // assigning parent to new variable so that the same logic can be used further down
                    $taxonomyParent = $postTaxonomyParent;
                }
            }


            if (!isset($taxonomyParent)) {
                $taxonomyParent = null;
            }

            // it is easier to validate parents of taxonomies than the children, so we walk backwards
            $reverseUrl = array_reverse($url);

            foreach ($reverseUrl as $taxonomyTermSlug) {

                // when we encounter a bogus term name or the names do not match, we know that the path is wrong
                if (is_wp_error($taxonomyParent) || ($taxonomyParent->slug != $taxonomyTermSlug)) {
                    $pathIsValid = false;
                }

                $taxonomyParent = get_term($taxonomyParent->parent, $this->queriableTaxonomies[$postBase]);
            }

            return $pathIsValid;
        }


        /**
         * This method updates the query according to it's findings and.
         * At this point we do not need to account for errors because we already know that
         * the url is valid.
         *
         * @param \WP_Query $query        - the query Wordpress is currently trying to evaluate
         * @param string    $resourceID   - the resource name as found in the url, identifying the requested resource
         * @param string    $taxonomyType - the taxonomy type associated with this resource
         * @param string    $postType     - the post type associated with this resource
         *
         * @return \WP_Query
         */
        private function handlePath($query, $resourceID, $taxonomyType, $postType)
        {
            /** \wpdb $wpdb */
            global $wpdb;

            // we need to find out if we are dealing with a taxonomy term or a post, as this information is not transmitted
            $postID = $wpdb->get_var(sprintf(
                'SELECT ID
                FROM %s
                WHERE LOWER(post_name) LIKE "%s"',
                $wpdb->posts,
                esc_sql($resourceID)
            ));

            // depending on if it is a post or a taxonomy we update the $query accordingly
            if (is_null($postID)) {
                $query->query_vars = [
                    $taxonomyType => $resourceID
                ];
                $query->matchedQuery = $taxonomyType . '=' . $resourceID;

            } else {
                $query->query_vars = [
                    'name'        => $resourceID,
                    'post_type'   => $postType,
                    $taxonomyType => $postType
                ];
                $query->matchedQuery = $postType . '=' . $resourceID;
            }

            return $query;
        }
    }

    TaxonomyUrl::getInstance();
}