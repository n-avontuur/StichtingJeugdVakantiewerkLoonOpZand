<?php
/**
 * JVW Loon op Zand - child theme van Twenty Twenty-Five.
 *
 * Bewust klein gehouden: alle vormgeving zit in theme.json en style.css,
 * de inhoud zit in gewone pagina's (blokeditor). Geen page builder, geen extra plugins nodig.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Child stylesheet laden (frontend + editor), zodat de editor eruitziet als de site.
 */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'jvw-loonopzand',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
} );

// Onderhoud na updates: ontbrekende pagina's aanmaken + melding in het dashboard.
require_once __DIR__ . '/inc/onderhoud.php';

// Prijs en data van de week (Instellingen → Jeugdvakantiewerk) + shortcodes [jvw_prijs], [jvw_week] enz.
require_once __DIR__ . '/inc/instellingen.php';

// Formulieren (Fluent Forms) op de pagina Inschrijven: [jvw_formulier titel="..."].
require_once __DIR__ . '/inc/formulieren.php';

// Sponsorlogo's als lopende band (twee rijen).
require_once __DIR__ . '/inc/sponsoren.php';

add_action( 'after_setup_theme', function () {
	add_editor_style( 'style.css' );

	// Patronen uit de online WordPress-bibliotheek uitzetten: houdt de keuzelijst
	// voor redacteuren overzichtelijk en voorkomt externe aanroepen.
	remove_theme_support( 'core-block-patterns' );
} );
add_filter( 'should_load_remote_block_patterns', '__return_false' );

/**
 * Eigen patroon-categorie, zodat de JVW-secties bovenaan in de inserter staan.
 */
add_action( 'init', function () {
	register_block_pattern_category(
		'jvw',
		array(
			'label'       => __( 'Jeugdvakantiewerk', 'jvw-loonopzand' ),
			'description' => __( 'Secties in de huisstijl van JVW Loon op Zand.', 'jvw-loonopzand' ),
		)
	);
} );

/**
 * Redacteuren (bijv. Marcel en andere bestuursleden) mogen tekst en foto's
 * aanpassen, maar geen vergrendelde secties ontgrendelen, verplaatsen of
 * verwijderen en niet in de HTML-code-editor werken. Beheerders wel.
 */
add_filter( 'block_editor_settings_all', function ( $settings ) {
	$is_admin_user = current_user_can( 'edit_theme_options' );

	$settings['canLockBlocks']      = $is_admin_user;
	$settings['codeEditingEnabled'] = $is_admin_user;

	return $settings;
} );

/**
 * ---------------------------------------------------------------------------
 * Social media: Facebook- en Instagram-adres + sectie "Volg ons"
 * ---------------------------------------------------------------------------
 * Adressen instellen: Instellingen → Algemeen → "Facebook-pagina" / "Instagram-account".
 * De sectie bestaat op twee manieren, met dezelfde inhoud:
 * - als blokpatroon "Volg ons" (blokeditor, categorie Jeugdvakantiewerk);
 * - als shortcode [jvw_volg_ons] voor Elementor (widget "Shortcode") of elders.
 * Er wordt niets van Facebook of Instagram geladen: alleen links, dus geen cookies.
 */
const JVW_FACEBOOK_STANDAARD = 'https://www.facebook.com/jeugdvakantiewerkloonopzand/';

/**
 * Adres van een social-mediakanaal ('facebook' of 'instagram'); lege string als het niet is ingesteld.
 */
function jvw_social_url( $kanaal ) {
	$standaard = ( 'facebook' === $kanaal ) ? JVW_FACEBOOK_STANDAARD : '';
	$url       = get_option( 'jvw_' . $kanaal . '_url', $standaard );
	return $url ? $url : $standaard;
}

add_action( 'admin_init', function () {
	$velden = array(
		'facebook'  => array( __( 'Facebook-pagina', 'jvw-loonopzand' ), JVW_FACEBOOK_STANDAARD ),
		'instagram' => array( __( 'Instagram-account', 'jvw-loonopzand' ), 'https://www.instagram.com/…/' ),
	);

	foreach ( $velden as $kanaal => $veld ) {
		$optie = 'jvw_' . $kanaal . '_url';

		register_setting( 'general', $optie, array(
			'type'              => 'string',
			'sanitize_callback' => 'esc_url_raw',
			'default'           => ( 'facebook' === $kanaal ) ? JVW_FACEBOOK_STANDAARD : '',
		) );

		add_settings_field(
			$optie,
			$veld[0],
			function () use ( $kanaal, $optie, $veld ) {
				printf(
					'<input type="url" class="regular-text code" name="%1$s" id="%1$s" value="%2$s" placeholder="%3$s" />',
					esc_attr( $optie ),
					esc_attr( get_option( $optie, 'facebook' === $kanaal ? JVW_FACEBOOK_STANDAARD : '' ) ),
					esc_attr( $veld[1] )
				);
				if ( 'instagram' === $kanaal ) {
					echo '<p class="description">' . esc_html__( 'Leeg laten zolang er geen Instagram-account is: dan verschijnt er geen Instagram-knop in de sectie "Volg ons".', 'jvw-loonopzand' ) . '</p>';
				}
			},
			'general',
			'default',
			array( 'label_for' => $optie )
		);
	}
} );

/**
 * Shortcode [jvw_volg_ons]: toont de sectie "Volg ons" (zelfde inhoud als het patroon),
 * bijvoorbeeld in Elementor via de widget "Shortcode". Gebruikt altijd de actuele adressen.
 */
add_shortcode( 'jvw_volg_ons', function () {
	$patroon = WP_Block_Patterns_Registry::get_instance()->get_registered( 'jvw-loonopzand/volg-ons' );
	if ( empty( $patroon['content'] ) ) {
		return '';
	}
	return do_blocks( $patroon['content'] );
} );

