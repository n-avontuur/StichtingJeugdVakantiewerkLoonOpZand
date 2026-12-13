<?php
/**
 * Onderhoud na een thema-update (sinds 1.3.2).
 *
 * 1. Ontbrekende pagina's aanmaken
 *    Zodra een beheerder na een update (of na activeren) het dashboard opent,
 *    maakt het thema de vaste pagina's aan die nog niet bestaan, met het juiste
 *    patroon als startinhoud en de juiste template. Bestaande pagina's (ook in
 *    de prullenbak) worden NOOIT aangeraakt: er gaat dus geen tekst verloren.
 *
 * 2. Melding in het dashboard
 *    Na een update ziet een beheerder wat er nieuw is, welke pagina's zijn
 *    aangemaakt en of Header/Footer nog gereset moeten worden om de nieuwe
 *    versie te zien. Wegklikken met "Gezien".
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Vaste pagina's: slug => titel, patroon, template ('' = standaard).
 */
function jvw_vaste_paginas() {
	return array(
		'home'               => array( 'Home', 'jvw-loonopzand/homepage', '' ),
		'inschrijven'        => array( 'Inschrijven', 'jvw-loonopzand/pagina-inschrijven', 'page-volle-breedte' ),
		'programmaboek'      => array( 'Programmaboek', 'jvw-loonopzand/pagina-programmaboek', '' ),
		'overnachting-groen' => array( 'Overnachting Groen', 'jvw-loonopzand/pagina-overnachting-groen', '' ),
		'privacyverklaring'  => array( 'Privacyverklaring', 'jvw-loonopzand/pagina-privacy', '' ),
		// Tijdelijk (branch sponsoren-lopende-band): de sponsorconcepten voor het bestuur. Niet in het menu, noindex.
		'concept_sponsors'   => array( 'Concept sponsors', 'jvw-loonopzand/pagina-concept-sponsors', 'page-volle-breedte' ),
		'concept_onderdelen' => array( 'Concept onderdelen', 'jvw-loonopzand/pagina-concept-onderdelen', 'page-volle-breedte' ),
	);
}

/**
 * Wat er per versie verandert, en wat de beheerder daarvoor nog moet doen.
 * 'reset' = template-onderdelen die gereset moeten worden om de wijziging te zien.
 * Bij een nieuwe versie: bovenaan een regel toevoegen.
 */
