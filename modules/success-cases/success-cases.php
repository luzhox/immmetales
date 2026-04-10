<div
  class="success-cases <?php $version = get_sub_field('version'); ?> <?php if ($version == 'dark'): ?>dark<?php endif; ?>">
  <?php $version = get_sub_field('version'); ?>
  <?php if ($version == 'dark'): ?>
    <div class="success-cases__img">
      <?php $image = get_sub_field('bg');
      if ($image): ?>
        <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
      <?php endif; ?>
    </div>
  <?php endif; ?>
  <div class="container">
    <div class="success-cases__title">
      <h3><?php the_sub_field('title'); ?></h3>
    </div>
    <div class="success-cases__content">
      <?php $args = array(
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'DESC',
        'post_type' => 'proyectos-immetales',
      ); ?>
      <?php $family = new WP_Query($args); ?>
      <?php while ($family->have_posts()):
        $family->the_post(); ?>
        <?php $url = wp_get_attachment_url(get_post_thumbnail_id($post->ID)); ?>
        <div class="success-cases__content__item">
          <a href="<?php the_permalink(); ?>">
            <div class="success-cases__content__item__image">
              <img src="<?php echo $url; ?>" alt="<?php the_title(); ?>">
            </div>
            <div class="success-cases__content__item__title">
              <h4><?php the_title(); ?></h4>
              <div class="item">
                <h5>Cliente:</h5>
                <p> <?php the_field('client'); ?></p>
              </div>
            </div>
          </a>
        </div>
      <?php endwhile;
      wp_reset_postdata(); ?>
    </div>
  </div>
</div>


</div>