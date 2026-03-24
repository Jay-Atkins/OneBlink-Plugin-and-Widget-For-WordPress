<?php
/**
 * Plugin Name: OneBlink Forms
 * Plugin URI: https://oneblink.io/
 * Description: A WordPress plugin that allows you to embed and style a OneBlink form on a WordPress site with no-code controls.
 * Version: 2.1.0
 * Author: OneBlink
 * Text Domain: oneblink-forms
 * Requires at least: 5.0
 * Requires PHP: 5.6
 */

if (!defined('ABSPATH')) {
    exit;
}

define('ONEBLINK_FORMS_VERSION', '2.1.0');
define('ONEBLINK_FORMS_PLUGIN_FILE', __FILE__);
define('ONEBLINK_FORMS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('ONEBLINK_FORMS_PLUGIN_URL', plugin_dir_url(__FILE__));
define('ONEBLINK_FORMS_CDN_URL', 'https://oneblink-forms.cdn.oneblink.io/1.x.x.js');

function oneblink_forms_get_font_choices() {
    return array(
        'Public Sans' => 'Public Sans',
        'Inter' => 'Inter',
        'Roboto' => 'Roboto',
        'Open Sans' => 'Open Sans',
        'Lato' => 'Lato',
        'Montserrat' => 'Montserrat',
        'Nunito Sans' => 'Nunito Sans',
        'Source Sans 3' => 'Source Sans 3',
        'Poppins' => 'Poppins',
        'Merriweather' => 'Merriweather',
    );
}

function oneblink_forms_get_font_weight_choices() {
    return array(
        '400' => '400',
        '500' => '500',
        '600' => '600',
        '700' => '700',
        '800' => '800',
    );
}

function oneblink_forms_get_default_meta() {
    return array(
        'form_id' => '',
        'forms_app_id' => '',
        'submission_redirect_url' => '',
        'cancel_redirect_url' => '',
        'payment_receipt_url' => '',
        'payment_form_url' => '',
        'calendar_booking_form_url' => '',
        'calendar_booking_reschedule_form_url' => '',
        'calendar_booking_cancel_form_url' => '',
        'external_id' => '',
        'pre_fill_data' => '',
        'token' => '',
        'font_family' => 'Public Sans',
        'heading_1_size' => '2.25',
        'heading_2_size' => '1.75',
        'heading_3_size' => '1.5',
        'heading_4_size' => '1.25',
        'heading_color' => '#17094F',
        'label_size' => '1',
        'label_color' => '#17094F',
        'heading_weight' => '700',
        'label_weight' => '600',
        'input_radius' => '6',
        'element_spacing' => '20',
        'field_padding_y' => '12',
        'field_padding_x' => '14',
        'container_background' => '#FFFFFF',
        'container_border_color' => '#D7DEEA',
        'container_border_width' => '1',
        'container_border_radius' => '20',
        'container_padding' => '24',
        'container_margin' => '0',
        'custom_css_class' => '',
        'custom_css' => '',
    );
}

function oneblink_forms_get_style_field_definitions() {
    return array(
        'font_family' => array(
            'label' => __('Font family', 'oneblink-forms'),
            'type' => 'select',
            'description' => __('Loaded from Google Fonts on the front end and in the block editor preview.', 'oneblink-forms'),
        ),
        'heading_1_size' => array('label' => __('Heading 1 size (rem)', 'oneblink-forms'), 'type' => 'number', 'min' => 1, 'max' => 4, 'step' => 0.05),
        'heading_2_size' => array('label' => __('Heading 2 size (rem)', 'oneblink-forms'), 'type' => 'number', 'min' => 1, 'max' => 3.5, 'step' => 0.05),
        'heading_3_size' => array('label' => __('Heading 3 size (rem)', 'oneblink-forms'), 'type' => 'number', 'min' => 1, 'max' => 3, 'step' => 0.05),
        'heading_4_size' => array('label' => __('Heading 4 size (rem)', 'oneblink-forms'), 'type' => 'number', 'min' => 1, 'max' => 2.5, 'step' => 0.05),
        'heading_color' => array('label' => __('Heading colour', 'oneblink-forms'), 'type' => 'color'),
        'heading_weight' => array('label' => __('Heading font weight', 'oneblink-forms'), 'type' => 'select', 'options' => oneblink_forms_get_font_weight_choices()),
        'label_size' => array('label' => __('Label size (rem)', 'oneblink-forms'), 'type' => 'number', 'min' => 0.75, 'max' => 2, 'step' => 0.05),
        'label_color' => array('label' => __('Label colour', 'oneblink-forms'), 'type' => 'color'),
        'label_weight' => array('label' => __('Label font weight', 'oneblink-forms'), 'type' => 'select', 'options' => oneblink_forms_get_font_weight_choices()),
        'input_radius' => array('label' => __('Text/input border radius (px)', 'oneblink-forms'), 'type' => 'number', 'min' => 0, 'max' => 40, 'step' => 1),
        'element_spacing' => array('label' => __('Spacing between elements (px)', 'oneblink-forms'), 'type' => 'number', 'min' => 0, 'max' => 60, 'step' => 1),
        'field_padding_y' => array('label' => __('Field vertical padding (px)', 'oneblink-forms'), 'type' => 'number', 'min' => 0, 'max' => 30, 'step' => 1),
        'field_padding_x' => array('label' => __('Field horizontal padding (px)', 'oneblink-forms'), 'type' => 'number', 'min' => 0, 'max' => 30, 'step' => 1),
        'container_background' => array('label' => __('Container background', 'oneblink-forms'), 'type' => 'color'),
        'container_border_color' => array('label' => __('Container border colour', 'oneblink-forms'), 'type' => 'color'),
        'container_border_width' => array('label' => __('Container border width (px)', 'oneblink-forms'), 'type' => 'number', 'min' => 0, 'max' => 12, 'step' => 1),
        'container_border_radius' => array('label' => __('Container border radius (px)', 'oneblink-forms'), 'type' => 'number', 'min' => 0, 'max' => 40, 'step' => 1),
        'container_padding' => array('label' => __('Container padding (px)', 'oneblink-forms'), 'type' => 'number', 'min' => 0, 'max' => 60, 'step' => 1),
        'container_margin' => array('label' => __('Container margin (px)', 'oneblink-forms'), 'type' => 'number', 'min' => 0, 'max' => 60, 'step' => 1),
    );
}

function oneblink_forms_get_advanced_styling_field_definitions() {
    return array(
        'custom_css_class' => array(
            'label' => __('Additional CSS classes', 'oneblink-forms'),
            'type' => 'text',
            'description' => __('Optional space-separated classes added to the form wrapper.', 'oneblink-forms'),
        ),
        'custom_css' => array(
            'label' => __('Direct CSS', 'oneblink-forms'),
            'type' => 'textarea',
            'description' => __('Optional CSS scoped to this form instance. Use standard CSS selectors.', 'oneblink-forms'),
        ),
    );
}

function oneblink_forms_get_routing_field_definitions() {
    return array(
        'submission_redirect_url' => array(
            'label' => __('Submission redirect URL', 'oneblink-forms'),
            'type' => 'url',
        ),
        'cancel_redirect_url' => array(
            'label' => __('Cancel redirect URL', 'oneblink-forms'),
            'type' => 'url',
        ),
        'payment_receipt_url' => array(
            'label' => __('Payment receipt URL', 'oneblink-forms'),
            'type' => 'url',
        ),
        'payment_form_url' => array(
            'label' => __('Payment form URL', 'oneblink-forms'),
            'type' => 'url',
        ),
        'calendar_booking_form_url' => array(
            'label' => __('Calendar booking form URL', 'oneblink-forms'),
            'type' => 'url',
        ),
        'calendar_booking_reschedule_form_url' => array(
            'label' => __('Calendar booking reschedule form URL', 'oneblink-forms'),
            'type' => 'url',
        ),
        'calendar_booking_cancel_form_url' => array(
            'label' => __('Calendar booking cancel form URL', 'oneblink-forms'),
            'type' => 'url',
        ),
    );
}

function oneblink_forms_get_advanced_field_definitions() {
    return array(
        'forms_app_id' => array(
            'label' => __('Forms App ID', 'oneblink-forms'),
            'type' => 'number',
            'description' => __('Optional. Leave blank to use the saved OneBlink form behaviour.', 'oneblink-forms'),
        ),
        'external_id' => array(
            'label' => __('External ID', 'oneblink-forms'),
            'type' => 'text',
        ),
        'pre_fill_data' => array(
            'label' => __('Pre-fill JSON', 'oneblink-forms'),
            'type' => 'textarea',
            'description' => __('Optional JSON object. Example: {"fullname":"Jane Citizen"}', 'oneblink-forms'),
        ),
        'token' => array(
            'label' => __('Private form token', 'oneblink-forms'),
            'type' => 'textarea',
        ),
    );
}

function oneblink_forms_get_override_keys() {
    return array(
        'forms_app_id',
        'submission_redirect_url',
        'cancel_redirect_url',
        'payment_receipt_url',
        'payment_form_url',
        'calendar_booking_form_url',
        'calendar_booking_reschedule_form_url',
        'calendar_booking_cancel_form_url',
        'external_id',
        'pre_fill_data',
        'token',
        'font_family',
        'heading_1_size',
        'heading_2_size',
        'heading_3_size',
        'heading_4_size',
        'heading_color',
        'heading_weight',
        'label_size',
        'label_color',
        'label_weight',
        'input_radius',
        'element_spacing',
        'field_padding_y',
        'field_padding_x',
        'container_background',
        'container_border_color',
        'container_border_width',
        'container_border_radius',
        'container_padding',
        'container_margin',
        'custom_css_class',
        'custom_css',
    );
}

function oneblink_forms_get_meta($post_id) {
    $defaults = oneblink_forms_get_default_meta();
    $data = array();

    foreach ($defaults as $key => $default_value) {
        $value = get_post_meta($post_id, '_oneblink_' . $key, true);
        $data[$key] = ($value === '') ? $default_value : $value;
    }

    return $data;
}

function oneblink_forms_register_post_type() {
    $labels = array(
        'name' => __('OneBlink Forms', 'oneblink-forms'),
        'singular_name' => __('OneBlink Form', 'oneblink-forms'),
        'add_new' => __('Add New', 'oneblink-forms'),
        'add_new_item' => __('Add New OneBlink Form', 'oneblink-forms'),
        'edit_item' => __('Edit OneBlink Form', 'oneblink-forms'),
        'new_item' => __('New OneBlink Form', 'oneblink-forms'),
        'view_item' => __('View OneBlink Form', 'oneblink-forms'),
        'search_items' => __('Search OneBlink Forms', 'oneblink-forms'),
        'not_found' => __('No OneBlink forms found', 'oneblink-forms'),
        'not_found_in_trash' => __('No OneBlink forms found in Trash', 'oneblink-forms'),
        'menu_name' => __('OneBlink Forms', 'oneblink-forms'),
    );

    $args = array(
        'labels' => $labels,
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 26,
        'menu_icon' => 'dashicons-feedback',
        'supports' => array('title'),
        'capability_type' => 'post',
        'has_archive' => false,
        'rewrite' => false,
        'query_var' => false,
        'show_in_rest' => true,
    );

    register_post_type('oneblink_form', $args);
}
add_action('init', 'oneblink_forms_register_post_type');

function oneblink_forms_add_meta_boxes() {
    add_meta_box('oneblink_form_setup', __('Form setup', 'oneblink-forms'), 'oneblink_forms_render_setup_meta_box', 'oneblink_form', 'normal', 'high');
    add_meta_box('oneblink_form_styling', __('Styling', 'oneblink-forms'), 'oneblink_forms_render_styling_meta_box', 'oneblink_form', 'normal', 'default');
    add_meta_box('oneblink_form_routing', __('Redirects and user flow', 'oneblink-forms'), 'oneblink_forms_render_routing_meta_box', 'oneblink_form', 'normal', 'default');
    add_meta_box('oneblink_form_advanced', __('Advanced Form Options', 'oneblink-forms'), 'oneblink_forms_render_advanced_meta_box', 'oneblink_form', 'normal', 'default');
    add_meta_box('oneblink_form_advanced_styling', __('Advanced Styling Options', 'oneblink-forms'), 'oneblink_forms_render_advanced_styling_meta_box', 'oneblink_form', 'normal', 'default');
    add_meta_box('oneblink_form_shortcode', __('Embed options', 'oneblink-forms'), 'oneblink_forms_render_shortcode_meta_box', 'oneblink_form', 'side', 'high');
}
add_action('add_meta_boxes', 'oneblink_forms_add_meta_boxes');

function oneblink_forms_admin_intro() {
    echo '<div class="oneblink-admin-hero">';
    echo '<div class="oneblink-admin-hero__eyebrow">OneBlink Forms</div>';
    echo '<div class="oneblink-admin-hero__meta">Lead developer: Jay Atkins</div>';
    echo '<h2 class="oneblink-admin-hero__title">Embed and style a OneBlink form with a clean, modern dashboard</h2>';
    echo '<p class="oneblink-admin-hero__text">Create a form entry, configure your OneBlink settings, and place it anywhere on your site using the shortcode, widget, or Gutenberg block. The block also supports a live in-editor form render.</p>';
    echo '<div class="oneblink-admin-hero__chips">';
    echo '<span>Live editor preview</span>';
    echo '<span>Widget-ready</span>';
    echo '<span>Classic editor friendly</span>';
    echo '<span>Block editor support</span>';
    echo '</div>';
    echo '</div>';
}

function oneblink_forms_render_setup_meta_box($post) {
    $meta = oneblink_forms_get_meta($post->ID);
    wp_nonce_field('oneblink_forms_save_meta', 'oneblink_forms_nonce');
    oneblink_forms_admin_intro();
    ?>
    <div class="oneblink-admin-grid oneblink-admin-grid--2">
        <p>
            <label for="oneblink_form_id"><strong><?php esc_html_e('Form ID', 'oneblink-forms'); ?></strong></label>
            <input type="number" class="widefat" id="oneblink_form_id" name="oneblink_form_id" value="<?php echo esc_attr($meta['form_id']); ?>" required />
            <span class="description"><?php esc_html_e('Example: 31171', 'oneblink-forms'); ?></span>
        </p>
        <p>
            <label for="oneblink_forms_app_id"><strong><?php esc_html_e('Forms App ID', 'oneblink-forms'); ?></strong></label>
            <input type="number" class="widefat" id="oneblink_forms_app_id" name="oneblink_forms_app_id" value="<?php echo esc_attr($meta['forms_app_id']); ?>" />
            <span class="description"><?php esc_html_e('Optional. Leave blank if your embed does not need a forms app ID.', 'oneblink-forms'); ?></span>
        </p>
    </div>
    <?php
}

function oneblink_forms_render_styling_meta_box($post) {
    $meta = oneblink_forms_get_meta($post->ID);
    $fonts = oneblink_forms_get_font_choices();
    $weights = oneblink_forms_get_font_weight_choices();
    $fields = oneblink_forms_get_style_field_definitions();
    ?>
    <div class="oneblink-admin-section">
        <p class="description"><?php esc_html_e('Fine-tune typography, spacing, and the form container without touching code.', 'oneblink-forms'); ?></p>
        <div class="oneblink-admin-grid oneblink-admin-grid--2">
            <?php foreach ($fields as $key => $field) : ?>
                <div class="oneblink-admin-card-field">
                    <label for="oneblink_<?php echo esc_attr($key); ?>"><strong><?php echo esc_html($field['label']); ?></strong></label>
                    <?php if ($field['type'] === 'select') : ?>
                        <?php $options = !empty($field['options']) ? $field['options'] : $fonts; ?>
                        <select class="widefat" id="oneblink_<?php echo esc_attr($key); ?>" name="oneblink_<?php echo esc_attr($key); ?>">
                            <?php foreach ($options as $value => $label) : ?>
                                <option value="<?php echo esc_attr($value); ?>" <?php selected($meta[$key], $value); ?>><?php echo esc_html($label); ?></option>
                            <?php endforeach; ?>
                        </select>
                    <?php elseif ($field['type'] === 'color') : ?>
                        <div class="oneblink-admin-color-row">
                            <input type="color" class="oneblink-admin-color" id="oneblink_<?php echo esc_attr($key); ?>_picker" data-sync-target="#oneblink_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($meta[$key]); ?>" />
                            <input type="text" class="widefat oneblink-admin-color-text" id="oneblink_<?php echo esc_attr($key); ?>" data-sync-target="#oneblink_<?php echo esc_attr($key); ?>_picker" name="oneblink_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($meta[$key]); ?>" pattern="^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$" />
                        </div>
                    <?php else : ?>
                        <input type="number" class="widefat" id="oneblink_<?php echo esc_attr($key); ?>" name="oneblink_<?php echo esc_attr($key); ?>" min="<?php echo esc_attr($field['min']); ?>" max="<?php echo esc_attr($field['max']); ?>" step="<?php echo esc_attr($field['step']); ?>" value="<?php echo esc_attr($meta[$key]); ?>" />
                    <?php endif; ?>
                    <?php if (!empty($field['description'])) : ?><span class="description"><?php echo esc_html($field['description']); ?></span><?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
}

function oneblink_forms_render_routing_meta_box($post) {
    $meta = oneblink_forms_get_meta($post->ID);
    $fields = oneblink_forms_get_routing_field_definitions();

    echo '<div class="oneblink-admin-grid">';
    foreach ($fields as $key => $field) {
        echo '<p>';
        echo '<label for="oneblink_' . esc_attr($key) . '"><strong>' . esc_html($field['label']) . '</strong></label>';
        echo '<input type="url" class="widefat" id="oneblink_' . esc_attr($key) . '" name="oneblink_' . esc_attr($key) . '" value="' . esc_attr($meta[$key]) . '" />';
        echo '</p>';
    }
    echo '</div>';
}

function oneblink_forms_render_advanced_meta_box($post) {
    $meta = oneblink_forms_get_meta($post->ID);
    $fields = oneblink_forms_get_advanced_field_definitions();
    ?>
    <div class="oneblink-admin-grid">
        <?php foreach ($fields as $key => $field) : ?>
            <p>
                <label for="oneblink_<?php echo esc_attr($key); ?>"><strong><?php echo esc_html($field['label']); ?></strong></label>
                <?php if ($field['type'] === 'textarea') : ?>
                    <textarea class="widefat" rows="6" id="oneblink_<?php echo esc_attr($key); ?>" name="oneblink_<?php echo esc_attr($key); ?>"><?php echo esc_textarea($meta[$key]); ?></textarea>
                <?php else : ?>
                    <input type="<?php echo esc_attr($field['type']); ?>" class="widefat" id="oneblink_<?php echo esc_attr($key); ?>" name="oneblink_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($meta[$key]); ?>" />
                <?php endif; ?>
                <?php if (!empty($field['description'])) : ?>
                    <span class="description"><?php echo esc_html($field['description']); ?></span>
                <?php endif; ?>
            </p>
        <?php endforeach; ?>
    </div>
    <?php
}

function oneblink_forms_render_advanced_styling_meta_box($post) {
    $meta = oneblink_forms_get_meta($post->ID);
    $fields = oneblink_forms_get_advanced_styling_field_definitions();
    ?>
    <div class="oneblink-admin-grid">
        <?php foreach ($fields as $key => $field) : ?>
            <p>
                <label for="oneblink_<?php echo esc_attr($key); ?>"><strong><?php echo esc_html($field['label']); ?></strong></label>
                <?php if ($field['type'] === 'textarea') : ?>
                    <textarea class="widefat" rows="8" id="oneblink_<?php echo esc_attr($key); ?>" name="oneblink_<?php echo esc_attr($key); ?>"><?php echo esc_textarea($meta[$key]); ?></textarea>
                <?php else : ?>
                    <input type="text" class="widefat" id="oneblink_<?php echo esc_attr($key); ?>" name="oneblink_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($meta[$key]); ?>" />
                <?php endif; ?>
                <?php if (!empty($field['description'])) : ?><span class="description"><?php echo esc_html($field['description']); ?></span><?php endif; ?>
            </p>
        <?php endforeach; ?>
    </div>
    <?php
}

function oneblink_forms_render_shortcode_meta_box($post) {
    if (!$post->ID) {
        echo '<p>' . esc_html__('Publish this form to generate the shortcode.', 'oneblink-forms') . '</p>';
        return;
    }

    $shortcode = '[oneblink_form id="' . intval($post->ID) . '"]';
    echo '<p>' . esc_html__('Place this shortcode in any page, post, classic editor area, widget, or template content area.', 'oneblink-forms') . '</p>';
    echo '<input type="text" class="widefat code" readonly value="' . esc_attr($shortcode) . '" onclick="this.select();" />';
    echo '<p style="margin-top:12px;">' . esc_html__('Or use the OneBlink Form widget or Gutenberg block for a no-code placement option.', 'oneblink-forms') . '</p>';
}

function oneblink_forms_sanitize_json($value) {
    $value = trim((string) $value);
    if ($value === '') {
        return '';
    }

    json_decode($value, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        return '';
    }

    return $value;
}

function oneblink_forms_sanitize_numeric_string($raw_value, $default_value, $minimum, $maximum, $allow_blank) {
    if ($raw_value === '' || $raw_value === null) {
        return $allow_blank ? '' : (string) $default_value;
    }

    $number = floatval($raw_value);
    $number = max($minimum, min($maximum, $number));
    return (string) $number;
}

function oneblink_forms_sanitize_value_by_key($key, $raw_value, $default_value, $allow_blank) {
    $raw_value = is_string($raw_value) ? trim($raw_value) : $raw_value;

    switch ($key) {
        case 'form_id':
        case 'forms_app_id':
            if ($raw_value === '' || $raw_value === null) {
                return $allow_blank ? '' : '';
            }
            return absint($raw_value);
        case 'heading_1_size':
            return oneblink_forms_sanitize_numeric_string($raw_value, $default_value, 1, 4, $allow_blank);
        case 'heading_2_size':
            return oneblink_forms_sanitize_numeric_string($raw_value, $default_value, 1, 3.5, $allow_blank);
        case 'heading_3_size':
            return oneblink_forms_sanitize_numeric_string($raw_value, $default_value, 1, 3, $allow_blank);
        case 'heading_4_size':
            return oneblink_forms_sanitize_numeric_string($raw_value, $default_value, 1, 2.5, $allow_blank);
        case 'label_size':
            return oneblink_forms_sanitize_numeric_string($raw_value, $default_value, 0.75, 2, $allow_blank);
        case 'heading_weight':
        case 'label_weight':
            $weights = oneblink_forms_get_font_weight_choices();
            if ($raw_value === '' || $raw_value === null) {
                return $allow_blank ? '' : $default_value;
            }
            $raw_value = (string) $raw_value;
            return isset($weights[$raw_value]) ? $raw_value : ($allow_blank ? '' : $default_value);
        case 'heading_color':
        case 'label_color':
        case 'container_background':
        case 'container_border_color':
            if ($raw_value === '' || $raw_value === null) {
                return $allow_blank ? '' : $default_value;
            }
            $value = sanitize_hex_color($raw_value);
            return $value ? $value : ($allow_blank ? '' : $default_value);
        case 'input_radius':
            if ($raw_value === '' || $raw_value === null) {
                return $allow_blank ? '' : (string) $default_value;
            }
            return (string) max(0, min(40, intval($raw_value)));
        case 'element_spacing':
            return oneblink_forms_sanitize_numeric_string($raw_value, $default_value, 0, 60, $allow_blank);
        case 'field_padding_y':
        case 'field_padding_x':
            return oneblink_forms_sanitize_numeric_string($raw_value, $default_value, 0, 30, $allow_blank);
        case 'container_border_width':
            return oneblink_forms_sanitize_numeric_string($raw_value, $default_value, 0, 12, $allow_blank);
        case 'container_border_radius':
            return oneblink_forms_sanitize_numeric_string($raw_value, $default_value, 0, 40, $allow_blank);
        case 'container_padding':
        case 'container_margin':
            return oneblink_forms_sanitize_numeric_string($raw_value, $default_value, 0, 60, $allow_blank);
        case 'pre_fill_data':
            return oneblink_forms_sanitize_json($raw_value);
        case 'font_family':
            if ($raw_value === '' || $raw_value === null) {
                return $allow_blank ? '' : $default_value;
            }
            $fonts = oneblink_forms_get_font_choices();
            return isset($fonts[$raw_value]) ? $raw_value : ($allow_blank ? '' : $default_value);
        case 'submission_redirect_url':
        case 'cancel_redirect_url':
        case 'payment_receipt_url':
        case 'payment_form_url':
        case 'calendar_booking_form_url':
        case 'calendar_booking_reschedule_form_url':
        case 'calendar_booking_cancel_form_url':
            return ($raw_value === '' || $raw_value === null) ? '' : esc_url_raw($raw_value);
        case 'external_id':
            return ($raw_value === '' || $raw_value === null) ? '' : sanitize_text_field($raw_value);
        case 'token':
            return ($raw_value === '' || $raw_value === null) ? '' : sanitize_textarea_field($raw_value);
        case 'custom_css_class':
            return ($raw_value === '' || $raw_value === null) ? '' : sanitize_text_field($raw_value);
        case 'custom_css':
            return ($raw_value === '' || $raw_value === null) ? '' : wp_strip_all_tags($raw_value);
        default:
            return ($raw_value === '' || $raw_value === null) ? '' : sanitize_textarea_field($raw_value);
    }
}

function oneblink_forms_sanitize_overrides($values) {
    $defaults = oneblink_forms_get_default_meta();
    $clean = array();

    foreach (oneblink_forms_get_override_keys() as $key) {
        $raw_value = isset($values[$key]) ? $values[$key] : '';
        $clean[$key] = oneblink_forms_sanitize_value_by_key($key, $raw_value, $defaults[$key], true);
    }

    return $clean;
}

function oneblink_forms_save_post($post_id) {
    if (!isset($_POST['oneblink_forms_nonce']) || !wp_verify_nonce($_POST['oneblink_forms_nonce'], 'oneblink_forms_save_meta')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!isset($_POST['post_type']) || $_POST['post_type'] !== 'oneblink_form') {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $defaults = oneblink_forms_get_default_meta();

    foreach ($defaults as $key => $default_value) {
        $field_name = 'oneblink_' . $key;
        $raw_value = isset($_POST[$field_name]) ? wp_unslash($_POST[$field_name]) : '';
        $value = oneblink_forms_sanitize_value_by_key($key, $raw_value, $default_value, false);
        update_post_meta($post_id, '_oneblink_' . $key, $value);
    }
}
add_action('save_post', 'oneblink_forms_save_post');

function oneblink_forms_register_shared_assets() {
    wp_register_style('oneblink-forms-admin', ONEBLINK_FORMS_PLUGIN_URL . 'assets/css/admin.css', array(), ONEBLINK_FORMS_VERSION);
    wp_register_style('oneblink-forms-frontend', ONEBLINK_FORMS_PLUGIN_URL . 'assets/css/frontend.css', array(), ONEBLINK_FORMS_VERSION);
    wp_register_style('oneblink-forms-block-editor', ONEBLINK_FORMS_PLUGIN_URL . 'assets/css/block-editor.css', array('wp-edit-blocks'), ONEBLINK_FORMS_VERSION);
    wp_register_script('oneblink-forms-admin', ONEBLINK_FORMS_PLUGIN_URL . 'assets/js/admin.js', array('jquery'), ONEBLINK_FORMS_VERSION, true);
}
add_action('init', 'oneblink_forms_register_shared_assets');

function oneblink_forms_admin_assets() {
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen || $screen->post_type !== 'oneblink_form') {
        return;
    }

    wp_enqueue_style('oneblink-forms-admin');
    wp_enqueue_script('oneblink-forms-admin');
}
add_action('admin_enqueue_scripts', 'oneblink_forms_admin_assets');

function oneblink_forms_get_merged_meta($post_id, $overrides) {
    $meta = oneblink_forms_get_meta($post_id);
    $clean_overrides = oneblink_forms_sanitize_overrides(is_array($overrides) ? $overrides : array());

    foreach ($clean_overrides as $key => $value) {
        if ($value === '' || $value === null) {
            continue;
        }
        $meta[$key] = $value;
    }

    return $meta;
}

function oneblink_forms_build_render_config_from_meta($meta, $selector) {
    $config = array(
        'selector' => $selector,
        'formId' => intval($meta['form_id']),
    );

    if (!empty($meta['forms_app_id'])) {
        $config['formsAppId'] = intval($meta['forms_app_id']);
    }

    $string_keys = array(
        'submission_redirect_url' => 'submissionRedirectUrl',
        'cancel_redirect_url' => 'cancelRedirectUrl',
        'payment_receipt_url' => 'paymentReceiptUrl',
        'payment_form_url' => 'paymentFormUrl',
        'calendar_booking_form_url' => 'calendarBookingFormUrl',
        'calendar_booking_reschedule_form_url' => 'calendarBookingRescheduleFormUrl',
        'calendar_booking_cancel_form_url' => 'calendarBookingCancelFormUrl',
        'external_id' => 'externalId',
        'token' => 'token',
    );

    foreach ($string_keys as $meta_key => $config_key) {
        if (!empty($meta[$meta_key])) {
            $config[$config_key] = $meta[$meta_key];
        }
    }

    if (!empty($meta['pre_fill_data'])) {
        $decoded = json_decode($meta['pre_fill_data'], true);
        if (is_array($decoded)) {
            $config['preFillData'] = $decoded;
        }
    }

    return $config;
}

function oneblink_forms_enqueue_front_assets($font_family) {
    wp_enqueue_style('oneblink-material-icons', 'https://fonts.googleapis.com/icon?family=Material+Icons', array(), null);
    wp_enqueue_script('oneblink-forms-cdn', ONEBLINK_FORMS_CDN_URL, array(), null, true);
    wp_enqueue_style('oneblink-forms-frontend');

    $font_slug = str_replace(' ', '+', trim($font_family));
    if ($font_slug !== '') {
        wp_enqueue_style('oneblink-google-font-' . sanitize_key($font_family), 'https://fonts.googleapis.com/css2?family=' . rawurlencode($font_slug) . ':wght@400;500;600;700&display=swap', array(), null);
    }
}

function oneblink_forms_render_embed($post_id, $overrides, $instance_suffix) {
    $post_id = absint($post_id);
    if (!$post_id || get_post_type($post_id) !== 'oneblink_form') {
        return '';
    }

    $meta = oneblink_forms_get_merged_meta($post_id, $overrides);
    if (empty($meta['form_id'])) {
        return '';
    }

    oneblink_forms_enqueue_front_assets($meta['font_family']);

    $selector_id = 'oneblink-form-' . $post_id . '-' . preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $instance_suffix);
    $wrapper_id = 'oneblink-wrap-' . $post_id . '-' . preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $instance_suffix);
    $config = oneblink_forms_build_render_config_from_meta($meta, '#' . $selector_id);

    $css_vars = array(
        '--obf-font-family:' . $meta['font_family'] . ', Arial, sans-serif',
        '--obf-h1-size:' . $meta['heading_1_size'] . 'rem',
        '--obf-h2-size:' . $meta['heading_2_size'] . 'rem',
        '--obf-h3-size:' . $meta['heading_3_size'] . 'rem',
        '--obf-h4-size:' . $meta['heading_4_size'] . 'rem',
        '--obf-heading-color:' . $meta['heading_color'],
        '--obf-heading-weight:' . $meta['heading_weight'],
        '--obf-label-size:' . $meta['label_size'] . 'rem',
        '--obf-label-color:' . $meta['label_color'],
        '--obf-label-weight:' . $meta['label_weight'],
        '--obf-input-radius:' . $meta['input_radius'] . 'px',
        '--obf-element-spacing:' . $meta['element_spacing'] . 'px',
        '--obf-field-padding-y:' . $meta['field_padding_y'] . 'px',
        '--obf-field-padding-x:' . $meta['field_padding_x'] . 'px',
        '--obf-container-background:' . $meta['container_background'],
        '--obf-container-border-color:' . $meta['container_border_color'],
        '--obf-container-border-width:' . $meta['container_border_width'] . 'px',
        '--obf-container-border-radius:' . $meta['container_border_radius'] . 'px',
        '--obf-container-padding:' . $meta['container_padding'] . 'px',
        '--obf-container-margin:' . $meta['container_margin'] . 'px',
    );
    $custom_class = trim((string) $meta['custom_css_class']);

    ob_start();
    ?>
    <div id="<?php echo esc_attr($wrapper_id); ?>" class="oneblink-forms-embed <?php echo esc_attr($custom_class); ?>" style="<?php echo esc_attr(implode(';', $css_vars)); ?>">
        <div id="<?php echo esc_attr($selector_id); ?>"></div>
    </div>
    <?php if (!empty($meta['custom_css'])) : ?>
    <style type="text/css"><?php echo $meta['custom_css']; ?></style>
    <?php endif; ?>
    <script type="text/javascript">
    (function() {
        var renderOneBlinkForm = function() {
            if (!window.OneBlinkForms || !window.OneBlinkForms.render) {
                return;
            }
            window.OneBlinkForms.render(<?php echo wp_json_encode($config); ?>);
        };

        if (document.readyState === 'complete') {
            renderOneBlinkForm();
        } else {
            window.addEventListener('load', renderOneBlinkForm);
        }
    })();
    </script>
    <?php
    return ob_get_clean();
}

