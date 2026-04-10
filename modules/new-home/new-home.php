<div class="new-home" data-aos="fade-up">
  <div class="container">
    <div class="new-home__title">
      <h2>
        <?php the_sub_field('title'); ?>
      </h2>
    </div>
    <div class="new-home__content">
      <?php
      $uncategorized_id = get_cat_ID('Uncategorized') ?: get_cat_ID('Sin categoría');
      $args = array(
        'posts_per_page' => 3,
        'orderby' => 'date',
        'order' => 'DESC'
      );
      if ($uncategorized_id) {
        $args['category__not_in'] = array($uncategorized_id);
      }
      ?>
      <?php $family = new WP_Query($args); ?>
      <?php while ($family->have_posts()):
        $family->the_post(); ?>
        <?php $url = wp_get_attachment_url(get_post_thumbnail_id($post->ID)); ?>
        <a href="<?php the_permalink(); ?>">
          <div class="new-home__item">
            <div class="new-home__item__image">
              <img src="<?php echo $url; ?>" alt="<?php the_title(); ?>">
            </div>


            <div class="new-home__item__title">
              <div class="new-home__item__category">
                <?php
                $cats = array_filter(get_the_category(), function ($cat) {
                  $slug = strtolower($cat->slug);
                  return $slug !== 'uncategorized' && $slug !== 'sin-categoria';
                });
                if (!empty($cats)) {
                  echo esc_html(implode(', ', wp_list_pluck($cats, 'name')));
                }
                ?>
              </div>
              <h3>
                <?php the_title(); ?>
              </h3>
            </div>

          </div>
        </a>
      <?php endwhile;
      wp_reset_postdata(); ?>
    </div>
  </div>
</div>
</div>