<?php
/**
 * Contact form module: form + contact info.
 * Uses ACF sub_fields when used inside flexible content (layout: contact_form).
 * Fallbacks for title and contact data when fields are empty.
 */
$title_line1 = function_exists('get_sub_field') ? get_sub_field('title_line1') : '';
$title_line2 = function_exists('get_sub_field') ? get_sub_field('title_line2') : '';
$address = function_exists('get_sub_field') ? get_sub_field('address') : '';
$phone = function_exists('get_sub_field') ? get_sub_field('phone') : '';
$mobile = function_exists('get_sub_field') ? get_sub_field('mobile') : '';
$email = function_exists('get_sub_field') ? get_sub_field('email') : '';
$linkedin = function_exists('get_sub_field') ? get_sub_field('linkedin_url') : '';
$youtube = function_exists('get_sub_field') ? get_sub_field('youtube_url') : '';
$form_code = function_exists('get_sub_field') ? get_sub_field('form_shortcode') : '';

if (empty($title_line1))
  $title_line1 = 'Tenemos la solución';
if (empty($title_line2))
  $title_line2 = 'PARA TU PROYECTO';
// Fallbacks para datos de contacto (editar o reemplazar desde ACF)
if (empty($address))
  $address = 'Calle Los Brillantes Lote 30 C, La Capitana, Huachipa, Lurigancho Chosica';
if (empty($phone))
  $phone = '(01) 773 6976';
if (empty($mobile))
  $mobile = '945 434 824';
if (empty($email))
  $email = 'ventas@immmetales.com';
?>