function oneblink_forms_render_shortcode($atts) {
    $atts = shortcode_atts(array(
        'id' => 0,
    ), $atts, 'oneblink_form');

    return oneblink_forms_render_embed(absint($atts['id']), array(), uniqid('shortcode-', true));
}
add_shortcode('oneblink_form', 'oneblink_forms_render_shortcode');

function oneblink_forms_get_forms_for_choices() {
    $posts = get_posts(array(
        'post_type' => 'oneblink_form',
        'posts_per_page' => -1,
        'orderby' => 'title',
        'order' => 'ASC',
        'post_status' => array('publish', 'draft', 'pending', 'future', 'private'),
    ));

    $choices = array();
    foreach ($posts as $post) {
        $choices[] = array(
            'value' => (int) $post->ID,
            'label' => $post->post_title ? $post->post_title : sprintf(__('Form #%d', 'oneblink-forms'), $post->ID),
        );
    }

    return $choices;
}

function oneblink_forms_get_forms_for_block_data() {
    $posts = get_posts(array(
        'post_type' => 'oneblink_form',
        'posts_per_page' => -1,
        'orderby' => 'title',
        'order' => 'ASC',
        'post_status' => array('publish', 'draft', 'pending', 'future', 'private'),
    ));

    $forms = array();
    $forms_by_id = array();

    foreach ($posts as $post) {
        $label = $post->post_title ? $post->post_title : sprintf(__('Form #%d', 'oneblink-forms'), $post->ID);
        $forms[] = array(
            'value' => (int) $post->ID,
            'label' => $label,
        );
        $forms_by_id[(string) $post->ID] = array(
            'value' => (int) $post->ID,
            'label' => $label,
            'meta' => oneblink_forms_get_meta($post->ID),
        );
    }

    return array(
        'forms' => $forms,
        'formsById' => $forms_by_id,
    );
}

