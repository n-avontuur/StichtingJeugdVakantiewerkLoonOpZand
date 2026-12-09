<?php
/**
 * Title: Contact en regels
 * Slug: jvw-loonopzand/contact
 * Categories: jvw, contact
 * Description: Losse sectie met contactgegevens en documenten. Niet nodig op de homepage: die gegevens staan al in de footer (anker #contact).
 */
$docs = get_stylesheet_directory_uri() . '/assets/docs/';
?>
<!-- wp:group {"tagName":"section","anchor":"contactgegevens","align":"full","className":"jvw-section","lock":{"move":true,"remove":true},"style":{"spacing":{"padding":{"top":"clamp(3rem, 8vw, 5.5rem)","bottom":"clamp(3rem, 8vw, 5.5rem)","left":"1.5rem","right":"1.5rem"}}},"backgroundColor":"accent-3","layout":{"type":"constrained","contentSize":"1000px"}} -->
<section id="contactgegevens" class="wp-block-group alignfull jvw-section has-accent-3-background-color has-background" style="padding-top:clamp(3rem, 8vw, 5.5rem);padding-right:1.5rem;padding-bottom:clamp(3rem, 8vw, 5.5rem);padding-left:1.5rem">
<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"clamp(2.5rem, 6vw, 4rem)"}}}} -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading -->
<h2 class="wp-block-heading">Contact</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><strong>Stichting Jeugdvakantiewerk Loon op Zand</strong><br>Immerseelstraat 15<br>5175 CH Loon op Zand</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Mail: <a href="mailto:info@jeugdvakantiewerkloonopzand.nl">info@jeugdvakantiewerkloonopzand.nl</a><br>Facebook: <a href="https://www.facebook.com/jeugdvakantiewerkloonopzand/">Jeugdvakantiewerk Loon op Zand</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading -->
<h2 class="wp-block-heading">Regels &amp; afspraken</h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list">
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( $docs . 'regels-en-afspraken-kaartverkoop.pdf' ); ?>">Regels en afspraken kaartverkoop</a> (pdf)</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="/privacyverklaring/">Privacyverklaring</a></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->
