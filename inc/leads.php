<?php
/**
 * Leads: CPT, panel de administración y procesamiento del formulario de contacto.
 * Incluye envío por correo a un email de respaldo configurable.
 */

if (!defined('ABSPATH')) {
    exit;
}

const IMMMETALES_LEADS_CPT = 'lead';
const IMMMETALES_LEADS_OPTION_GROUP = 'immmetales_leads_settings';
const IMMMETALES_LEADS_BACKUP_EMAIL = 'immmetales_leads_backup_email';
const IMMMETALES_WHATSAPP_NUMBER = 'immmetales_whatsapp_number';
const IMMMETALES_WHATSAPP_MESSAGE = 'immmetales_whatsapp_message';

// --- Registrar CPT Leads ---
add_action('init', function () {
    $labels = array(
        'name'               => 'Leads',
        'singular_name'      => 'Lead',
        'menu_name'          => 'Leads',
        'add_new'            => 'Añadir nuevo',
        'add_new_item'       => 'Añadir nuevo lead',
        'edit_item'           => 'Editar lead',
        'new_item'            => 'Nuevo lead',
        'view_item'           => 'Ver lead',
        'search_items'        => 'Buscar leads',
        'not_found'           => 'No se encontraron leads',
        'not_found_in_trash'  => 'No hay leads en la papelera',
    );
    register_post_type(IMMMETALES_LEADS_CPT, array(
        'labels'             => $labels,
        'public'             => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'menu_icon'          => 'dashicons-email-alt',
        'menu_position'      => 26,
        'capability_type'    => 'post',
        'hierarchical'       => false,
        'supports'           => array('title'),
        'has_archive'        => false,
        'rewrite'            => false,
    ));
});

// --- Página de opciones: Email de respaldo ---
add_action('admin_menu', function () {
    add_submenu_page(
        'edit.php?post_type=' . IMMMETALES_LEADS_CPT,
        'Configuración de Leads',
        'Configuración',
        'manage_options',
        'leads-settings',
        'immmetales_leads_settings_page'
    );
});

function immmetales_leads_settings_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    if (isset($_POST['immmetales_leads_save']) && check_admin_referer('immmetales_leads_settings')) {
        $email = isset($_POST[IMMMETALES_LEADS_BACKUP_EMAIL]) ? sanitize_email($_POST[IMMMETALES_LEADS_BACKUP_EMAIL]) : '';
        $whatsapp_number_raw = isset($_POST[IMMMETALES_WHATSAPP_NUMBER]) ? sanitize_text_field($_POST[IMMMETALES_WHATSAPP_NUMBER]) : '';
        $whatsapp_message = isset($_POST[IMMMETALES_WHATSAPP_MESSAGE]) ? sanitize_textarea_field($_POST[IMMMETALES_WHATSAPP_MESSAGE]) : '';
        $whatsapp_number = preg_replace('/\D+/', '', $whatsapp_number_raw);
        update_option(IMMMETALES_LEADS_BACKUP_EMAIL, $email);
        update_option(IMMMETALES_WHATSAPP_NUMBER, $whatsapp_number);
        update_option(IMMMETALES_WHATSAPP_MESSAGE, $whatsapp_message);
        echo '<div class="notice notice-success"><p>Configuración guardada.</p></div>';
    }
    $backup_email = get_option(IMMMETALES_LEADS_BACKUP_EMAIL, '');
    $whatsapp_number = get_option(IMMMETALES_WHATSAPP_NUMBER, '51932353618');
    $whatsapp_message = get_option(IMMMETALES_WHATSAPP_MESSAGE, '');
    ?>
    <div class="wrap">
        <h1>Configuración de Leads</h1>
        <form method="post" action="">
            <?php wp_nonce_field('immmetales_leads_settings'); ?>
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="<?php echo esc_attr(IMMMETALES_LEADS_BACKUP_EMAIL); ?>">Email de respaldo</label></th>
                    <td>
                        <input type="email" name="<?php echo esc_attr(IMMMETALES_LEADS_BACKUP_EMAIL); ?>"
                            id="<?php echo esc_attr(IMMMETALES_LEADS_BACKUP_EMAIL); ?>"
                            value="<?php echo esc_attr($backup_email); ?>"
                            class="regular-text">
                        <p class="description">Copia de cada lead se enviará a este correo. Dejar vacío para no enviar por email.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="<?php echo esc_attr(IMMMETALES_WHATSAPP_NUMBER); ?>">Número de WhatsApp</label></th>
                    <td>
                        <input type="text" name="<?php echo esc_attr(IMMMETALES_WHATSAPP_NUMBER); ?>"
                            id="<?php echo esc_attr(IMMMETALES_WHATSAPP_NUMBER); ?>"
                            value="<?php echo esc_attr($whatsapp_number); ?>"
                            class="regular-text"
                            placeholder="51932353618">
                        <p class="description">Solo números con código de país. Ejemplo: 51932353618.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="<?php echo esc_attr(IMMMETALES_WHATSAPP_MESSAGE); ?>">Mensaje predeterminado de WhatsApp</label></th>
                    <td>
                        <textarea name="<?php echo esc_attr(IMMMETALES_WHATSAPP_MESSAGE); ?>"
                            id="<?php echo esc_attr(IMMMETALES_WHATSAPP_MESSAGE); ?>"
                            class="large-text"
                            rows="3"
                            placeholder="Hola, quiero solicitar una cotización."><?php echo esc_textarea($whatsapp_message); ?></textarea>
                        <p class="description">Opcional. Se enviará como texto inicial al abrir WhatsApp.</p>
                    </td>
                </tr>
            </table>
            <p class="submit">
                <input type="submit" name="immmetales_leads_save" class="button button-primary" value="Guardar">
            </p>
        </form>
    </div>
    <?php
}

