</div>
<footer class="site-footer" role="contentinfo">
        <div class="container">
                <div class="site-footer__brand">
                        <img id="logito" src="<?php echo get_theme_mod('brand_img-revert'); ?>">
                        <p>Especialistas en estructuras metálicas</p>
                        <div class="group">
                                <?php $args = array(
                                        'theme_location' => 'redes',
                                        'container' => 'nav',
                                        'container_class' => 'site-footer__socials',
                                        'link_before' => '<span class="sr-text">',
                                        'link_after' => '</span>'
                                );
                                wp_nav_menu($args); ?>
                        </div>
                </div>
                <div class="site-footer__links">
                        <p class="title call">Llámanos:</p>
                        <p>(01) 7736976  /  (+51) 945434824 </p>
                </div>
                <div class="site-footer__social">
                        <p class="title">Escribenos:</p>
                        <p>VENTAS@IMMMETALES.COM</p>

                </div>
                <div class="site-footer__address">
                        <p class="title">Visítanos:</p>
                        <p>CALLE LOS BRILLANTES LOTE 30 C  LA CAPITANA HUACHIPA  LURIGANCHO CHOSICA.</p>
                </div>
        </div>
</footer>
<?php
$whatsapp_number = get_option(IMMMETALES_WHATSAPP_NUMBER, '51932353618');
$whatsapp_number = preg_replace('/\D+/', '', (string) $whatsapp_number);
$whatsapp_message = get_option(IMMMETALES_WHATSAPP_MESSAGE, '');
$whatsapp_base_url = 'https://wa.me/' . $whatsapp_number;
$whatsapp_url = $whatsapp_message !== ''
        ? add_query_arg('text', $whatsapp_message, $whatsapp_base_url)
        : $whatsapp_base_url;
?>
<a class="whatsapp-float" href="<?php echo esc_url($whatsapp_url); ?>" target="_blank" rel="noopener noreferrer"
        aria-label="Hablar por WhatsApp">
        <span class="whatsapp-float__label">Hablemos por WhatsApp</span>
        <span class="whatsapp-float__icon" aria-hidden="true">
                <svg viewBox="0 0 32 32" role="img" focusable="false">
                        <path
                                d="M16 3C8.82 3 3 8.72 3 15.78c0 2.5.74 4.84 2 6.81L3.5 29l6.61-1.89a13.2 13.2 0 0 0 5.89 1.38c7.18 0 13-5.72 13-12.78C29 8.72 23.18 3 16 3zm0 23.37c-1.9 0-3.75-.5-5.37-1.44l-.39-.22-3.92 1.12 1.15-3.8-.26-.4a10.6 10.6 0 0 1-1.64-5.84c0-5.88 4.67-10.67 10.43-10.67 5.75 0 10.43 4.79 10.43 10.67S21.75 26.37 16 26.37zm5.72-7.88c-.31-.15-1.83-.89-2.11-.99-.28-.1-.48-.15-.69.15-.2.3-.78.99-.96 1.19-.18.2-.35.23-.66.08-.31-.15-1.3-.47-2.48-1.5-.92-.8-1.55-1.79-1.73-2.09-.18-.3-.02-.47.13-.62.14-.14.31-.35.46-.53.15-.18.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.69-1.65-.94-2.26-.25-.6-.5-.52-.69-.53h-.58c-.2 0-.53.08-.81.38-.28.3-1.07 1.05-1.07 2.56 0 1.5 1.1 2.96 1.25 3.16.15.2 2.13 3.22 5.16 4.51.72.31 1.29.5 1.73.64.73.23 1.39.2 1.91.12.58-.09 1.83-.74 2.09-1.46.26-.72.26-1.34.18-1.47-.08-.13-.28-.2-.59-.35z"
                                fill="currentColor" />
                </svg>
        </span>
</a>
</div>
<?php wp_footer(); ?>
</body>

</html>