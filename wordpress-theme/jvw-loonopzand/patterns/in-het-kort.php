<?php
/**
 * Title: In het kort + kerncijfers
 * Slug: jvw-loonopzand/in-het-kort
 * Categories: jvw, text
 * Description: Wit paneel met ronde bovenhoeken: korte uitleg over de week en vier kerncijfers op lichtpaarse kaartjes.
 */
$stats = array(
	array( '300+', 'Kinderen' ),
	array( '70', 'Vrijwilligers' ),
	array( '100+', 'Activiteiten' ),
	array( '35+', 'Jaar ervaring' ),
);
?>
<!-- wp:group {"tagName":"section","anchor":"kort","align":"full","className":"jvw-section jvw-panel jvw-panel--top","lock":{"move":true,"remove":true},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<section id="kort" class="wp-block-group alignfull jvw-section jvw-panel jvw-panel--top has-base-background-color has-background">
<!-- wp:columns {"verticalAlignment":"bottom","align":"wide"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-bottom">
<!-- wp:column {"verticalAlignment":"bottom","width":"35%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:35%">
<!-- wp:heading -->
<h2 class="wp-block-heading">In het kort</h2>
<!-- /wp:heading -->
</div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom"} -->
<div class="wp-block-column is-vertically-aligned-bottom">
<!-- wp:paragraph {"textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color">Ieder jaar is er een ander thema dat als rode draad door de week loopt. 's Ochtends en 's middags zijn er activiteiten voor kinderen van 4 tot en met 12 jaar: van bosspelen en spelletjes op het veld tot workshops en knutselen.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","className":"jvw-stats","style":{"spacing":{"blockGap":"1rem","margin":{"top":"2.5rem"}}},"layout":{"type":"grid","minimumColumnWidth":"10rem"}} -->
<div class="wp-block-group alignwide jvw-stats" style="margin-top:2.5rem">
<?php foreach ( $stats as $s ) : ?>
<!-- wp:group {"className":"jvw-stat-card","backgroundColor":"accent-3","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-stat-card has-accent-3-background-color has-background">
<!-- wp:paragraph {"className":"jvw-stat-number","textColor":"accent-1"} -->
<p class="jvw-stat-number has-accent-1-color has-text-color"><?php echo esc_html( $s[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-stat-label"} -->
<p class="jvw-stat-label"><?php echo esc_html( $s[1] ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
