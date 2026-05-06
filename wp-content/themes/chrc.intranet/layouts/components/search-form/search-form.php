<div data-component="search-form" class="component component-search-form">
    <form role="search" method="get" id="searchForm" class="searchform" action="<?php echo BASE_URL; ?>">
        <div class="search-input">
            <input type="text" id="txtSearch" name="s" placeholder="Search" value="<?php echo get_search_query(); ?>"/>
            <button type="submit">
                <?php echo LambAgency\SVG\svgIcon('search'); ?>
            </button>
        </div>
    </form>
</div>