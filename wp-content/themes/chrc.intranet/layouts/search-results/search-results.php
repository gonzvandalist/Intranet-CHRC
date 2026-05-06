<?php

$query = !empty($_GET['s']) ? $_GET['s'] : '';

$results = \LambAgency\Search\search(['s' => $query, 'posts_per_page' => 20], true);

?>
<div data-module="search-results" class="module mod-search-results">

    <?php include(locate_template('layouts/components/search-form/search-form.php')); ?>

    <?php if ($results) : ?>
        <div class="search-message">
            <?php printf(__('Showing search results for: <strong>\'%s\'</strong>'), get_search_query()); ?>
        </div>

        <div data-component="accordion" class="component comp-accordion">

            <?php foreach ($results as $result) :

                $resultCount = count($result['results']);
                $resultCountString = $resultCount . ' result';
                $resultCountString .= $resultCount != 1 ? 's' : '';
                ?>

                <div class="accordion-item margined">
                    <h3 class="accordion-title">
                        <?php echo $result['title']; ?>
                        <span class="result-count"><?php echo $resultCountString; ?></span>
                    </h3>
                    <div class="accordion-detail">
                        <ul class="link-list">
                            <?php foreach ($result['results'] as $subResult) : ?>
                                <li>
                                    <a href="<?php echo $subResult['url']; ?>"><?php echo $subResult['title']; ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

            <?php endforeach; ?>

        </div>

    <?php else : ?>
        <div class="search-message">
            <?php printf(__('No results were found for: <strong>\'%s\'</strong>'), get_search_query()); ?>
        </div>
    <?php endif; ?>

</div>