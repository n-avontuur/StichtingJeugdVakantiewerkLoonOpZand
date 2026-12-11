<?php
/**
 * Instellingen → Jeugdvakantiewerk (sinds 1.3.2).
 *
 * Eén plek voor de prijs per kind en de data van de week. Overal op de site,
 * in de formulieren en in de mails staan shortcodes die deze waarden tonen,
 * zodat je ze maar één keer hoeft in te vullen:
 *
 *   [jvw_prijs]              € 20
 *   [jvw_jaar]               2027
 *   [jvw_week]               maandag 30 augustus t/m vrijdag 3 september 2027
 *   [jvw_week kort="1"]      30 aug – 3 sep
 *   [jvw_opbouwdag]          zaterdag 28 augustus
 *   [jvw_inschrijving_open]  zaterdag 6 maart 2027
 *   [jvw_inschrijving_sluit] zondag 15 augustus 2027 (sinds 1.3.5)
 *   [jvw_sticker]            de gele sticker in het openingsbeeld
 *
 * Het scherm staat in wp-admin en is alleen te openen door Beheerders
 * (recht manage_options). De opties staan niet in de REST API.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const JVW_PRIJS_STANDAARD = 20;

/**
 * De velden van het instellingenscherm: optie => [label, type, uitleg, shortcode].
 */
function jvw_instelling_velden() {
	return array(
		'jvw_prijs'             => array( __( 'Prijs per kind', 'jvw-loonopzand' ), 'prijs', __( 'In euro, voor de hele week.', 'jvw-loonopzand' ), '[jvw_prijs]' ),
		'jvw_week_begin'        => array( __( 'Eerste dag van de week', 'jvw-loonopzand' ), 'datum', __( 'Leeg laten zolang de datum niet bekend is: dan staat er "Datum volgt snel".', 'jvw-loonopzand' ), '[jvw_week] · [jvw_jaar]' ),
		'jvw_week_eind'         => array( __( 'Laatste dag van de week', 'jvw-loonopzand' ), 'datum', __( 'Is er geen sluitingsdatum ingevuld, dan sluit de inschrijving voor kinderen na deze dag.', 'jvw-loonopzand' ), '[jvw_week kort="1"]' ),
		'jvw_opbouwdag'         => array( __( 'Opbouwdag', 'jvw-loonopzand' ), 'datum', __( 'Leeg laten = de zaterdag vóór de eerste dag.', 'jvw-loonopzand' ), '[jvw_opbouwdag]' ),
		'jvw_inschrijving_open' => array( __( 'Inschrijving kinderen open vanaf', 'jvw-loonopzand' ), 'datum', __( 'Vóór deze datum staat er bij het inschrijfformulier voor kinderen "De inschrijving opent op …". Leeg laten = meteen open. Het formulier voor vrijwilligers is altijd open.', 'jvw-loonopzand' ), '[jvw_inschrijving_open]' ),
		'jvw_inschrijving_sluit' => array( __( 'Inschrijving kinderen open tot en met', 'jvw-loonopzand' ), 'datum', __( 'Na deze datum staat er bij het inschrijfformulier voor kinderen "De inschrijving is gesloten" en worden inschrijvingen geweigerd. Op deze dag zelf kan het nog. Leeg laten = tot en met de laatste dag van de week.', 'jvw-loonopzand' ), '[jvw_inschrijving_sluit]' ),
	);
}

/** Een datum uit de instellingen (Y-m-d), of '' als hij leeg of ongeldig is. */
function jvw_instelling_datum( $optie ) {
	$waarde = (string) get_option( $optie, '' );
	return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $waarde ) ? $waarde : '';
}

/** Prijs per kind als getal. */
function jvw_prijs_bedrag() {
	$prijs = get_option( 'jvw_prijs', '' );
	return ( '' === $prijs || ! is_numeric( $prijs ) ) ? (float) JVW_PRIJS_STANDAARD : (float) $prijs;
}

/** Prijs per kind als tekst: "€ 20" of "€ 17,50". */
function jvw_prijs() {
	$bedrag = jvw_prijs_bedrag();
	$tekst  = ( floor( $bedrag ) == $bedrag ) ? number_format( $bedrag, 0, ',', '.' ) : number_format( $bedrag, 2, ',', '.' );
	return '€ ' . $tekst;
}

/**
 * Nederlandse datum, los van de taal van de site.
 *
 * @param string $ymd    Datum als Y-m-d.
 * @param array  $opties dag (met weekdag), jaar (met jaar), kort (afgekorte maand).
 */
