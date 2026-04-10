<div class="process">
  <div class="process__title" data-aos="fade-up">
    <h2>
      <?php the_sub_field('title'); ?>
    </h2>
  </div>
  <div class="process__steppers" data-aos="fade-in">
    <?php if (have_rows('stepper')): ?>
      <?php while (have_rows('stepper')):
        the_row(); ?>
        <div class="process__stepper">

          <div class="process__stepper__content">
            <?php $image = get_sub_field('img'); ?>
            <?php if ($image): ?>
              <div class="process__stepper__image">
                <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
              </div>
            <?php endif; ?>

            <div class="process__stepper__number">
              <?php the_sub_field('number'); ?>
            </div>
            <div class="process__stepper__title">
              <h3>
                <?php the_sub_field('title'); ?>
              </h3>
              <p>
                <?php the_sub_field('text'); ?>
              </p>
              <?php $link = get_sub_field('link'); ?>
              <?php if ($link):
                $link_url = $link['url'];
                $link_title = $link['title'];
                $link_target = $link['target'] ? $link['target'] : '_self';
                ?>

                <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">

                </a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php endif; ?>
  </div>

</div>