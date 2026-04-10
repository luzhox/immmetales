<div class="video" data-aos="fade-up" data-aos-offset="100">
  <div class="video__content">
    <div id="videoplay" class="video__content__text">
      <img height="118" width="118" src="<?php echo get_stylesheet_directory_uri(); ?>/images/play.png"
        alt="Video Icon">
      <?php the_sub_field('text'); ?>
    </div>
    <div class="video__content__video">
      <?php $video = get_sub_field('video'); ?>
      <?php if ($video): ?>
        <video id="videotoplay" poster="<?php the_sub_field('cover'); ?>" src="<?php echo $video; ?>" controls muted playsinline></video>

      <?php endif; ?>
    </div>
  </div>
</div>

<script>
  jQuery(document).ready(function ($) {
    var $video = $('#videotoplay');
    var $overlay = $('#videoplay');
    var videoEl = $video[0];

    // Autoplay al acercarse al video (IntersectionObserver)
    if (videoEl && 'IntersectionObserver' in window) {
      var videoObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            videoEl.play().catch(function () {});
            $overlay.fadeOut(300);
          } else {
            videoEl.pause();
            $overlay.fadeIn(300);
          }
        });
      }, {
        root: null,
        rootMargin: '0px',
        threshold: 0.25
      });
      videoObserver.observe(videoEl);
    }

    // Toggle play/pause al hacer clic en el overlay
    $overlay.click(function () {
      if (videoEl.paused) {
        videoEl.play();
        $overlay.fadeOut(300);
      } else {
        videoEl.pause();
        $overlay.fadeIn(300);
      }
    });

    // Ocultar overlay cuando el video empieza a reproducirse
    $video.on('play', function () {
      $overlay.fadeOut(300);
    });

    // Mostrar overlay cuando el video se pausa
    $video.on('pause', function () {
      $overlay.fadeIn(300);
    });

    // Mostrar overlay cuando el video termina
    $video.on('ended', function () {
      $overlay.fadeIn(300);
    });
  });
</script>