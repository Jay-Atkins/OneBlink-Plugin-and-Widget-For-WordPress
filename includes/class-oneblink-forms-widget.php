<?php

if (!defined('ABSPATH')) {
    exit;
}

class OneBlink_Forms_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct(
            'oneblink_forms_widget',
            __('OneBlink Form', 'oneblink-forms'),
            array(
                'classname' => 'oneblink_forms_widget',
                'description' => __('Embed and style a OneBlink form with clean, modern controls.', 'oneblink-forms'),
            )
        );
    }

    public function widget($args, $instance) {
        $title = isset($instance['title']) ? $instance['title'] : '';
        $form_post_id = isset($instance['form_post_id']) ? absint($instance['form_post_id']) : 0;

        echo $args['before_widget'];

        if ($title !== '') {
            echo $args['before_title'] . esc_html($title) . $args['after_title'];
        }

        if ($form_post_id) {
            $overrides = oneblink_forms_sanitize_overrides($instance);
            echo oneblink_forms_render_embed($form_post_id, $overrides, uniqid('widget-', true));
        }

        echo $args['after_widget'];
    }

    public function form($instance) {
        $defaults = array(
            'title' => '',
            'form_post_id' => 0,
        );

        foreach (oneblink_forms_get_override_keys() as $key) {
            $defaults[$key] = '';
        }

        $instance = wp_parse_args((array) $instance, $defaults);
        $forms = oneblink_forms_get_forms_for_choices();
        $fonts = oneblink_forms_get_font_choices();
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title', 'oneblink-forms'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($instance['title']); ?>" />
        </p>

        <p>
            <label for="<?php echo esc_attr($this->get_field_id('form_post_id')); ?>"><?php esc_html_e('Saved OneBlink form', 'oneblink-forms'); ?></label>
            <select class="widefat" id="<?php echo esc_attr($this->get_field_id('form_post_id')); ?>" name="<?php echo esc_attr($this->get_field_name('form_post_id')); ?>">
                <option value="0"><?php esc_html_e('-- Select --', 'oneblink-forms'); ?></option>
                <?php foreach ($forms as $form) : ?>
                    <option value="<?php echo esc_attr($form['value']); ?>" <?php selected($instance['form_post_id'], $form['value']); ?>><?php echo esc_html($form['label']); ?></option>
                <?php endforeach; ?>
            </select>
        </p>

        <p><strong><?php esc_html_e('Styling', 'oneblink-forms'); ?></strong><br /><?php esc_html_e('Leave blank to inherit from the saved form.', 'oneblink-forms'); ?></p>
        <?php foreach (oneblink_forms_get_style_field_definitions() as $key => $field) : ?>
            <p>
                <label for="<?php echo esc_attr($this->get_field_id($key)); ?>"><?php echo esc_html($field['label']); ?></label>
                <?php if ($field['type'] === 'select') : ?>
                    <?php $options = !empty($field['options']) ? $field['options'] : $fonts; ?>
                    <select class="widefat" id="<?php echo esc_attr($this->get_field_id($key)); ?>" name="<?php echo esc_attr($this->get_field_name($key)); ?>">
                        <option value=""><?php esc_html_e('Use saved form setting', 'oneblink-forms'); ?></option>
                        <?php foreach ($options as $value => $label) : ?>
                            <option value="<?php echo esc_attr($value); ?>" <?php selected($instance[$key], $value); ?>><?php echo esc_html($label); ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php elseif ($field['type'] === 'color') : ?>
                    <input class="widefat" id="<?php echo esc_attr($this->get_field_id($key)); ?>" name="<?php echo esc_attr($this->get_field_name($key)); ?>" type="text" value="<?php echo esc_attr($instance[$key]); ?>" placeholder="#17094F" />
                <?php else : ?>
                    <input class="widefat" id="<?php echo esc_attr($this->get_field_id($key)); ?>" name="<?php echo esc_attr($this->get_field_name($key)); ?>" type="number" min="<?php echo esc_attr($field['min']); ?>" max="<?php echo esc_attr($field['max']); ?>" step="<?php echo esc_attr($field['step']); ?>" value="<?php echo esc_attr($instance[$key]); ?>" />
                <?php endif; ?>
            </p>
        <?php endforeach; ?>

        <p><strong><?php esc_html_e('Advanced Form Options', 'oneblink-forms'); ?></strong><br /><?php esc_html_e('Leave blank to inherit from the saved form.', 'oneblink-forms'); ?></p>
        <?php foreach (oneblink_forms_get_routing_field_definitions() as $key => $field) : ?>
            <p>
                <label for="<?php echo esc_attr($this->get_field_id($key)); ?>"><?php echo esc_html($field['label']); ?></label>
                <input class="widefat" id="<?php echo esc_attr($this->get_field_id($key)); ?>" name="<?php echo esc_attr($this->get_field_name($key)); ?>" type="url" value="<?php echo esc_attr($instance[$key]); ?>" />
            </p>
        <?php endforeach; ?>

        <?php foreach (oneblink_forms_get_advanced_field_definitions() as $key => $field) : ?>
            <p>
                <label for="<?php echo esc_attr($this->get_field_id($key)); ?>"><?php echo esc_html($field['label']); ?></label>
                <?php if ($field['type'] === 'textarea') : ?>
                    <textarea class="widefat" rows="4" id="<?php echo esc_attr($this->get_field_id($key)); ?>" name="<?php echo esc_attr($this->get_field_name($key)); ?>"><?php echo esc_textarea($instance[$key]); ?></textarea>
                <?php else : ?>
                    <input class="widefat" id="<?php echo esc_attr($this->get_field_id($key)); ?>" name="<?php echo esc_attr($this->get_field_name($key)); ?>" type="<?php echo esc_attr($field['type']); ?>" value="<?php echo esc_attr($instance[$key]); ?>" />
                <?php endif; ?>
                <?php if (!empty($field['description'])) : ?>
                    <small style="display:block;margin-top:4px;"><?php echo esc_html($field['description']); ?></small>
                <?php endif; ?>
            </p>
        <?php endforeach; ?>

        <p><strong><?php esc_html_e('Advanced Styling Options', 'oneblink-forms'); ?></strong><br /><?php esc_html_e('Leave blank to inherit from the saved form.', 'oneblink-forms'); ?></p>
        <?php foreach (oneblink_forms_get_advanced_styling_field_definitions() as $key => $field) : ?>
            <p>
                <label for="<?php echo esc_attr($this->get_field_id($key)); ?>"><?php echo esc_html($field['label']); ?></label>
                <?php if ($field['type'] === 'textarea') : ?>
                    <textarea class="widefat" rows="4" id="<?php echo esc_attr($this->get_field_id($key)); ?>" name="<?php echo esc_attr($this->get_field_name($key)); ?>"><?php echo esc_textarea($instance[$key]); ?></textarea>
                <?php else : ?>
                    <input class="widefat" id="<?php echo esc_attr($this->get_field_id($key)); ?>" name="<?php echo esc_attr($this->get_field_name($key)); ?>" type="text" value="<?php echo esc_attr($instance[$key]); ?>" />
                <?php endif; ?>
                <?php if (!empty($field['description'])) : ?><small style="display:block;margin-top:4px;"><?php echo esc_html($field['description']); ?></small><?php endif; ?>
            </p>
        <?php endforeach; ?>
        <?php
    }

    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = isset($new_instance['title']) ? sanitize_text_field($new_instance['title']) : '';
        $instance['form_post_id'] = isset($new_instance['form_post_id']) ? absint($new_instance['form_post_id']) : 0;

        $clean_overrides = oneblink_forms_sanitize_overrides($new_instance);
        foreach ($clean_overrides as $key => $value) {
            $instance[$key] = $value;
        }

        return $instance;
    }
}
