<?php if ($pagination) : ?>
    <div class="pagination">
        <div class="inside shadow">
            <?php echo $pagination; ?>
        </div>
    </div>
<?php
unset($pagination);
endif;
?>