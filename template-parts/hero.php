<?php
/**
 * Home cover: bright, animated showcase of solutions and industries served.
 * Cards rotate with a pop in/out; industry chips light up in turn (assets/js/pip-theme.js).
 */
$bx_shop   = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
$bx_slides = array();
foreach ( bx_product_lines() as $bx_line ) {
    $bx_slides[] = array( $bx_line['name'], $bx_line['blurb'], bx_line_url( $bx_line ), $bx_line['icon'] );
}
$bx_inst     = bx_installations();
$bx_slides[] = array( 'Mechanical Ventilation', $bx_inst['ventilation']['text'], home_url( '/installations/#ventilation' ), 'ventilation' );
$bx_slides[] = array( 'DOSH Audits & Trainings', 'Statutory safety audits, trainings and ISO certification support.', home_url( '/sheq/' ), 'audit' );
?>
<section class="bx-cover" aria-label="Bixtron safety solutions">
    <div class="bx-cover__inner">
        <div class="bx-cover__copy">
            <p class="bx-cover__kicker">Safety &middot; Health &middot; Environment &middot; Quality</p>
            <h1>Safety without <em>compromise.</em></h1>
            <p class="bx-cover__lead">Direct importers and suppliers of PPE, laboratory, fire, monitoring and electrical safety solutions, installed and maintained across East and Central Africa.</p>
            <div class="bx-cover__cta">
                <a class="bx-btn bx-btn--red" href="<?php echo esc_url( $bx_shop ); ?>">Shop Products</a>
                <a class="bx-btn bx-btn--ghost" href="<?php echo esc_url( home_url( '/request-quote/' ) ); ?>">Request a Quote</a>
            </div>
        </div>
        <div class="bx-cover__stage" data-bx-rotator>
<?php foreach ( $bx_slides as $bx_i => $bx_s ) : ?>
            <a class="bx-slide<?php echo 0 === $bx_i ? ' is-active' : ''; ?>" href="<?php echo esc_url( $bx_s[2] ); ?>">
                <span class="bx-slide__art"><img alt="" width="220" height="220" <?php echo $bx_i > 1 ? 'loading="lazy" ' : ''; ?>src="<?php echo esc_url( bx_photo_url( $bx_s[3] ) ); ?>"></span>
                <strong><?php echo esc_html( $bx_s[0] ); ?></strong>
                <span class="bx-slide__text"><?php echo esc_html( $bx_s[1] ); ?></span>
            </a>
<?php endforeach; ?>
            <div class="bx-cover__controls">
                <div class="bx-dots" aria-hidden="true"></div>
                <button type="button" class="bx-pause" aria-pressed="false">Pause</button>
            </div>
        </div>
    </div>
    <div class="bx-cover__industries">
        <span class="bx-cover__label">Industries we serve</span>
        <ul data-bx-chips>
<?php foreach ( bx_industries() as $bx_ind ) : ?>
            <li><?php echo esc_html( $bx_ind ); ?></li>
<?php endforeach; ?>
        </ul>
    </div>
</section>
