<?php
/**
 * Shortcode [jvw_formulier titel="Inschrijven kinderen"] (sinds 1.3.2).
 *
 * Toont het Fluent Forms-formulier met deze titel. Zo hoeft de pagina
 * Inschrijven geen formuliernummer te kennen: dat verschilt per site.
 * Is Fluent Forms niet actief of bestaat het formulier (nog) niet, dan
 * staat er een nette melding dat de inschrijving nog niet open is.
 *
 * Openen en sluiten (kinderen, wacht_op_opening="1"): vanzelf via Instellingen →
 * Jeugdvakantiewerk, van "Inschrijving kinderen open vanaf" tot en met
 * "Inschrijving kinderen open tot en met" (leeg = de laatste dag van de week). Daarnaast kan het nog steeds per formulier in
 * Fluent Forms → Settings → "Form Scheduling", of door het formulier op
 * "Unpublished" te zetten.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_shortcode( 'jvw_formulier', function ( $atts ) {
	$atts = shortcode_atts(
		array(
			'titel'            => '',
			'id'               => 0,
			'wacht_op_opening' => '',
			'gesloten' => __( 'De inschrijving is nog niet geopend. We maken de datum ruim van tevoren bekend op deze pagina, op Facebook en in Rond de Toren.', 'jvw-loonopzand' ),
		),
		$atts,
		'jvw_formulier'
	);

	$melding = '<p class="jvw-notice">' . esc_html( $atts['gesloten'] ) . '</p>';

	// Instellingen → Jeugdvakantiewerk: open vanaf "Inschrijving kinderen open vanaf",
	// dicht na "Inschrijving kinderen open tot en met" of anders na de laatste dag van de week.
	if ( $atts['wacht_op_opening'] && function_exists( 'jvw_inschrijving_status' ) ) {
		$status = jvw_inschrijving_status();
		if ( 'nog_niet' === $status ) {
			return '<p class="jvw-notice"><strong>' . esc_html(
				sprintf(
					/* translators: %s: datum, bijv. zaterdag 6 maart 2027 */
					__( 'De inschrijving opent op %s.', 'jvw-loonopzand' ),
					jvw_datum( jvw_instelling_datum( 'jvw_inschrijving_open' ) )
				)
			) . '</strong> ' . esc_html__( 'Kom dan terug om je kinderen in te schrijven.', 'jvw-loonopzand' ) . '</p>';
		}
		if ( 'gesloten' === $status ) {
			return '<p class="jvw-notice"><strong>' . esc_html(
				sprintf(
					/* translators: %s: jaar, bijv. 2027 */
					__( 'De inschrijving voor %s is gesloten.', 'jvw-loonopzand' ),
					jvw_jaar()
				)
			) . '</strong> ' . esc_html__( 'Bedankt voor alle inschrijvingen! De datum voor volgend jaar maken we ruim van tevoren bekend op deze pagina en op Facebook.', 'jvw-loonopzand' ) . '</p>';
		}
	}

	if ( ! shortcode_exists( 'fluentform' ) ) {
		return $melding;
	}

	$id = absint( $atts['id'] );
	if ( ! $id && $atts['titel'] ) {
		global $wpdb;
		$tabel = $wpdb->prefix . 'fluentform_forms';
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$id = (int) $wpdb->get_var(
			$wpdb->prepare( "SELECT id FROM {$tabel} WHERE title = %s AND status = 'published' ORDER BY id DESC LIMIT 1", $atts['titel'] )
		);
	}

	if ( ! $id ) {
		return $melding;
	}

	return do_shortcode( '[fluentform id="' . $id . '"]' );
} );

/*
 * Ook op de server: buiten de inschrijfperiode neemt het formulier
 * "Inschrijven kinderen" geen inschrijvingen aan, ook niet als iemand de
 * pagina nog open had staan of het formulier ergens anders is geplaatst.
 */
add_filter( 'fluentform/validation_errors', function ( $errors, $form_data, $form ) {
	if ( ! function_exists( 'jvw_inschrijving_status' ) || ! is_object( $form ) || 'Inschrijven kinderen' !== $form->title ) {
		return $errors;
	}
	$status = jvw_inschrijving_status();
	if ( 'nog_niet' === $status ) {
		$errors['jvw_periode'] = array( sprintf(
			/* translators: %s: datum */
			__( 'De inschrijving is nog niet geopend. Ze opent op %s.', 'jvw-loonopzand' ),
			jvw_datum( jvw_instelling_datum( 'jvw_inschrijving_open' ) )
		) );
	} elseif ( 'gesloten' === $status ) {
		$errors['jvw_periode'] = array( __( 'De inschrijving is gesloten.', 'jvw-loonopzand' ) );
	}
	return $errors;
}, 10, 3 );

/*
 * ---------------------------------------------------------------------------
 * Pop-ups op de pagina Inschrijven (sinds 1.3.3)
 * ---------------------------------------------------------------------------
 * Openen en sluiten gaat met gewone links (#formulier-kinderen openen,
 * #kinderen sluiten) en CSS (:target) in style.css, dus ook zonder JavaScript.
 * Dit script voegt alleen toe: sluiten met Esc of door naast de pop-up te
 * klikken, en de pop-up als dialoogvenster aanmelden bij schermlezers.
 */
