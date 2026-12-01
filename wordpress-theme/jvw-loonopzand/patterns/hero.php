<?php
/**
 * Title: Openingsbeeld (hero)
 * Slug: jvw-loonopzand/hero
 * Categories: jvw, banner
 * Description: Grote foto met paarse waas, datum van de week en inschrijfknoppen.
 */
$img = get_stylesheet_directory_uri() . '/assets/images/hero.jpg';
?>
<!-- wp:cover {"url":"<?php echo esc_url( $img ); ?>","dimRatio":60,"overlayColor":"accent-2","isUserOverlayColor":true,"focalPoint":{"x":0.5,"y":0.6},"minHeight":82,"minHeightUnit":"vh","contentPosition":"center center","align":"full","className":"jvw-section","lock":{"move":true,"remove":true},"style":{"spacing":{"padding":{"top":"clamp(3rem, 8vw, 5.5rem)","bottom":"clamp(3rem, 8vw, 5.5rem)","left":"1.5rem","right":"1.5rem"}}},"layout":{"type":"constrained","contentSize":"820px"}} -->
<div class="wp-block-cover alignfull jvw-section" style="padding-top:clamp(3rem, 8vw, 5.5rem);padding-right:1.5rem;padding-bottom:clamp(3rem, 8vw, 5.5rem);padding-left:1.5rem;min-height:82vh"><span aria-hidden="true" class="wp-block-cover__background has-accent-2-background-color has-background-dim-60 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( $img ); ?>" style="object-position:50% 60%" data-object-fit="cover" data-object-position="50% 60%"/><div class="wp-block-cover__inner-container">
<!-- wp:heading {"textAlign":"center","level":1,"textColor":"base"} -->
<h1 class="wp-block-heading has-text-align-center has-base-color has-text-color">Jeugdvakantiewerk</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"500","textTransform":"uppercase","letterSpacing":"0.08em"}},"textColor":"accent-6","fontFamily":"oswald","fontSize":"x-large"} -->
<p class="has-text-align-center has-accent-6-color has-text-color has-oswald-font-family has-x-large-font-size" style="font-weight:500;letter-spacing:0.08em;text-transform:uppercase">17-8 t/m 21-8-2026</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","textColor":"base","fontSize":"large"} -->
<p class="has-text-align-center has-base-color has-text-color has-large-font-size">Stichting Jeugdvakantiewerk organiseert elk jaar een gezellige zomerweek voor kinderen van de basisscholen in Loon op Zand. In het hele dorp is er voor de kinderen een programma met spelletjes, speurtochten, knutselactiviteiten, workshops en toneel. Dit alles in een speciaal bedacht thema.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"1.5rem"}}}} -->
<div class="wp-block-buttons" style="margin-top:1.5rem">
<!-- wp:button {"backgroundColor":"accent-6","textColor":"contrast"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-contrast-color has-accent-6-background-color has-text-color has-background wp-element-button" href="https://airtable.com/appn5nVBshYqDEtYe/shrxjY1Ddl3URCaiz">Inschrijven kinderen</a></div>
<!-- /wp:button -->

<!-- wp:button {"textColor":"base","className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-base-color has-text-color wp-element-button" href="#vrijwilligers">Word vrijwilliger</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div></div>
<!-- /wp:cover -->