require_once ONEBLINK_FORMS_PLUGIN_DIR . 'includes/class-oneblink-forms-widget.php';

function oneblink_forms_register_widget() {
    if (class_exists('WP_Widget')) {
        register_widget('OneBlink_Forms_Widget');
    }
}
add_action('widgets_init', 'oneblink_forms_register_widget');

function oneblink_forms_get_block_attribute_schema() {
    return array(
        'selectedFormId' => array('type' => 'number', 'default' => 0),
        'formsAppId' => array('type' => 'string', 'default' => ''),
        'submissionRedirectUrl' => array('type' => 'string', 'default' => ''),
        'cancelRedirectUrl' => array('type' => 'string', 'default' => ''),
        'paymentReceiptUrl' => array('type' => 'string', 'default' => ''),
        'paymentFormUrl' => array('type' => 'string', 'default' => ''),
        'calendarBookingFormUrl' => array('type' => 'string', 'default' => ''),
        'calendarBookingRescheduleFormUrl' => array('type' => 'string', 'default' => ''),
        'calendarBookingCancelFormUrl' => array('type' => 'string', 'default' => ''),
        'externalId' => array('type' => 'string', 'default' => ''),
        'preFillData' => array('type' => 'string', 'default' => ''),
        'token' => array('type' => 'string', 'default' => ''),
        'fontFamily' => array('type' => 'string', 'default' => ''),
        'heading1Size' => array('type' => 'string', 'default' => ''),
        'heading2Size' => array('type' => 'string', 'default' => ''),
        'heading3Size' => array('type' => 'string', 'default' => ''),
        'heading4Size' => array('type' => 'string', 'default' => ''),
        'headingColor' => array('type' => 'string', 'default' => ''),
        'headingWeight' => array('type' => 'string', 'default' => ''),
        'labelSize' => array('type' => 'string', 'default' => ''),
        'labelColor' => array('type' => 'string', 'default' => ''),
        'labelWeight' => array('type' => 'string', 'default' => ''),
        'inputRadius' => array('type' => 'string', 'default' => ''),
        'elementSpacing' => array('type' => 'string', 'default' => ''),
        'fieldPaddingY' => array('type' => 'string', 'default' => ''),
        'fieldPaddingX' => array('type' => 'string', 'default' => ''),
        'containerBackground' => array('type' => 'string', 'default' => ''),
        'containerBorderColor' => array('type' => 'string', 'default' => ''),
        'containerBorderWidth' => array('type' => 'string', 'default' => ''),
        'containerBorderRadius' => array('type' => 'string', 'default' => ''),
        'containerPadding' => array('type' => 'string', 'default' => ''),
        'containerMargin' => array('type' => 'string', 'default' => ''),
        'customCssClass' => array('type' => 'string', 'default' => ''),
        'customCss' => array('type' => 'string', 'default' => ''),
    );
}

