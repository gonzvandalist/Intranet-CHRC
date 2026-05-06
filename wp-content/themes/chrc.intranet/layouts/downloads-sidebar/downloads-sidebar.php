<?php
$module = new \LambAgency\Module\Module();
$fields = $module->getFields();
$title = !empty($fields['title']) ? $fields['title'] : 'Resources';
?>

<aside id="sidebar" class="module mod-sidebar mod-downloads-sidebar" data-module="sidebar" role="complementary">
    <div id="primary" class="widget-area">
        <ul>
            <section class="widget widget_nav_menu">
                <h2 class="widget-title"><?php echo  $title; ?></h2>
                <?php if ($fields['downloads']) : ?>
                    <div class="menu-quicklinks-container">
                        <ul class="menu">
                            <?php foreach ($fields['downloads'] as $key => $download) : ?>
                                <?php
                                $fileTitle = '';

                                if (!empty($download['type']) && $download['type'] == 'url') {
                                    $fileUrl = $download['url'];
                                }
                                else {
                                    $file       = $download['file'];
                                    $fileTitle  = $file['title'];
                                    $fileUrl    = $file['url'];
                                    $fileType   = $file['mime_type'];
                                }

                                $fileTitle  = $download['title'] ? $download['title'] : $fileTitle;

                                // Classes
                                $downloadItemClass = $key == 0 ? ' first' : '';
                                ?>
                                <li class="menu-item menu-item-type-custom menu-item-object-custom">
                                    <a href="<?php echo $fileUrl; ?>" target="_blank" rel="noopener noreferrer" download="<?php echo $fileTitle; ?>" class="download<?php echo $downloadItemClass; ?>">
                                        <?php echo $fileTitle; ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </section>
        </ul>
    </div>
</aside>