// --- Meta boxes en el editor del lead ---
add_action('add_meta_boxes', function () {
    add_meta_box(
        'immmetales_lead_data',
        'Datos del lead',
        'immmetales_lead_meta_box',
        IMMMETALES_LEADS_CPT,
        'normal'
    );
});

function immmetales_lead_meta_box($post) {
    $name          = get_post_meta($post->ID, '_lead_name', true);
    $email         = get_post_meta($post->ID, '_lead_email', true);
    $company       = get_post_meta($post->ID, '_lead_company', true);
    $phone         = get_post_meta($post->ID, '_lead_phone', true);
    $message       = get_post_meta($post->ID, '_lead_message', true);
    $interest_type = get_post_meta($post->ID, '_lead_interest_type', true);
    $interest_name = get_post_meta($post->ID, '_lead_interest_name', true);
    ?>
    <p><strong>Interés:</strong>
      <?php
      if ($interest_type || $interest_name) {
          echo esc_html(trim($interest_type . ': ' . $interest_name, ': '));
      } else {
          echo '&mdash;';
      }
      ?>
    </p>
    <p><strong>Nombre:</strong> <?php echo $name ? esc_html($name) : '&mdash;'; ?></p>
    <p><strong>Email:</strong>
      <?php if ($email): ?>
        <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
      <?php else: ?>
        &mdash;
      <?php endif; ?>
    </p>
    <p><strong>Empresa:</strong> <?php echo $company ? esc_html($company) : '&mdash;'; ?></p>
    <p><strong>Teléfono:</strong> <?php echo $phone ? esc_html($phone) : '&mdash;'; ?></p>
    <p><strong>Mensaje:</strong><br><?php echo $message ? nl2br(esc_html($message)) : '&mdash;'; ?></p>
    <?php
}

// --- Columnas en la lista de leads ---
add_filter('manage_' . IMMMETALES_LEADS_CPT . '_posts_columns', function ($columns) {
    $new = array();
    $new['cb'] = $columns['cb'];
    $new['title'] = 'Asunto';
    $new['lead_interest'] = 'Interés';
    $new['lead_name'] = 'Nombre';
    $new['lead_email'] = 'Email';
    $new['lead_company'] = 'Empresa';
    $new['lead_phone'] = 'Teléfono';
    $new['lead_message'] = 'Mensaje';
    $new['date'] = $columns['date'];
    return $new;
});

