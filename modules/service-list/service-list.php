<div class="service-list">
  <div class="container">
    <div class="service-list__title">
      <h3>
        <?php the_sub_field('title'); ?>
      </h3>
    </div>
    <div class="service-list__content owl-carousel owl-theme">
      <?php $args = array(
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'DESC',
        'post_type' => 'servicios-immetales',
      ); ?>
      <?php $family = new WP_Query($args); ?>
      <?php while ($family->have_posts()):
        $family->the_post(); ?>
        <?php $url = wp_get_attachment_url(get_post_thumbnail_id($post->ID)); ?>
        <div class="service-list__content__item">
          <a href="<?php the_permalink(); ?>">
            <div class="service-list__content__item__image">
              <img src="<?php echo $url; ?>" alt="<?php the_title(); ?>">
            </div>
            <div class="service-list__content__item__title">
              <h4>
                <?php the_title(); ?>
              </h4>
              <a href="<?php the_permalink(); ?>" class="btn__primary">
                Ver más
                <?php include(get_template_directory() . '/inc/iconArrow.php'); ?>
              </a>
            </div>
          </a>
        </div>
      <?php endwhile;
      wp_reset_postdata(); ?>
    </div>
  </div>
</div>