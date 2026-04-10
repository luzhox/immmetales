<div class="metrics" data-aos="fade-up">
  <div class="container">
    <div class="metrics__content">
      <div class="metrics__content__title">
        <?php the_sub_field('title'); ?>
      </div>
      <div class="metrics__content__items">
        <?php if (have_rows('metrics')): ?>
          <?php while (have_rows('metrics')):
            the_row(); ?>
            <div class="metrics__content__item">
              <?php $type = get_sub_field('type');
              if ($type == 'image-up'): ?>
                <div class="metrics__content__item__img">
                  <?php $imageOne = get_sub_field('image');
                  if ($imageOne):
                    // Soporta imagen como array (ACF - Image Array) o como ID (ACF - Image ID).
                    if (is_array($imageOne)) {
                      $image_one_url = isset($imageOne['url']) ? $imageOne['url'] : '';
                      $image_one_alt = isset($imageOne['alt']) ? $imageOne['alt'] : '';
                    } else {
                      $image_one_url = wp_get_attachment_image_url($imageOne, 'full');
                      $image_one_alt = get_post_meta($imageOne, '_wp_attachment_image_alt', true);
                    }
                    if ($image_one_url): ?>
                      <img src="<?php echo esc_url($image_one_url); ?>" alt="<?php echo esc_attr($image_one_alt); ?>">
                    <?php endif;
                  endif;
                  ?>
                </div>
              <?php endif; ?>
              <div class="text">
                <div class="metrics__content__item__number">
                  <?php the_sub_field('prefix'); ?>
                  <div class="metrics__content__item__number__animation">
                    <?php the_sub_field('number'); ?>
                  </div>
                  <span>
                    <?php the_sub_field('sufix'); ?></span>
                </div>
                <p>
                  <?php the_sub_field('text'); ?>
                </p>
              </div>
              <?php $type = get_sub_field('type');
              if ($type == 'image-down'): ?>
                <div class="metrics__content__item__img">
                  <?php
                  $image = get_sub_field('image');
                  if ($image):
                    // Soporta imagen como array (ACF - Image Array) o como ID (ACF - Image ID).
                    if (is_array($image)) {
                      $image_url = isset($image['url']) ? $image['url'] : '';
                      $image_alt = isset($image['alt']) ? $image['alt'] : '';
                    } else {
                      $image_url = wp_get_attachment_image_url($image, 'full');
                      $image_alt = get_post_meta($image, '_wp_attachment_image_alt', true);
                    }

                    if ($image_url): ?>
                      <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_alt); ?>">
                    <?php endif;
                  endif;
                  ?>

                </div>
              <?php endif; ?>
            </div>
          <?php endwhile; ?>
        </div>

      <?php endif; ?>
    </div>
  </div>
</div>
</div>