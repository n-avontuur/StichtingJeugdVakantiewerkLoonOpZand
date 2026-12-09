<?php
/**
 * Title: Openingsbeeld (hero)
 * Slug: jvw-loonopzand/hero
 * Categories: jvw, banner
 * Description: Titel, korte uitleg en inschrijfknoppen naast een grote foto met een gele datumsticker en de prijs.
 */
$img = get_stylesheet_directory_uri() . '/assets/images/hero.jpg';
?>
<!-- wp:group {"tagName":"section","anchor":"top","align":"full","className":"jvw-section jvw-hero","lock":{"move":true,"remove":true},"layout":{"type":"constrained"}} -->
<section id="top" class="wp-block-group alignfull jvw-section jvw-hero">
<!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"jvw-hero-cols"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center jvw-hero-cols">
<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Zomer [jvw_jaar] · Loon op Zand</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"jvw-hero-title"} -->
<h1 class="wp-block-heading jvw-hero-title">Een week vol avontuur, spel en toneel</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"jvw-lead"} -->
<p class="jvw-lead">Elk jaar organiseert Stichting Jeugdvakantiewerk een zomerweek voor alle basisschoolkinderen uit Loon op Zand. Speurtochten, knutselen, bosspelen en toneel, in een speciaal bedacht thema.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"backgroundColor":"accent-6","textColor":"contrast"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-contrast-color has-accent-6-background-color has-text-color has-background wp-element-button" href="/inschrijven/#formulier-kinderen">Inschrijven kinderen</a></div>
<!-- /wp:button -->

<!-- wp:button {"textColor":"accent-2","className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-accent-2-color has-text-color wp-element-button" href="#vrijwilligers">Word vrijwilliger</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">
<!-- wp:group {"className":"jvw-hero-media","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-hero-media">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"jvw-blob"} -->
<figure class="wp-block-image size-large jvw-blob"><img src="<?php echo esc_url( $img ); ?>" alt="Kinderen bij een activiteit van Jeugdvakantiewerk"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"jvw-sticker"} -->
<p class="jvw-sticker">[jvw_sticker]</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-price"} -->
<p class="jvw-price"><strong>[jvw_prijs]</strong>per kind, hele week</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->
