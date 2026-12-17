<?php
/**
 * Creates the shop entries for the client's product lines. Run with WP-CLI:
 *   wp eval-file seed-catalog.php <folder-with-item-PNGs>
 * Safe to run more than once: existing categories and products are reused, nothing is deleted.
 */
if ( ! defined( 'ABSPATH' ) || ! function_exists( 'bx_product_lines' ) ) {
    fwrite( STDERR, "Run inside WordPress with the Bixtron theme active.\n" );
    exit( 1 );
}
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$img_dir = isset( $args[0] ) ? rtrim( $args[0], '/\\' ) : '';

function bx_seed_term( $slug, $name ) {
    $t = get_term_by( 'slug', $slug, 'product_cat' );
    if ( $t ) {
        if ( html_entity_decode( $t->name ) !== $name ) {
            wp_update_term( $t->term_id, 'product_cat', array( 'name' => $name ) );
            echo "renamed category $slug -> $name\n";
        }
        return (int) $t->term_id;
    }
    $r = wp_insert_term( $name, 'product_cat', array( 'slug' => $slug ) );
    if ( is_wp_error( $r ) ) {
        echo 'category error ' . $slug . ': ' . $r->get_error_message() . "\n";
        return 0;
    }
    echo "created category $slug\n";
    return (int) $r['term_id'];
}

$made = 0;
foreach ( bx_product_lines() as $line ) {
    if ( '' === $line['cat'] ) {
        continue;
    }
    $term = bx_seed_term( $line['cat'], $line['name'] );
    if ( $term && ! get_term_field( 'description', $term, 'product_cat' ) ) {
        wp_update_term( $term, 'product_cat', array( 'description' => $line['blurb'] ) );
    }
    foreach ( $line['items'] as $key => $item ) {
        list( $name, $text, $extra ) = $item;
        $found = get_posts( array( 'post_type' => 'product', 'post_status' => 'any', 'meta_key' => '_bx_catalog_key', 'meta_value' => $key, 'numberposts' => 1, 'fields' => 'ids' ) );
        $terms = array( $term );
        if ( $extra ) {
            $x = get_term_by( 'slug', $extra, 'product_cat' );
            if ( $x ) {
                $terms[] = (int) $x->term_id;
            }
        }
        if ( $found ) {
            $id = $found[0];
        } else {
            $p = new WC_Product_Simple();
            $p->set_name( $name );
            $p->set_status( 'publish' );
            $p->set_catalog_visibility( 'visible' );
            $p->set_short_description( $text );
            $p->set_description( '<p>' . $text . ' Supplied by Bixtron Safety Handlers in Kenya and Uganda.</p><p>Tell us the model, size or capacity and quantity you need, and our team will send you a quotation.</p>' );
            $p->set_category_ids( $terms );
            $p->set_menu_order( 0 );
            $id = $p->save();
            update_post_meta( $id, '_bx_catalog_key', $key );
            $made++;
            echo "created product $name\n";
        }
        if ( $img_dir && ! get_post_thumbnail_id( $id ) && is_file( "$img_dir/$key.png" ) ) {
            $tmp = wp_tempnam( $key . '.png' );
            copy( "$img_dir/$key.png", $tmp );
            $att = media_handle_sideload( array( 'name' => "bixtron-$key.png", 'tmp_name' => $tmp ), $id, $name );
            if ( is_wp_error( $att ) ) {
                echo 'image error ' . $key . ': ' . $att->get_error_message() . "\n";
            } else {
                set_post_thumbnail( $id, $att );
            }
        }
    }
}

// The two products already in the catalogue belong to the new lines too.
foreach ( array( 'cabinets' => 'lab-equipment' ) as $from => $to ) {
    $t = get_term_by( 'slug', $to, 'product_cat' );
    $ids = get_posts( array( 'post_type' => 'product', 'numberposts' => -1, 'fields' => 'ids', 'tax_query' => array( array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => $from ) ) ) );
    foreach ( $ids as $id ) {
        if ( $t ) {
            wp_set_object_terms( $id, (int) $t->term_id, 'product_cat', true );
        }
    }
}
if ( function_exists( 'wc_update_term_counts' ) ) {
    wc_recount_all_terms();
}
if ( function_exists( 'bx_cache_purge_all' ) ) {
    bx_cache_purge_all();
}
delete_transient( 'bx_home_products' );
echo "done, $made new products\n";
