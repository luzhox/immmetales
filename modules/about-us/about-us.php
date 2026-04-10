<?php
$image = get_sub_field('image');
$subtitle = get_sub_field('subtitle');
$year_badge = get_sub_field('year_badge');
$year_label = get_sub_field('year_label');
$button = get_sub_field('button');
?>
<div class="about-us" data-aos="fade-up">
  <div class="about-us__inner">
    <div class="about-us__img-wrap">
      <?php if ($image): ?>
        <div class="about-us__img">
          <?php echo wp_get_attachment_image($image['ID'], 'full'); ?>
        </div>
        <?php if ($year_badge || $year_label): ?>
          <div class="about-us__badge">
            <?php if ($year_badge): ?>
              <span class="about-us__badge-year"><?php echo esc_html($year_badge); ?></span>
            <?php endif; ?>
            <?php if ($year_label): ?>
              <span class="about-us__badge-label"><?php echo esc_html($year_label); ?></span>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      <?php endif; ?>
    </div>
    <div class="about-us__text-wrap">
      <div class="about-us__text">
        <?php if ($subtitle): ?>
          <p class="about-us__subtitle"><?php echo esc_html($subtitle); ?></p>
        <?php endif; ?>
        <?php the_sub_field('text'); ?>
        <?php if ($button && !empty($button['url'])): ?>
          <a class="btn btn__primary about-us__cta" href="<?php echo esc_url($button['url']); ?>"
            target="<?php echo esc_attr($button['target'] ?: '_self'); ?>">
            <?php echo esc_html($button['title'] ?: 'Ver nuestros proyectos'); ?>
            <?php include(get_template_directory() . '/inc/iconArrow.php'); ?>
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>