add_action('manage_' . IMMMETALES_LEADS_CPT . '_posts_custom_column', function ($column, $post_id) {
    switch ($column) {
        case 'lead_interest':
            $interest_type = get_post_meta($post_id, '_lead_interest_type', true);
            $interest_name = get_post_meta($post_id, '_lead_interest_name', true);
            if ($interest_type || $interest_name) {
                echo esc_html(trim($interest_type . ': ' . $interest_name, ': '));
            } else {
                echo '&mdash;';
            }
            break;
        case 'lead_name':
            $name = get_post_meta($post_id, '_lead_name', true);
            echo $name ? esc_html($name) : '&mdash;';
            break;
        case 'lead_email':
            $email = get_post_meta($post_id, '_lead_email', true);
            if ($email) {
                echo '<a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a>';
            } else {
                echo '&mdash;';
            }
            break;
        case 'lead_company':
            $company = get_post_meta($post_id, '_lead_company', true);
            echo $company ? esc_html($company) : '&mdash;';
            break;
        case 'lead_phone':
            $phone = get_post_meta($post_id, '_lead_phone', true);
            echo $phone ? esc_html($phone) : '&mdash;';
            break;
        case 'lead_message':
            $message = get_post_meta($post_id, '_lead_message', true);
            if ($message) {
                echo esc_html(wp_trim_words($message, 14, '...'));
            } else {
                echo '&mdash;';
            }
            break;
    }
}, 10, 2);

// --- Exportar leads a Excel (CSV compatible) ---
add_action('restrict_manage_posts', function ($post_type) {
    if ($post_type !== IMMMETALES_LEADS_CPT) {
        return;
    }

    $export_url = wp_nonce_url(
        admin_url('admin-post.php?action=immmetales_export_leads'),
        'immmetales_export_leads'
    );

    echo '<a href="' . esc_url($export_url) . '" class="button button-secondary" style="margin-left:8px;">Exportar Excel</a>';
}, 20);

add_action('admin_post_immmetales_export_leads', function () {
    if (!current_user_can('edit_posts')) {
        wp_die('No tienes permisos para exportar leads.');
    }

    check_admin_referer('immmetales_export_leads');

    $lead_ids = get_posts(array(
        'post_type'      => IMMMETALES_LEADS_CPT,
        'post_status'    => array('publish', 'pending', 'draft', 'private'),
        'posts_per_page' => -1,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'fields'         => 'ids',
    ));

    $filename = 'leads-' . date('Y-m-d-His') . '.csv';

    nocache_headers();
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $output = fopen('php://output', 'w');
    if ($output === false) {
        wp_die('No se pudo generar el archivo de exportación.');
    }

    // BOM UTF-8 para mejor compatibilidad con Excel en Windows.
    fwrite($output, "\xEF\xBB\xBF");

    fputcsv($output, array(
        'Fecha',
        'Asunto',
        'Interes Tipo',
        'Interes Nombre',
        'Nombre',
        'Email',
        'Empresa',
        'Telefono',
        'Mensaje',
    ));

    foreach ($lead_ids as $lead_id) {
        fputcsv($output, array(
            get_the_date('Y-m-d H:i:s', $lead_id),
            get_the_title($lead_id),
            get_post_meta($lead_id, '_lead_interest_type', true),
            get_post_meta($lead_id, '_lead_interest_name', true),
            get_post_meta($lead_id, '_lead_name', true),
            get_post_meta($lead_id, '_lead_email', true),
            get_post_meta($lead_id, '_lead_company', true),
            get_post_meta($lead_id, '_lead_phone', true),
            get_post_meta($lead_id, '_lead_message', true),
        ));
    }

    fclose($output);
    exit;
});

