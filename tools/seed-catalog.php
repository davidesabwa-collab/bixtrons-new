<?php
/**
 * Creates or updates the shop entries defined in inc/bixtron-catalog.php. Run with WP-CLI:
 *   wp eval-file seed-catalog.php <folder-with-item-images>
 * Safe to run again: products are matched by their catalogue key and updated in place, nothing is deleted.
 */
if ( ! defined( 'ABSPATH' ) || ! function_exists( 'bx_ppe_groups' ) ) {
    fwrite( STDERR, "Run inside WordPress with the Bixtron theme active.\n" );
    exit( 1 );
}
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$img_dir = isset( $args[0] ) ? rtrim( $args[0], '/\\' ) : '';

function bx_seed_term( $slug, $name, $blurb ) {
    $t = get_term_by( 'slug', $slug, 'product_cat' );
    if ( $t ) {
        if ( html_entity_decode( $t->name ) !== $name ) {
            wp_update_term( $t->term_id, 'product_cat', array( 'name' => $name ) );
        }
        $id = (int) $t->term_id;
    } else {
        $r = wp_insert_term( $name, 'product_cat', array( 'slug' => $slug ) );
        if ( is_wp_error( $r ) ) {
            echo 'category error ' . $slug . ': ' . $r->get_error_message() . "\n";
            return 0;
        }
        $id = (int) $r['term_id'];
        echo "created category $slug\n";
    }
    wp_update_term( $id, 'product_cat', array( 'description' => $blurb ) );
    return $id;
}

function bx_seed_item( $key, $name, $text, $terms, $img_dir, &$stats ) {
    $found = get_posts( array( 'post_type' => 'product', 'post_status' => 'any', 'meta_key' => '_bx_catalog_key', 'meta_value' => $key, 'numberposts' => 1, 'fields' => 'ids' ) );
    $p     = $found ? wc_get_product( $found[0] ) : new WC_Product_Simple();
    $p->set_name( $name );
    $p->set_slug( sanitize_title( $name ) );
    $p->set_status( 'publish' );
    $p->set_short_description( $text );
    $p->set_description( '<p>' . $text . ' Supplied by Bixtron Safety Handlers, direct importers and suppliers in Kenya and Uganda.</p><p>Tell us the model, size or capacity and quantity you need, and our team will send you a quotation.</p>' );
    $p->set_category_ids( array_filter( $terms ) );
    $id = $p->save();
    update_post_meta( $id, '_bx_catalog_key', $key );
    $stats[ $found ? 'updated' : 'created' ]++;

    $file = '';
    foreach ( array( 'jpg', 'png' ) as $ext ) {
        if ( $img_dir && is_file( "$img_dir/$key.$ext" ) ) {
            $file = "$img_dir/$key.$ext";
            break;
        }
    }
    if ( ! $file || get_post_meta( $id, '_bx_img_md5', true ) === md5_file( $file ) ) {
        return;
    }
    $tmp = wp_tempnam( basename( $file ) );
    copy( $file, $tmp );
    $att = media_handle_sideload( array( 'name' => 'bixtron-' . basename( $file ), 'tmp_name' => $tmp ), $id, $name );
    if ( is_wp_error( $att ) ) {
        echo 'image error ' . $key . ': ' . $att->get_error_message() . "\n";
        return;
    }
    set_post_thumbnail( $id, $att );
    update_post_meta( $id, '_bx_img_md5', md5_file( $file ) );
    $stats['images']++;
}

function bx_seed_extra( $slug ) {
    $x = $slug ? get_term_by( 'slug', $slug, 'product_cat' ) : false;
    return $x ? (int) $x->term_id : 0;
}

$stats = array( 'created' => 0, 'updated' => 0, 'images' => 0 );
foreach ( bx_product_lines() as $line ) {
    if ( '' === $line['cat'] ) {
        continue;
    }
    $term = bx_seed_term( $line['cat'], $line['name'], $line['blurb'] );
    foreach ( $line['items'] as $key => $item ) {
        list( $name, $text, $extra ) = $item;
        bx_seed_item( $key, $name, $text, array( $term, bx_seed_extra( $extra ) ), $img_dir, $stats );
    }
}
foreach ( bx_ppe_groups() as $slug => $group ) {
    $term = bx_seed_term( $slug, $group['name'], $group['blurb'] );
    foreach ( $group['items'] as $key => $item ) {
        bx_seed_item( $key, $item[0], $item[1], array( $term ), $img_dir, $stats );
    }
}

// Category pictures: a clear representative product for each.
foreach ( array( 'loto' => 'lockout-loto-supplies', 'combined' => 'emergency-safety-showers-eye-wash-stations', 'extinguisher' => 'fire-safety-equipment', 'firstaid' => 'first-aid-supplies', 'spill' => 'spill-containment-supplies', 'gas' => 'hse-monitoring-devices', 'fumehood' => 'lab-equipment', 'voltage' => 'electrical-safety-equipment', 'gloves-industrial' => 'hand-protection', 'boots' => 'foot-protection', 'scrubs' => 'medical-clothing' ) as $key => $slug ) {
    $t     = get_term_by( 'slug', $slug, 'product_cat' );
    $found = get_posts( array( 'post_type' => 'product', 'meta_key' => '_bx_catalog_key', 'meta_value' => $key, 'numberposts' => 1, 'fields' => 'ids' ) );
    if ( $t && $found && get_post_thumbnail_id( $found[0] ) ) {
        update_term_meta( $t->term_id, 'thumbnail_id', get_post_thumbnail_id( $found[0] ) );
    }
}
delete_transient( 'bx_top_cats_12' );

// Products already in the catalogue belong to the new lines too.
$t = get_term_by( 'slug', 'lab-equipment', 'product_cat' );
foreach ( get_posts( array( 'post_type' => 'product', 'numberposts' => -1, 'fields' => 'ids', 'tax_query' => array( array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => 'cabinets' ) ) ) ) as $id ) {
    if ( $t ) {
        wp_set_object_terms( $id, (int) $t->term_id, 'product_cat', true );
    }
}
if ( function_exists( 'wc_update_term_counts' ) ) {
    wc_recount_all_terms();
}
delete_transient( 'bx_home_products' );
if ( function_exists( 'bx_cache_purge_all' ) ) {
    bx_cache_purge_all();
}
echo "done: {$stats['created']} created, {$stats['updated']} updated, {$stats['images']} images\n";
