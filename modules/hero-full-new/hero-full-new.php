<section class="hero-full-new">

  <div class="hero-full-new__slider">
    <?php if (have_rows('slider')) {
      while (have_rows('slider')) {
        the_row(); ?>
        <div class="hero-full-new__slider__item">
          <?php $isVideo = get_sub_field('video'); ?>
          <?php if ($isVideo) { ?>
            <div class="hero-full-new__slider__item__video">
              <video cover="<?php the_sub_field('preview-video'); ?>" src="<?php the_sub_field('video'); ?>" autoplay muted
                loop>
                <source src="<?php the_sub_field('video'); ?>" type="video/mp4">
              </video>
            </div>
          <?php } else { ?>
            <div class="hero-full-new__image">
              <img src="<?php the_sub_field('imgdesktop'); ?>" alt="<?php the_sub_field('title'); ?>">
            </div>
          <?php } ?>
          <div class="container">
            <div class="hero-full-new__content">
              <?php the_sub_field('text'); ?>
              <div class="buttons">
                <?php $link = get_sub_field('first-link');
                if ($link):
                  $link_url = $link['url'];
                  $link_title = $link['title'];
                  $link_target = $link['target'] ? $link['target'] : '_self';
                  ?>
                  <a class="btn__primary" href="<?php echo esc_url($link_url); ?>"
                    target="<?php echo esc_attr($link_target); ?>"><?php echo esc_html($link_title); ?>
                    <?php include(get_template_directory() . '/inc/iconArrow.php'); ?>
                  </a>
                <?php endif; ?>
                <?php $link = get_sub_field('second-link');
                if ($link):
                  $link_url = $link['url'];
                  $link_title = $link['title'];
                  $link_target = $link['target'] ? $link['target'] : '_self';
                  ?>
                  <a class="btn__primary" href="<?php echo esc_url($link_url); ?>"
                    target="<?php echo esc_attr($link_target); ?>"><?php echo esc_html($link_title); ?><?php include(get_template_directory() . '/inc/iconArrow.php'); ?></a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      <?php } ?>
    <?php } ?>
  </div>
</section>