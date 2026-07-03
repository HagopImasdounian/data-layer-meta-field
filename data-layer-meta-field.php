<?php
/**
 * Plugin Name: Data Layer Meta Field
 * Description: Adds a custom field to pages and posts for pushing data to the dataLayer.
 * Version: 1.0
 * Author: Hagop Imasdounian
 */

add_action('add_meta_boxes', function () {
    add_meta_box(
        'data_layer_meta',
        'Data Layer Field',
        'render_data_layer_meta_box',
        ['post', 'page'],
        'normal',
        'default'
    );
});

function render_data_layer_meta_box($post) {
    $value = get_post_meta($post->ID, '_data_layer_value', true);
    wp_nonce_field('save_data_layer_meta', 'data_layer_nonce');
    echo '<label for="data_layer_field">Data Layer JSON or value:</label>';
    echo '<textarea id="data_layer_field" name="data_layer_field" rows="4" style="width:100%">' . esc_textarea($value) . '</textarea>';
}

add_action('save_post', function ($post_id) {
    if (!isset($_POST['data_layer_nonce']) || !wp_verify_nonce($_POST['data_layer_nonce'], 'save_data_layer_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['data_layer_field'])) {
        update_post_meta($post_id, '_data_layer_value', sanitize_textarea_field($_POST['data_layer_field']));
    }
});

add_action('wp_footer', function () {
    if (is_singular()) {
        global $post;
        $value = get_post_meta($post->ID, '_data_layer_value', true);
        if ($value) {
            echo "<script>window.dataLayer = window.dataLayer || []; dataLayer.push(" . $value . ");</script>";
        }
    }
});
