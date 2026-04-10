<div class="logos">
  <div class="logos__carousel-infinite" aria-hidden="true">
    <?php
    $images = get_sub_field('gallery');
    if ($images): ?>
    <div class="logos__track">
      <div class="logos__list">
        <?php foreach ($images as $image): ?>
          <div class="logos__item">
            <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" loading="eager" decoding="async" />
          </div>
        <?php endforeach; ?>
      </div>
      <div class="logos__list" aria-hidden="true">
        <?php foreach ($images as $image): ?>
          <div class="logos__item">
            <img src="<?php echo esc_url($image['url']); ?>" alt="" loading="eager" decoding="async" />
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>