function oneblink_forms_get_overrides_from_block_attributes($attributes) {
    return oneblink_forms_sanitize_overrides(array(
        'forms_app_id' => isset($attributes['formsAppId']) ? $attributes['formsAppId'] : '',
        'submission_redirect_url' => isset($attributes['submissionRedirectUrl']) ? $attributes['submissionRedirectUrl'] : '',
        'cancel_redirect_url' => isset($attributes['cancelRedirectUrl']) ? $attributes['cancelRedirectUrl'] : '',
        'payment_receipt_url' => isset($attributes['paymentReceiptUrl']) ? $attributes['paymentReceiptUrl'] : '',
        'payment_form_url' => isset($attributes['paymentFormUrl']) ? $attributes['paymentFormUrl'] : '',
        'calendar_booking_form_url' => isset($attributes['calendarBookingFormUrl']) ? $attributes['calendarBookingFormUrl'] : '',
        'calendar_booking_reschedule_form_url' => isset($attributes['calendarBookingRescheduleFormUrl']) ? $attributes['calendarBookingRescheduleFormUrl'] : '',
        'calendar_booking_cancel_form_url' => isset($attributes['calendarBookingCancelFormUrl']) ? $attributes['calendarBookingCancelFormUrl'] : '',
        'external_id' => isset($attributes['externalId']) ? $attributes['externalId'] : '',
        'pre_fill_data' => isset($attributes['preFillData']) ? $attributes['preFillData'] : '',
        'token' => isset($attributes['token']) ? $attributes['token'] : '',
        'font_family' => isset($attributes['fontFamily']) ? $attributes['fontFamily'] : '',
        'heading_1_size' => isset($attributes['heading1Size']) ? $attributes['heading1Size'] : '',
        'heading_2_size' => isset($attributes['heading2Size']) ? $attributes['heading2Size'] : '',
        'heading_3_size' => isset($attributes['heading3Size']) ? $attributes['heading3Size'] : '',
        'heading_4_size' => isset($attributes['heading4Size']) ? $attributes['heading4Size'] : '',
        'heading_color' => isset($attributes['headingColor']) ? $attributes['headingColor'] : '',
        'heading_weight' => isset($attributes['headingWeight']) ? $attributes['headingWeight'] : '',
        'label_size' => isset($attributes['labelSize']) ? $attributes['labelSize'] : '',
        'label_color' => isset($attributes['labelColor']) ? $attributes['labelColor'] : '',
        'label_weight' => isset($attributes['labelWeight']) ? $attributes['labelWeight'] : '',
        'input_radius' => isset($attributes['inputRadius']) ? $attributes['inputRadius'] : '',
        'element_spacing' => isset($attributes['elementSpacing']) ? $attributes['elementSpacing'] : '',
        'field_padding_y' => isset($attributes['fieldPaddingY']) ? $attributes['fieldPaddingY'] : '',
        'field_padding_x' => isset($attributes['fieldPaddingX']) ? $attributes['fieldPaddingX'] : '',
        'container_background' => isset($attributes['containerBackground']) ? $attributes['containerBackground'] : '',
        'container_border_color' => isset($attributes['containerBorderColor']) ? $attributes['containerBorderColor'] : '',
        'container_border_width' => isset($attributes['containerBorderWidth']) ? $attributes['containerBorderWidth'] : '',
        'container_border_radius' => isset($attributes['containerBorderRadius']) ? $attributes['containerBorderRadius'] : '',
        'container_padding' => isset($attributes['containerPadding']) ? $attributes['containerPadding'] : '',
        'container_margin' => isset($attributes['containerMargin']) ? $attributes['containerMargin'] : '',
        'custom_css_class' => isset($attributes['customCssClass']) ? $attributes['customCssClass'] : '',
        'custom_css' => isset($attributes['customCss']) ? $attributes['customCss'] : '',
    ));
}

