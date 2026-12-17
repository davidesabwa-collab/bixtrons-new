<?php
/**
 * Template part: PPE landing (links to the existing PPE categories).
 */
bx_page_hero( 'Personal Protective Equipment', 'PPE' );
$bx_ppe = array( 'head-protection', 'eye-protection', 'hearing-protection', 'respiratory-protection', 'hand-protection', 'foot-protection', 'height-safety', 'clothing', 'medical-clothing' );
?>
<div class="bx-page">
<div class="bx-lines__grid">
<?php
foreach ( $bx_ppe as $slug ) :
    $t = taxonomy_exists( 'product_cat' ) ? get_term_by( 'slug', $slug, 'product_cat' ) : false;
    if ( ! $t ) {
        continue;
    }
    ?>
<a class="bx-line bx-line--photo" href="<?php echo esc_url( get_term_link( $t ) ); ?>">
    <img alt="" loading="lazy" src="<?php echo esc_url( bx_category_image( $t, 'woocommerce_thumbnail' ) ); ?>">
    <h3><?php echo esc_html( $t->name ); ?></h3>
    <span class="bx-line__go"><?php echo (int) $t->count; ?> products &rarr;</span>
</a>
<?php endforeach; ?>
</div>
</div>