function jvw_datum( $ymd, $opties = array() ) {
	if ( ! $ymd ) {
		return '';
	}
	$opties  = wp_parse_args( $opties, array( 'dag' => true, 'jaar' => true, 'kort' => false ) );
	$t       = strtotime( $ymd . ' 12:00:00 UTC' );
	$dagen   = array( 'zondag', 'maandag', 'dinsdag', 'woensdag', 'donderdag', 'vrijdag', 'zaterdag' );
	$maanden = array( 1 => 'januari', 'februari', 'maart', 'april', 'mei', 'juni', 'juli', 'augustus', 'september', 'oktober', 'november', 'december' );
	$maand   = $maanden[ (int) gmdate( 'n', $t ) ];
	if ( $opties['kort'] ) {
		$maand = substr( $maand, 0, 3 );
	}
	$tekst = gmdate( 'j', $t ) . ' ' . $maand;
	if ( $opties['dag'] ) {
		$tekst = $dagen[ (int) gmdate( 'w', $t ) ] . ' ' . $tekst;
	}
	if ( $opties['jaar'] ) {
		$tekst .= ' ' . gmdate( 'Y', $t );
	}
	return $tekst;
}

/** Jaar van de week: van de eerste dag, anders dit jaar (vanaf september het volgende). */
function jvw_jaar() {
	$begin = jvw_instelling_datum( 'jvw_week_begin' );
	if ( $begin ) {
		return substr( $begin, 0, 4 );
	}
	$nu = time();
	return (string) ( (int) wp_date( 'Y', $nu ) + ( (int) wp_date( 'n', $nu ) >= 9 ? 1 : 0 ) );
}

/** Opbouwdag (Y-m-d): ingevuld, of de zaterdag vóór de eerste dag. */
function jvw_opbouwdag_datum() {
	$dag = jvw_instelling_datum( 'jvw_opbouwdag' );
	if ( $dag ) {
		return $dag;
	}
	$begin = jvw_instelling_datum( 'jvw_week_begin' );
	return $begin ? gmdate( 'Y-m-d', strtotime( 'last saturday', strtotime( $begin . ' 12:00:00 UTC' ) ) ) : '';
}

/**
 * De week als tekst, of '' als de data nog niet bekend zijn.
 *
 * @param bool $kort "30 aug – 3 sep" in plaats van "maandag 30 augustus t/m vrijdag 3 september 2027".
 */
function jvw_week_tekst( $kort = false ) {
	$begin = jvw_instelling_datum( 'jvw_week_begin' );
	$eind  = jvw_instelling_datum( 'jvw_week_eind' );
	if ( ! $begin ) {
		return '';
	}
	if ( ! $eind || $eind < $begin ) {
		return $kort ? jvw_datum( $begin, array( 'dag' => false, 'jaar' => false, 'kort' => true ) ) : jvw_datum( $begin );
	}
	if ( $kort ) {
		return jvw_datum( $begin, array( 'dag' => false, 'jaar' => false, 'kort' => true ) ) . ' – ' . jvw_datum( $eind, array( 'dag' => false, 'jaar' => false, 'kort' => true ) );
	}
	return jvw_datum( $begin, array( 'jaar' => substr( $begin, 0, 4 ) !== substr( $eind, 0, 4 ) ) ) . ' t/m ' . jvw_datum( $eind );
}

/**
 * Laatste dag waarop kinderen ingeschreven kunnen worden (Y-m-d), of '' als
 * de inschrijving niet vanzelf sluit: "Inschrijving kinderen open tot en met",
 * anders de laatste dag van de week (sinds 1.3.5).
 */
function jvw_inschrijving_sluit_datum() {
	$sluit = jvw_instelling_datum( 'jvw_inschrijving_sluit' );
	return $sluit ? $sluit : jvw_instelling_datum( 'jvw_week_eind' );
}

/**
 * Status van de inschrijving voor kinderen (sinds 1.3.4):
 *   'nog_niet'  vóór "Inschrijving kinderen open vanaf"
 *   'open'      vanaf die datum tot en met de sluitingsdatum
 *   'gesloten'  na de sluitingsdatum (zie jvw_inschrijving_sluit_datum)
 * Een lege datum telt niet mee: zonder openingsdatum is het meteen open,
 * zonder sluitingsdatum en laatste dag sluit het niet vanzelf.
 * Datums in de tijdzone van de site.
 */
function jvw_inschrijving_status() {
	$vandaag = wp_date( 'Y-m-d' );
	$open    = jvw_instelling_datum( 'jvw_inschrijving_open' );
	$eind    = jvw_inschrijving_sluit_datum();

	if ( $eind && $vandaag > $eind ) {
		return 'gesloten';
	}
	if ( $open && $vandaag < $open ) {
		return 'nog_niet';
	}
	return 'open';
}

