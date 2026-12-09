<?php
/**
 * Shortcode [jvw_formulier titel="Inschrijven kinderen"] (sinds 1.3.2).
 *
 * Toont het Fluent Forms-formulier met deze titel. Zo hoeft de pagina
 * Inschrijven geen formuliernummer te kennen: dat verschilt per site.
 * Is Fluent Forms niet actief of bestaat het formulier (nog) niet, dan
 * staat er een nette melding dat de inschrijving nog niet open is.
 *
 * Openen en sluiten: Fluent Forms → formulier → Settings → "Form Scheduling"
 * (start- en einddatum) of het formulier op "Unpublished" zetten.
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

	// Instellingen → Jeugdvakantiewerk → "Inschrijving kinderen open vanaf".
	if ( $atts['wacht_op_opening'] && function_exists( 'jvw_inschrijving_is_open' ) && ! jvw_inschrijving_is_open() ) {
		return '<p class="jvw-notice"><strong>' . esc_html(
			sprintf(
				/* translators: %s: datum, bijv. zaterdag 6 maart 2027 */
				__( 'De inschrijving opent op %s.', 'jvw-loonopzand' ),
				jvw_datum( jvw_instelling_datum( 'jvw_inschrijving_open' ) )
			)
		) . '</strong> ' . esc_html__( 'Kom dan terug om je kinderen in te schrijven.', 'jvw-loonopzand' ) . '</p>';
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
	$tags  = array( 'jvw_prijs', 'jvw_jaar', 'jvw_week', 'jvw_opbouwdag', 'jvw_inschrijving_open' );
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
