<?php
/**
 * Modal de consulta para singles de Producto / Servicio.
 *
 * Variables esperadas antes del include:
 *   $inquiry_type  – 'Producto' | 'Servicio'
 *   $inquiry_name  – get_the_title() del post actual
 */
if (!isset($inquiry_type) || !isset($inquiry_name)) {
    return;
}
?>

<div class="single-inquiry-modal modal" id="inquiryModal">
  <div class="overlay"></div>
  <div class="modal-container single-inquiry-modal__container">
    <button type="button" class="close single-inquiry-modal__close" data-modal="inquiryModal" aria-label="Cerrar"></button>

    <h2 class="single-inquiry__title">
      <span class="single-inquiry__title-line1">¿Te interesa este <?php echo esc_html(strtolower($inquiry_type)); ?>?</span>
      <span class="single-inquiry__title-line2">CONTÁCTANOS</span>
    </h2>

    <?php
    $inquiry_status = isset($_GET['contact']) ? sanitize_key($_GET['contact']) : '';
    if ($inquiry_status === 'sent') : ?>
      <div class="single-inquiry__message single-inquiry__message--success" role="alert">
        Gracias. Tu mensaje ha sido enviado correctamente.
      </div>
    <?php elseif ($inquiry_status === 'error') : ?>
      <div class="single-inquiry__message single-inquiry__message--error" role="alert">
        No se pudo enviar el mensaje. Inténtalo de nuevo.
      </div>
    <?php endif; ?>

    <?php if ($inquiry_status !== 'sent') : ?>
      <form class="single-inquiry__form" method="post" action="">
        <?php wp_nonce_field('contact_form_immmetales', 'contact_nonce'); ?>

        <input type="hidden" name="interest_type" value="<?php echo esc_attr($inquiry_type); ?>">

        <div class="single-inquiry__row single-inquiry__row--half">
          <label class="single-inquiry__label" for="inquiry-type">Tipo</label>
          <input type="text" id="inquiry-type" class="single-inquiry__input single-inquiry__input--locked"
            value="<?php echo esc_attr($inquiry_type); ?>" readonly tabindex="-1">
        </div>

        <div class="single-inquiry__row single-inquiry__row--half">
          <label class="single-inquiry__label" for="inquiry-interest"><?php echo esc_html($inquiry_type); ?> seleccionado</label>
          <input type="text" id="inquiry-interest" name="interest_name" class="single-inquiry__input single-inquiry__input--locked"
            value="<?php echo esc_attr($inquiry_name); ?>" readonly tabindex="-1">
        </div>

        <div class="single-inquiry__row single-inquiry__row--half">
          <label class="single-inquiry__label" for="inquiry-name">Nombre *</label>
          <input type="text" id="inquiry-name" name="contact_name" class="single-inquiry__input"
            placeholder="Tu nombre" required
            minlength="2" maxlength="100"
            pattern="[A-Za-zÀ-ÿÑñ\s]{2,100}"
            title="Solo letras y espacios, mínimo 2 caracteres"
            autocomplete="name">
        </div>

        <div class="single-inquiry__row single-inquiry__row--half">
          <label class="single-inquiry__label" for="inquiry-email">Email *</label>
          <input type="email" id="inquiry-email" name="contact_email" class="single-inquiry__input"
            placeholder="correo@ejemplo.com" required
            maxlength="254"
            autocomplete="email">
        </div>

        <div class="single-inquiry__row single-inquiry__row--half">
          <label class="single-inquiry__label" for="inquiry-company">Empresa</label>
          <input type="text" id="inquiry-company" name="contact_company" class="single-inquiry__input"
            placeholder="Nombre de tu empresa"
            maxlength="100"
            autocomplete="organization">
        </div>

        <div class="single-inquiry__row single-inquiry__row--half">
          <label class="single-inquiry__label" for="inquiry-phone">Número de celular</label>
          <input type="tel" id="inquiry-phone" name="contact_phone" class="single-inquiry__input"
            placeholder="999 999 999"
            minlength="6" maxlength="20"
            pattern="[\d\s\+\-\(\)]{6,20}"
            title="Solo números, espacios, +, - y paréntesis"
            autocomplete="tel">
        </div>

        <div class="single-inquiry__row single-inquiry__row--full">
          <label class="single-inquiry__label" for="inquiry-message">Tu mensaje *</label>
          <textarea id="inquiry-message" name="contact_message" class="single-inquiry__textarea"
            placeholder="Cuéntanos en qué podemos ayudarte" rows="4" required
            minlength="10" maxlength="1000"></textarea>
        </div>

        <div class="single-inquiry__submit-wrap">
          <button type="submit" class="btn btn__primary single-inquiry__submit">
            Enviar consulta
            <?php include get_template_directory() . '/inc/iconArrow.php'; ?>
          </button>
        </div>
      </form>
    <?php endif; ?>
  </div>
</div>
