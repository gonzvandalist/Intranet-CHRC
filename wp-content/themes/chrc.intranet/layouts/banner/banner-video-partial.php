<?php if (isset($fields['banner_type']) && $fields['banner_type'] == 'video') : ?>
    <div class="video-bg animated" <?php echo \LambAgency\Module\Module::addAnimation('fadeIn'); ?>>
        <video autoplay loop muted>
            <?php if ($slide['bannerMP4URL']) : ?><source src="<?php echo $slide['bannerMP4URL']; ?>" type="video/mp4"><?php endif; ?>
            <?php if ($slide['bannerWEBMURL']) : ?><source src="<?php echo $slide['bannerWEBMURL']; ?>" type="video/webm"><?php endif; ?>
            <?php if ($slide['bannerOGGURL']) : ?><source src="<?php echo $slide['bannerOGGURL']; ?>" type="video/ogg"><?php endif; ?>
        </video>
    </div>
<?php endif; ?>