add_filter( 'body_class', function ( $classes ) {
	$classes[] = 'jvw-site'; // Alleen op de site, niet in de editor: zie style.css.
	return $classes;
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_register_script( 'jvw-popup', false, array(), wp_get_theme()->get( 'Version' ), true );
	wp_enqueue_script( 'jvw-popup' );
	wp_add_inline_script( 'jvw-popup', <<<'JS'
(function () {
	function open() { return document.querySelector('.jvw-popup:target'); }
	function sluit(p) {
		var knop = p && p.querySelector('.jvw-popup-sluiten');
		if (knop) { knop.click(); }
	}
	function klaarzetten() {
		var p = open();
		if (!p) { return; }
		var kop = p.querySelector('h2');
		p.setAttribute('role', 'dialog');
		p.setAttribute('aria-modal', 'true');
		if (kop) {
			if (!kop.id) { kop.id = p.id + '-titel'; }
			p.setAttribute('aria-labelledby', kop.id);
		}
		p.setAttribute('tabindex', '-1');
		p.scrollTop = 0;
		p.focus({ preventScroll: true });
	}
	document.addEventListener('keydown', function (e) {
		if (e.key !== 'Escape' || document.querySelector('.flatpickr-calendar.open')) { return; }
		sluit(open());
	});
	// Sluiten zonder te verspringen: de sluitknop linkt (zonder JavaScript) naar
	// #kinderen of #vrijwilligers, en dan scrolt de browser naar die kaart. Hier
	// gaan we naar een anker dat niet bestaat (#_): de pop-up sluit en de pagina
	// blijft staan. Daarna halen we #_ weer uit het adres.
	document.addEventListener('click', function (e) {
		var knop = e.target.closest && e.target.closest('.jvw-popup-sluiten');
		if (!knop) { return; }
		e.preventDefault();
		var y = window.scrollY;
		location.replace('#_');
		history.replaceState(null, '', location.pathname + location.search);
		if (window.scrollY !== y) { window.scrollTo({ top: y, behavior: 'instant' }); }
	});
	document.addEventListener('click', function (e) {
		var p = open();
		if (p && e.target === p) { sluit(p); }
		// Fluent Forms scrolt bij een fout de pagina, niet de pop-up: zelf naar het eerste foute veld.
		if (p && e.target.closest && e.target.closest('.ff-btn-submit')) {
			setTimeout(function () {
				var fout = p.querySelector('.ff-el-is-error');
				if (!fout) { return; }
				var r = fout.getBoundingClientRect();
				if (r.top < 60 || r.bottom > window.innerHeight) {
					fout.scrollIntoView({ block: 'center' });
				}
				var veld = fout.querySelector('input, select, textarea');
				if (veld) { veld.focus({ preventScroll: true }); }
			}, 400);
		}
	});
	window.addEventListener('hashchange', klaarzetten);
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', klaarzetten);
	} else {
		klaarzetten();
	}
})();
JS
	);
} );

/*
 * Voettekst van de mails van Fluent Forms: de naam van de stichting in plaats
 * van "Powered by FluentForm".
 */
add_filter( 'fluentform/email_template_footer_text', function () {
	return '© Stichting Jeugdvakantiewerk Loon op Zand · <a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( wp_parse_url( home_url(), PHP_URL_HOST ) ) . '</a>';
} );
add_filter( 'fluentform/email_template_footer_credit', '__return_empty_string' );

/*
 * ---------------------------------------------------------------------------
 * Prijs en data uit Instellingen → Jeugdvakantiewerk in formulieren en mails
 * ---------------------------------------------------------------------------
 * In de teksten van de formulieren (blokken met HTML) en in de onderwerpen en
 * teksten van de mails mogen [jvw_prijs], [jvw_jaar], [jvw_week] enz. staan.
 * Alleen deze eigen shortcodes worden ingevuld: wat een bezoeker invult en in
 * de mail terechtkomt, wordt nooit als andere shortcode uitgevoerd.
 */
function jvw_vul_waarden( $tekst ) {
	if ( ! is_string( $tekst ) || false === strpos( $tekst, '[jvw_' ) ) {
		return $tekst;
	}
	$tags  = array( 'jvw_prijs', 'jvw_jaar', 'jvw_week', 'jvw_opbouwdag', 'jvw_inschrijving_open', 'jvw_inschrijving_sluit' );
	$regex = get_shortcode_regex( $tags );
	return preg_replace_callback( "/$regex/", 'do_shortcode_tag', $tekst );
}

add_filter( 'fluentform/email_subject', 'jvw_vul_waarden', 20 );
add_filter( 'fluentform/email_body', 'jvw_vul_waarden', 20 );

add_filter( 'fluentform/rendering_field_data_custom_html', function ( $veld ) {
	if ( isset( $veld['settings']['html_codes'] ) ) {
		$veld['settings']['html_codes'] = jvw_vul_waarden( $veld['settings']['html_codes'] );
	}
	return $veld;
} );

// Vinkje "Zaterdagochtend (opbouwen)": de datum van de opbouwdag erbij in het label.
// De waarde blijft gelijk, zodat overzichten en een koppeling met Airtable niet veranderen.
add_filter( 'fluentform/rendering_field_data_input_checkbox', function ( $veld ) {
	if ( empty( $veld['settings']['advanced_options'] ) || ! function_exists( 'jvw_opbouwdag_datum' ) ) {
		return $veld;
	}
	$dag = jvw_opbouwdag_datum();
	if ( ! $dag ) {
		return $veld;
	}
	foreach ( $veld['settings']['advanced_options'] as $i => $optie ) {
		if ( 0 === strpos( (string) $optie['value'], 'Zaterdagochtend' ) ) {
			$veld['settings']['advanced_options'][ $i ]['label'] = 'Zaterdagochtend ' . jvw_datum( $dag, array( 'dag' => false, 'jaar' => false ) ) . ' (opbouwen)';
		}
	}
	return $veld;
} );
