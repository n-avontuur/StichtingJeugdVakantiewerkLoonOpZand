<?php
/**
 * Title: Bestuur
 * Slug: jvw-loonopzand/bestuur
 * Categories: jvw, team
 * Description: Wit paneel met ronde hoeken: foto's, namen en functies van het bestuur. Foto vervangen: klik op de foto en kies 'Vervangen'.
 */
$dir    = get_stylesheet_directory_uri() . '/assets/images/bestuur/';
$people = array(
	array( 'stephanie', 'Stephanie Toorians', 'Voorzitter' ),
	array( 'marcel', 'Marcel Maas', 'Voorzitter' ),
	array( 'nicole', 'Nicole Spapens', 'Penningmeester' ),
	array( 'koen', 'Koen van den Dries', 'Sponsorzaken' ),
	array( 'suzanne', 'Suzan Mandemakers', 'Werkgroep' ),
	array( 'janneke', 'Janneke van Breugel', 'Werkgroep' ),
);
?>
<!-- wp:group {"tagName":"section","anchor":"bestuur","align":"full","className":"jvw-section jvw-panel jvw-panel--round","lock":{"move":true,"remove":true},"style":{"spacing":{"blockGap":"2rem"}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<section id="bestuur" class="wp-block-group alignfull jvw-section jvw-panel jvw-panel--round has-base-background-color has-background">
<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Ons bestuur</h2>
<!-- /wp:heading -->

<!-- wp:group {"align":"wide","className":"jvw-bestuur","style":{"spacing":{"blockGap":"1.5rem"}},"layout":{"type":"grid","minimumColumnWidth":"10rem"}} -->
<div class="wp-block-group alignwide jvw-bestuur">
<?php foreach ( $people as $p ) : ?>
<!-- wp:group {"style":{"spacing":{"blockGap":"0.2rem"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group">
<!-- wp:image {"width":"140px","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url( $dir . $p[0] . '.jpg' ); ?>" alt="<?php echo esc_attr( $p[1] ); ?>" style="width:140px"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"700"}}} -->
<p class="has-text-align-center" style="font-weight:700"><?php echo esc_html( $p[1] ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"align":"center","textColor":"accent-4","fontSize":"small"} -->
<p class="has-text-align-center has-accent-4-color has-text-color has-small-font-size"><?php echo esc_html( $p[2] ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
