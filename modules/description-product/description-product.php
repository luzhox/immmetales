<div class="description-product">
  <div class="container">
    <div class="description-product__title">
      <h3><?php the_sub_field('title'); ?></h3>
      <?php the_sub_field('text'); ?>
    </div>
    <div class="description-product__metrics">
      <?php if (have_rows('metrics')): ?>
        <?php while (have_rows('metrics')):
          the_row(); ?>
          <div class="description-product__metric">
            <div>
              <div class="number">
                <span><?php the_sub_field('prefix'); ?></span>
                <?php the_sub_field('number'); ?>
                <div>
                  <?php the_sub_field('sufix'); ?>
                </div>
              </div>
            </div>
            <p>
              <?php the_sub_field('text'); ?>
            </p>
          </div>
        <?php endwhile; ?>
      <?php endif; ?>
    </div>
  </div>
</div>