// --- Procesar envío del formulario nativo ---
add_action('template_redirect', function () {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['contact_nonce'])) {
        return;
    }
    if (!wp_verify_nonce($_POST['contact_nonce'], 'contact_form_immmetales')) {
        wp_safe_redirect(add_query_arg('contact', 'error', wp_get_referer() ?: home_url('/')));
        exit;
    }
    $name          = isset($_POST['contact_name']) ? sanitize_text_field(trim($_POST['contact_name'])) : '';
    $email         = isset($_POST['contact_email']) ? sanitize_email(trim($_POST['contact_email'])) : '';
    $company       = isset($_POST['contact_company']) ? sanitize_text_field(trim($_POST['contact_company'])) : '';
    $phone         = isset($_POST['contact_phone']) ? sanitize_text_field(trim($_POST['contact_phone'])) : '';
    $message       = isset($_POST['contact_message']) ? sanitize_textarea_field(trim($_POST['contact_message'])) : '';
    $interest_type = isset($_POST['interest_type']) ? sanitize_text_field(trim($_POST['interest_type'])) : '';
    $interest_name = isset($_POST['interest_name']) ? sanitize_text_field(trim($_POST['interest_name'])) : '';

    $redirect_url = wp_get_referer() ?: home_url('/');

    if (empty($name) || empty($email) || empty($message)) {
        wp_safe_redirect(add_query_arg('contact', 'error', $redirect_url));
        exit;
    }
    if (mb_strlen($name) < 2 || mb_strlen($name) > 100 || !preg_match('/^[A-Za-zÀ-ÿÑñ\s]+$/u', $name)) {
        wp_safe_redirect(add_query_arg('contact', 'error', $redirect_url));
        exit;
    }
    if (!is_email($email) || mb_strlen($email) > 254) {
        wp_safe_redirect(add_query_arg('contact', 'error', $redirect_url));
        exit;
    }
    if ($company && mb_strlen($company) > 100) {
        $company = mb_substr($company, 0, 100);
    }
    if ($phone && (!preg_match('/^[\d\s\+\-\(\)]+$/', $phone) || mb_strlen($phone) < 6 || mb_strlen($phone) > 20)) {
        wp_safe_redirect(add_query_arg('contact', 'error', $redirect_url));
        exit;
    }
    if (mb_strlen($message) < 10 || mb_strlen($message) > 1000) {
        wp_safe_redirect(add_query_arg('contact', 'error', $redirect_url));
        exit;
    }
    if ($interest_type && !in_array($interest_type, array('Producto', 'Servicio'), true)) {
        $interest_type = '';
    }
    if ($interest_name) {
        $interest_name = mb_substr($interest_name, 0, 200);
    }
    $title = sprintf('%s - %s', $name, $email);
    $post_id = wp_insert_post(array(
        'post_type'   => IMMMETALES_LEADS_CPT,
        'post_title'  => $title,
        'post_status' => 'publish',
        'post_author' => 1,
    ));
    if (is_wp_error($post_id)) {
        wp_safe_redirect(add_query_arg('contact', 'error', $redirect_url));
        exit;
    }
    update_post_meta($post_id, '_lead_name', $name);
    update_post_meta($post_id, '_lead_email', $email);
    update_post_meta($post_id, '_lead_company', $company);
    update_post_meta($post_id, '_lead_phone', $phone);
    update_post_meta($post_id, '_lead_message', $message);
    if ($interest_type) {
        update_post_meta($post_id, '_lead_interest_type', $interest_type);
    }
    if ($interest_name) {
        update_post_meta($post_id, '_lead_interest_name', $interest_name);
    }
    $backup_email = get_option(IMMMETALES_LEADS_BACKUP_EMAIL, '');
    if ($backup_email && is_email($backup_email)) {
        $subject = sprintf('[%s] Nuevo lead: %s', get_bloginfo('name'), $name);
        $body = '';
        if ($interest_type && $interest_name) {
            $body .= "$interest_type de interés: $interest_name\n";
        }
        $body .= "Nombre: $name\n";
        $body .= "Email: $email\n";
        $body .= "Empresa: $company\n";
        $body .= "Teléfono: $phone\n\n";
        $body .= "Mensaje:\n$message";
        $headers = array('Content-Type: text/plain; charset=UTF-8');
        wp_mail($backup_email, $subject, $body, $headers);
    }
    wp_safe_redirect(add_query_arg('contact', 'sent', $redirect_url));
    exit;
});
