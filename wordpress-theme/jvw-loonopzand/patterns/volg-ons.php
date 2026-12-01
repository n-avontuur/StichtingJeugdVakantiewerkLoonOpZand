<?php
/**
 * Title: Volg ons (Facebook en Instagram)
 * Slug: jvw-loonopzand/volg-ons
 * Categories: jvw, call-to-action
 * Description: Paarse balk met een oproep om JVW te volgen, knoppen naar Facebook en Instagram en drie foto's. Laadt niets van Facebook of Instagram (geen cookies). De adressen stel je in onder Instellingen → Algemeen.
 */
$img       = get_stylesheet_directory_uri() . '/assets/images/';
$facebook  = jvw_social_url( 'facebook' );
$instagram = jvw_social_url( 'instagram' );
$foto_link = $instagram ? $instagram : $facebook;
$fotos     = array(
	'sfeer-1.jpg'       => 'Kinderen en vrijwilligers tijdens een activiteit van Jeugdvakantiewerk',
	'sfeer-2.jpg'       => 'Sfeerbeeld van de week Jeugdvakantiewerk',
	'vrijwilligers.jpg' => 'Vrijwilligers van Jeugdvakantiewerk Loon op Zand',
);
?>
<!-- wp:group {"tagName":"section","anchor":"social","align":"full","className":"jvw-section jvw-volg-ons","lock":{"move":true,"remove":true},"style":{"spacing":{"padding":{"top":"clamp(3rem, 8vw, 5.5rem)","bottom":"clamp(3rem, 8vw, 5.5rem)","left":"1.5rem","right":"1.5rem"},"blockGap":"1.5rem"},"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"backgroundColor":"accent-2","textColor":"base","layout":{"type":"constrained"}} -->
<section id="social" class="wp-block-group alignfull jvw-section jvw-volg-ons has-base-color has-accent-2-background-color has-text-color has-background has-link-color" style="padding-top:clamp(3rem, 8vw, 5.5rem);padding-right:1.5rem;padding-bottom:clamp(3rem, 8vw, 5.5rem);padding-left:1.5rem">
<!-- wp:heading {"textAlign":"center","textColor":"base"} -->
<h2 class="wp-block-heading has-text-align-center has-base-color has-text-color">Volg ons</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
<p class="has-text-align-center has-large-font-size">Foto's van de week, het thema van dit jaar en het laatste nieuws over de kaartverkoop: je vindt het als eerste op onze social media.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons">
<!-- wp:button {"backgroundColor":"accent-6","textColor":"contrast"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-contrast-color has-accent-6-background-color has-text-color has-background wp-element-button" href="<?php echo esc_url( $facebook ); ?>" target="_blank" rel="noreferrer noopener">Volg ons op Facebook</a></div>
<!-- /wp:button -->
<?php if ( $instagram ) : ?>

<!-- wp:button {"backgroundColor":"accent-6","textColor":"contrast"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-contrast-color has-accent-6-background-color has-text-color has-background wp-element-button" href="<?php echo esc_url( $instagram ); ?>" target="_blank" rel="noreferrer noopener">Volg ons op Instagram</a></div>
<!-- /wp:button -->
<?php endif; ?>
</div>
<!-- /wp:buttons -->

<!-- wp:columns {"align":"wide","className":"jvw-social-fotos","style":{"spacing":{"blockGap":{"left":"1rem","top":"1rem"},"margin":{"top":"2rem"}}}} -->
<div class="wp-block-columns alignwide jvw-social-fotos" style="margin-top:2rem">
<?php foreach ( $fotos as $bestand => $alt ) : ?>
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"sizeSlug":"large","linkDestination":"custom","linkTarget":"_blank"} -->
<figure class="wp-block-image size-large"><a href="<?php echo esc_url( $foto_link ); ?>" target="_blank" rel="noreferrer noopener"><img src="<?php echo esc_url( $img . $bestand ); ?>" alt="<?php echo esc_attr( $alt ); ?>"/></a></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->
