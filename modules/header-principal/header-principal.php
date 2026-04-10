<div class="header-principal">
  <div class="header-principal__image">
    <?php $image = get_sub_field('img');
    if ($image):
      echo wp_get_attachment_image($image['ID'], 'full');
    endif; ?>
  </div>
  <div class="container">
    <div class="header-principal__content">
      <h1><?php the_sub_field('title'); ?></h1>
      <?php the_sub_field('text'); ?>
      <?php $button = get_sub_field('link');
      if ($button):
        $button_url = $button['url'];
        $button_title = $button['title'];
        $button_target = $button['target'] ? $button['target'] : '_self';
        ?>
        <a class="btn__primary" href="<?php echo esc_url($button_url); ?>"
          target="<?php echo esc_attr($button_target); ?>"><?php echo esc_html($button_title); ?>
          <?php include(get_template_directory() . '/inc/iconArrow.php'); ?></a>
      <?php endif; ?>

    </div>
  </div>
</div>