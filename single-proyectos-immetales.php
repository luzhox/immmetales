<?php get_header(); ?>
<?php include('menu.php') ?>

<div class="single-projects">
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
            <strong><?php the_field('client'); ?></strong>
          </p>
          <h1 data-aos="fade-up" data-aos-offset="100"><?php the_title(); ?></h1>
        </div>

      </div>
    </div>
  <?php endwhile; ?>
</div>

<div class="single-projects__desafio">
  <div class="container">
    <div class="single-projects__desafio__text">
      <h3>El desafío</h3>
      <?php the_field('text-challengue'); ?>
    </div>

  </div>
  <div class="single-projects__desafio__image">
    <?php $image = get_field('img-challengue'); ?>
    <?php if ($image): ?>
      <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
    <?php endif; ?>
  </div>
</div>
<div class="single-projects__solution">
  <div class="container">
    <h3>La solución</h3>
    <?php the_content(); ?>
  </div>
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
<div class="single-projects__result">
  <div class="container">
    <h3>El resultado</h3>
    <?php the_field('the-result'); ?>
  </div>
</div>
<!-- <div class="texto-articulo" data-aos="fade-up" data-aos-offset="100"><?php the_content(); ?></div> -->


<?php get_footer(); ?>