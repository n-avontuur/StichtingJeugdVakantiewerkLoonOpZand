<?php
/**
 * Sponsoren als lopende band.
 *
 * De sectie Sponsoren is een gewone galerij (klasse jvw-sponsors--band), zodat
 * Redacteuren logo's toevoegen zoals altijd. Dit kleine script verdeelt de
 * logo's op de website over twee rijen en zet er een kopie achter, zodat de
 * band naadloos rond kan lopen. De kopieën zijn verborgen voor schermlezers.
 *
 * Zonder JavaScript, in de editor en bij de instelling "minder beweging" van
 * telefoon of computer blijft het gewone raster met tegels staan.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', function () {
	wp_register_script( 'jvw-sponsoren', false, array(), wp_get_theme()->get( 'Version' ), true );
	wp_enqueue_script( 'jvw-sponsoren' );
	wp_add_inline_script( 'jvw-sponsoren', <<<'JS'
(function () {
	if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }
	document.querySelectorAll('.jvw-sponsors--band').forEach(function (galerij) {
		var logos = Array.prototype.slice.call(galerij.querySelectorAll(':scope > figure.wp-block-image'));
		if (logos.length < 6) { return; }
		var helft = Math.ceil(logos.length / 2);
		[logos.slice(0, helft), logos.slice(helft)].forEach(function (rij, i) {
			var rail = document.createElement('div');
			rail.className = 'jvw-band-rail' + (i ? ' jvw-band-rail--terug' : '');
			var track = document.createElement('div');
			track.className = 'jvw-band-track';
			rij.forEach(function (logo) { track.appendChild(logo); });
			rij.forEach(function (logo) {
				var kopie = logo.cloneNode(true);
				kopie.setAttribute('aria-hidden', 'true');
				kopie.querySelectorAll('img').forEach(function (img) { img.alt = ''; });
				kopie.querySelectorAll('a').forEach(function (a) { a.tabIndex = -1; });
				track.appendChild(kopie);
			});
			rail.appendChild(track);
			galerij.appendChild(rail);
		});
		galerij.classList.add('is-band');
	});
})();
JS
	);
} );

/*
 * De pagina concept_sponsors (sponsorconcepten voor het bestuur) niet laten
 * opnemen door zoekmachines. Hij staat ook niet in het menu.
 */
add_filter( 'wp_robots', function ( $robots ) {
	if ( is_page( array( 'concept_sponsors', 'concept_onderdelen' ) ) ) {
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
	}
	return $robots;
} );
