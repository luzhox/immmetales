<?php get_header(); ?>
<?php include('menu.php') ?>
<div class="single-projects__header">
  <?php while (have_posts()):
    the_post(); ?>
    <?php global $post;
    $thumbID = get_post_thumbnail_id($post->ID);
    $imgDestacada = wp_get_attachment_url($thumbID); ?>
    <div class="single-projects__header__image">
      <img src="<?php echo $imgDestacada; ?>" alt="<?php the_title(); ?>">
    </div>
    <div class="container">
      <div class="textos">
        <p>Proyectos >
          <strong>
            <?php the_title(); ?>
          </strong>
        </p>
        <h1>
          <?php the_title(); ?>
        </h1>

      </div>

    </div>
  </div>
<?php endwhile; ?>
</div>
<div class="single-projects__cta-bridge">
  <button id="btnFormCut" class="btn__primary single-projects__cta">Cotiza ahora</button>
</div>
<?php while (have_posts()) {
  the_post();
  if (function_exists('get_field') && get_field('modules') !== null) {
    the_modules_loop();
  } else {
    // the_module('post');
  }
}
?>
<?php
$inquiry_type = 'Servicio';
$inquiry_name = get_the_title();
include(get_template_directory() . '/modules/single-inquiry-form/single-inquiry-form.php');
?>
<?php get_footer(); ?>