/** Is de inschrijving voor kinderen nu open? */
function jvw_inschrijving_is_open() {
	return 'open' === jvw_inschrijving_status();
}

/*
 * ---------------------------------------------------------------------------
 * Shortcodes
 * ---------------------------------------------------------------------------
 */
add_shortcode( 'jvw_prijs', function () {
	return esc_html( jvw_prijs() );
} );

add_shortcode( 'jvw_jaar', function () {
	return esc_html( jvw_jaar() );
} );

add_shortcode( 'jvw_week', function ( $atts ) {
	$atts  = shortcode_atts( array( 'kort' => '', 'leeg' => __( 'volgt snel', 'jvw-loonopzand' ) ), $atts, 'jvw_week' );
	$tekst = jvw_week_tekst( (bool) $atts['kort'] );
	return esc_html( $tekst ? $tekst : $atts['leeg'] );
} );

add_shortcode( 'jvw_opbouwdag', function () {
	$dag = jvw_opbouwdag_datum();
	return $dag ? esc_html( jvw_datum( $dag, array( 'jaar' => false ) ) ) : '';
} );

add_shortcode( 'jvw_inschrijving_open', function () {
	return esc_html( jvw_datum( jvw_instelling_datum( 'jvw_inschrijving_open' ) ) );
} );

add_shortcode( 'jvw_inschrijving_sluit', function () {
	return esc_html( jvw_datum( jvw_inschrijving_sluit_datum() ) );
} );

// Balk bovenaan de footer (sinds 1.4.0): "Inschrijving kinderen open t/m …" met een knop,
// of "Inschrijving opent op …". Na de sluiting staat er niets.
add_shortcode( 'jvw_inschrijf_balk', function () {
	$status = jvw_inschrijving_status();
	if ( 'gesloten' === $status ) {
		return '';
	}
	if ( 'nog_niet' === $status ) {
		$tekst = sprintf(
			/* translators: %s: datum */
			__( 'De inschrijving voor kinderen opent op %s.', 'jvw-loonopzand' ),
			jvw_datum( jvw_instelling_datum( 'jvw_inschrijving_open' ) )
		);
		return '<div class="jvw-inschrijf-balk alignwide"><p>' . esc_html( $tekst ) . '</p></div>';
	}
	$eind  = jvw_inschrijving_sluit_datum();
	$tekst = $eind
		? sprintf(
			/* translators: %s: datum */
			__( 'De inschrijving voor kinderen is open tot en met %s.', 'jvw-loonopzand' ),
			jvw_datum( $eind )
		)
		: __( 'De inschrijving voor kinderen is open.', 'jvw-loonopzand' );
	return '<div class="jvw-inschrijf-balk alignwide"><p>' . esc_html( $tekst ) . '</p>'
		. '<a class="jvw-inschrijf-balk-knop" href="' . esc_url( home_url( '/inschrijven/#formulier-kinderen' ) ) . '">' . esc_html__( 'Schrijf je kinderen in', 'jvw-loonopzand' ) . ' &rarr;</a></div>';
} );

// De gele sticker in het openingsbeeld: "30 aug / t/m 3 sep" of "Datum / volgt snel".
add_shortcode( 'jvw_sticker', function () {
	$begin = jvw_instelling_datum( 'jvw_week_begin' );
	$eind  = jvw_instelling_datum( 'jvw_week_eind' );
	if ( ! $begin ) {
		return '<strong>' . esc_html__( 'Datum', 'jvw-loonopzand' ) . '</strong>' . esc_html__( 'volgt snel', 'jvw-loonopzand' );
	}
	$kort = array( 'dag' => false, 'jaar' => false, 'kort' => true );
	$boven = jvw_datum( $begin, $kort );
	$onder = ( $eind && $eind > $begin ) ? 't/m ' . jvw_datum( $eind, $kort ) : substr( $begin, 0, 4 );
	return '<strong>' . esc_html( $boven ) . '</strong>' . esc_html( $onder );
} );

/*
 * ---------------------------------------------------------------------------
 * Scherm Instellingen → Jeugdvakantiewerk
 * ---------------------------------------------------------------------------
 */
