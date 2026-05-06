<?php
$module = new LambAgency\Module\Module();
$fields = $module->getFields();
?>

<div data-module="contact" class="module mod-contact <?php echo $module->getModuleClasses(); ?>">

    <div class="layoutwidth">

        <?php $module->getTitleBlock(); ?>

        <?php $module->getContent(); ?>

        <div class="contact-blocks">
            <?php foreach ($fields['contacts'] as $contact): ?>

                <?php
                $title = isset($contact['title']) ? $contact['title'] : false;

                $type = $contact['type'];
                $phone = isset($contact['phone']) ? $contact['phone'] : false;
                $email = isset($contact['email']) ? $contact['email'] : false;
                ?>


                <?php if ($phone || $email): ?>
                    <div class="contact">

                        <?php echo $contact['icon']['html']; ?>

                        <?php if ($title): ?>
                            <h4><?php echo $title; ?></h4>
                        <?php endif; ?>

                        <?php if ($type == 'phone' && $phone) : ?>
                            <?php echo \LambAgency\Util\phoneAnchor($phone); ?>
                        <?php elseif ($type == 'email' && $email) : ?>
                            <?php echo \LambAgency\Util\emailAnchor($email); ?>
                        <?php endif; ?>

                    </div>
                <?php endif; ?>


            <?php endforeach; ?>
        </div>

    </div>

</div>