<section class="contact-form-section">
  <div class="container contact-form-section__container">
    <div class="contact-form-section__grid">
      <div class="contact-form-section__form-wrap" data-aos="fade-up">
        <div class="contact-form-section__card">
          <h2 class="contact-form-section__title">
            <span class="contact-form-section__title-line1"><?php echo esc_html($title_line1); ?></span>
            <span class="contact-form-section__title-line2"><?php echo esc_html($title_line2); ?></span>
          </h2>

          <?php
          $contact_status = isset($_GET['contact']) ? sanitize_key($_GET['contact']) : '';
          if ($contact_status === 'sent') : ?>
            <div class="contact-form-section__message contact-form-section__message--success" role="alert">
              Gracias. Tu mensaje ha sido enviado correctamente.
            </div>
          <?php elseif ($contact_status === 'error') : ?>
            <div class="contact-form-section__message contact-form-section__message--error" role="alert">
              No se pudo enviar el mensaje. Inténtalo de nuevo.
            </div>
          <?php endif; ?>

          <?php if ($contact_status !== 'sent') : ?>
            <?php if ($form_code): ?>
              <div class="contact-form-section__form">
                <?php echo do_shortcode($form_code); ?>
              </div>
            <?php else: ?>
              <form class="contact-form-section__form contact-form-section__form--native" method="post" action="">
                <?php wp_nonce_field('contact_form_immmetales', 'contact_nonce'); ?>
                <div class="contact-form-section__row contact-form-section__row--half">
                  <label class="contact-form-section__label" for="contact-name">Nombre *</label>
                  <input type="text" id="contact-name" name="contact_name" class="contact-form-section__input"
                    placeholder="Nombre" required
                    minlength="2" maxlength="100"
                    pattern="[A-Za-zÀ-ÿÑñ\s]{2,100}"
                    title="Solo letras y espacios, mínimo 2 caracteres"
                    autocomplete="name">
                </div>
                <div class="contact-form-section__row contact-form-section__row--half">
                  <label class="contact-form-section__label" for="contact-email">Email *</label>
                  <input type="email" id="contact-email" name="contact_email" class="contact-form-section__input"
                    placeholder="Email" required
                    maxlength="254"
                    autocomplete="email">
                </div>
                <div class="contact-form-section__row contact-form-section__row--half">
                  <label class="contact-form-section__label" for="contact-company">Empresa</label>
                  <input type="text" id="contact-company" name="contact_company" class="contact-form-section__input"
                    placeholder="Empresa"
                    maxlength="100"
                    autocomplete="organization">
                </div>
                <div class="contact-form-section__row contact-form-section__row--half">
                  <label class="contact-form-section__label" for="contact-phone">Número de celular</label>
                  <input type="tel" id="contact-phone" name="contact_phone" class="contact-form-section__input"
                    placeholder="Número de celular"
                    minlength="6" maxlength="20"
                    pattern="[\d\s\+\-\(\)]{6,20}"
                    title="Solo números, espacios, +, - y paréntesis"
                    autocomplete="tel">
                </div>
                <div class="contact-form-section__row" style="width:100%;">
                  <label class="contact-form-section__label" for="contact-message">Tu mensaje *</label>
                  <textarea id="contact-message" name="contact_message" class="contact-form-section__textarea"
                    placeholder="Tu mensaje" rows="4" required
                    minlength="10" maxlength="1000"></textarea>
                </div>
                <div class="contact-form-section__submit-wrap">
                  <button type="submit" class="btn btn__primary contact-form-section__submit">
                    Enviar
                    <?php include get_template_directory() . '/inc/iconArrow.php'; ?>
                  </button>
                </div>
              </form>
            <?php endif; ?>
          <?php endif; ?>
        </div>
      </div>

      <div class="contact-form-section__info" data-aos="fade-up" data-aos-delay="100">
        <h3 class="contact-form-section__info-title">Escríbenos</h3>
        <p class="contact-form-section__info-subtitle">Contactos</p>

        <ul class="contact-form-section__list">
          <?php if ($address): ?>
            <li class="contact-form-section__item">
              <span class="contact-form-section__icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"
                    fill="currentColor" />
                </svg>
              </span>
              <span class="contact-form-section__text"><?php echo esc_html($address); ?></span>
            </li>
          <?php endif; ?>
          <?php if ($phone): ?>
            <li class="contact-form-section__item">
              <span class="contact-form-section__icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"
                    fill="currentColor" />
                </svg>
              </span>
              <a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', $phone)); ?>"
                class="contact-form-section__link"><?php echo esc_html($phone); ?></a>
            </li>
          <?php endif; ?>
          <?php if ($mobile): ?>
            <li class="contact-form-section__item">
              <span class="contact-form-section__icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M17 1.01L7 1c-1.1 0-2 .9-2 2v18c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V3c0-1.1-.9-1.99-2-1.99zM17 19H7V5h10v14z"
                    fill="currentColor" />
                </svg>
              </span>
              <a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', $mobile)); ?>"
                class="contact-form-section__link"><?php echo esc_html($mobile); ?></a>
            </li>
          <?php endif; ?>
          <?php if ($email): ?>
            <li class="contact-form-section__item">
              <span class="contact-form-section__icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"
                    fill="currentColor" />
                </svg>
              </span>
              <a href="mailto:<?php echo esc_attr($email); ?>"
                class="contact-form-section__link"><?php echo esc_html($email); ?></a>
            </li>
          <?php endif; ?>
        </ul>

        <?php if ($linkedin || $youtube): ?>
          <div class="contact-form-section__social">
            <?php if ($linkedin): ?>
              <a href="<?php echo esc_url($linkedin); ?>" target="_blank" rel="noopener noreferrer"
                class="contact-form-section__social-link" aria-label="LinkedIn">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                  <path
                    d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.32 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.79M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z" />
                </svg>
              </a>
            <?php endif; ?>
            <?php if ($youtube): ?>
              <a href="<?php echo esc_url($youtube); ?>" target="_blank" rel="noopener noreferrer"
                class="contact-form-section__social-link" aria-label="YouTube">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                  <path
                    d="M10 15l5.19-3L10 9v6m11-6s0-4-1.27-5.39c-.38-.51-1.1-.61-1.65-.61-.21 0-.44 0-.66.03C16.36 3.5 12 3.5 12 3.5s-4.36 0-7.42.12c-.22-.03-.45-.03-.66-.03-.55 0-1.27.1-1.65.61C2 7 2 11 2 11s0 4 1.27 5.39c.38.51 1.1.61 1.65.61.21 0 .44 0 .66-.03C7.64 20.5 12 20.5 12 20.5s4.36 0 7.42-.12c.22.03.45.03.66.03.55 0 1.27-.1 1.65-.61C23 15 23 11 23 11z" />
                </svg>
              </a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="contact-form-section__map-wrap">
    <iframe class="contact-form-section__map"
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3902.408193268133!2d-76.92073242444944!3d-12.015394588218903!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9105c570cf81c3e1%3A0xdd40cee761162570!2sIMM%20METALES!5e0!3m2!1ses!2spe!4v1771591606310!5m2!1ses!2spe"
      style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

  </div>
</section>