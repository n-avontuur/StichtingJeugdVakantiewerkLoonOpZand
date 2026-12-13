<?php
/**
 * Title: Pagina Concept onderdelen
 * Slug: jvw-loonopzand/pagina-concept-onderdelen
 * Categories: jvw
 * Post Types: page
 * Block Types: core/post-content
 * Description: Pagina 'concept_onderdelen' om aan het bestuur te laten zien: per onderdeel (Vragen, Bestuur, Vrijwilligers, Volg ons) twee ontwerpen en zeven voor de footer met de voor- en nadelen. Niet in het menu en niet vindbaar in Google.
 */
$img = get_stylesheet_directory_uri() . '/assets/images/';
?>
<!-- wp:group {"tagName":"section","align":"full","className":"jvw-section jvw-hero","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull jvw-section jvw-hero">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Concept · voor het bestuur</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"jvw-hero-title"} -->
<h1 class="wp-block-heading jvw-hero-title">Ideeën voor vijf onderdelen</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"jvw-lead"} -->
<p class="jvw-lead">Per onderdeel staan hier twee ontwerpen (voor de footer zeven), met de voor- en nadelen. Tekst die er als <em>Voorbeeldtekst</em> staat, moet nog aangeleverd worden. Deze pagina staat niet in het menu en wordt niet door Google gevonden.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-concept-nav"} -->
<p class="jvw-concept-nav"><a href="#vragen-a">Vragen</a> · <a href="#bestuur-a">Bestuur</a> · <a href="#vrijwilligers-a">Vrijwilligers</a> · <a href="#volg-ons-a">Volg ons</a> · <a href="#footer-a">Footer</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"vragen-a","align":"full","className":"jvw-section jvw-panel jvw-panel--round jvw-concept","style":{"spacing":{"blockGap":"1.25rem","margin":{"top":"1.5rem"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<section id="vragen-a" class="wp-block-group alignfull jvw-section jvw-panel jvw-panel--round jvw-concept has-base-background-color has-background" style="margin-top:1.5rem">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Vragen · concept A</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">In groepjes</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>De vragen staan per onderwerp, zodat ouders snel bij hun vraag zijn. Werkt goed als de lijst langer wordt.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Veelgestelde vragen</h2>
<!-- /wp:heading -->

<!-- wp:group {"align":"wide","className":"jvw-vragen-grid","layout":{"type":"grid","minimumColumnWidth":"20rem"}} -->
<div class="wp-block-group alignwide jvw-vragen-grid">
<!-- wp:group {"className":"jvw-vragen-groep","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-vragen-groep">
<!-- wp:heading {"level":3,"className":"jvw-vragen-cat"} -->
<h3 class="wp-block-heading jvw-vragen-cat">Inschrijven &amp; kaartjes</h3>
<!-- /wp:heading -->

<!-- wp:details {"showContent":true,"className":"jvw-fold"} -->
<details class="wp-block-details jvw-fold" open><summary>Wanneer start de kaartverkoop?</summary>
<!-- wp:paragraph -->
<p>De data van de kaartverkoop maken we ruim van tevoren bekend op deze website, op Facebook en in Rond de Toren.</p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->

<!-- wp:details {"className":"jvw-fold"} -->
<details class="wp-block-details jvw-fold"><summary>Hoe duur is een kaartje?</summary>
<!-- wp:paragraph -->
<p>Een kaartje kost [jvw_prijs] per kind.</p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"jvw-vragen-groep","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-vragen-groep">
<!-- wp:heading {"level":3,"className":"jvw-vragen-cat"} -->
<h3 class="wp-block-heading jvw-vragen-cat">De week</h3>
<!-- /wp:heading -->

<!-- wp:details {"className":"jvw-fold"} -->
<details class="wp-block-details jvw-fold"><summary>Komt mijn kind bij zijn of haar vriendjes in de groep?</summary>
<!-- wp:paragraph -->
<p>Op het inschrijfformulier kan uw kind aangeven bij wie hij of zij graag in de groep wil. Op basis daarvan stellen wij de groepen samen.</p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"jvw-vragen-groep","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-vragen-groep">
<!-- wp:heading {"level":3,"className":"jvw-vragen-cat"} -->
<h3 class="wp-block-heading jvw-vragen-cat">Vrijwilligers</h3>
<!-- /wp:heading -->

<!-- wp:details {"className":"jvw-fold"} -->
<details class="wp-block-details jvw-fold"><summary>Ik wil vrijwilliger worden, maar kan niet de hele week. Kan ik toch helpen?</summary>
<!-- wp:paragraph -->
<p>Zeker! Als daghulp help je een of meer dagdelen mee. Meld je aan via de pagina Inschrijven.</p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"jvw-vragen-groep","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-vragen-groep">
<!-- wp:heading {"level":3,"className":"jvw-vragen-cat"} -->
<h3 class="wp-block-heading jvw-vragen-cat">Privacy</h3>
<!-- /wp:heading -->

<!-- wp:details {"className":"jvw-fold"} -->
<details class="wp-block-details jvw-fold"><summary>Hoe gaat JVW Loon op Zand om met de privacy van mijn kind?</summary>
<!-- wp:paragraph -->
<p>Dat staat in onze privacyverklaring. We vragen alleen wat we echt nodig hebben.</p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","className":"jvw-concept-notes","style":{"spacing":{"margin":{"top":"1.5rem"}}}} -->
<div class="wp-block-columns alignwide jvw-concept-notes" style="margin-top:1.5rem">
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Bouwen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Gewone uitklapblokken met een kopje per groep.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Alleen CSS, geen script.</li>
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
<li>Overzichtelijk, ook met 20+ vragen.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Redacteuren voegen een vraag toe zoals nu.</li>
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
<li>Bestuur moet de vragen indelen.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Iets langer dan één lijst.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"vragen-b","align":"full","className":"jvw-section jvw-panel jvw-panel--round jvw-concept","style":{"spacing":{"blockGap":"1.25rem","margin":{"top":"1.5rem"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<section id="vragen-b" class="wp-block-group alignfull jvw-section jvw-panel jvw-panel--round jvw-concept has-base-background-color has-background" style="margin-top:1.5rem">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Vragen · concept B</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Met contactkaart</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Links een paarse kaart "Staat je vraag er niet tussen?" met een mailknop, rechts de vragen. Ouders zien meteen waar ze terechtkunnen.</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"align":"wide","className":"jvw-vragen-split"} -->
<div class="wp-block-columns alignwide jvw-vragen-split">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"jvw-vragen-contact","backgroundColor":"accent-2","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-vragen-contact has-accent-2-background-color has-background">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Staat je vraag er niet tussen?</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Mail ons gerust. We antwoorden meestal binnen een paar dagen.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"backgroundColor":"accent-6","textColor":"contrast"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-contrast-color has-accent-6-background-color has-text-color has-background wp-element-button" href="mailto:info@jeugdvakantiewerkloonopzand.nl">Mail ons</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:details {"showContent":true,"className":"jvw-fold"} -->
<details class="wp-block-details jvw-fold" open><summary>Wanneer start de kaartverkoop?</summary>
<!-- wp:paragraph -->
<p>De data van de kaartverkoop maken we ruim van tevoren bekend op deze website, op Facebook en in Rond de Toren.</p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->

<!-- wp:details {"className":"jvw-fold"} -->
<details class="wp-block-details jvw-fold"><summary>Hoe duur is een kaartje?</summary>
<!-- wp:paragraph -->
<p>Een kaartje kost [jvw_prijs] per kind.</p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->

<!-- wp:details {"className":"jvw-fold"} -->
<details class="wp-block-details jvw-fold"><summary>Komt mijn kind bij zijn of haar vriendjes in de groep?</summary>
<!-- wp:paragraph -->
<p>Op het inschrijfformulier kan uw kind aangeven bij wie hij of zij graag in de groep wil. Op basis daarvan stellen wij de groepen samen.</p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->

<!-- wp:details {"className":"jvw-fold"} -->
<details class="wp-block-details jvw-fold"><summary>Ik wil vrijwilliger worden, maar kan niet de hele week. Kan ik toch helpen?</summary>
<!-- wp:paragraph -->
<p>Zeker! Als daghulp help je een of meer dagdelen mee. Meld je aan via de pagina Inschrijven.</p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->

<!-- wp:details {"className":"jvw-fold"} -->
<details class="wp-block-details jvw-fold"><summary>Hoe gaat JVW Loon op Zand om met de privacy van mijn kind?</summary>
<!-- wp:paragraph -->
<p>Dat staat in onze privacyverklaring. We vragen alleen wat we echt nodig hebben.</p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:columns {"align":"wide","className":"jvw-concept-notes","style":{"spacing":{"margin":{"top":"1.5rem"}}}} -->
<div class="wp-block-columns alignwide jvw-concept-notes" style="margin-top:1.5rem">
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Bouwen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Twee kolommen: een kaart en de uitklapblokken.</li>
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
<li>Minder mails met vragen die er al staan, en een duidelijke uitweg.</li>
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
<li>Op telefoon komt de kaart boven de vragen.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"bestuur-a","align":"full","className":"jvw-section jvw-panel jvw-panel--round jvw-concept","style":{"spacing":{"blockGap":"1.25rem","margin":{"top":"1.5rem"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<section id="bestuur-a" class="wp-block-group alignfull jvw-section jvw-panel jvw-panel--round jvw-concept has-base-background-color has-background" style="margin-top:1.5rem">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Bestuur · concept A</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Kaarten met een persoonlijke zin</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Elke bestuurder op een eigen kaartje: foto, naam, functie als label en één zin in eigen woorden. Maakt het bestuur persoonlijker en benaderbaar.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Ons bestuur</h2>
<!-- /wp:heading -->

<!-- wp:group {"align":"wide","className":"jvw-bestuur-kaarten","layout":{"type":"grid","minimumColumnWidth":"14rem"}} -->
<div class="wp-block-group alignwide jvw-bestuur-kaarten">
<!-- wp:group {"className":"jvw-bestuur-kaart","backgroundColor":"accent-3","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-bestuur-kaart has-accent-3-background-color has-background">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"jvw-bestuur-foto"} -->
<figure class="wp-block-image size-large jvw-bestuur-foto"><img src="<?php echo esc_url( $img . 'bestuur/stephanie.jpg' ); ?>" alt="Stephanie Toorians"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"jvw-bestuur-naam"} -->
<p class="jvw-bestuur-naam">Stephanie Toorians</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Voorzitter</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-bestuur-zin"} -->
<p class="jvw-bestuur-zin"><em>Voorbeeldtekst</em>: één zin over wat deze persoon doet of waarom ze meedoet.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"jvw-bestuur-kaart","backgroundColor":"accent-3","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-bestuur-kaart has-accent-3-background-color has-background">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"jvw-bestuur-foto"} -->
<figure class="wp-block-image size-large jvw-bestuur-foto"><img src="<?php echo esc_url( $img . 'bestuur/marcel.jpg' ); ?>" alt="Marcel Maas"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"jvw-bestuur-naam"} -->
<p class="jvw-bestuur-naam">Marcel Maas</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Voorzitter</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-bestuur-zin"} -->
<p class="jvw-bestuur-zin"><em>Voorbeeldtekst</em>: één zin over wat deze persoon doet of waarom ze meedoet.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"jvw-bestuur-kaart","backgroundColor":"accent-3","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-bestuur-kaart has-accent-3-background-color has-background">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"jvw-bestuur-foto"} -->
<figure class="wp-block-image size-large jvw-bestuur-foto"><img src="<?php echo esc_url( $img . 'bestuur/nicole.jpg' ); ?>" alt="Nicole Spapens"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"jvw-bestuur-naam"} -->
<p class="jvw-bestuur-naam">Nicole Spapens</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Penningmeester</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-bestuur-zin"} -->
<p class="jvw-bestuur-zin"><em>Voorbeeldtekst</em>: één zin over wat deze persoon doet of waarom ze meedoet.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"jvw-bestuur-kaart","backgroundColor":"accent-3","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-bestuur-kaart has-accent-3-background-color has-background">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"jvw-bestuur-foto"} -->
<figure class="wp-block-image size-large jvw-bestuur-foto"><img src="<?php echo esc_url( $img . 'bestuur/koen.jpg' ); ?>" alt="Koen van den Dries"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"jvw-bestuur-naam"} -->
<p class="jvw-bestuur-naam">Koen van den Dries</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Sponsorzaken</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-bestuur-zin"} -->
<p class="jvw-bestuur-zin"><em>Voorbeeldtekst</em>: één zin over wat deze persoon doet of waarom ze meedoet.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"jvw-bestuur-kaart","backgroundColor":"accent-3","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-bestuur-kaart has-accent-3-background-color has-background">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"jvw-bestuur-foto"} -->
<figure class="wp-block-image size-large jvw-bestuur-foto"><img src="<?php echo esc_url( $img . 'bestuur/suzanne.jpg' ); ?>" alt="Suzan Mandemakers"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"jvw-bestuur-naam"} -->
<p class="jvw-bestuur-naam">Suzan Mandemakers</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Werkgroep</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-bestuur-zin"} -->
<p class="jvw-bestuur-zin"><em>Voorbeeldtekst</em>: één zin over wat deze persoon doet of waarom ze meedoet.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"jvw-bestuur-kaart","backgroundColor":"accent-3","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-bestuur-kaart has-accent-3-background-color has-background">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"jvw-bestuur-foto"} -->
<figure class="wp-block-image size-large jvw-bestuur-foto"><img src="<?php echo esc_url( $img . 'bestuur/janneke.jpg' ); ?>" alt="Janneke van Breugel"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"jvw-bestuur-naam"} -->
<p class="jvw-bestuur-naam">Janneke van Breugel</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Werkgroep</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-bestuur-zin"} -->
<p class="jvw-bestuur-zin"><em>Voorbeeldtekst</em>: één zin over wat deze persoon doet of waarom ze meedoet.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","className":"jvw-concept-notes","style":{"spacing":{"margin":{"top":"1.5rem"}}}} -->
<div class="wp-block-columns alignwide jvw-concept-notes" style="margin-top:1.5rem">
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Bouwen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Groepjes met foto en tekst.</li>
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
<li>Persoonlijk, past bij een vrijwilligersclub.</li>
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
<li>Iedereen moet een zin aanleveren (nu voorbeeldtekst).</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"bestuur-b","align":"full","className":"jvw-section jvw-panel jvw-panel--round jvw-concept","style":{"spacing":{"blockGap":"1.25rem","margin":{"top":"1.5rem"}}},"backgroundColor":"accent-3","layout":{"type":"constrained"}} -->
<section id="bestuur-b" class="wp-block-group alignfull jvw-section jvw-panel jvw-panel--round jvw-concept has-accent-3-background-color has-background" style="margin-top:1.5rem">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Bestuur · concept B</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Polaroids</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Foto's als polaroids, licht scheef, net als op een prikbord. Speels en passend bij de sponsoren als prikbord.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Ons bestuur</h2>
<!-- /wp:heading -->

