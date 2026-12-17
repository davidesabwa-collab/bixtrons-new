<?php
/**
 * Template part: Installations (supply, installation, maintenance).
 */
bx_page_hero( 'Installations', 'Supply, installation and maintenance' );
?>
<div class="bx-page bx-services-list">
<?php foreach ( bx_installations() as $slug => $i ) : ?>
<article class="bx-service" id="<?php echo esc_attr( $slug ); ?>">
    <img alt="" loading="lazy" width="120" height="120" src="<?php echo esc_url( bx_photo_url( $i['icon'] ) ); ?>">
    <div>
        <h2><?php echo esc_html( $i['name'] ); ?></h2>
        <p class="bx-service__sub"><?php echo esc_html( $i['title'] ); ?></p>
        <p><?php echo esc_html( $i['text'] ); ?></p>
        <div class="bx-cta-row">
            <a class="bx-btn bx-btn--red" href="<?php echo esc_url( bx_whatsapp_url( 'Hello Bixtron, I need installation or servicing: ' . $i['name'] ) ); ?>" target="_blank" rel="noopener">Ask on WhatsApp</a>
            <a class="bx-btn bx-btn--ghost" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Send an enquiry</a>
        </div>
    </div>
</article>
<?php endforeach; ?>
</div>
