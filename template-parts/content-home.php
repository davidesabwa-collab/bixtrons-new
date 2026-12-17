<?php
/**
 * Template part for Home (Bixtron Safety Handlers)
 */
?>
<div class="site-content" id="content" style="padding:0;">
<?php get_template_part( 'template-parts/hero' ); ?>
<?php
$bx_company = bx_company();
$bx_shop    = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );

// Featured products: anything starred in WooCommerce first, then one from each of several product areas (cached 12h).
$bx_products = array();
if ( function_exists( 'wc_get_products' ) ) {
    $bx_ids = get_transient( 'bx_home_products' );
    if ( ! is_array( $bx_ids ) ) {
        $bx_ids = wc_get_products( array( 'status' => 'publish', 'limit' => 8, 'featured' => true, 'return' => 'ids' ) );
        foreach ( array( 'gas-detection', 'safety-helmet', 'fume-hoods', 'harnesses', 'fire-safety-equipment', 'reusable-half-mask', 'first-aid-supplies', 'safety-spectacles' ) as $bx_slug ) {
            if ( count( $bx_ids ) >= 8 ) {
                break;
            }
            $bx_one = get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids', 'exclude' => $bx_ids, 'meta_key' => '_thumbnail_id', 'tax_query' => array( array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => $bx_slug ) ) ) );
            $bx_ids = array_merge( $bx_ids, $bx_one );
        }
        set_transient( 'bx_home_products', $bx_ids, 12 * HOUR_IN_SECONDS );
    }
    $bx_products = array_filter( array_map( 'wc_get_product', $bx_ids ) );
}
?>
<!-- START: Brands -->
<div class="site-content__key-brands" id="key-brands">
<div class="brands-header-main">
<h2 class="brands-header-main__title">Our<br/>Brands</h2>
<img alt="Chevron" class="brands-header-main__chev" src="<?php echo esc_url( pip_asset( 'images/brands/white-chevrons-down.svg' ) ); ?>"/>
</div>
<div class="key-brands-container bx-brands">
<?php foreach ( bx_brands() as $bx_brand ) : ?>
<div class="brands__brand-section reg-logo">
<?php if ( $bx_brand['logo'] ) : ?>
<img alt="<?php echo esc_attr( $bx_brand['name'] ); ?>" loading="lazy" src="<?php echo esc_url( pip_asset( 'images/bixtron/brands/' . $bx_brand['logo'] ) ); ?>"/>
<?php else : ?>
<span class="bx-wordmark"><?php echo esc_html( $bx_brand['name'] ); ?></span>
<?php endif; ?>
</div>
<?php endforeach; ?>
</div>
</div>
<!-- END: Brands -->

<!-- START: Product lines -->
<div class="bx-section bx-lines" id="industrial-channels">
<div class="bx-section__head">
<h2>Our Products</h2>
<a class="bx-link" href="<?php echo esc_url( $bx_shop ); ?>">Shop all &rarr;</a>
</div>
<div class="bx-lines__grid">
<?php foreach ( bx_product_lines() as $bx_line ) : ?>
<a class="bx-line" href="<?php echo esc_url( bx_line_url( $bx_line ) ); ?>">
<img alt="" loading="lazy" width="96" height="96" src="<?php echo esc_url( bx_icon_url( $bx_line['icon'] ) ); ?>"/>
<h3><?php echo esc_html( $bx_line['name'] ); ?></h3>
<p><?php echo esc_html( $bx_line['blurb'] ); ?></p>
<span class="bx-line__go">Shop &amp; request a quote &rarr;</span>
</a>
<?php endforeach; ?>
</div>
</div>
<!-- END: Product lines -->

<!-- START: Industries -->
<div class="bx-industries" id="industries">
<h2>Industries We Serve</h2>
<ul>
<?php foreach ( bx_industries() as $bx_ind ) : ?>
<li class="animation-element slide-up"><?php echo esc_html( $bx_ind ); ?></li>
<?php endforeach; ?>
</ul>
</div>
<!-- END: Industries -->

<?php if ( $bx_products ) : ?>
<!-- START: Featured products -->
<div class="bx-section bx-featured" id="featured-products">
<div class="bx-section__head">
<h2>Featured Products</h2>
<a class="bx-link" href="<?php echo esc_url( $bx_shop ); ?>">View all products &rarr;</a>
</div>
<div class="bx-grid">
<?php foreach ( $bx_products as $bx_p ) :
    $bx_img = $bx_p->get_image_id() ? wp_get_attachment_image_url( $bx_p->get_image_id(), 'woocommerce_thumbnail' ) : wc_placeholder_img_src();
    $bx_msg = 'Hello Bixtron, I would like to order: ' . $bx_p->get_name() . ' ' . get_permalink( $bx_p->get_id() ); ?>
