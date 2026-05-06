<?php
$module = new LambAgency\Module\Module();
$fields = $module->getFields();

$nonce  = array_key_exists('_wpnonce', $_GET) ? $_GET['_wpnonce'] : false;
$attID  = array_key_exists('attID', $_GET) ? $_GET['attID'] : 0;


// validate nonce and orderID
if ($nonce && wp_verify_nonce($nonce, 'gatedContent') && $attID) {

    $fields['buttons']['button'] = [
        'button-type'   => 'download',
        'text'          => 'Download File',
        'download'      => $attID,
        'new_tab'       => true
    ];
}
else {
    $fields['title_block'] = [
        'subtitle'  => $fields['title_block']['subtitle'],
        'title'     => $fields['title_block']['title'],
        'intro'     => $fields['expired']
    ];
}
?>

<div data-module="gated-content" class="module mod-gated-content <?php echo $module->getModuleClasses(); ?>">

    <?php $module->getBackgroundImage(); ?>

    <div class="layoutwidth">

        <?php $module->getTitleBlock($fields['title_block']); ?>

        <?php $module->getContent(); ?>

        <?php \LambAgency\Util\getButton($fields); ?>

    </div>

</div>