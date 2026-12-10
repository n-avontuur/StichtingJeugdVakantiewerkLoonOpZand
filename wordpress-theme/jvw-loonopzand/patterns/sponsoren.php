<?php
/**
 * Title: Sponsoren
 * Slug: jvw-loonopzand/sponsoren
 * Categories: jvw, gallery
 * Description: Wit paneel met ronde bovenhoeken: tekst over sponsoring, sponsorlogo's als lopende band (twee rijen) en een knop 'Wil je sponsor worden?' die een pop-up met het formulier opent. Logo toevoegen: klik op de galerij en kies 'Toevoegen'.
 */
$dir = get_stylesheet_directory_uri() . '/assets/images/sponsoren/';
?>
<!-- wp:group {"tagName":"section","anchor":"sponsoren","align":"full","className":"jvw-section jvw-panel jvw-panel--top","lock":{"move":true,"remove":true},"style":{"spacing":{"blockGap":"1.25rem"}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<section id="sponsoren" class="wp-block-group alignfull jvw-section jvw-panel jvw-panel--top has-base-background-color has-background">
<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Dankzij onze sponsoren</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Stichting Jeugdvakantiewerk Loon op Zand is voor een groot deel afhankelijk van bijdragen van organisaties en bedrijven uit Loon op Zand en omgeving. Dankzij deze sponsoren is de week mogelijk. Onze grote dank!</p>
<!-- /wp:paragraph -->

<!-- wp:gallery {"columns":6,"imageCrop":false,"linkTo":"none","sizeSlug":"full","align":"wide","className":"jvw-sponsors jvw-sponsors--band","style":{"spacing":{"blockGap":{"top":"1rem","left":"1rem"}}}} -->
<figure class="wp-block-gallery alignwide has-nested-images columns-6 jvw-sponsors jvw-sponsors--band">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'uno.png' ); ?>" alt="Uno Animo"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'amo.jpg' ); ?>" alt="AMO begeleiding en opvang"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'plus.png' ); ?>" alt="Plus Ammerlaan Loon op Zand"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'kuip.jpg' ); ?>" alt="De Kuip Loon op Zand"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'financien.png' ); ?>" alt="De Financiën"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'los.jpg' ); ?>" alt="Los in Loon"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'gero.png' ); ?>" alt="Gero interieurs"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'caravanservice.jpg' ); ?>" alt="Caravanservice Loon op Zand"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'bonheur.svg' ); ?>" alt="Bonheur horeca groep"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'oerlemans.jpg' ); ?>" alt="Bouwbedrijf Oerlemans"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'rooij.png' ); ?>" alt="Bouwbedrijf van Rooij"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'dagemo.png' ); ?>" alt="Dagemo"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'dtm.png' ); ?>" alt="DTM Mobility"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'easyfit.jpg' ); ?>" alt="EasyFit"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'tommie.jpg' ); ?>" alt="Gewoon Tommie"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'gp.png' ); ?>" alt="GP Products"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'hamers.png' ); ?>" alt="Hamers metaal en service"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'pim.jpg' ); ?>" alt="Installatiebedrijf Pim Geimer"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'kaatjev.jpg' ); ?>" alt="Kaatje V"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'keulemans.png' ); ?>" alt="Keulemans vastgoedbeheer en bouwadvies"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'buitenlust.png' ); ?>" alt="Kinderopvang Buitenlust"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'lekkergewoon.png' ); ?>" alt="Lekker gewoon uit Loon"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'meja.png' ); ?>" alt="Meja"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'paijmans.jpg' ); ?>" alt="Nick Paijmans tuinaanleg en onderhoud"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'primera.png' ); ?>" alt="Primera Paijmans"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'rok.jpg' ); ?>" alt="ROK metaal"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'ameno.jpg' ); ?>" alt="Salon Ameno"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'sens.png' ); ?>" alt="Sens gezondheidszorg"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'struycken.jpg' ); ?>" alt="Struycken installaties"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'tpc.png' ); ?>" alt="Tennis &amp; padelclub Loon op Zand"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'blauweschaap.jpg' ); ?>" alt="Uitspanning 't Blauwe Schaap"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'vanloon.jpg' ); ?>" alt="Van Loon"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'vando.png' ); ?>" alt="VanDoClean"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'vermeer.png' ); ?>" alt="Vermeer sierbestrating"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'voetbalparty.jpg' ); ?>" alt="Voetbal Party"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'vromans.jpg' ); ?>" alt="Vromans-van Hal BV"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'wout.jpg' ); ?>" alt="Wout van Eijdhoven onderhoud en schilderwerk"/></figure>
<!-- /wp:image -->
</figure>
<!-- /wp:gallery -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"1.5rem"}}}} -->
<div class="wp-block-buttons" style="margin-top:1.5rem">
<!-- wp:button {"backgroundColor":"accent-6","textColor":"contrast"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-contrast-color has-accent-6-background-color has-text-color has-background wp-element-button" href="#formulier-sponsor">Wil je sponsor worden?</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->

<!-- wp:group {"tagName":"section","anchor":"formulier-sponsor","align":"full","className":"jvw-popup","layout":{"type":"default"}} -->
<section id="formulier-sponsor" class="wp-block-group alignfull jvw-popup">
<!-- wp:group {"className":"jvw-popup-box jvw-card","backgroundColor":"base","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-popup-box jvw-card has-base-background-color has-background">
<!-- wp:html -->
<div class="jvw-popup-balk"><a class="jvw-popup-sluiten" href="#sponsoren" aria-label="Sluiten" title="Sluiten">&times;</a></div>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Sponsoren · Zomer [jvw_jaar]</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Sponsor worden</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color">Met jouw bijdrage maken we een week vol activiteiten mogelijk voor meer dan 300 kinderen uit Loon op Zand. Laat je gegevens achter, dan nemen we contact met je op. Je logo komt daarna in de rij met sponsoren op deze website.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"jvw-popup-kop jvw-popup-kop--formulier"} -->
<h3 class="wp-block-heading jvw-popup-kop jvw-popup-kop--formulier">Vul het formulier in</h3>
<!-- /wp:heading -->

<!-- wp:shortcode -->
[jvw_formulier titel="Sponsor worden" gesloten="Het formulier is op dit moment niet beschikbaar. Mail ons gerust: info@jeugdvakantiewerkloonopzand.nl."]
<!-- /wp:shortcode -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
