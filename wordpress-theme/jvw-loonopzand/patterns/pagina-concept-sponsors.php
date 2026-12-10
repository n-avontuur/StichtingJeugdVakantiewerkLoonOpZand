<?php
/**
 * Title: Pagina Concept sponsors
 * Slug: jvw-loonopzand/pagina-concept-sponsors
 * Categories: jvw
 * Post Types: page
 * Block Types: core/post-content
 * Description: Pagina 'concept_sponsors' om aan het bestuur te laten zien: vijf ontwerpen voor de sectie Sponsoren (lopende band, prikbord, niveaus, logo-muur, selectie), elk met de echte logo's en de voor- en nadelen. Niet in het menu en niet vindbaar in Google.
 */
$dir = get_stylesheet_directory_uri() . '/assets/images/sponsoren/';
?>
<!-- wp:group {"tagName":"section","align":"full","className":"jvw-section jvw-hero","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull jvw-section jvw-hero">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Concept · voor het bestuur</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"jvw-hero-title"} -->
<h1 class="wp-block-heading jvw-hero-title">Vijf manieren om de sponsoren te tonen</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"jvw-lead"} -->
<p class="jvw-lead">Hieronder staan vijf ontwerpen voor de sectie Sponsoren op de homepage, met de echte logo's. Kies er één (of een combinatie). Deze pagina staat niet in het menu en wordt niet door Google gevonden.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-concept-nav"} -->
<p class="jvw-concept-nav"><a href="#concept-1">1 · Lopende band</a> · <a href="#concept-2">2 · Prikbord</a> · <a href="#concept-3">3 · Sponsorniveaus</a> · <a href="#concept-4">4 · Logo-muur</a> · <a href="#concept-5">5 · Selectie</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"concept-1","align":"full","className":"jvw-section jvw-panel jvw-panel--round jvw-concept","style":{"spacing":{"blockGap":"1.25rem","margin":{"top":"1.5rem"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<section id="concept-1" class="wp-block-group alignfull jvw-section jvw-panel jvw-panel--round jvw-concept has-base-background-color has-background" style="margin-top:1.5rem">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Concept 1</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Lopende band</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Twee rijen logo's die langzaam in tegengestelde richting voorbij schuiven. Neemt weinig hoogte in en voelt levendig. Met de muis erop staat de band stil.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Dankzij onze sponsoren</h2>
<!-- /wp:heading -->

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

<!-- wp:columns {"align":"wide","className":"jvw-concept-notes","style":{"spacing":{"margin":{"top":"1.5rem"}}}} -->
<div class="wp-block-columns alignwide jvw-concept-notes" style="margin-top:1.5rem">
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Bouwen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Gewone galerij met een extra CSS-klasse.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Klein script in het thema maakt er de band van.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Voordelen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Compact: twee rijen in plaats van zeven.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Elke sponsor komt even groot voorbij.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Nadelen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Je ziet nooit alles tegelijk.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Bij "minder beweging" op telefoon of pc staat het gewone raster.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"concept-2","align":"full","className":"jvw-section jvw-panel jvw-panel--round jvw-concept jvw-concept--prikbord","style":{"spacing":{"blockGap":"1.25rem","margin":{"top":"1.5rem"}}},"backgroundColor":"accent-1","layout":{"type":"constrained"}} -->
<section id="concept-2" class="wp-block-group alignfull jvw-section jvw-panel jvw-panel--round jvw-concept jvw-concept--prikbord has-accent-1-background-color has-background" style="margin-top:1.5rem">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Concept 2</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Prikbord met stickers</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Logo's als witte kaartjes, licht scheef op een paarse band geprikt met een gele punaise. Speels en past bij een kinderweek.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Dankzij onze sponsoren</h2>
<!-- /wp:heading -->

<!-- wp:gallery {"columns":6,"imageCrop":false,"linkTo":"none","sizeSlug":"full","align":"wide","className":"jvw-sponsors jvw-sponsors--prikbord","style":{"spacing":{"blockGap":{"top":"1rem","left":"1rem"}}}} -->
<figure class="wp-block-gallery alignwide has-nested-images columns-6 jvw-sponsors jvw-sponsors--prikbord">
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

<!-- wp:columns {"align":"wide","className":"jvw-concept-notes","style":{"spacing":{"margin":{"top":"1.5rem"}}}} -->
<div class="wp-block-columns alignwide jvw-concept-notes" style="margin-top:1.5rem">
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Bouwen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Dezelfde galerij, andere CSS-klasse.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Sectie krijgt een paarse achtergrond.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Voordelen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Het meeste karakter.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Alles in één oogopslag.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Nadelen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Neemt net zo veel hoogte in als nu.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Scheve logo's zijn iets minder strak.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"concept-3","align":"full","className":"jvw-section jvw-panel jvw-panel--round jvw-concept","style":{"spacing":{"blockGap":"1.25rem","margin":{"top":"1.5rem"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<section id="concept-3" class="wp-block-group alignfull jvw-section jvw-panel jvw-panel--round jvw-concept has-base-background-color has-background" style="margin-top:1.5rem">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Concept 3</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Sponsorniveaus</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Hoofdsponsoren groot, sponsoren normaal en kleine bijdragen als namenlijst. De indeling hieronder is een voorbeeld; het bestuur bepaalt wie waar staat.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Dankzij onze sponsoren</h2>
<!-- /wp:heading -->

<!-- wp:heading {"textAlign":"center","level":3} -->
<h3 class="wp-block-heading has-text-align-center">Hoofdsponsoren</h3>
<!-- /wp:heading -->

<!-- wp:gallery {"columns":4,"imageCrop":false,"linkTo":"none","sizeSlug":"full","align":"wide","className":"jvw-sponsors jvw-sponsors--goud","style":{"spacing":{"blockGap":{"top":"1rem","left":"1rem"}}}} -->
<figure class="wp-block-gallery alignwide has-nested-images columns-4 jvw-sponsors jvw-sponsors--goud">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'plus.png' ); ?>" alt="Plus Ammerlaan Loon op Zand"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'financien.png' ); ?>" alt="De Financiën"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'rooij.png' ); ?>" alt="Bouwbedrijf van Rooij"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'struycken.jpg' ); ?>" alt="Struycken installaties"/></figure>
<!-- /wp:image -->
</figure>
<!-- /wp:gallery -->

