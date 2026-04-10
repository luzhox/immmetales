<div class="text-withImg">

  <div class="text-withImg__text" data-aos="fade-up" data-aos-offset="100" as>
    <div class="container">
      <?php the_sub_field('title'); ?>
      <?php the_sub_field('text'); ?>
      <?php $link = get_sub_field('button');
      if ($link):
        $link_url = $link['url'];
        $link_title = $link['title'];
        $link_target = $link['target'] ? $link['target'] : '_self';
        ?>
        <a class="btn__primary" href="<?php echo esc_url($link_url); ?>"
          target="<?php echo esc_attr($link_target); ?>"><?php echo esc_html($link_title); ?>
          <?php include(get_template_directory() . '/inc/iconArrow.php'); ?></a>
      <?php endif; ?>
    </div>
  </div>
  <div class="text-withImg__image" data-aos="fade-up">
    <?php $image = get_sub_field('img');
    if ($image): ?>
      <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
    <?php endif; ?>
  </div>
</div>