/**
 * ---------------------------------------------------------------------------
 * Maker van de website (credit onderaan de footer)
 * ---------------------------------------------------------------------------
 * Shortcode [jvw_maker] staat in parts/footer.html.
 * Het e-mailadres wordt NIET in de code of in de HTML gezet: het staat in
 * Instellingen → Algemeen → "E-mail maker website" en komt alleen versleuteld
 * (omgekeerd + base64) in de pagina. Pas bij een klik zet een klein script het
 * om naar een mailto-link, zodat spambots die HTML scrapen het adres niet vinden.
 */
define( 'JVW_MAKER_NAAM', 'n.avontuur' );

add_action( 'admin_init', function () {
	register_setting( 'general', 'jvw_maker_email', array(
		'type'              => 'string',
		'sanitize_callback' => 'sanitize_email',
		'default'           => '',
	) );
	add_settings_field(
		'jvw_maker_email',
		__( 'E-mail maker website', 'jvw-loonopzand' ),
		function () {
			printf(
				'<input type="email" class="regular-text" name="jvw_maker_email" id="jvw_maker_email" value="%s" />',
				esc_attr( get_option( 'jvw_maker_email', '' ) )
			);
			echo '<p class="description">' . esc_html__( 'Wordt onderaan de site als klikbare naam getoond, maar staat niet leesbaar in de pagina (beschermd tegen spam). Leeg laten = alleen de naam.', 'jvw-loonopzand' ) . '</p>';
		},
		'general',
		'default',
		array( 'label_for' => 'jvw_maker_email' )
	);
} );

add_shortcode( 'jvw_maker', function () {
	$naam  = esc_html( JVW_MAKER_NAAM );
	$email = get_option( 'jvw_maker_email', '' );

	if ( ! is_email( $email ) ) {
		return '<span class="jvw-maker">' . esc_html__( 'Website gemaakt door', 'jvw-loonopzand' ) . ' ' . $naam . '</span>';
	}

	$code = base64_encode( strrev( $email ) );
	wp_register_script( 'jvw-maker', false, array(), null, true );
	wp_enqueue_script( 'jvw-maker' );
	wp_add_inline_script( 'jvw-maker', "document.addEventListener('click',function(e){var a=e.target.closest('a[data-jvw-m]');if(!a)return;e.preventDefault();location.href='mailto:'+atob(a.getAttribute('data-jvw-m')).split('').reverse().join('');});" );

	return '<span class="jvw-maker">' . esc_html__( 'Website gemaakt door', 'jvw-loonopzand' ) . ' <a href="#" rel="nofollow" data-jvw-m="' . esc_attr( $code ) . '">' . $naam . '</a></span>';
} );

/**
 * ---------------------------------------------------------------------------
 * Coming soon-modus
 * ---------------------------------------------------------------------------
 * Aan/uit: Instellingen → Lezen → "Coming soon-pagina tonen".
 * Bezoekers die niet ingelogd zijn zien alleen templates/coming-soon.html
 * (aan te passen via Weergave → Editor → Templates → "Coming soon").
 * Ingelogde gebruikers met schrijfrechten zien de echte site.
 * Antwoordt met HTTP 503 + noindex, zodat zoekmachines niets indexeren.
 */
add_action( 'admin_init', function () {
	register_setting(
		'reading',
		'jvw_coming_soon',
		array(
			'type'              => 'boolean',
			'sanitize_callback' => 'rest_sanitize_boolean',
			'default'           => false,
		)
	);

	add_settings_field(
		'jvw_coming_soon',
		__( 'Coming soon-pagina', 'jvw-loonopzand' ),
		function () {
			printf(
				'<label><input type="checkbox" name="jvw_coming_soon" value="1" %s /> %s</label><p class="description">%s</p>',
				checked( (bool) get_option( 'jvw_coming_soon', false ), true, false ),
				esc_html__( 'Coming soon-pagina tonen aan bezoekers', 'jvw-loonopzand' ),
				esc_html__( 'Ingelogde beheerders en redacteuren zien gewoon de echte website. De tekst pas je aan via Weergave → Editor → Templates → Coming soon.', 'jvw-loonopzand' )
			);
		},
		'reading'
	);
} );

/**
 * Rode melding in de adminbalk zolang de modus aan staat, zodat niemand vergeet hem uit te zetten.
 */
add_action( 'admin_bar_menu', function ( $bar ) {
	if ( get_option( 'jvw_coming_soon', false ) && current_user_can( 'manage_options' ) ) {
		$bar->add_node( array(
			'id'    => 'jvw-coming-soon',
			'title' => '<span style="background:#d63638;color:#fff;padding:0 8px;border-radius:3px;">' . esc_html__( 'Coming soon staat AAN', 'jvw-loonopzand' ) . '</span>',
			'href'  => admin_url( 'options-reading.php' ),
		) );
	}
}, 100 );

add_action( 'template_redirect', function () {
	if ( ! get_option( 'jvw_coming_soon', false ) || current_user_can( 'edit_posts' ) ) {
		return;
	}

	$template = get_block_template( get_stylesheet() . '//coming-soon', 'wp_template' );
	if ( ! $template || empty( $template->content ) ) {
		return; // Template ontbreekt: liever de echte site dan een lege pagina.
	}

	global $_wp_current_template_id, $_wp_current_template_content;
	$_wp_current_template_id      = $template->id;
	$_wp_current_template_content = $template->content;

	status_header( 503 );
	header( 'Retry-After: 86400' );
	header( 'X-Robots-Tag: noindex, nofollow', true );
	nocache_headers();

	include ABSPATH . WPINC . '/template-canvas.php';
	exit;
}, 1 );