add_action( 'admin_init', function () {
	add_settings_section( 'jvw_week', '', '__return_false', 'jvw_instellingen' );

	foreach ( jvw_instelling_velden() as $optie => $veld ) {
		register_setting( 'jvw_instellingen', $optie, array(
			'type'              => 'string',
			'show_in_rest'      => false,
			'default'           => ( 'jvw_prijs' === $optie ) ? (string) JVW_PRIJS_STANDAARD : '',
			'sanitize_callback' => function ( $waarde ) use ( $veld ) {
				$waarde = trim( (string) $waarde );
				if ( 'prijs' === $veld[1] ) {
					$waarde = str_replace( ',', '.', $waarde );
					return is_numeric( $waarde ) && $waarde >= 0 ? (string) round( (float) $waarde, 2 ) : (string) JVW_PRIJS_STANDAARD;
				}
				return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $waarde ) ? $waarde : '';
			},
		) );

		add_settings_field(
			$optie,
			$veld[0],
			function () use ( $optie, $veld ) {
				$waarde = get_option( $optie, 'jvw_prijs' === $optie ? JVW_PRIJS_STANDAARD : '' );
				if ( 'prijs' === $veld[1] ) {
					printf( '€ <input type="number" min="0" step="0.5" class="small-text" name="%1$s" id="%1$s" value="%2$s" />', esc_attr( $optie ), esc_attr( $waarde ) );
				} else {
					printf( '<input type="date" name="%1$s" id="%1$s" value="%2$s" />', esc_attr( $optie ), esc_attr( $waarde ) );
				}
				if ( $veld[2] ) {
					echo '<p class="description">' . esc_html( $veld[2] ) . '</p>';
				}
				echo '<p class="description">' . esc_html__( 'Shortcode:', 'jvw-loonopzand' ) . ' <code>' . esc_html( $veld[3] ) . '</code></p>';
			},
			'jvw_instellingen',
			'jvw_week',
			array( 'label_for' => $optie )
		);
	}
} );

add_action( 'admin_menu', function () {
	add_options_page(
		__( 'Jeugdvakantiewerk', 'jvw-loonopzand' ),
		__( 'Jeugdvakantiewerk', 'jvw-loonopzand' ),
		'manage_options',
		'jvw-instellingen',
		function () {
			if ( ! current_user_can( 'manage_options' ) ) {
				return;
			}
			$week = jvw_week_tekst();
			?>
			<div class="wrap">
				<h1><?php esc_html_e( 'Jeugdvakantiewerk', 'jvw-loonopzand' ); ?></h1>
				<p><?php esc_html_e( 'Vul hier de prijs en de data van de week in. Ze verschijnen dan overal op de website, in de inschrijfformulieren en in de bevestigingsmails.', 'jvw-loonopzand' ); ?></p>
				<p><strong><?php esc_html_e( 'Nu op de site:', 'jvw-loonopzand' ); ?></strong>
					<?php echo esc_html( jvw_prijs() . ' ' . __( 'per kind', 'jvw-loonopzand' ) . ' · ' . ( $week ? $week : __( 'datum volgt snel', 'jvw-loonopzand' ) ) ); ?>
				</p>
				<p><strong><?php esc_html_e( 'Inschrijving kinderen nu:', 'jvw-loonopzand' ); ?></strong>
					<?php
					$status = jvw_inschrijving_status();
					if ( 'nog_niet' === $status ) {
						echo esc_html( sprintf( __( 'nog niet open, opent op %s', 'jvw-loonopzand' ), jvw_datum( jvw_instelling_datum( 'jvw_inschrijving_open' ) ) ) );
					} elseif ( 'gesloten' === $status ) {
						esc_html_e( 'gesloten (de sluitingsdatum is voorbij). Vul de nieuwe data in om weer te openen.', 'jvw-loonopzand' );
					} else {
						$eind = jvw_inschrijving_sluit_datum();
						echo esc_html( $eind ? sprintf( __( 'open, tot en met %s', 'jvw-loonopzand' ), jvw_datum( $eind ) ) : __( 'open', 'jvw-loonopzand' ) );
					}
					$open_dt  = jvw_instelling_datum( 'jvw_inschrijving_open' );
					$sluit_dt = jvw_instelling_datum( 'jvw_inschrijving_sluit' );
					if ( $open_dt && $sluit_dt && $sluit_dt < $open_dt ) {
						echo '<br><span style="color:#b32d2e">' . esc_html__( 'Let op: de sluitingsdatum ligt vóór de openingsdatum, dus de inschrijving gaat niet open.', 'jvw-loonopzand' ) . '</span>';
					}
					?>
				</p>
				<form action="options.php" method="post">
					<?php
					settings_fields( 'jvw_instellingen' );
					do_settings_sections( 'jvw_instellingen' );
					submit_button();
					?>
				</form>
				<p class="description"><?php esc_html_e( 'Tip: de shortcodes kun je ook zelf in een tekst zetten, bijvoorbeeld "Een kaartje kost [jvw_prijs]."', 'jvw-loonopzand' ); ?></p>
			</div>
			<?php
		}
	);
} );
