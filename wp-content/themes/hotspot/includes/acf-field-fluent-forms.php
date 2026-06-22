<?php
/**
 * Custom ACF/SCF Field Type for Fluent Forms (Theme Fallback)
 */

defined('ABSPATH') || exit;

// Prevent duplicate class definition and ensure ACF/SCF is active
if ( ! class_exists('acf_field_fluent_forms') && class_exists('acf_field') ) {
    class acf_field_fluent_forms extends acf_field {

        public function __construct() {
            // Unique identifier for the field type
            $this->name = 'fluent_forms';
            
            // Label displayed in the field picker
            $this->label = __('Fluent Forms', 'fluent-forms-addon-settings');
            
            // Field category grouping
            $this->category = 'choice';
            
            // Default configuration options
            $this->defaults = array(
                'allow_null'    => 0,
                'multiple'      => 0,
                'return_format' => 'id',
            );
            
            parent::__construct();
        }

        /**
         * Render the settings options for this custom field type
         *
         * @param array $field
         */
        public function render_field_settings( $field ) {
            acf_render_field_setting( $field, array(
                'label'        => __('Allow Null?', 'fluent-forms-addon-settings'),
                'instructions' => '',
                'name'         => 'allow_null',
                'type'         => 'true_false',
                'ui'           => 1,
            ));
            
            acf_render_field_setting( $field, array(
                'label'        => __('Select Multiple?', 'fluent-forms-addon-settings'),
                'instructions' => '',
                'name'         => 'multiple',
                'type'         => 'true_false',
                'ui'           => 1,
            ));
            
            acf_render_field_setting( $field, array(
                'label'        => __('Return Value', 'fluent-forms-addon-settings'),
                'instructions' => __('Specify the format of the returned value.', 'fluent-forms-addon-settings'),
                'name'         => 'return_format',
                'type'         => 'select',
                'choices'      => array(
                    'id'        => __('Form ID', 'fluent-forms-addon-settings'),
                    'shortcode' => __('Form Shortcode', 'fluent-forms-addon-settings'),
                    'object'    => __('Form Object', 'fluent-forms-addon-settings'),
                ),
            ));
        }

        /**
         * Render the field input for post/page edit screen
         *
         * @param array $field
         */
        public function render_field( $field ) {
            $choices = array();
            
            if ( function_exists('fluentFormApi') ) {
                static $forms_cache = null;
                if ( is_null( $forms_cache ) ) {
                    $formApi = fluentFormApi('forms');
                    $forms = $formApi->forms(['status' => 'all', 'sort_column' => 'title', 'sort_by' => 'ASC'], false);
                    $forms_cache = !empty($forms['data']) ? $forms['data'] : array();
                }
                
                foreach ( $forms_cache as $form ) {
                    $choices[ $form->id ] = $form->title;
                }
            }

            // Standardize settings
            $value = acf_get_array($field['value']);
            $multiple = $field['multiple'] ? ' multiple="multiple"' : '';
            $input_name = $field['name'] . ($field['multiple'] ? '[]' : '');
            
            echo '<select id="' . esc_attr($field['id']) . '" name="' . esc_attr($input_name) . '" class="' . esc_attr($field['class']) . '"' . $multiple . '>';
            
            if ( $field['allow_null'] && !$field['multiple'] ) {
                echo '<option value="">' . esc_html__('— Select Form —', 'fluent-forms-addon-settings') . '</option>';
            }
            
            foreach ( $choices as $form_id => $form_title ) {
                $selected = in_array($form_id, $value) ? ' selected="selected"' : '';
                echo '<option value="' . esc_attr($form_id) . '"' . $selected . '>' . esc_html($form_title) . '</option>';
            }
            
            echo '</select>';
        }

        /**
         * Format value when calling get_field() on the frontend
         *
         * @param mixed $value
         * @param int $post_id
         * @param array $field
         * @return mixed
         */
        public function format_value( $value, $post_id, $field ) {
            if ( empty($value) ) {
                return $value;
            }
            
            $return_format = isset($field['return_format']) ? $field['return_format'] : 'id';
            
            if ( is_array($value) ) {
                $formatted_values = array();
                foreach ( $value as $val ) {
                    $formatted = $this->format_single_value( $val, $return_format );
                    if ( $formatted !== false ) {
                        $formatted_values[] = $formatted;
                    }
                }
                return $formatted_values;
            }
            
            return $this->format_single_value( $value, $return_format );
        }

        /**
         * Format a single selected form ID
         *
         * @param mixed $val
         * @param string $return_format
         * @return mixed
         */
        private function format_single_value( $val, $return_format ) {
            if ( empty($val) ) {
                return false;
            }
            
            if ( $return_format === 'shortcode' ) {
                return '[fluentform id="' . intval($val) . '"]';
            }
            
            if ( $return_format === 'object' && function_exists('fluentFormApi') ) {
                static $forms_cache = null;
                if ( is_null( $forms_cache ) ) {
                    $formApi = fluentFormApi('forms');
                    $forms = $formApi->forms(['status' => 'all'], false);
                    $forms_cache = !empty($forms['data']) ? $forms['data'] : array();
                }
                foreach ( $forms_cache as $form ) {
                    if ( intval($form->id) === intval($val) ) {
                        return $form;
                    }
                }
            }
            
            return intval($val);
        }
    }
}