<article class="bx-card">
<a class="bx-card__img" href="<?php echo esc_url( get_permalink( $bx_p->get_id() ) ); ?>"><img alt="<?php echo esc_attr( $bx_p->get_name() ); ?>" loading="lazy" src="<?php echo esc_url( $bx_img ); ?>"/></a>
<h3 class="bx-card__title"><a href="<?php echo esc_url( get_permalink( $bx_p->get_id() ) ); ?>"><?php echo esc_html( wp_strip_all_tags( $bx_p->get_name() ) ); ?></a></h3>
<div class="bx-card__actions">
<a class="bx-btn bx-btn--red" href="<?php echo esc_url( get_permalink( $bx_p->get_id() ) ); ?>">View</a>
<a class="bx-btn bx-btn--ghost" href="<?php echo esc_url( bx_whatsapp_url( $bx_msg ) ); ?>" rel="noopener" target="_blank">WhatsApp</a>
</div>
<?php echo bx_share_button( get_permalink( $bx_p->get_id() ), $bx_p->get_name() ); // phpcs:ignore ?>
</article>
<?php endforeach; ?>
</div>
</div>
<!-- END: Featured products -->
<?php endif; ?>

<!-- START: What we do -->
<div class="testimonial bx-services" id="what-we-do">
<div class="container">
<h3 class="space">What We Do</h3>
<div class="bx-services__grid">
<?php foreach ( $bx_company['services'] as $bx_s ) : ?>
<div class="bx-services__item">
<h4><?php echo esc_html( $bx_s['title'] ); ?></h4>
<p><?php echo esc_html( $bx_s['text'] ); ?></p>
</div>
<?php endforeach; ?>
</div>
</div>
</div>
<!-- END: What we do -->

<!-- START: Why Bixtron + certifications -->
<div class="bx-section bx-why" id="why-bixtron">
<div class="bx-section__head"><h2>Why Bixtron</h2></div>
<div class="bx-why__grid">
<?php foreach ( $bx_company['strengths'] as $bx_s ) : ?>
<div class="bx-why__item">
<h3><?php echo esc_html( $bx_s['title'] ); ?></h3>
<p><?php echo esc_html( $bx_s['text'] ); ?></p>
</div>
<?php endforeach; ?>
</div>
<div class="bx-certs">
<?php foreach ( $bx_company['certs'] as $bx_c ) : ?>
<div class="bx-certs__item"><strong><?php echo esc_html( $bx_c['code'] ); ?></strong><span><?php echo esc_html( $bx_c['label'] ); ?></span></div>
<?php endforeach; ?>
</div>
</div>
<!-- END: Why Bixtron -->

<!-- START: Offices -->
<div class="bx-offices" id="offices">
<?php foreach ( bx_offices() as $bx_o ) : ?>
<div class="bx-offices__item">
<h3><?php echo esc_html( $bx_o['name'] ); ?></h3>
<?php if ( ! empty( $bx_o['care'] ) ) : ?><p class="bx-care">Customer Care: <a href="tel:+<?php echo esc_attr( $bx_o['wa_raw'] ); ?>"><?php echo esc_html( $bx_o['whatsapp'] ); ?></a></p><?php endif; ?>
<p><?php echo implode( '<br/>', array_map( 'esc_html', $bx_o['address'] ) ); ?></p>
<p><a href="tel:<?php echo esc_attr( $bx_o['phone_raw'] ); ?>"><?php echo esc_html( $bx_o['phone'] ); ?></a> &middot; <a href="mailto:<?php echo esc_attr( $bx_o['email'] ); ?>"><?php echo esc_html( $bx_o['email'] ); ?></a></p>
<p><a class="bx-btn bx-btn--red" href="<?php echo esc_url( bx_whatsapp_url( 'Hello Bixtron', $bx_o['wa_raw'] ) ); ?>" rel="noopener" target="_blank">WhatsApp <?php echo esc_html( $bx_o['city'] ); ?></a></p>
</div>
<?php endforeach; ?>
</div>
<!-- END: Offices -->
</div>
