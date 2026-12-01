<?php
/**
 * Plugin Name: JVW Inschrijvingen
 * Description: Controleert dubbele inschrijvingen en zet registraties in Airtable.
 */

// Gegevens van Airtable, staan in wp-config.php (niet in de code)
// define( 'JVW_AIRTABLE_TOKEN', '...' );
// define( 'JVW_AIRTABLE_BASE',  'app...' );
const JVW_TABEL = 'Inschrijvingen';

/** Hulpfunctie: vraag aan Airtable */
function jvw_airtable( $method, $pad = '', $data = null ) {
	$url  = 'https://api.airtable.com/v0/' . JVW_AIRTABLE_BASE . '/' . rawurlencode( JVW_TABEL ) . $pad;
	$args = array(
		'method'  => $method,
		'timeout' => 15,
		'headers' => array(
			'Authorization' => 'Bearer ' . JVW_AIRTABLE_TOKEN,
			'Content-Type'  => 'application/json',
		),
	);
	if ( $data ) { $args['body'] = wp_json_encode( $data );}
	$antwoord = wp_remote_request( $url, $args );
	return json_decode( wp_remote_retrieve_body( $antwoord ), true );
}

/** 1. Dubbele inschrijving? Dan geeft het formulier een foutmelding. */
add_filter( 'wpcf7_validate_text*', function ( $result, $tag ) {
	if ( 'kind_naam' !== $tag->name ) {return $result;}
	$naam  = sanitize_text_field( $_POST['kind_naam'] ?? '' );
	$datum = sanitize_text_field( $_POST['geboortedatum'] ?? '' );

	$formule = sprintf(
		"AND({Naam kind}='%s', DATETIME_FORMAT({Geboortedatum},'YYYY-MM-DD')='%s')",
		str_replace( "'", "\\'", $naam ),
		$datum
	);
	$gevonden = jvw_airtable( 'GET', '?maxRecords=1&filterByFormula=' . rawurlencode( $formule ) );

	if ( ! empty( $gevonden['records'] ) ) {
		$result->invalidate( $tag, 'Dit kind is al ingeschreven. Vragen? Mail info@jeugdvakantiewerkloonopzand.nl' );
	}
	return $result;
}, 20, 2 );

/** 2. Na betaling via Mollie: status in Airtable op "Betaald" zetten. */
add_action( 'pronamic_payment_status_update', function ( $payment ) {
	if ( 'Success' !== $payment->get_status() ) { return;}
	$record_id = $payment->get_meta( 'jvw_airtable_id' ); // bewaard bij het inschrijven
	if ( $record_id ) {
		jvw_airtable( 'PATCH', '/' . $record_id, array(
			'fields' => array( 'Status betaling' => 'Betaald', 'Mollie-ID' => $payment->get_transaction_id() ),
		) );
	}
} );