<div class="gallery">
  <div class="gallery__content owl-carousel owl-theme">
    <?php if (have_rows('galeria')) {
      while (have_rows('galeria')) {
        the_row(); ?>
        <?php $image = get_sub_field('image'); ?>
        <?php if ($image): ?>
          <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
        <?php endif; ?>

      <?php }
    } ?>
  </div>
</div>
</div>
</div>