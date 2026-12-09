<?php
/**
 * Title: Pagina Inschrijven
 * Slug: jvw-loonopzand/pagina-inschrijven
 * Categories: jvw, featured
 * Post Types: page
 * Block Types: core/post-content
 * Description: Pagina 'inschrijven': twee kaarten met knoppen die elk een pop-up openen, met eerst de uitleg en daaronder het formulier, voor kinderen (alle kinderen in één keer) en vrijwilligers (daghulp of weekhulp). De formulieren komen uit Fluent Forms; zolang die er niet zijn, staat er een melding.
 */
$docs = get_stylesheet_directory_uri() . '/assets/docs/';
$fb   = function_exists( 'jvw_social_url' ) ? jvw_social_url( 'facebook' ) : 'https://www.facebook.com/jeugdvakantiewerkloonopzand/';
?>
<!-- wp:group {"tagName":"section","align":"full","className":"jvw-section jvw-hero","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull jvw-section jvw-hero">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Inschrijven · Zomer [jvw_jaar]</p>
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
<p>Voor alle kinderen van de drie Loonse basisscholen, of van wie een ouder in Loon op Zand woont. Een kaartje kost <strong>[jvw_prijs] per kind</strong> voor de hele week.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Je schrijft al je kinderen in één keer in en betaalt daarna direct met iDEAL.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"backgroundColor":"accent-6","textColor":"contrast"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-contrast-color has-accent-6-background-color has-text-color has-background wp-element-button" href="#formulier-kinderen">Kinderen inschrijven</a></div>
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
<p class="has-accent-3-color has-text-color"><strong>Daghulp:</strong> help één of meer dagdelen mee bij de activiteiten, het toneel of het materiaal.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"accent-3"} -->
<p class="has-accent-3-color has-text-color"><strong>Weekhulp:</strong> begeleid de hele week een groepje kinderen.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"backgroundColor":"accent-6","textColor":"contrast"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-contrast-color has-accent-6-background-color has-text-color has-background wp-element-button" href="#formulier-vrijwilligers">Aanmelden als vrijwilliger</a></div>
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

<!-- wp:group {"tagName":"section","anchor":"formulier-kinderen","align":"full","className":"jvw-popup","layout":{"type":"default"}} -->
<section id="formulier-kinderen" class="wp-block-group alignfull jvw-popup">
<!-- wp:group {"className":"jvw-popup-box jvw-card","backgroundColor":"base","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-popup-box jvw-card has-base-background-color has-background">
<!-- wp:html -->
<div class="jvw-popup-balk"><a class="jvw-popup-sluiten" href="#kinderen" aria-label="Sluiten" title="Sluiten">&times;</a></div>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Inschrijven · Zomer [jvw_jaar]</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Kinderen inschrijven</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color">Je regelt alles in één keer op deze website, ook als je meerdere kinderen inschrijft. Een kaartje kost <strong>[jvw_prijs] per kind</strong> voor de hele week.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"jvw-popup-kop"} -->
<h3 class="wp-block-heading jvw-popup-kop">Zo werkt het inschrijven</h3>
<!-- /wp:heading -->

<!-- wp:group {"className":"jvw-steps","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"grid","minimumColumnWidth":"13rem"}} -->
<div class="wp-block-group jvw-steps">
<!-- wp:group {"className":"jvw-step","backgroundColor":"accent-3","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-step has-accent-3-background-color has-background">
<!-- wp:paragraph {"className":"jvw-step-number","textColor":"accent-1"} -->
<p class="jvw-step-number has-accent-1-color has-text-color">1</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Formulier invullen</h4>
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

<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Betalen met iDEAL</h4>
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

<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Bevestiging per mail</h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Je krijgt meteen een bevestiging. De groepsindeling en het programmaboek volgen later.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small"} -->
<p class="has-accent-4-color has-text-color has-small-font-size">Lees ook de <a href="<?php echo esc_url( $docs . 'regels-en-afspraken-kaartverkoop.pdf' ); ?>">regels en afspraken rond de kaartverkoop</a> (pdf) en onze <a href="/privacyverklaring/">privacyverklaring</a>. Vragen? Mail naar <a href="mailto:info@jeugdvakantiewerkloonopzand.nl">info@jeugdvakantiewerkloonopzand.nl</a>.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"jvw-popup-kop jvw-popup-kop--formulier"} -->
<h3 class="wp-block-heading jvw-popup-kop jvw-popup-kop--formulier">Vul het formulier in</h3>
<!-- /wp:heading -->

<!-- wp:shortcode -->
[jvw_formulier titel="Inschrijven kinderen" wacht_op_opening="1"]
<!-- /wp:shortcode -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"formulier-vrijwilligers","align":"full","className":"jvw-popup","layout":{"type":"default"}} -->
<section id="formulier-vrijwilligers" class="wp-block-group alignfull jvw-popup">
<!-- wp:group {"className":"jvw-popup-box jvw-card","backgroundColor":"base","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-popup-box jvw-card has-base-background-color has-background">
<!-- wp:html -->
<div class="jvw-popup-balk"><a class="jvw-popup-sluiten" href="#vrijwilligers" aria-label="Sluiten" title="Sluiten">&times;</a></div>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Vrijwilligers · Zomer [jvw_jaar]</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Aanmelden als vrijwilliger</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color">Kies in het formulier of je wilt helpen als daghulp of als weekhulp. Daarna verschijnen de vragen die daarbij horen. Na het aanmelden krijg je een bevestiging per mail.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"jvw-steps","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"grid","minimumColumnWidth":"13rem"}} -->
<div class="wp-block-group jvw-steps">
<!-- wp:group {"className":"jvw-step","backgroundColor":"accent-3","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-step has-accent-3-background-color has-background">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Daghulp</h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Help één of meer dagdelen mee bij de activiteiten, het toneel of het materiaal.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"jvw-step","backgroundColor":"accent-3","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-step has-accent-3-background-color has-background">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Weekhulp</h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Begeleid de hele week een groepje kinderen.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"className":"jvw-popup-kop jvw-popup-kop--formulier"} -->
<h3 class="wp-block-heading jvw-popup-kop jvw-popup-kop--formulier">Vul het formulier in</h3>
<!-- /wp:heading -->

<!-- wp:shortcode -->
[jvw_formulier titel="Aanmelden vrijwilligers"]
<!-- /wp:shortcode -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