<!-- wp:group {"align":"wide","className":"jvw-polaroids","layout":{"type":"grid","minimumColumnWidth":"11rem"}} -->
<div class="wp-block-group alignwide jvw-polaroids">
<!-- wp:group {"className":"jvw-polaroid","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-polaroid">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $img . 'bestuur/stephanie.jpg' ); ?>" alt="Stephanie Toorians"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><strong>Stephanie Toorians</strong><br>Voorzitter</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"jvw-polaroid","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-polaroid">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $img . 'bestuur/marcel.jpg' ); ?>" alt="Marcel Maas"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><strong>Marcel Maas</strong><br>Voorzitter</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"jvw-polaroid","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-polaroid">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $img . 'bestuur/nicole.jpg' ); ?>" alt="Nicole Spapens"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><strong>Nicole Spapens</strong><br>Penningmeester</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"jvw-polaroid","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-polaroid">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $img . 'bestuur/koen.jpg' ); ?>" alt="Koen van den Dries"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><strong>Koen van den Dries</strong><br>Sponsorzaken</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"jvw-polaroid","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-polaroid">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $img . 'bestuur/suzanne.jpg' ); ?>" alt="Suzan Mandemakers"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><strong>Suzan Mandemakers</strong><br>Werkgroep</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"jvw-polaroid","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-polaroid">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $img . 'bestuur/janneke.jpg' ); ?>" alt="Janneke van Breugel"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><strong>Janneke van Breugel</strong><br>Werkgroep</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","className":"jvw-concept-notes","style":{"spacing":{"margin":{"top":"1.5rem"}}}} -->
<div class="wp-block-columns alignwide jvw-concept-notes" style="margin-top:1.5rem">
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Bouwen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Zelfde foto's, andere CSS.</li>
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
<li>Vrolijk, valt op.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Geen extra tekst nodig.</li>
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
<li>Minder formeel.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"vrijwilligers-a","align":"full","className":"jvw-section jvw-panel jvw-panel--round jvw-concept","style":{"spacing":{"blockGap":"1.25rem","margin":{"top":"1.5rem"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<section id="vrijwilligers-a" class="wp-block-group alignfull jvw-section jvw-panel jvw-panel--round jvw-concept has-base-background-color has-background" style="margin-top:1.5rem">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Vrijwilligers · concept A</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Twee keuzes en een quote</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>De oproep met meteen de twee manieren om te helpen, plus een citaat van een vrijwilliger. Bezoekers zien direct wat bij hen past.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"jvw-vrijw-blok","backgroundColor":"accent-2","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-vrijw-blok has-accent-2-background-color has-background">
<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Zonder vrijwilligers geen Jeugdvakantiewerk</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"jvw-keuzes","layout":{"type":"grid","minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group jvw-keuzes">
<!-- wp:group {"className":"jvw-keuze-kaart","backgroundColor":"base","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-keuze-kaart has-base-background-color has-background">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Een of meer dagdelen</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Daghulp</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Help één of meer dagdelen mee bij de activiteiten, het toneel of het materiaal.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"jvw-keuze-kaart","backgroundColor":"base","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-keuze-kaart has-base-background-color has-background">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">De hele week</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Weekhulp</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Begeleid de hele week een groepje kinderen van jouw bouw.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:paragraph {"align":"center","className":"jvw-quote"} -->
<p class="has-text-align-center jvw-quote">“Het leukste weekje van mijn zomer, elk jaar weer.” – <em>Voorbeeldtekst</em>, vervang door een echte quote van een vrijwilliger</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"backgroundColor":"accent-6","textColor":"contrast"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-contrast-color has-accent-6-background-color has-text-color has-background wp-element-button" href="/inschrijven/#formulier-vrijwilligers">Meld je aan als vrijwilliger</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","className":"jvw-concept-notes","style":{"spacing":{"margin":{"top":"1.5rem"}}}} -->
<div class="wp-block-columns alignwide jvw-concept-notes" style="margin-top:1.5rem">
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Bouwen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Paarse kaart met twee witte keuzekaartjes en een quote.</li>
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
<li>Sluit aan op het formulier (daghulp of weekhulp).</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>De quote maakt het menselijk.</li>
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
<li>Een echte quote moet nog verzameld worden.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"vrijwilligers-b","align":"full","className":"jvw-section jvw-panel jvw-panel--round jvw-concept","style":{"spacing":{"blockGap":"1.25rem","margin":{"top":"1.5rem"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<section id="vrijwilligers-b" class="wp-block-group alignfull jvw-section jvw-panel jvw-panel--round jvw-concept has-base-background-color has-background" style="margin-top:1.5rem">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Vrijwilligers · concept B</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Grote foto met kerncijfer</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>De foto van de vrijwilligers over de hele breedte met een paarse waas, het cijfer 70+ groot in beeld en één knop.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"align":"wide","className":"jvw-vrijw-banner","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide jvw-vrijw-banner">
<!-- wp:paragraph {"align":"center","className":"jvw-groot-cijfer"} -->
<p class="has-text-align-center jvw-groot-cijfer">70+</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","className":"jvw-groot-label"} -->
<p class="has-text-align-center jvw-groot-label">vrijwilligers maken elk jaar de week mogelijk</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Doe jij ook mee?</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"jvw-midden","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-midden">
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"backgroundColor":"accent-6","textColor":"contrast"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-contrast-color has-accent-6-background-color has-text-color has-background wp-element-button" href="/inschrijven/#formulier-vrijwilligers">Meld je aan</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","className":"jvw-concept-notes","style":{"spacing":{"margin":{"top":"1.5rem"}}}} -->
<div class="wp-block-columns alignwide jvw-concept-notes" style="margin-top:1.5rem">
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Bouwen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Groep met de foto als achtergrond (CSS).</li>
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
<li>Veel indruk, kort.</li>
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
<li>Minder uitleg; de rest staat op de pagina Inschrijven.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"volg-ons-a","align":"full","className":"jvw-section jvw-panel jvw-panel--round jvw-concept","style":{"spacing":{"blockGap":"1.25rem","margin":{"top":"1.5rem"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<section id="volg-ons-a" class="wp-block-group alignfull jvw-section jvw-panel jvw-panel--round jvw-concept has-base-background-color has-background" style="margin-top:1.5rem">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Volg ons · concept A</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Fotogalerij met vergroting</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Vier foto's van vorig jaar. Klik op een foto en hij opent groot (standaard in WordPress). Daaronder de knoppen naar Facebook en Instagram.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Zo zag de week eruit</h2>
<!-- /wp:heading -->

<!-- wp:gallery {"columns":4,"linkTo":"none","sizeSlug":"large","align":"wide","className":"jvw-volg-galerij"} -->
<figure class="wp-block-gallery alignwide has-nested-images columns-4 is-cropped jvw-volg-galerij">
<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $img . 'sfeer-1.jpg' ); ?>" alt="Kinderen en vrijwilligers tijdens een activiteit"/></figure>
<!-- /wp:image -->
<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $img . 'sfeer-2.jpg' ); ?>" alt="Sfeerbeeld van de week"/></figure>
<!-- /wp:image -->
<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $img . 'vrijwilligers.jpg' ); ?>" alt="Vrijwilligers van Jeugdvakantiewerk"/></figure>
<!-- /wp:image -->
<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $img . 'hero.jpg' ); ?>" alt="Kinderen tijdens de week"/></figure>
<!-- /wp:image -->
</figure>
<!-- /wp:gallery -->

<!-- wp:group {"className":"jvw-midden","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-midden">
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"backgroundColor":"accent-6","textColor":"contrast"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-contrast-color has-accent-6-background-color has-text-color has-background wp-element-button" href="https://www.facebook.com/jeugdvakantiewerkloonopzand/">Volg ons op Facebook</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","className":"jvw-concept-notes","style":{"spacing":{"margin":{"top":"1.5rem"}}}} -->
<div class="wp-block-columns alignwide jvw-concept-notes" style="margin-top:1.5rem">
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Bouwen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Galerij met "Vergroten bij klikken" aan.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Geen code.</li>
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
<li>Bezoekers zien meer van de sfeer zonder de site te verlaten.</li>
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
<li>Foto's elk jaar vervangen.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Toestemming voor foto's van kinderen nodig.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"volg-ons-b","align":"full","className":"jvw-section jvw-panel jvw-panel--round jvw-concept","style":{"spacing":{"blockGap":"1.25rem","margin":{"top":"1.5rem"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<section id="volg-ons-b" class="wp-block-group alignfull jvw-section jvw-panel jvw-panel--round jvw-concept has-base-background-color has-background" style="margin-top:1.5rem">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Volg ons · concept B</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Compacte balk</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Eén gele balk met een korte zin en de icoontjes. Neemt bijna geen ruimte in; handig als de homepage korter moet.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"align":"wide","className":"jvw-volg-balk","backgroundColor":"accent-6","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide jvw-volg-balk has-accent-6-background-color has-background">
<!-- wp:paragraph -->
<p><strong>Volg ons</strong> voor foto's, het thema van dit jaar en nieuws over de kaartverkoop.</p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"iconColor":"accent-2","iconColorValue":"#612E76","iconBackgroundColor":"base","iconBackgroundColorValue":"#FFFFFF","size":"has-large-icon-size","className":"is-style-default","layout":{"type":"flex","justifyContent":"center"}} -->
<ul class="wp-block-social-links has-large-icon-size has-icon-color has-icon-background-color is-style-default">
<!-- wp:social-link {"url":"https://www.facebook.com/jeugdvakantiewerkloonopzand/","service":"facebook","label":"Facebook"} /-->
<!-- wp:social-link {"url":"https://www.instagram.com/","service":"instagram","label":"Instagram"} /-->
</ul>
<!-- /wp:social-links -->
</div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","className":"jvw-concept-notes","style":{"spacing":{"margin":{"top":"1.5rem"}}}} -->
<div class="wp-block-columns alignwide jvw-concept-notes" style="margin-top:1.5rem">
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Bouwen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Groep met tekst en het blok Sociale iconen.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Geen code.</li>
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
<li>Kort en rustig.</li>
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
<li>Geen foto's.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Instagram-adres moet nog worden ingevuld.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"footer-a","align":"full","className":"jvw-section jvw-panel jvw-panel--round jvw-concept","style":{"spacing":{"blockGap":"1.25rem","margin":{"top":"1.5rem"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<section id="footer-a" class="wp-block-group alignfull jvw-section jvw-panel jvw-panel--round jvw-concept has-base-background-color has-background" style="margin-top:1.5rem">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Footer · concept A</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Golvende rand</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>De footer van nu, maar met een golvende bovenrand en een zonnetje. Speelser, past bij de ronde vormen op de rest van de site.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"align":"wide","className":"jvw-fc jvw-fc--golf","backgroundColor":"accent-2","textColor":"base","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide jvw-fc jvw-fc--golf has-base-color has-accent-2-background-color has-text-color has-background">
<!-- wp:columns {"className":"jvw-fc-kolommen"} -->
<div class="wp-block-columns jvw-fc-kolommen">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"className":"jvw-fc-titel"} -->
<p class="jvw-fc-titel">Tot deze zomer!</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-fc-zacht"} -->
<p class="jvw-fc-zacht">Stichting Jeugdvakantiewerk Loon op Zand<br>Immerseelstraat 15, 5175 CH Loon op Zand</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"level":3,"className":"jvw-fc-kop"} -->
<h3 class="wp-block-heading jvw-fc-kop">Contact</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="mailto:info@jeugdvakantiewerkloonopzand.nl">info@jeugdvakantiewerkloonopzand.nl</a></p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"iconColor":"accent-2","iconColorValue":"#612E76","iconBackgroundColor":"base","iconBackgroundColorValue":"#FFFFFF","openInNewTab":true,"className":"is-style-default"} -->
<ul class="wp-block-social-links has-icon-color has-icon-background-color is-style-default">
<!-- wp:social-link {"url":"https://www.facebook.com/jeugdvakantiewerkloonopzand/","service":"facebook","label":"Facebook"} /-->
</ul>
<!-- /wp:social-links -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"level":3,"className":"jvw-fc-kop"} -->
<h3 class="wp-block-heading jvw-fc-kop">Regels &amp; privacy</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/wp-content/themes/jvw-loonopzand/assets/docs/regels-en-afspraken-kaartverkoop.pdf">Regels en afspraken kaartverkoop</a> (pdf)<br><a href="/privacyverklaring/">Privacyverklaring</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:paragraph {"className":"jvw-fc-credit"} -->
<p class="jvw-fc-credit">Website gemaakt door n.avontuur</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","className":"jvw-concept-notes","style":{"spacing":{"margin":{"top":"1.5rem"}}}} -->
<div class="wp-block-columns alignwide jvw-concept-notes" style="margin-top:1.5rem">
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Bouwen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Zelfde inhoud als nu.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Golfrand en zon met CSS.</li>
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
<li>Vrolijker einde van de pagina.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Niets nieuws om bij te houden.</li>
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
<li>Inhoudelijk niets nieuws.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"footer-b","align":"full","className":"jvw-section jvw-panel jvw-panel--round jvw-concept","style":{"spacing":{"blockGap":"1.25rem","margin":{"top":"1.5rem"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<section id="footer-b" class="wp-block-group alignfull jvw-section jvw-panel jvw-panel--round jvw-concept has-base-background-color has-background" style="margin-top:1.5rem">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Footer · concept B</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Grote afsluiter</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Een groot "Tot deze zomer!" met de datum van de week en twee knoppen: inschrijven en vrijwilliger worden. Contact en regels in één regel eronder.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"align":"wide","className":"jvw-fc jvw-fc--groot","backgroundColor":"accent-2","textColor":"base","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide jvw-fc jvw-fc--groot has-base-color has-accent-2-background-color has-text-color has-background">
<!-- wp:paragraph {"align":"center","className":"jvw-chip jvw-fc-chip"} -->
<p class="has-text-align-center jvw-chip jvw-fc-chip">Zomer [jvw_jaar]</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","className":"jvw-fc-groot"} -->
<p class="has-text-align-center jvw-fc-groot">Tot deze zomer!</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","className":"jvw-fc-week"} -->
<p class="has-text-align-center jvw-fc-week">[jvw_week]</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons">
<!-- wp:button {"backgroundColor":"accent-6","textColor":"contrast"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-contrast-color has-accent-6-background-color has-text-color has-background wp-element-button" href="/inschrijven/#formulier-kinderen">Schrijf je kinderen in</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/inschrijven/#formulier-vrijwilligers">Word vrijwilliger</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"align":"center","className":"jvw-fc-regel"} -->
<p class="has-text-align-center jvw-fc-regel"><a href="mailto:info@jeugdvakantiewerkloonopzand.nl">info@jeugdvakantiewerkloonopzand.nl</a> · <a href="https://www.facebook.com/jeugdvakantiewerkloonopzand/">Facebook</a> · <a href="/privacyverklaring/">Privacy</a> · <a href="/wp-content/themes/jvw-loonopzand/assets/docs/regels-en-afspraken-kaartverkoop.pdf">Regels kaartverkoop</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","className":"jvw-fc-credit"} -->
<p class="has-text-align-center jvw-fc-credit">Stichting Jeugdvakantiewerk Loon op Zand · Immerseelstraat 15 · Website gemaakt door n.avontuur</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","className":"jvw-concept-notes","style":{"spacing":{"margin":{"top":"1.5rem"}}}} -->
<div class="wp-block-columns alignwide jvw-concept-notes" style="margin-top:1.5rem">
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Bouwen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Datum en jaar komen uit de instellingen (shortcodes).</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Geen extra code.</li>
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
<li>Laatste duwtje om in te schrijven of te helpen.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Datum altijd actueel.</li>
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
<li>Hogere footer.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Overlapt met de gele inschrijfbalk: kies één van de twee.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"footer-c","align":"full","className":"jvw-section jvw-panel jvw-panel--round jvw-concept","style":{"spacing":{"blockGap":"1.25rem","margin":{"top":"1.5rem"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<section id="footer-c" class="wp-block-group alignfull jvw-section jvw-panel jvw-panel--round jvw-concept has-base-background-color has-background" style="margin-top:1.5rem">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Footer · concept C</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Compact</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Alles in één rustige strook: naam, contact, links en Facebook. Kort, vooral prettig op de telefoon.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"align":"wide","className":"jvw-fc jvw-fc--compact","backgroundColor":"accent-2","textColor":"base","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide jvw-fc jvw-fc--compact has-base-color has-accent-2-background-color has-text-color has-background">
<!-- wp:group {"className":"jvw-fc-strook","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group jvw-fc-strook">
<!-- wp:paragraph {"className":"jvw-fc-zacht"} -->
<p class="jvw-fc-zacht"><strong>Jeugdvakantiewerk Loon op Zand</strong><br>Immerseelstraat 15, Loon op Zand</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:info@jeugdvakantiewerkloonopzand.nl">info@jeugdvakantiewerkloonopzand.nl</a><br><a href="/privacyverklaring/">Privacy</a> · <a href="/wp-content/themes/jvw-loonopzand/assets/docs/regels-en-afspraken-kaartverkoop.pdf">Regels kaartverkoop</a></p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"iconColor":"accent-2","iconColorValue":"#612E76","iconBackgroundColor":"base","iconBackgroundColorValue":"#FFFFFF","openInNewTab":true,"className":"is-style-default"} -->
<ul class="wp-block-social-links has-icon-color has-icon-background-color is-style-default">
<!-- wp:social-link {"url":"https://www.facebook.com/jeugdvakantiewerkloonopzand/","service":"facebook","label":"Facebook"} /-->
</ul>
<!-- /wp:social-links -->
</div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"jvw-fc-credit"} -->
<p class="jvw-fc-credit">Website gemaakt door n.avontuur</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","className":"jvw-concept-notes","style":{"spacing":{"margin":{"top":"1.5rem"}}}} -->
<div class="wp-block-columns alignwide jvw-concept-notes" style="margin-top:1.5rem">
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Bouwen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Eén groep met drie stukjes naast elkaar.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Geen code.</li>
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
<li>Rustig en kort.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Snel te scannen.</li>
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
<li>Minder sfeer.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Geen "Tot deze zomer!".</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"footer-d","align":"full","className":"jvw-section jvw-panel jvw-panel--round jvw-concept","style":{"spacing":{"blockGap":"1.25rem","margin":{"top":"1.5rem"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<section id="footer-d" class="wp-block-group alignfull jvw-section jvw-panel jvw-panel--round jvw-concept has-base-background-color has-background" style="margin-top:1.5rem">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Footer · concept D</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Met route en snelle links</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Vier kolommen: adres met een knop "Plan je route", contact, snelle links naar de belangrijkste pagina's en een bedankje aan de sponsoren.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"align":"wide","className":"jvw-fc jvw-fc--route","backgroundColor":"accent-2","textColor":"base","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide jvw-fc jvw-fc--route has-base-color has-accent-2-background-color has-text-color has-background">
<!-- wp:columns {"className":"jvw-fc-kolommen"} -->
<div class="wp-block-columns jvw-fc-kolommen">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"className":"jvw-fc-titel"} -->
<p class="jvw-fc-titel">Tot deze zomer!</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-fc-zacht"} -->
<p class="jvw-fc-zacht">Stichting Jeugdvakantiewerk Loon op Zand<br>Immerseelstraat 15, 5175 CH Loon op Zand</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"backgroundColor":"accent-6","textColor":"contrast"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-contrast-color has-accent-6-background-color has-text-color has-background wp-element-button" href="https://www.google.com/maps/search/?api=1&amp;query=Immerseelstraat+15+Loon+op+Zand">Plan je route</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"level":3,"className":"jvw-fc-kop"} -->
<h3 class="wp-block-heading jvw-fc-kop">Contact</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="mailto:info@jeugdvakantiewerkloonopzand.nl">info@jeugdvakantiewerkloonopzand.nl</a></p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"iconColor":"accent-2","iconColorValue":"#612E76","iconBackgroundColor":"base","iconBackgroundColorValue":"#FFFFFF","openInNewTab":true,"className":"is-style-default"} -->
<ul class="wp-block-social-links has-icon-color has-icon-background-color is-style-default">
<!-- wp:social-link {"url":"https://www.facebook.com/jeugdvakantiewerkloonopzand/","service":"facebook","label":"Facebook"} /-->
</ul>
<!-- /wp:social-links -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"level":3,"className":"jvw-fc-kop"} -->
<h3 class="wp-block-heading jvw-fc-kop">Snel naar</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/inschrijven/">Inschrijven</a><br><a href="/programmaboek/">Programmaboek</a><br><a href="/#vragen">Veelgestelde vragen</a><br><a href="/privacyverklaring/">Privacyverklaring</a><br><a href="/wp-content/themes/jvw-loonopzand/assets/docs/regels-en-afspraken-kaartverkoop.pdf">Regels kaartverkoop</a> (pdf)</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"level":3,"className":"jvw-fc-kop"} -->
<h3 class="wp-block-heading jvw-fc-kop">Met dank aan</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"jvw-fc-zacht"} -->
<p class="jvw-fc-zacht">Jeugdvakantiewerk kan niet zonder onze sponsoren.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="/#sponsoren">Bekijk onze sponsoren →</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:paragraph {"className":"jvw-fc-credit"} -->
<p class="jvw-fc-credit">Website gemaakt door n.avontuur</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","className":"jvw-concept-notes","style":{"spacing":{"margin":{"top":"1.5rem"}}}} -->
<div class="wp-block-columns alignwide jvw-concept-notes" style="margin-top:1.5rem">
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Bouwen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Kolommen en een knop.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Route is een gewone link naar Google Maps: geen kaart op de site, dus geen cookies.</li>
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
<li>Handig voor ouders en de opbouwdag.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Sponsoren krijgen nog een plekje.</li>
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
<li>Snelle links bijhouden als pagina's veranderen.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Drukker.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"footer-e","align":"full","className":"jvw-section jvw-panel jvw-panel--round jvw-concept","style":{"spacing":{"blockGap":"1.25rem","margin":{"top":"1.5rem"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<section id="footer-e" class="wp-block-group alignfull jvw-section jvw-panel jvw-panel--round jvw-concept has-base-background-color has-background" style="margin-top:1.5rem">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Footer · concept E</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Fotostrook</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Een rij foto's van de week die over de bovenrand van de footer heen hangen, als foto's op een prikbord. Daaronder een grote titel en de vaste informatie.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"align":"wide","className":"jvw-fc jvw-fc--fotos","backgroundColor":"accent-2","textColor":"base","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide jvw-fc jvw-fc--fotos has-base-color has-accent-2-background-color has-text-color has-background">
<!-- wp:group {"className":"jvw-fc-fotos","layout":{"type":"grid","columnCount":4}} -->
<div class="wp-block-group jvw-fc-fotos">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $img . 'sfeer-1.jpg' ); ?>" alt="Kinderen en vrijwilligers tijdens een activiteit"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $img . 'sfeer-2.jpg' ); ?>" alt="Sfeerbeeld van de week"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $img . 'vrijwilligers.jpg' ); ?>" alt="Vrijwilligers van Jeugdvakantiewerk"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $img . 'hero.jpg' ); ?>" alt="Kinderen tijdens de week"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->

<!-- wp:columns {"className":"jvw-fc-kolommen"} -->
<div class="wp-block-columns jvw-fc-kolommen">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"className":"jvw-fc-groot jvw-fc-groot--links"} -->
<p class="jvw-fc-groot jvw-fc-groot--links">Tot deze zomer!</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-fc-zacht"} -->
<p class="jvw-fc-zacht">Stichting Jeugdvakantiewerk Loon op Zand<br>Immerseelstraat 15, 5175 CH Loon op Zand</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"level":3,"className":"jvw-fc-kop"} -->
<h3 class="wp-block-heading jvw-fc-kop">Contact</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="mailto:info@jeugdvakantiewerkloonopzand.nl">info@jeugdvakantiewerkloonopzand.nl</a></p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"iconColor":"accent-2","iconColorValue":"#612E76","iconBackgroundColor":"base","iconBackgroundColorValue":"#FFFFFF","openInNewTab":true,"className":"is-style-default"} -->
<ul class="wp-block-social-links has-icon-color has-icon-background-color is-style-default">
<!-- wp:social-link {"url":"https://www.facebook.com/jeugdvakantiewerkloonopzand/","service":"facebook","label":"Facebook"} /-->
</ul>
<!-- /wp:social-links -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"level":3,"className":"jvw-fc-kop"} -->
<h3 class="wp-block-heading jvw-fc-kop">Regels &amp; privacy</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/wp-content/themes/jvw-loonopzand/assets/docs/regels-en-afspraken-kaartverkoop.pdf">Regels en afspraken kaartverkoop</a> (pdf)<br><a href="/privacyverklaring/">Privacyverklaring</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:paragraph {"className":"jvw-fc-credit"} -->
<p class="jvw-fc-credit">Website gemaakt door n.avontuur</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","className":"jvw-concept-notes","style":{"spacing":{"margin":{"top":"1.5rem"}}}} -->
<div class="wp-block-columns alignwide jvw-concept-notes" style="margin-top:1.5rem">
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Bouwen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Vier afbeeldingen en kolommen.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Het kantelen en overlappen is CSS.</li>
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
<li>Veel sfeer, de site eindigt met kinderen in actie.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Foto's makkelijk te vervangen.</li>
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
<li>Hogere footer.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Toestemming voor foto's nodig.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"footer-f","align":"full","className":"jvw-section jvw-panel jvw-panel--round jvw-concept","style":{"spacing":{"blockGap":"1.25rem","margin":{"top":"1.5rem"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<section id="footer-f" class="wp-block-group alignfull jvw-section jvw-panel jvw-panel--round jvw-concept has-base-background-color has-background" style="margin-top:1.5rem">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Footer · concept F</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Ansichtkaart</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>De footer als ansichtkaart uit Loon op Zand: links een groet, rechts een gele postzegel met de datum van de week en de contactgegevens als adresregels.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"align":"wide","className":"jvw-fc jvw-fc--ansicht","backgroundColor":"accent-2","textColor":"base","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide jvw-fc jvw-fc--ansicht has-base-color has-accent-2-background-color has-text-color has-background">
<!-- wp:columns {"className":"jvw-fc-kaart"} -->
<div class="wp-block-columns jvw-fc-kaart">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"className":"jvw-fc-kaart-kop"} -->
<p class="jvw-fc-kaart-kop">Groetjes uit Loon op Zand</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-fc-groot jvw-fc-groot--links jvw-fc-kaart-titel"} -->
<p class="jvw-fc-groot jvw-fc-groot--links jvw-fc-kaart-titel">Tot deze zomer!</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-fc-kaart-tekst"} -->
<p class="jvw-fc-kaart-tekst">Een week vol spelletjes, knutselen, toneel en vriendjes. We hebben er nu al zin in!</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"className":"jvw-fc-zegel"} -->
<p class="jvw-fc-zegel">[jvw_sticker]</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-fc-adresregel"} -->
<p class="jvw-fc-adresregel">Stichting Jeugdvakantiewerk Loon op Zand</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-fc-adresregel"} -->
<p class="jvw-fc-adresregel">Immerseelstraat 15, 5175 CH Loon op Zand</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-fc-adresregel"} -->
<p class="jvw-fc-adresregel"><a href="mailto:info@jeugdvakantiewerkloonopzand.nl">info@jeugdvakantiewerkloonopzand.nl</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-fc-adresregel"} -->
<p class="jvw-fc-adresregel"><a href="https://www.facebook.com/jeugdvakantiewerkloonopzand/">Facebook</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:paragraph {"align":"center","className":"jvw-fc-regel"} -->
<p class="has-text-align-center jvw-fc-regel"><a href="/privacyverklaring/">Privacyverklaring</a> · <a href="/wp-content/themes/jvw-loonopzand/assets/docs/regels-en-afspraken-kaartverkoop.pdf">Regels kaartverkoop</a> (pdf)</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-fc-credit"} -->
<p class="jvw-fc-credit">Website gemaakt door n.avontuur</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","className":"jvw-concept-notes","style":{"spacing":{"margin":{"top":"1.5rem"}}}} -->
<div class="wp-block-columns alignwide jvw-concept-notes" style="margin-top:1.5rem">
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Bouwen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Twee kolommen in een witte kaart.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>De postzegel gebruikt dezelfde datum als de gele sticker bovenaan de homepage.</li>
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
<li>Origineel en past bij een zomerweek.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Datum altijd actueel.</li>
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
<li>Speels; minder zakelijk.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Op telefoon komt de zegel onder de groet.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"footer-g","align":"full","className":"jvw-section jvw-panel jvw-panel--round jvw-concept","style":{"spacing":{"blockGap":"1.25rem","margin":{"top":"1.5rem"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<section id="footer-g" class="wp-block-group alignfull jvw-section jvw-panel jvw-panel--round jvw-concept has-base-background-color has-background" style="margin-top:1.5rem">
<!-- wp:paragraph {"className":"jvw-chip"} -->
<p class="jvw-chip">Footer · concept G</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Kleurtegels</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Drie gekleurde tegels die over de bovenrand van de footer steken: inschrijven, vrijwilliger worden en een vraag stellen. Daaronder de vaste informatie.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"align":"wide","className":"jvw-fc jvw-fc--tegels","backgroundColor":"accent-2","textColor":"base","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide jvw-fc jvw-fc--tegels has-base-color has-accent-2-background-color has-text-color has-background">
<!-- wp:group {"className":"jvw-fc-tegels","layout":{"type":"grid","minimumColumnWidth":"14rem"}} -->
<div class="wp-block-group jvw-fc-tegels">
<!-- wp:group {"className":"jvw-fc-tegel jvw-fc-tegel--geel","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-fc-tegel jvw-fc-tegel--geel">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Kinderen inschrijven</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Voor alle kinderen van de basisschool.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-fc-tegel-link"} -->
<p class="jvw-fc-tegel-link"><a href="/inschrijven/#formulier-kinderen">Schrijf in →</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"jvw-fc-tegel jvw-fc-tegel--lila","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-fc-tegel jvw-fc-tegel--lila">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Vrijwilliger worden</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Een dag of de hele week, alle hulp is welkom.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-fc-tegel-link"} -->
<p class="jvw-fc-tegel-link"><a href="/inschrijven/#formulier-vrijwilligers">Meld je aan →</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"jvw-fc-tegel jvw-fc-tegel--wit","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-fc-tegel jvw-fc-tegel--wit">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Nog een vraag?</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Kijk bij de veelgestelde vragen of mail ons.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-fc-tegel-link"} -->
<p class="jvw-fc-tegel-link"><a href="/#vragen">Naar de vragen →</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:columns {"className":"jvw-fc-kolommen"} -->
<div class="wp-block-columns jvw-fc-kolommen">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"className":"jvw-fc-titel"} -->
<p class="jvw-fc-titel">Tot deze zomer!</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"jvw-fc-zacht"} -->
<p class="jvw-fc-zacht">Stichting Jeugdvakantiewerk Loon op Zand<br>Immerseelstraat 15, 5175 CH Loon op Zand</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"level":3,"className":"jvw-fc-kop"} -->
<h3 class="wp-block-heading jvw-fc-kop">Contact</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="mailto:info@jeugdvakantiewerkloonopzand.nl">info@jeugdvakantiewerkloonopzand.nl</a></p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"iconColor":"accent-2","iconColorValue":"#612E76","iconBackgroundColor":"base","iconBackgroundColorValue":"#FFFFFF","openInNewTab":true,"className":"is-style-default"} -->
<ul class="wp-block-social-links has-icon-color has-icon-background-color is-style-default">
<!-- wp:social-link {"url":"https://www.facebook.com/jeugdvakantiewerkloonopzand/","service":"facebook","label":"Facebook"} /-->
</ul>
<!-- /wp:social-links -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"level":3,"className":"jvw-fc-kop"} -->
<h3 class="wp-block-heading jvw-fc-kop">Regels &amp; privacy</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/wp-content/themes/jvw-loonopzand/assets/docs/regels-en-afspraken-kaartverkoop.pdf">Regels en afspraken kaartverkoop</a> (pdf)<br><a href="/privacyverklaring/">Privacyverklaring</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:paragraph {"className":"jvw-fc-credit"} -->
<p class="jvw-fc-credit">Website gemaakt door n.avontuur</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","className":"jvw-concept-notes","style":{"spacing":{"margin":{"top":"1.5rem"}}}} -->
<div class="wp-block-columns alignwide jvw-concept-notes" style="margin-top:1.5rem">
<!-- wp:column {"className":"jvw-concept-note"} -->
<div class="wp-block-column jvw-concept-note">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Bouwen</h4>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Drie groepjes met een kop, tekst en link.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Overlappen is CSS.</li>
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
<li>De belangrijkste acties op elke pagina.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Kleurrijk, past bij het thema.</li>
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
<li>Dubbel met de inschrijfbalk: kies één.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Teksten in de tegels bijhouden.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->
