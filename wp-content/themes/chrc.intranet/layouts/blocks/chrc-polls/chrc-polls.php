<?php if ( is_admin() ): ?>
  <?php
    global $wpdb;
    $poll_id = get_field('poll_question');
    if ( $poll_id ) {
      $poll = $wpdb->get_row('select * from lamb_wp_pollsq where pollq_id = ' . ( (int) $poll_id ) );
      if ( $poll ) {
        echo $poll->pollq_question;
      } else {
        echo 'Poll doesn\'t exist.';  
      }
    } else {
      echo 'Please select a poll.';
    }
  ?>
<?php else: ?>
  <div class="chrc-polls">
    <div class="widget widget_polls-widget">
      <h2 class="widget-title"><?= get_field('poll_title') ?></h2>
      <?= do_shortcode('[poll id="' . get_field('poll_question') . '"]') ?>
    </div>
  </div>
<?php endif; ?>