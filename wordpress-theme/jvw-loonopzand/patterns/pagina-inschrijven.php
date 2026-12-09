<?php
/**
 * Title: Pagina Inschrijven
 * Slug: jvw-loonopzand/pagina-inschrijven
 * Categories: jvw, featured
 * Post Types: page
 * Block Types: core/post-content
 * Description: Startinhoud voor de pagina 'inschrijven': kaarten voor kinderen en vrijwilligers en uitleg hoe inschrijven en betalen straks werkt. Het echte formulier komt later in de witte kaart.
 */
$docs = get_stylesheet_directory_uri() . '/assets/docs/';
$fb   = function_exists( 'jvw_social_url' ) ? jvw_social_url( 'facebook' ) : 'https://www.facebook.com/jeugdvakantiewerkloonopzand/';
?>
<!-- wp:group {"tagName":"section","align":"full","className":"jvw-section jvw-hero","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull jvw-section jvw-hero">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Inschrijven · Zomer 2027</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"jvw-hero-title"} -->
<h1 class="wp-block-heading jvw-hero-title">Doe mee met Jeugdvakantiewerk</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"jvw-lead"} -->
<p class="jvw-lead">Schrijf je kinderen in voor de zomerweek, of meld je aan als vrijwilliger. Kies hieronder wat bij jou past.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"2.5rem"},"blockGap":{"left":"1.5rem","top":"1.5rem"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:2.5rem">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"anchor":"kinderen","className":"jvw-card","backgroundColor":"base","layout":{"type":"default"}} -->
<div id="kinderen" class="wp-block-group jvw-card has-base-background-color has-background">
<!-- wp:heading -->
<h2 class="wp-block-heading">Kinderen inschrijven</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Voor alle kinderen van de drie Loonse basisscholen, of van wie een ouder in Loon op Zand woont. Een kaartje kost <strong>€ 20 per kind</strong> voor de hele week.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-notice"} -->
<p class="jvw-notice"><strong>De inschrijving voor 2027 is nog niet geopend.</strong> We maken de datum ruim van tevoren bekend op deze pagina, op Facebook en in Rond de Toren.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"textColor":"accent-2","className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-accent-2-color has-text-color wp-element-button" href="<?php echo esc_url( $fb ); ?>" target="_blank" rel="noreferrer noopener">Volg ons op Facebook</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"anchor":"vrijwilligers","className":"jvw-card","backgroundColor":"accent-2","textColor":"base","layout":{"type":"default"}} -->
<div id="vrijwilligers" class="wp-block-group jvw-card has-base-color has-accent-2-background-color has-text-color has-background">
<!-- wp:heading {"textColor":"base"} -->
<h2 class="wp-block-heading has-base-color has-text-color">Vrijwilliger worden</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"accent-3"} -->
<p class="has-accent-3-color has-text-color">Begeleid een groepje, help achter de schermen of speel mee in het toneel. Ook als je maar 2 of 3 dagen kunt, ben je van harte welkom.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"accent-3"} -->
<p class="has-accent-3-color has-text-color">Stuur ons een mailtje met je naam, telefoonnummer en welke dagen je kunt. Dan nemen we contact met je op.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"backgroundColor":"accent-6","textColor":"contrast"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-contrast-color has-accent-6-background-color has-text-color has-background wp-element-button" href="mailto:info@jeugdvakantiewerkloonopzand.nl?subject=Ik%20wil%20vrijwilliger%20worden">Meld je aan per mail</a></div>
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

<!-- wp:group {"tagName":"section","align":"full","className":"jvw-section jvw-panel jvw-panel--top","backgroundColor":"base","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull jvw-section jvw-panel jvw-panel--top has-base-background-color has-background">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:heading -->
<h2 class="wp-block-heading">Zo werkt het inschrijven</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color">Je regelt alles in één keer op deze website, ook als je meerdere kinderen inschrijft.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"jvw-steps","style":{"spacing":{"blockGap":"1rem","margin":{"top":"2rem"}}},"layout":{"type":"grid","minimumColumnWidth":"15rem"}} -->
<div class="wp-block-group alignwide jvw-steps" style="margin-top:2rem">
<!-- wp:group {"className":"jvw-step","backgroundColor":"accent-3","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-step has-accent-3-background-color has-background">
<!-- wp:paragraph {"className":"jvw-step-number","textColor":"accent-1"} -->
<p class="jvw-step-number has-accent-1-color has-text-color">1</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Formulier invullen</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Je gegevens en die van je kinderen, met hun groep en bij wie ze graag in de groep willen.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"jvw-step","backgroundColor":"accent-3","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-step has-accent-3-background-color has-background">
<!-- wp:paragraph {"className":"jvw-step-number","textColor":"accent-1"} -->
<p class="jvw-step-number has-accent-1-color has-text-color">2</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Betalen met iDEAL</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Je betaalt direct online. Pas na een geslaagde betaling is de inschrijving definitief.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"jvw-step","backgroundColor":"accent-3","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-step has-accent-3-background-color has-background">
<!-- wp:paragraph {"className":"jvw-step-number","textColor":"accent-1"} -->
<p class="jvw-step-number has-accent-1-color has-text-color">3</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Bevestiging per mail</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Je krijgt meteen een bevestiging. De groepsindeling en het programmaboek volgen later.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"2rem"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="margin-top:2rem">
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size">Lees ook de <a href="<?php echo esc_url( $docs . 'regels-en-afspraken-kaartverkoop.pdf' ); ?>">regels en afspraken rond de kaartverkoop</a> (pdf) en onze <a href="/privacyverklaring/">privacyverklaring</a>. Vragen? Mail naar <a href="mailto:info@jeugdvakantiewerkloonopzand.nl">info@jeugdvakantiewerkloonopzand.nl</a>.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