<!-- wp:heading {"textAlign":"center","level":3} -->
<h3 class="wp-block-heading has-text-align-center">Sponsoren</h3>
<!-- /wp:heading -->

<!-- wp:gallery {"columns":6,"imageCrop":false,"linkTo":"none","sizeSlug":"full","align":"wide","className":"jvw-sponsors","style":{"spacing":{"blockGap":{"top":"1rem","left":"1rem"}}}} -->
<figure class="wp-block-gallery alignwide has-nested-images columns-6 jvw-sponsors">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'uno.png' ); ?>" alt="Uno Animo"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'amo.jpg' ); ?>" alt="AMO begeleiding en opvang"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'kuip.jpg' ); ?>" alt="De Kuip Loon op Zand"/></figure>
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
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'dagemo.png' ); ?>" alt="Dagemo"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'dtm.png' ); ?>" alt="DTM Mobility"/></figure>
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
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'keulemans.png' ); ?>" alt="Keulemans vastgoedbeheer en bouwadvies"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'buitenlust.png' ); ?>" alt="Kinderopvang Buitenlust"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'paijmans.jpg' ); ?>" alt="Nick Paijmans tuinaanleg en onderhoud"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'primera.png' ); ?>" alt="Primera Paijmans"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'sens.png' ); ?>" alt="Sens gezondheidszorg"/></figure>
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
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'vermeer.png' ); ?>" alt="Vermeer sierbestrating"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $dir . 'vromans.jpg' ); ?>" alt="Vromans-van Hal BV"/></figure>
<!-- /wp:image -->
</figure>
<!-- /wp:gallery -->

