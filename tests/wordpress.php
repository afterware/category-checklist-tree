<?php
$settings = apply_filters( 'wp_terms_checklist_args', array( 'taxonomy' => 'category', 'checked_ontop' => true ), 0 );
if ( ! array_key_exists( 'checked_ontop', $settings ) || false !== $settings['checked_ontop'] ) {
    throw new RuntimeException( 'Selected categories would move above their parents.' );
}
require_once ABSPATH . 'wp-admin/includes/template.php';
$parent = wp_insert_term('Parent fixture', 'category');
$child = wp_insert_term('Child fixture', 'category', ['parent' => $parent['term_id']]);
$markup = wp_terms_checklist(0, ['taxonomy'=>'category', 'selected_cats'=>[$child['term_id']], 'echo'=>false]);
if (!str_contains($markup,'Parent fixture') || !str_contains($markup,'Child fixture') || strpos($markup,'Child fixture') < strpos($markup,'Parent fixture')) throw new RuntimeException('Classic editor checklist lost nested order');
