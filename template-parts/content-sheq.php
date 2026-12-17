<?php
/**
 * Template part: S.H.E.Q services.
 */
bx_page_hero( 'S.H.E.Q', 'Safety, Health, Environment & Quality' );
?>
<div class="bx-page bx-services-list">
<p class="bx-intro"><?php echo esc_html( bx_company()['services'][2]['text'] ); ?></p>
<?php foreach ( bx_sheq() as $slug => $i ) : ?>
<article class="bx-service" id="<?php echo esc_attr( $slug ); ?>">
    <img alt="" loading="lazy" width="120" height="120" src="<?php echo esc_url( bx_icon_url( $i['icon'] ) ); ?>">
    <div>
        <h2><?php echo esc_html( $i['name'] ); ?></h2>
        <p><?php echo esc_html( $i['text'] ); ?></p>
        <div class="bx-cta-row">
            <a class="bx-btn bx-btn--red" href="<?php echo esc_url( bx_whatsapp_url( 'Hello Bixtron, I am interested in: ' . $i['name'] ) ); ?>" target="_blank" rel="noopener">Ask on WhatsApp</a>
            <a class="bx-btn bx-btn--ghost" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Send an enquiry</a>
        </div>
    </div>
</article>
<?php endforeach; ?>
</div>