<!-- wp:heading {"textAlign":"center","level":3} -->
<h3 class="wp-block-heading has-text-align-center">Vrienden van Jeugdvakantiewerk</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">EasyFit · Gewoon Tommie · Kaatje V · Lekker gewoon uit Loon · Meja · ROK metaal · Salon Ameno · VanDoClean · Voetbal Party · Wout van Eijdhoven onderhoud en schilderwerk</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"align":"wide","className":"jvw-concept-notes","style":{"spacing":{"margin":{"top":"1.5rem"}}}} -->
<div class="wp-block-columns alignwide jvw-concept-notes" style="margin-top:1.5rem">
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Bouwen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Twee galerijen en een alinea met namen.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Alleen CSS.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Voordelen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Reden om meer te sponsoren.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Rustiger: niet 37 logo's even hard.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Nadelen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Bestuur moet bedragen per niveau afspreken.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Gevoelig: wie staat bij de vrienden?</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"concept-4","align":"full","className":"jvw-section jvw-panel jvw-panel--round jvw-concept","style":{"spacing":{"blockGap":"1.25rem","margin":{"top":"1.5rem"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<section id="concept-4" class="wp-block-group alignfull jvw-section jvw-panel jvw-panel--round jvw-concept has-base-background-color has-background" style="margin-top:1.5rem">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Concept 4</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Logo-muur</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Strak raster met dunne lijnen. De logo's staan in grijstinten en krijgen kleur als je er met de muis overheen gaat. Op telefoons staan ze gewoon in kleur.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Dankzij onze sponsoren</h2>
<!-- /wp:heading -->

<!-- wp:gallery {"columns":6,"imageCrop":false,"linkTo":"none","sizeSlug":"full","align":"wide","className":"jvw-sponsors jvw-sponsors--muur","style":{"spacing":{"blockGap":{"top":"1rem","left":"1rem"}}}} -->
<figure class="wp-block-gallery alignwide has-nested-images columns-6 jvw-sponsors jvw-sponsors--muur">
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

<!-- wp:columns {"align":"wide","className":"jvw-concept-notes","style":{"spacing":{"margin":{"top":"1.5rem"}}}} -->
<div class="wp-block-columns alignwide jvw-concept-notes" style="margin-top:1.5rem">
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Bouwen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Galerij met CSS-klasse.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Grijs en kleur via CSS.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Voordelen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Logo's met verschillende kleuren vloeken niet meer.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Rustig en volwassen.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Nadelen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Minder vrolijk.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Sommige sponsors zien hun logo liever in kleur.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"concept-5","align":"full","className":"jvw-section jvw-panel jvw-panel--round jvw-concept","style":{"spacing":{"blockGap":"1.25rem","margin":{"top":"1.5rem"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<section id="concept-5" class="wp-block-group alignfull jvw-section jvw-panel jvw-panel--round jvw-concept has-base-background-color has-background" style="margin-top:1.5rem">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Concept 5</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Selectie + "Bekijk alle sponsoren"</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Twaalf logo's direct zichtbaar, de rest achter een uitklapblok. De homepage blijft kort en niemand valt weg.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Dankzij onze sponsoren</h2>
<!-- /wp:heading -->

<!-- wp:gallery {"columns":6,"imageCrop":false,"linkTo":"none","sizeSlug":"full","align":"wide","className":"jvw-sponsors","style":{"spacing":{"blockGap":{"top":"1rem","left":"1rem"}}}} -->
<figure class="wp-block-gallery alignwide has-nested-images columns-6 jvw-sponsors">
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
</figure>
<!-- /wp:gallery -->

<!-- wp:details {"className":"jvw-fold jvw-concept-meer"} -->
<details class="wp-block-details jvw-fold jvw-concept-meer"><summary>Bekijk alle sponsoren</summary>
<!-- wp:gallery {"columns":6,"imageCrop":false,"linkTo":"none","sizeSlug":"full","align":"wide","className":"jvw-sponsors","style":{"spacing":{"blockGap":{"top":"1rem","left":"1rem"}}}} -->
<figure class="wp-block-gallery alignwide has-nested-images columns-6 jvw-sponsors">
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
</details>
<!-- /wp:details -->

<!-- wp:columns {"align":"wide","className":"jvw-concept-notes","style":{"spacing":{"margin":{"top":"1.5rem"}}}} -->
<div class="wp-block-columns alignwide jvw-concept-notes" style="margin-top:1.5rem">
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Bouwen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Galerij + het standaard blok Details.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Geen script nodig.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Voordelen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Kortste homepage.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Raster blijft zoals nu.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Nadelen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Wie staat in de eerste twaalf?</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Achter de knop kijkt niet iedereen.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->