function jvw_wijzigingen() {
	return array(
		'1.4.3' => array(
			'tekst' => array(
				'Pagina /concept_onderdelen/: drie opvallendere footer-ontwerpen erbij (fotostrook, ansichtkaart, kleurtegels).',
			),
			'reset' => array(),
		),
		'1.4.2' => array(
			'tekst' => array(
				'Pagina /concept_onderdelen/: vier ontwerpen voor de footer erbij (golvende rand, grote afsluiter, compact, met route en snelle links).',
			),
			'reset' => array(),
		),
		'1.4.1' => array(
			'tekst' => array(
				'Nieuwe pagina /concept_onderdelen/ met per onderdeel (Vragen, Bestuur, Vrijwilligers, Volg ons) twee ontwerpen, om aan het bestuur te laten zien. Wordt vanzelf aangemaakt, staat niet in het menu en wordt niet door Google gevonden.',
			),
			'reset' => array(),
		),
		'1.4.0' => array(
			'tekst' => array(
				'Homepage: rechtsonder verschijnt een ronde knop "Terug naar boven" zodra je naar beneden scrolt.',
				'Footer: bovenaan staat een gele balk "De inschrijving voor kinderen is open tot en met …" met een knop, of "opent op …". De datums komen uit Instellingen → Jeugdvakantiewerk. Na de sluiting verdwijnt de balk.',
			),
			'reset' => array( 'footer' ),
		),
		'1.3.9' => array(
			'tekst' => array(
				'Nieuwe pagina /concept_sponsors/ met vijf ontwerpen voor de sectie Sponsoren, om aan het bestuur te laten zien. De pagina wordt vanzelf aangemaakt, staat niet in het menu en wordt niet door Google gevonden. Verwijder hem als er een keuze is gemaakt.',
			),
			'reset' => array(),
		),
		'1.3.8' => array(
			'tekst' => array(
				'Sponsoren: de knop "Wil je sponsor worden?" opent nu een pop-up met een formulier (bedrijfsnaam, e-mail, website en logo). Importeer eerst het formulier "Sponsor worden" uit jvw-formulieren.json in Fluent Forms. Het logo uploaden werkt alleen met Fluent Forms Pro.',
				'Je homepage verandert niet vanzelf mee: vervang de sectie Sponsoren door het patroon "Sponsoren", of zet de link van de knop op #formulier-sponsor en voeg de pop-up toe vanuit het patroon.',
			),
			'reset' => array(),
		),
		'1.3.7' => array(
			'tekst' => array(
				'Sponsoren: de logo\'s schuiven nu als lopende band in twee rijen voorbij (stil met de muis erop), met daaronder de knop "Wil je sponsor worden?". Bij "minder beweging" op telefoon of computer blijft het gewone raster staan.',
				'Je homepage verandert niet vanzelf mee. Snelste manier: open Home, klik op de galerij met logo\'s → Blok → Geavanceerd → Extra CSS-klasse(n) en zet er jvw-sponsors--band achter (met een spatie). Voeg daaronder een knop toe "Wil je sponsor worden?". Of vervang de sectie door het patroon "Sponsoren".',
			),
			'reset' => array(),
		),
		'1.3.6' => array(
			'tekst' => array(
				'Pagina Inschrijven: als je een pop-up sluit (kruisje, Esc of ernaast klikken), blijft de pagina staan waar hij was en springt hij niet meer naar beneden.',
			),
			'reset' => array(),
		),
		'1.3.5' => array(
			'tekst' => array(
				'Nieuw in Instellingen → Jeugdvakantiewerk: "Inschrijving kinderen open tot en met". Na die datum sluit de inschrijving voor kinderen. Leeg laten = tot en met de laatste dag van de week.',
			),
			'reset' => array(),
		),
		'1.3.4' => array(
			'tekst' => array(
				'De inschrijving voor kinderen gaat nu vanzelf open én dicht: open vanaf "Inschrijving kinderen open vanaf", dicht na "Laatste dag van de week" (Instellingen → Jeugdvakantiewerk). Bovenaan dat scherm zie je of de inschrijving nu open is.',
			),
			'reset' => array(),
		),
		'1.3.3' => array(
			'tekst' => array(
				'Pagina Inschrijven: de knoppen "Kinderen inschrijven" en "Aanmelden als vrijwilliger" openen nu een pop-up, met eerst de uitleg en daaronder het formulier. Sluiten met het kruisje, Esc of door naast de pop-up te klikken.',
				'Je bestaande pagina verandert niet vanzelf mee: vervang de inhoud van de pagina Inschrijven door het patroon "Pagina Inschrijven". Doe hetzelfde met Home als de knop "Inschrijven kinderen" in het openingsbeeld meteen de pop-up moet openen.',
			),
			'reset' => array(),
		),
		'1.3.2' => array(
			'tekst' => array(
				'Ontbrekende vaste pagina\'s worden na een update automatisch aangemaakt.',
				'Deze melding: na elke update zie je hier wat er nieuw is.',
				'Formulieren van Fluent Forms krijgen de huisstijl (afgeronde velden, paarse knop).',
				'Pagina Inschrijven: knoppen naar het formulier voor kinderen (alle kinderen in één keer) en voor vrijwilligers (daghulp of weekhulp). Vervang de inhoud van de pagina door het patroon "Pagina Inschrijven" om dit te zien, en importeer de formulieren (zie fluent-forms/README.md).',
				'Mails van de formulieren hebben de naam van de stichting als voettekst.',
				'Nieuw: Instellingen → Jeugdvakantiewerk. Vul daar één keer de prijs per kind, de data van de week, de opbouwdag en de datum waarop de inschrijving opent in; ze verschijnen dan overal op de site, in de formulieren en in de mails. Vervang Home en Inschrijven door hun patroon als daar nog een vaste prijs of datum staat.',
			),
			'reset' => array(),
		),
		'1.3.1' => array(
			'tekst' => array(
				'Compactere kaarten in de sectie "Vier bouwen, één week".',
				'Regel "Website gemaakt door" onderaan de footer (e-mailadres instellen bij Instellingen → Algemeen).',
			),
			'reset' => array( 'footer' ),
		),
		'1.3.0' => array(
			'tekst' => array(
				'Nieuw ontwerp "Zomerfeest" en de pagina Inschrijven.',
				'De homepage verandert niet vanzelf mee: vervang de inhoud van Home door het patroon "Complete homepage JVW" als je het nieuwe ontwerp wilt.',
			),
			'reset' => array( 'header', 'footer' ),
		),
	);
}

/**
 * Bestaat er al een pagina met deze slug, in welke status dan ook (ook prullenbak)?
 */
function jvw_pagina_bestaat( $slug ) {
	$gevonden = get_posts( array(
		'post_type'      => 'page',
		'name'           => $slug,
		'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' ),
		'posts_per_page' => 1,
		'fields'         => 'ids',
	) );
	if ( $gevonden ) {
		return true;
	}
	// In de prullenbak krijgt de slug het achtervoegsel __trashed.
	$prullenbak = get_posts( array(
		'post_type'      => 'page',
		'name'           => $slug . '__trashed',
		'post_status'    => 'trash',
		'posts_per_page' => 1,
		'fields'         => 'ids',
	) );
	return (bool) $prullenbak;
}

/**
 * Maakt de ontbrekende vaste pagina's aan. Geeft de titels van de nieuwe pagina's terug.
 */
