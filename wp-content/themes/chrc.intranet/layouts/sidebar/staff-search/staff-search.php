<?php
$keyword = '';

if (is_page_template('page-templates/profile-listing.php')) {
    $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
}
?>

<section class="widget staff-search">

    <form role="search" method="get" class="profile-searchform" action="<?php echo \LambAgency\Util\getLink('staff-directory'); ?>">
        <div class="search-input light">
            <input type="text" id="txtSearch" name="keyword" value="<?php echo $keyword; ?>" placeholder="Search Staff" />
            <button type="submit">
                <?php echo LambAgency\SVG\svgIcon('person'); ?>
            </button>
        </div>
    </form>

</section>