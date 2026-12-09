<?php
/**
 * Title: Vrijwilligers
 * Slug: jvw-loonopzand/vrijwilligers
 * Categories: jvw, call-to-action
 * Description: Foto naast een donkerpaarse kaart met de oproep voor vrijwilligers en een knop naar de pagina Inschrijven.
 */
$img = get_stylesheet_directory_uri() . '/assets/images/vrijwilligers.jpg';
?>
<!-- wp:group {"tagName":"section","anchor":"vrijwilligers","align":"full","className":"jvw-section","lock":{"move":true,"remove":true},"layout":{"type":"constrained"}} -->
<section id="vrijwilligers" class="wp-block-group alignfull jvw-section">
<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"2.5rem"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center">
<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"jvw-blob jvw-blob--alt"} -->
<figure class="wp-block-image size-large jvw-blob jvw-blob--alt"><img src="<?php echo esc_url( $img ); ?>" alt="Vrijwilligers van Jeugdvakantiewerk Loon op Zand"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">
<!-- wp:group {"className":"jvw-volunteer-card","backgroundColor":"accent-2","textColor":"base","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-volunteer-card has-base-color has-accent-2-background-color has-text-color has-background">
<!-- wp:heading {"textColor":"base"} -->
<h2 class="wp-block-heading has-base-color has-text-color">Zonder vrijwilligers geen Jeugdvakantiewerk</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"accent-3"} -->
<p class="has-accent-3-color has-text-color">Begeleid een groepje, help achter de schermen of speel mee in het toneel. Ook als je maar 2 of 3 dagen kunt, ben je van harte welkom.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"accent-5","fontSize":"small"} -->
<p class="has-accent-5-color has-text-color has-small-font-size">Het hele jaar wordt er gewerkt aan het programma, en tijdens de week kunnen we niet zonder de begeleiders en de mensen die achter de schermen zorgen dat alles vlekkeloos verloopt.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"1.75rem"}}}} -->
<div class="wp-block-buttons" style="margin-top:1.75rem">
<!-- wp:button {"backgroundColor":"accent-6","textColor":"contrast"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-contrast-color has-accent-6-background-color has-text-color has-background wp-element-button" href="/inschrijven/#vrijwilligers">Meld je aan als vrijwilliger</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->
