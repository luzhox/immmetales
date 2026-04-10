<div class="projects-home">
  <div class="projects-home__title" data-aos="fade-up" data-aos-offset="100">
    <div class="container">
      <h2><?php the_sub_field('title'); ?></h2>
    </div>
  </div>


  <div class="projects-home__content owl-carousel owl-theme" data-aos="fade-in">
    <?php
    $args = array(
      'posts_per_page' => 6,
      'orderby' => 'date',
      'order' => 'DESC',
      'post_type' => 'proyectos-immetales',
      'category_name' => 'Destacados',
    );
    ?>
    <?php $family = new WP_Query($args); ?>
    <?php while ($family->have_posts()):
      $family->the_post(); ?>
      <?php $url = wp_get_attachment_url(get_post_thumbnail_id($post->ID)); ?>
      <div class="projects-home__item">
        <a href="<?php the_permalink(); ?>"> </a>
        <div class="projects-home__item__image">
          <img src="<?php echo $url; ?>" alt="<?php the_title(); ?>">
        </div>
        <div class="projects-home__item__title">
          <h4><?php the_field('client'); ?></h4>
          <h3><?php the_title(); ?></h3>
        </div>

      </div>
    <?php endwhile;
    wp_reset_postdata(); ?>
  </div>

</div>
</div>