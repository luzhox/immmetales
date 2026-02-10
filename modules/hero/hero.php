<section class="hero">
    <div class="hero-container owl-carousel owl-theme">
        <?php if (have_rows('sliderhero')) {
            while (have_rows('sliderhero')) {
                the_row(); ?>
                <div class="hero-item">
                    <div class="overlay" style="background-color:<?php the_sub_field('overlay') ?>"></div>
                    <?php
                    $image = get_sub_field('imagen_de_escritorio');
                    if (!empty($image)): ?>
                        <img class="hide-on-small-only" src="<?php echo esc_url($image['url']); ?>"
                            alt="<?php echo esc_attr($image['alt']); ?>" />
                    <?php endif; ?>
                    <?php
                    $image = get_sub_field('imagen_de_mobile');
                    if (!empty($image)): ?>
                        <img class="hide-tablet-on-up " src="<?php echo esc_url($image['url']); ?>"
                            alt="<?php echo esc_attr($image['alt']); ?>" />
                    <?php endif; ?>
                    <div class="hero-item__content container">
                        <div data-aos="fade-up"><?php the_sub_field("texto") ?></div>
                        <?php
                        $link = get_sub_field('boton');
                        $hayboton = get_sub_field('hay_boton');
                        if ($hayboton):
                            $link_url = $link['url'];
                            $link_title = $link['title'];
                            $link_target = $link['target'] ? $link['target'] : '_self';
                            ?>
                            <a href="<?php echo esc_url($link_url); ?>"
                                target="<?php echo esc_attr($link_target); ?>"><?php echo esc_html($link_title); ?></a>
                        <?php endif; ?>

                    </div>
                </div>
            <?php }
        } ?>
    </div>
    <div class="vermas">
        <?php
        $link = get_sub_field('ver_mas');
        if ($link):
            $link_url = $link['url'];
            $link_title = $link['title'];
            $link_target = $link['target'] ? $link['target'] : '_self';
            ?>
            <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                esto es un ejemplo
            </a>
        <?php endif; ?>
    </div>
</section>


<a class="example" style="position:relative; z-index:1000;"
    href="https://platform.vox.com/wp-content/uploads/sites/2/chorus/uploads/chorus_asset/file/15618476/tfa_poster_wide_header-1536x864-324397389357.0.0.1537961254.jpg?quality=90&strip=all&crop=0%2C3.4613147178592%2C100%2C93.077370564282&w=1200">Ejemplo</a>

<script>
    window.addEventListener('DOMContentLoaded', function () {
        $(".example").colorbox({ rel: 'ejemplo' });

    });
</script>