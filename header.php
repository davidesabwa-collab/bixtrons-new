<?php
/**
 * Header: full-colour Bixtron logo + About Us | Products | Installations | S.H.E.Q | Brands | Shop.
 * Desktop: hover/click dropdowns. Below 1100px: drawer with accordion sections (assets/js/pip-theme.js).
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
$bx_shop  = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
$bx_cart  = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' );
$bx_count = ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;

$bx_menu = array(
    'About Us'      => array(
        array( 'Who We Are', home_url( '/about/' ) ),
        array( 'Industries We Serve', home_url( '/#industries' ) ),
        array( 'Quality & Certifications', home_url( '/quality-certifications/' ) ),
        array( 'Our Locations', home_url( '/our-locations/' ) ),
        array( 'Contact Us', home_url( '/contact/' ) ),
        array( 'Legal & Privacy', home_url( '/legal/' ) ),
    ),
    'Products'      => array(),
    'Installations' => array(),
    'S.H.E.Q'       => array(),
);
foreach ( bx_product_lines() as $bx_line ) {
    $bx_menu['Products'][] = array( $bx_line['name'], bx_line_url( $bx_line ) );
}
$bx_menu['Products'][] = array( 'Shop All Products', $bx_shop );
foreach ( bx_installations() as $bx_slug => $bx_i ) {
    $bx_menu['Installations'][] = array( $bx_i['name'], home_url( '/installations/#' . $bx_slug ) );
}
foreach ( bx_sheq() as $bx_slug => $bx_s ) {
    $bx_menu['S.H.E.Q'][] = array( $bx_s['name'], home_url( '/sheq/#' . $bx_slug ) );
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="bx-header">
    <div class="bx-header__inner">
        <a class="bx-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Bixtron Safety Handlers home">
            <img src="<?php echo esc_url( pip_asset( 'images/bixtron/bixtron-logo-header.png' ) ); ?>" alt="Bixtron Safety Handlers" width="720" height="272">
        </a>
        <button type="button" class="bx-burger" aria-controls="bx-nav" aria-expanded="false" aria-label="Menu"><span></span><span></span><span></span></button>
        <nav class="bx-nav" id="bx-nav" aria-label="Main">
            <ul class="bx-nav__list">
                <li class="bx-nav__item"><a class="bx-nav__top" href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
<?php foreach ( $bx_menu as $bx_label => $bx_links ) : ?>
                <li class="bx-nav__item bx-nav__item--drop">
                    <button type="button" class="bx-nav__top" aria-expanded="false"><?php echo esc_html( $bx_label ); ?></button>
                    <ul class="bx-nav__sub">
<?php foreach ( $bx_links as $bx_l ) : ?>
                        <li><a href="<?php echo esc_url( $bx_l[1] ); ?>"><?php echo esc_html( $bx_l[0] ); ?></a></li>
<?php endforeach; ?>
                    </ul>
                </li>
<?php endforeach; ?>
                <li class="bx-nav__item"><a class="bx-nav__top" href="<?php echo esc_url( home_url( '/#key-brands' ) ); ?>">Brands</a></li>
                <li class="bx-nav__item bx-nav__item--drop bx-nav__item--cta">
                    <button type="button" class="bx-nav__top" aria-expanded="false">Shop<?php echo $bx_count ? ' (' . $bx_count . ')' : ''; ?></button>
                    <ul class="bx-nav__sub bx-nav__sub--right">
                        <li><a href="<?php echo esc_url( $bx_shop ); ?>">Shop Online</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/request-quote/' ) ); ?>">Request a Quote</a></li>
                        <li><a href="<?php echo esc_url( bx_whatsapp_url( 'Hello Bixtron, I would like to place an order.' ) ); ?>" target="_blank" rel="noopener">Order via WhatsApp</a></li>
                        <li><a href="<?php echo esc_url( $bx_cart ); ?>">Cart<?php echo $bx_count ? ' (' . $bx_count . ')' : ''; ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/my-account/' ) ); ?>">My Account</a></li>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
</header>
