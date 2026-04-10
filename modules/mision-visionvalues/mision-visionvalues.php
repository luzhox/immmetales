<?php
$subtitle = function_exists('get_sub_field') ? get_sub_field('subtitle') : '';
$title = function_exists('get_sub_field') ? get_sub_field('title') : '';
$mision = function_exists('get_sub_field') ? get_sub_field('mision') : null;
$vision = function_exists('get_sub_field') ? get_sub_field('vision') : null;
$valores = function_exists('get_sub_field') ? get_sub_field('valores') : null;

// Fallbacks para mostrar contenido por defecto
if (empty($subtitle))
  $subtitle = 'NUESTRO PROPÓSITO';
if (empty($title))
  $title = 'MISIÓN, VISIÓN Y VALORES';
if (!is_array($mision) || empty($mision)) {
  $mision = [
    'title' => 'MISIÓN',
    'text' => 'Brindar soluciones integrales en ingeniería, fabricación y montaje de estructuras metálicas, desarrollando proyectos con altos estándares de calidad, cumplimiento en plazo y costo, y una gestión rigurosa en SSOMAC.
En IMM METALES impulsamos cada proyecto con innovación, experiencia y compromiso, generando valor sostenible para nuestros clientes y el sector industrial.
'
  ];
}
if (!is_array($vision) || empty($vision)) {
  $vision = [
    'title' => 'VISIÓN',
    'text' => 'Consolidarnos como la empresa metalmecánica peruana referente en el desarrollo de proyectos industriales, con presencia y competitividad a nivel internacional.
Ser reconocidos por nuestra excelencia técnica, capacidad de ejecución y aporte al crecimiento sostenible de los sectores en los que participamos, generando valor y confianza en cada proyecto.

'
  ];
}
if (!is_array($valores) || empty($valores)) {
  $valores = [
    'title' => 'VALORES',
    'items' => [
      'Excelencia en cada proyecto',
      'Integridad y transparencia',
      'Compromiso con la seguridad',
      'Innovación continua',
      'Trabajo en equipo',
      'Responsabilidad social'
    ]
  ];
}
// Si ACF devuelve valores con otra estructura (repeater items)
$valores_items = isset($valores['items']) && is_array($valores['items']) ? $valores['items'] : [];
if (empty($valores_items) && isset($valores['list']) && is_array($valores['list'])) {
  $valores_items = array_map(function ($row) {
    return is_array($row) ? ($row['text'] ?? '') : $row;
  }, $valores['list']);
}
if (empty($valores_items)) {
  $valores_items = [
    'Excelencia en cada proyecto',
    'Integridad y transparencia',
    'Compromiso con la seguridad',
    'Innovación continua',
    'Trabajo en equipo',
    'Responsabilidad social'
  ];
}
?>
<div class="mision-visionvalues" data-aos="fade-up">
  <div class="mision-visionvalues__inner container">
    <header class="mision-visionvalues__header">
      <?php if ($subtitle): ?>
        <p class="mision-visionvalues__subtitle"><?php echo esc_html($subtitle); ?></p>
      <?php endif; ?>
      <?php if ($title): ?>
        <h2 class="mision-visionvalues__title"><?php echo esc_html($title); ?></h2>
      <?php endif; ?>
    </header>
    <div class="mision-visionvalues__columns">
      <div class="mision-visionvalues__col mision-visionvalues__col--mision">
        <div class="mision-visionvalues__icon" aria-hidden="true">
          <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="16" cy="16" r="6" stroke="currentColor" stroke-width="2" />
            <path d="M16 4v4M16 24v4M4 16h4M24 16h4" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
            <path d="M7.05 7.05l2.83 2.83M22.12 22.12l2.83 2.83M7.05 24.95l2.83-2.83M22.12 9.88l2.83-2.83"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" />
          </svg>
        </div>
        <h3 class="mision-visionvalues__col-title"><?php echo esc_html($mision['title'] ?? 'MISIÓN'); ?></h3>
        <div class="mision-visionvalues__col-text">
          <?php echo esc_html($mision['text'] ?? ''); ?>
        </div>
      </div>
      <div class="mision-visionvalues__col mision-visionvalues__col--vision">
        <div class="mision-visionvalues__icon" aria-hidden="true">
          <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M16 8c-6 0-10 4-10 8 0 4 4 8 10 8s10-4 10-8c0-4-4-8-10-8z" stroke="currentColor" stroke-width="2"
              stroke-linecap="round" stroke-linejoin="round" />
            <circle cx="16" cy="16" r="4" stroke="currentColor" stroke-width="2" />
          </svg>
        </div>
        <h3 class="mision-visionvalues__col-title"><?php echo esc_html($vision['title'] ?? 'VISIÓN'); ?></h3>
        <div class="mision-visionvalues__col-text">
          <?php echo esc_html($vision['text'] ?? ''); ?>
        </div>
      </div>
      <div class="mision-visionvalues__col mision-visionvalues__col--valores">
        <div class="mision-visionvalues__icon" aria-hidden="true">
          <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M16 4l2.5 7.5L26 14l-7 6.5 2 8L16 24l-5 4.5 2-8L6 14l7.5-2.5L16 4z" stroke="currentColor"
              stroke-width="2" stroke-linejoin="round" />
          </svg>
        </div>
        <h3 class="mision-visionvalues__col-title"><?php echo esc_html($valores['title'] ?? 'VALORES'); ?></h3>
        <ul class="mision-visionvalues__list">
          <?php foreach ($valores_items as $item): ?>
            <?php $label = is_array($item) ? ($item['text'] ?? $item['label'] ?? '') : $item; ?>
            <?php if ($label !== ''): ?>
              <li><?php echo esc_html($label); ?></li>
            <?php endif; ?>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</div>