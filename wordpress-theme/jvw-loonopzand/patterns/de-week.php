<?php
/**
 * Title: De week: vier bouwen + informatie
 * Slug: jvw-loonopzand/de-week
 * Categories: jvw, text
 * Description: Gekleurde kaarten voor Geel, Blauw, Rood en Groen, met daaronder uitklapblokken over voor wie, activiteiten en toneel.
 */
$bouwen = array(
	array( 'geel', 'Geel', 'Groep 1 en 2 · kleuters' ),
	array( 'blauw', 'Blauw', 'Groep 3 en 4 · onderbouw' ),
	array( 'rood', 'Rood', 'Groep 5 en 6 · middenbouw' ),
	array( 'groen', 'Groen', 'Groep 7 en 8 · bovenbouw, met overnachting' ),
);
?>
<!-- wp:group {"tagName":"section","anchor":"week","align":"full","className":"jvw-section jvw-panel","lock":{"move":true,"remove":true},"style":{"spacing":{"padding":{"top":"0"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<section id="week" class="wp-block-group alignfull jvw-section jvw-panel has-base-background-color has-background" style="padding-top:0">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:heading -->
<h2 class="wp-block-heading">Vier bouwen, één week</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"accent-4"} -->
<p class="has-accent-4-color has-text-color">Kinderen worden ingedeeld op de groep waarin ze zaten vóór de zomervakantie, in groepjes van zo'n 10 kinderen met twee begeleiders.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"jvw-bouwen","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"grid","minimumColumnWidth":"12rem"}} -->
<div class="wp-block-group alignwide jvw-bouwen">
<?php foreach ( $bouwen as $b ) : ?>
<!-- wp:group {"className":"jvw-bouw-card jvw-bouw-card--<?php echo esc_attr( $b[0] ); ?>","layout":{"type":"default"}} -->
<div class="wp-block-group jvw-bouw-card jvw-bouw-card--<?php echo esc_attr( $b[0] ); ?>">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $b[1] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $b[2] ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem","margin":{"top":"1.75rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="margin-top:1.75rem">
<!-- wp:details {"className":"jvw-fold"} -->
<details class="wp-block-details jvw-fold"><summary>Voor wie?</summary>
<!-- wp:paragraph -->
<p>Jeugdvakantiewerk is bedoeld voor kinderen die op de basisschool zitten. Om mee te kunnen doen, moet je in principe op een van de drie Loonse basisscholen zitten of moet een van de ouders in Loon op Zand wonen.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Hierbij gaan we uit van de groep waarin de kinderen zaten in het schooljaar vóór de zomervakantie. Binnen een bouw worden de kinderen vooraf in groepjes verdeeld. Gemiddeld zitten er zo'n 10 kinderen in een groepje met twee begeleiders. De precieze indeling hangt af van het aantal aangemelde kinderen en vrijwilligers.</p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->

<!-- wp:details {"className":"jvw-fold"} -->
<details class="wp-block-details jvw-fold"><summary>Activiteiten</summary>
<!-- wp:paragraph -->
<p>Vijf dagen lang doen de kinderen samen met de vrijwilligers 's ochtends en 's middags activiteiten. Die zijn elke dag anders: speurtochten, knutselen en bosspelen, maar bijvoorbeeld ook midgetgolf, voetbalclinics en een stormbaan.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>De kinderen van Groen blijven traditiegetrouw op woensdag overnachten in de Wetering. Daar gaat een apart avondprogramma aan vooraf: samen eten, een bonte avond, een avondspel en slapen in de gymzaal. Op donderdag hebben zij daarom een korter programma. <a href="/overnachting-groen/">Meer over de woensdagavond van Groen</a></p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->

<!-- wp:details {"className":"jvw-fold"} -->
<details class="wp-block-details jvw-fold"><summary>Toneel en thema</summary>
<!-- wp:paragraph -->
<p>Elke week Jeugdvakantiewerk heeft een eigen thema. Dat zie je terug in de activiteiten en in het toneel. Voordat de kinderen met de activiteiten beginnen en voordat ze naar huis gaan, is er toneel. Het toneel vertelt een verhaal en heeft vaak invloed op de activiteiten: de kinderen moeten bijvoorbeeld verdwaalde toneelspelers zoeken, een raadsel oplossen of de schatkaart vinden.</p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