function oneblink_forms_render_block($attributes) {
    $post_id = isset($attributes['selectedFormId']) ? absint($attributes['selectedFormId']) : 0;
    if (!$post_id) {
        return '';
    }

    $overrides = oneblink_forms_get_overrides_from_block_attributes($attributes);
    return oneblink_forms_render_embed($post_id, $overrides, uniqid('block-', true));
}

function oneblink_forms_register_block() {
    if (!function_exists('register_block_type')) {
        return;
    }

    $block_script_dependencies = array('wp-blocks', 'wp-element', 'wp-components', 'wp-i18n');
    if (wp_script_is('wp-block-editor', 'registered')) {
        $block_script_dependencies[] = 'wp-block-editor';
    } else {
        $block_script_dependencies[] = 'wp-editor';
    }

    wp_register_script(
        'oneblink-forms-block',
        ONEBLINK_FORMS_PLUGIN_URL . 'assets/js/block.js',
        $block_script_dependencies,
        ONEBLINK_FORMS_VERSION,
        true
    );

    $forms_data = oneblink_forms_get_forms_for_block_data();

    wp_localize_script('oneblink-forms-block', 'OneBlinkFormsBlockData', array(
        'fonts' => oneblink_forms_get_font_choices(),
        'forms' => $forms_data['forms'],
        'formsById' => $forms_data['formsById'],
        'defaults' => oneblink_forms_get_default_meta(),
        'cdnUrl' => ONEBLINK_FORMS_CDN_URL,
        'iconUrl' => ONEBLINK_FORMS_PLUGIN_URL . 'assets/images/oneblink-icon.png',
    ));

    register_block_type('oneblink/forms', array(
        'editor_script' => 'oneblink-forms-block',
        'editor_style' => 'oneblink-forms-block-editor',
        'render_callback' => 'oneblink_forms_render_block',
        'attributes' => oneblink_forms_get_block_attribute_schema(),
    ));
}
add_action('init', 'oneblink_forms_register_block');