function jvw_maak_ontbrekende_paginas() {
	$register = WP_Block_Patterns_Registry::get_instance();
	$nieuw    = array();

	foreach ( jvw_vaste_paginas() as $slug => $pagina ) {
		list( $titel, $patroon, $template ) = $pagina;

		// De homepage alleen aanmaken als er nog geen statische voorpagina is ingesteld.
		if ( 'home' === $slug && 'page' === get_option( 'show_on_front' ) && get_option( 'page_on_front' ) ) {
			continue;
		}
		if ( jvw_pagina_bestaat( $slug ) ) {
			continue;
		}

		$gegevens = $register->get_registered( $patroon );
		if ( empty( $gegevens['content'] ) ) {
			continue;
		}

		$id = wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $titel,
			'post_name'    => $slug,
			'post_content' => $gegevens['content'],
		), true );

		if ( is_wp_error( $id ) ) {
			continue;
		}
		if ( $template ) {
			update_post_meta( $id, '_wp_page_template', $template );
		}
		if ( 'home' === $slug ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $id );
		}
		$nieuw[] = $titel;
	}

	return $nieuw;
}

/**
 * Na een update of na activeren: één keer pagina's aanmaken en de melding klaarzetten.
 */
add_action( 'admin_init', function () {
	if ( wp_doing_ajax() || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$huidig = wp_get_theme( 'jvw-loonopzand' )->get( 'Version' );
	$vorige = get_option( 'jvw_thema_versie', '' );
	if ( $vorige === $huidig ) {
		return;
	}

	update_option( 'jvw_thema_versie', $huidig, false );
	update_option( 'jvw_melding', array(
		'van'    => $vorige,
		'naar'   => $huidig,
		'nieuw'  => jvw_maak_ontbrekende_paginas(),
	), false );
} );

/**
 * Is een template-onderdeel (header/footer) in de Site-editor aangepast?
 */
function jvw_onderdeel_aangepast( $slug ) {
	$onderdeel = get_block_template( get_stylesheet() . '//' . $slug, 'wp_template_part' );
	return $onderdeel && 'custom' === $onderdeel->source;
}

add_action( 'admin_notices', function () {
	$melding = get_option( 'jvw_melding' );
	if ( ! $melding || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	// Wijzigingen tussen de vorige en de huidige versie (bij een eerste installatie alleen de huidige).
	$teksten = array();
	$reset   = array();
	foreach ( jvw_wijzigingen() as $versie => $info ) {
		$nieuwer = $melding['van'] ? version_compare( $versie, $melding['van'], '>' ) : ( $versie === $melding['naar'] );
		if ( $nieuwer && version_compare( $versie, $melding['naar'], '<=' ) ) {
			foreach ( $info['tekst'] as $regel ) {
				$teksten[] = $regel;
			}
			$reset = array_merge( $reset, $info['reset'] );
		}
	}
	$reset = array_filter( array_unique( $reset ), 'jvw_onderdeel_aangepast' );

	$gezien = wp_nonce_url( admin_url( 'admin-post.php?action=jvw_melding_gezien' ), 'jvw_melding_gezien' );
	$namen  = array( 'header' => 'Header', 'footer' => 'Footer' );

	echo '<div class="notice notice-info"><p><strong>' . esc_html( sprintf( 'Thema JVW Loon op Zand is bijgewerkt naar versie %s.', $melding['naar'] ) ) . '</strong></p>';

	if ( $teksten ) {
		echo '<ul style="list-style:disc;padding-left:1.5em">';
		foreach ( $teksten as $regel ) {
			echo '<li>' . esc_html( $regel ) . '</li>';
		}
		echo '</ul>';
	}

	if ( get_admin_page_title() !== __( 'Jeugdvakantiewerk', 'jvw-loonopzand' ) ) {
		echo '<p><a href="' . esc_url( admin_url( 'options-general.php?page=jvw-instellingen' ) ) . '">' . esc_html__( 'Prijs en data van de week instellen', 'jvw-loonopzand' ) . '</a></p>';
	}

	if ( ! empty( $melding['nieuw'] ) ) {
		echo '<p>' . esc_html( 'Automatisch aangemaakt: ' . implode( ', ', $melding['nieuw'] ) . '.' ) . ' <a href="' . esc_url( admin_url( 'edit.php?post_type=page' ) ) . '">Bekijk pagina\'s</a></p>';
	}

	if ( $reset ) {
		echo '<p><strong>Nog te doen:</strong> ';
		$links = array();
		foreach ( $reset as $slug ) {
			$url     = admin_url( 'site-editor.php?postType=wp_template_part&postId=' . rawurlencode( get_stylesheet() . '//' . $slug ) . '&canvas=edit' );
			$links[] = '<a href="' . esc_url( $url ) . '">' . esc_html( $namen[ $slug ] ) . '</a>';
		}
		echo wp_kses_post( implode( ' en ', $links ) ) . ' ' . esc_html( 'is in de editor aangepast, dus je ziet de nieuwe versie pas na Reset (open het onderdeel → ⋮ → Reset).' ) . '</p>';
	}

	echo '<p><a class="button button-primary" href="' . esc_url( $gezien ) . '">Gezien</a></p></div>';
} );

add_action( 'admin_post_jvw_melding_gezien', function () {
	check_admin_referer( 'jvw_melding_gezien' );
	if ( current_user_can( 'edit_theme_options' ) ) {
		delete_option( 'jvw_melding' );
	}
	wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url() );
	exit;
} );
