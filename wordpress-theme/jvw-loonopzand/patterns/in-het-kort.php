<?php
/**
 * Title: In het kort + kerncijfers
 * Slug: jvw-loonopzand/in-het-kort
 * Categories: jvw, text
 * Description: Korte uitleg over de week met zes kerncijfers.
 */
$stats = array(
	array( '70', 'Vrijwilligers' ),
	array( '10', 'Bestuursleden' ),
	array( '300+', 'Kinderen' ),
	array( '100+', 'Activiteiten' ),
	array( '21', 'Sponsoren' ),
	array( '35+', 'Jaar ervaring' ),
);
?>
<!-- wp:group {"tagName":"section","anchor":"kort","align":"full","className":"jvw-section","lock":{"move":true,"remove":true},"style":{"spacing":{"padding":{"top":"clamp(3rem, 8vw, 5.5rem)","bottom":"clamp(3rem, 8vw, 5.5rem)","left":"1.5rem","right":"1.5rem"},"blockGap":"1.5rem"}},"layout":{"type":"constrained"}} -->
<section id="kort" class="wp-block-group alignfull jvw-section" style="padding-top:clamp(3rem, 8vw, 5.5rem);padding-right:1.5rem;padding-bottom:clamp(3rem, 8vw, 5.5rem);padding-left:1.5rem">
<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">In het kort</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Jeugdvakantiewerk organiseert een week vol met leuke activiteiten. Ieder jaar is er een ander thema dat als rode draad door de week loopt. Zowel 's ochtends als 's middags zijn er gevarieerde activiteiten, die toegespitst zijn op kinderen van 4 tot en met 12 jaar. De activiteiten variëren van bosspelen en spelletjes op het veld tot workshops en knutselactiviteiten.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"align":"wide","className":"jvw-stats","style":{"spacing":{"blockGap":"1.5rem"}},"layout":{"type":"grid","minimumColumnWidth":"7rem"}} -->
<div class="wp-block-group alignwide jvw-stats">
<?php foreach ( $stats as $s ) : ?>
<!-- wp:group {"className":"jvw-stat","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group jvw-stat">
<!-- wp:paragraph {"className":"jvw-stat-number","textColor":"accent-1"} -->
<p class="jvw-stat-number has-accent-1-color has-text-color"><?php echo esc_html( $s[0] ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.05em"}},"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size" style="letter-spacing:0.05em;text-transform:uppercase"><?php echo esc_html( $s[1] ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