function oneblink_forms_block_editor_assets() {
    if (!function_exists('register_block_type')) {
        return;
    }

    wp_enqueue_style('oneblink-forms-frontend');
}
add_action('enqueue_block_editor_assets', 'oneblink_forms_block_editor_assets');

add_filter('widget_text', 'do_shortcode');
add_filter('widget_text_content', 'do_shortcode');

function oneblink_forms_filter_updated_messages($messages) {
    $messages['oneblink_form'] = array(
        0 => '',
        1 => __('OneBlink form updated.', 'oneblink-forms'),
        6 => __('OneBlink form published.', 'oneblink-forms'),
        7 => __('OneBlink form saved.', 'oneblink-forms'),
    );
    return $messages;
}
add_filter('post_updated_messages', 'oneblink_forms_filter_updated_messages');

function oneblink_forms_add_help_text() {
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen || $screen->post_type !== 'oneblink_form') {
        return;
    }

    $screen->add_help_tab(array(
        'id' => 'oneblink_forms_help',
        'title' => __('How to use', 'oneblink-forms'),
        'content' => '<p>' . esc_html__('Create a OneBlink Form entry, publish it, then place it using the shortcode, widget, or Gutenberg block. The Gutenberg block renders the form inside the editor canvas for a true placement preview.', 'oneblink-forms') . '</p>',
    ));
}
add_action('current_screen', 'oneblink_forms_add_help_text');

function oneblink_forms_activate() {
    oneblink_forms_register_post_type();
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'oneblink_forms_activate');

function oneblink_forms_deactivate() {
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'oneblink_forms_deactivate');
