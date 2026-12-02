<?php
/**
 * `wp pw seed [--force] [--only=<czesci>]` (#54, ADR 0006, ADR 0011).
 *
 * One starting state for Playground (e2e blueprint), wp-env (`npm run seed`) and the stage
 * (entrypoint, empty database only). Placeholders `[...]` only, never invented facts (#30).
 * Every element is looked up by its slug/key, so a re-run with `--force` updates, not duplicates.
 *
 * `run()` holds the logic and has no WP-CLI dependency (integration tests call it directly);
 * `__invoke()` is the WP-CLI entry point.
 *
 * @package PW
 */

namespace PW\Cli;

defined( 'ABSPATH' ) || exit;

/**
 * Seeds the global data, Grupy, Grafik, Karnety, the Trener pattern, pages, Aktualności, menus
 * and Yoast settings.
 */
final class Seed_Command {

	/**
	 * Parts in the order they run (Grupy before Grafik rows: the Grafik sanitizer drops rows of
	 * unknown Grupy; the Trener pattern before the pages that insert it; the pages before the
	 * menus that link them by ID).
	 */
	public const PARTS = array( 'kontakt', 'grupy', 'lokalizacje', 'grafik', 'karnety', 'trener', 'strony', 'menu', 'yoast' );

	/**
	 * „Dane strony” (#48). The sanitizer rejects `[...]` as a phone, an e-mail, a NIP or a URL,
	 * so the phone and e-mail are obvious dummies and the rest of those fields stay empty
	 * (= hidden). `topbarTekst` is not stored: the default applies. The Trener's surname and its
	 * schema switch are stored empty on purpose: both wait for the Trener's consent [ZL].
	 */
	private const KONTAKT = array(
		'telefon'                => '+48 000 000 000', // Working value [ZL]: the client gives the real one.
		'email'                  => 'kontakt@example.com', // Working value [ZL]: the client gives the real one.
		'godzinyTelefonu'        => '[...]',
		'nazwaFirmy'             => '[...]',
		'adresRejestrowy'        => '[...]',
		'trenerImie'             => 'Przemek', // Working value [ZL]: the client confirms the Trener's first name.
		'trenerNazwisko'         => '', // No surname without the Trener's consent [ZL].
		'trenerNazwiskoWSchemie' => '', // Off: the surname stays out of the schema.
	);

	/**
	 * Lokalizacje: slug (= `post_name` and anchor) => city, in `menu_order`.
	 */
	private const LOKALIZACJE = array(
		'chorzow'  => 'Chorzów',
		'katowice' => 'Katowice',
	);

	/**
	 * Grupy: slug => [name, age range]. Working list from #16/#31 [ZL] – the client confirms it.
	 */
	private const GRUPY = array(
		'dzieci-6-9-lat'   => array( 'Dzieci 6–9 lat', '6–9 lat' ),
		'dzieci-10-13-lat' => array( 'Dzieci 10–13 lat', '10–13 lat' ),
		'mlodziez-14'      => array( 'Młodzież 14+', '14+' ),
	);

	/**
	 * Grafik rows per Lokalizacja slug: [day 1–7, from, to, Grupa slug]. Placeholder hours, not
	 * the real timetable.
	 */
	private const GRAFIK = array(
		'chorzow'  => array(
			array( 1, '17:00', '18:00', 'dzieci-6-9-lat' ),
			array( 3, '18:00', '19:00', 'dzieci-10-13-lat' ),
			array( 5, '19:00', '20:00', 'mlodziez-14' ),
		),
		'katowice' => array(
			array( 2, '17:00', '18:00', 'dzieci-6-9-lat' ),
			array( 4, '18:00', '19:30', 'mlodziez-14' ),
		),
	);

	/**
	 * Karnety: slug => [months, price, label under the price, polecany]. Names and „what it
	 * includes” are `[...]`; prices are obvious placeholders [ZL] (the field is an int, `[...]` is
	 * impossible), only there so that the Cennik and the Teaser ceny (#69, #70) show every state
	 * (polecany, 1 and 5 months).
	 */
	private const KARNETY = array(
		'karnet-1' => array( 1, 111, '/ mies.', false ),
		'karnet-2' => array( 1, 222, '/ mies.', true ),
		'karnet-3' => array( 5, 999, '/ 5 mies.', false ),
	);

	/**
	 * Offer groups (dropdowns of the main menu, columns of „Stopka – Oferta”): label => links.
	 */
	private const OFERTA = array(
		'Treningi grupowe'      => array( 'Chorzów', 'Katowice' ),
		'Treningi indywidualne' => array( 'Dla dorosłych', 'Dla dzieci' ),
		'Dla firm i instytucji' => array( 'Przedszkola', 'Szkoły i instytucje' ),
	);

	/**
	 * Menu label => page slug (#30). Offer labels map by position to PW_OFFER_PAGE_SLUGS.
	 */
	private const MENU_STRONY = array(
		'Trener'      => 'trener',
		'Cennik'      => 'cennik',
		'Grafik'      => 'grafik',
		'Aktualności' => 'aktualnosci',
		'Kontakt'     => 'kontakt',
	);

	/**
	 * Pages besides the Strony oferty (#30), keyed by slug (= content file
	 * theme/inc/cli/seed-content/<slug>.php): title, `pw_schema_typ`, layout rules off (#92).
	 */
	private const STRONY = array(
		'strona-glowna'        => array(
			'tytul'            => 'Strona główna',
			'typ'              => 'brak',
			'reguly_wylaczone' => false,
		),
		'trener'               => array(
			'tytul'            => 'Trener',
			'typ'              => 'trener',
			'reguly_wylaczone' => false,
		),
		'cennik'               => array(
			'tytul'            => 'Cennik',
			'typ'              => 'brak',
			'reguly_wylaczone' => false,
		),
		'grafik'               => array(
			'tytul'            => 'Grafik',
			'typ'              => 'brak',
			'reguly_wylaczone' => false,
		),
		'kontakt'              => array(
			'tytul'            => 'Kontakt',
			'typ'              => 'kontakt',
			'reguly_wylaczone' => true,
		),
		'aktualnosci'          => array(
			'tytul'            => 'Aktualności',
			'typ'              => 'brak',
			'reguly_wylaczone' => false,
		),
		'polityka-prywatnosci' => array(
			'tytul'            => 'Polityka prywatności',
			'typ'              => 'brak',
			'reguly_wylaczone' => true,
		),
	);

	/**
	 * Strony oferty (#31), keyed by their content file theme/inc/cli/seed-content/<key>.php: page
	 * slug (PW_OFFER_PAGE_SLUGS – a renamed slug [ZL] needs no renamed file), title,
	 * `pw_schema_typ`, Lokalizacje slugs.
	 */
	private const OFERTY = array(
		'oferta-1' => array(
			'slug'        => PW_OFFER_PAGE_SLUGS[0],
			'tytul'       => 'Samoobrona dla dzieci i młodzieży Chorzów',
			'typ'         => 'oferta',
			'lokalizacje' => array( 'chorzow' ),
		),
		'oferta-2' => array(
			'slug'        => PW_OFFER_PAGE_SLUGS[1],
			'tytul'       => 'Samoobrona dla dzieci i młodzieży Katowice',
			'typ'         => 'oferta',
			'lokalizacje' => array( 'katowice' ),
		),
		'oferta-3' => array(
			'slug'        => PW_OFFER_PAGE_SLUGS[2],
			'tytul'       => 'Treningi indywidualne dla dorosłych',
			'typ'         => 'service',
			'lokalizacje' => array( 'chorzow', 'katowice' ),
		),
		'oferta-4' => array(
			'slug'        => PW_OFFER_PAGE_SLUGS[3],
			'tytul'       => 'Treningi indywidualne dla dzieci',
			'typ'         => 'service',
			'lokalizacje' => array( 'chorzow', 'katowice' ),
		),
		'oferta-5' => array(
			'slug'        => PW_OFFER_PAGE_SLUGS[4],
			'tytul'       => 'Zajęcia w przedszkolach',
			'typ'         => 'service',
			'lokalizacje' => array(),
		),
		'oferta-6' => array(
			'slug'        => PW_OFFER_PAGE_SLUGS[5],
			'tytul'       => 'Zajęcia z samoobrony dla dzieci',
			'typ'         => 'service',
			'lokalizacje' => array(),
		),
	);

	/**
	 * Strona oferty of each Lokalizacja (`pw_strona_oferty`): Lokalizacja slug => OFERTY key – the
	 * group offer of its city.
	 */
	private const STRONA_OFERTY_LOKALIZACJI = array(
		'chorzow'  => 'oferta-1',
		'katowice' => 'oferta-2',
	);

	/**
	 * Yoast meta descriptions from the page tickets (#15–#28, ≤ 155 characters), keyed like the
	 * content files (tresc_klucz()): STRONY slugs and OFERTY keys. Without them Lighthouse SEO
	 * stays at 0.92 (#94).
	 */
	private const OPISY_META = array(
		'strona-glowna'        => 'Treningi samoobrony dla dzieci, młodzieży i dorosłych w Chorzowie i Katowicach: grupy, zajęcia indywidualne, przedszkola. Pierwszy trening bezpłatny.',
		'trener'               => 'Poznaj Przemka: trenera samoobrony dla dzieci, młodzieży i dorosłych w Chorzowie i Katowicach. Jak pracuje, czego uczy. Pierwszy trening bezpłatny.',
		'cennik'               => 'Karnety na grupowe treningi samoobrony dla dzieci i młodzieży w Chorzowie i Katowicach: ceny, co obejmują i zasady. Pierwszy trening jest bezpłatny.',
		'grafik'               => 'Dni i godziny grupowych treningów samoobrony dla dzieci i młodzieży w Chorzowie i Katowicach, z podziałem na Grupy wiekowe. Pierwszy trening gratis.',
		'kontakt'              => 'Zadzwoń, napisz e-mail lub wiadomość na Messengerze i umów bezpłatny pierwszy trening samoobrony. Adresy sal w Chorzowie i Katowicach z dojazdem.',
		'aktualnosci'          => 'Co słychać na treningach samoobrony w Chorzowie i Katowicach: nowe grupy, zmiany w Grafiku, pokazy w przedszkolach i szkołach. Zajrzyj, zanim przyjdziesz.',
		'polityka-prywatnosci' => 'Kto przetwarza Twoje dane, gdy dzwonisz lub piszesz w sprawie zajęć samoobrony, jakie cookies stosujemy i jak zmienić zgody (CookieYes, Google Analytics).',
		'oferta-1'             => 'Treningi samoobrony dla dzieci i młodzieży w Chorzowie. Pewność siebie, bezpieczeństwo i ruch w grupach wiekowych. Pierwszy trening jest bezpłatny.',
		'oferta-2'             => 'Samoobrona dla dzieci i młodzieży w Katowicach: czujność, pewność siebie i bezpieczna samodzielność w mieście. Pierwszy trening jest bezpłatny.',
		'oferta-3'             => 'Samoobrona 1:1 z trenerem w Chorzowie i Katowicach. Plan pod Twój cel, tempo i kondycję, bez doświadczenia. Pierwszy trening jest bezpłatny – zadzwoń.',
		'oferta-4'             => 'Samoobrona 1:1 dla dziecka w Chorzowie i Katowicach. Pewność siebie, bezpieczeństwo i ruch we własnym tempie. Pierwszy trening jest bezpłatny.',
		'oferta-5'             => 'Bezpieczne zajęcia ruchowe z elementami samoobrony dla przedszkolaków 3–6 lat. Prowadzę je w Waszej sali w Chorzowie i Katowicach. Umów zajęcia pokazowe.',
		'oferta-6'             => 'Warsztaty i cykle zajęć z samoobrony dla uczniów klas 1–8, świetlic i instytucji. Profilaktyka, asertywność, bezpieczeństwo. Prowadzę je w Waszej placówce.',
	);

	/**
	 * Lead of the Aktualności list (`home.html` reads the excerpt of the posts page, #20).
	 */
	/**
	 * Permalinks of the site map (#30, ADR 0016): posts under the slug of the posts page.
	 */
	public const PERMALINK_STRUCTURE = '/aktualnosci/%postname%/';

	/**
	 * Whether this run changed the permalink structure (see run()).
	 *
	 * @var bool
	 */
	private bool $permalinks_changed = false;

	private const AKTUALNOSCI_ZAJAWKA = 'Tu piszę, co dzieje się na naszych zajęciach w Chorzowie i Katowicach: nowe grupy, zmiany w Grafiku, pokazy w przedszkolach i szkołach. Jeśli zastanawiasz się, czy zapisać dziecko, zobacz, jak wyglądają nasze treningi od środka.';

	/**
	 * Meta key of the pages, posts and the attachment created by the seed: only these are
	 * overwritten by a re-run, pages added by hand never.
	 */
	public const SEED_META = '_pw_seed';

	/**
	 * Slugs of the default WordPress page („Przykładowa strona”), which does not make a database
	 * non-empty.
	 */
	private const SAMPLE_PAGES = array( 'sample-page', 'przykladowa-strona' );

	/**
	 * Seeds the starting state: Dane strony, Grupy, Lokalizacje, Grafik, Karnety, Trener, pages and
	 * Aktualności, menus, Yoast.
	 *
	 * Refuses (exit 1) when the database already has content, unless --force is given. Every
	 * element is found by its slug, so a re-run updates instead of duplicating.
	 *
	 * ## OPTIONS
	 *
	 * [--force]
	 * : Seed even when Lokalizacje, Karnety or published pages already exist.
	 *
	 * [--only=<czesci>]
	 * : Comma-separated parts: kontakt, grupy, lokalizacje, grafik, karnety, trener, strony, menu, yoast.
	 *
	 * ## EXAMPLES
	 *
	 *     wp pw seed
	 *     wp pw seed --force --only=karnety,menu
	 *
	 * @param array<int, string>         $args       Positional arguments (unused).
	 * @param array<string, string|bool> $assoc_args Flags.
	 */
	public function __invoke( array $args, array $assoc_args ): void {
		try {
			$report = $this->run( $args, $assoc_args );
		} catch ( \Exception $e ) { // Refusal or an unknown part.
			\WP_CLI::error( $e->getMessage() );
			return;
		}
		foreach ( $report as $part => $count ) {
			\WP_CLI::log( sprintf( '%s: %d', $part, $count ) );
		}
		\WP_CLI::success( sprintf( 'Seeded %s.', implode( ', ', array_keys( $report ) ) ) );
	}

	/**
	 * Seeds the selected parts.
	 *
	 * @param array<int, string>         $args       Positional arguments (unused).
	 * @param array<string, string|bool> $assoc_args `force`, `only` (comma-separated PARTS).
	 * @return array<string, int> Number of seeded elements per part, in run order.
	 * @throws \RuntimeException When the database is not empty and `--force` is missing (also
	 *                           \InvalidArgumentException from parts() for an unknown part).
	 */
	public function run( array $args, array $assoc_args ): array {
		unset( $args );

		$parts = $this->parts( (string) ( $assoc_args['only'] ?? '' ) );

		if ( empty( $assoc_args['force'] ) && ! $this->is_empty_database() ) {
			throw new \RuntimeException( 'The database is not empty (Lokalizacje, Karnety or published pages exist). Use --force to seed anyway.' );
		}

		$seeders = array(
			'kontakt'     => array( $this, 'seed_kontakt' ),
			'grupy'       => array( $this, 'seed_grupy' ),
			'lokalizacje' => array( $this, 'seed_lokalizacje' ),
			'grafik'      => array( $this, 'seed_grafik' ),
			'karnety'     => array( $this, 'seed_karnety' ),
			'trener'      => array( $this, 'seed_trener' ),
			'strony'      => array( $this, 'seed_strony' ),
			'menu'        => array( $this, 'seed_menu' ),
			'yoast'       => array( $this, 'seed_yoast' ),
		);

		$report = array();
		foreach ( array_intersect( $parts, array_keys( $seeders ) ) as $part ) {
			$report[ $part ] = call_user_func( $seeders[ $part ] );
		}
		// Rules flushed in the request that changed the structure keep the old front in the
		// taxonomy rules (ADR 0016): drop them last, the next request rebuilds them.
		if ( $this->permalinks_changed ) {
			delete_option( 'rewrite_rules' );
		}
		return $report;
	}

	/**
	 * Parts selected by `--only` (all when empty), in PARTS order.
	 *
	 * @param string $only Comma-separated part names.
	 * @return list<string>
	 * @throws \InvalidArgumentException When a name is not in PARTS.
	 */
	private function parts( string $only ): array {
		$names = array_filter( array_map( 'trim', explode( ',', $only ) ) );
		if ( array() === $names ) {
			return self::PARTS;
		}
		$unknown = array_diff( $names, self::PARTS );
		if ( array() !== $unknown ) {
			throw new \InvalidArgumentException(
				esc_html( sprintf( 'Unknown part(s): %s. Available: %s.', implode( ', ', $unknown ), implode( ', ', self::PARTS ) ) )
			);
		}
		return array_values( array_intersect( self::PARTS, $names ) );
	}

	/**
	 * `wp_navigation` menus read by `pw/site-nav` and `pw/menu-list` (ADR 0014).
	 */
	private function seed_menu(): int {
		$oferta = array();
		foreach ( self::OFERTA as $grupa => $linki ) {
			$oferta[] = $this->nav_submenu( $grupa, array_map( array( $this, 'nav_link' ), $linki ) );
		}
		$menus = array(
			// Label „Trener” (Q5).
			'menu-glowne'      => array( 'Menu główne', array_merge( $oferta, array_map( array( $this, 'nav_link' ), array( 'Trener', 'Cennik', 'Grafik' ) ) ) ),
			'stopka-oferta'    => array( 'Stopka – Oferta', $oferta ),
			'stopka-na-skroty' => array( 'Stopka – Na skróty', array_map( array( $this, 'nav_link' ), array( 'Trener', 'Cennik', 'Grafik', 'Aktualności', 'Kontakt' ) ) ),
		);

		foreach ( $menus as $slug => list( $title, $blocks ) ) {
			$this->upsert_post(
				'wp_navigation',
				$slug,
				array(
					'post_title'   => $title,
					'post_content' => serialize_blocks( $blocks ),
				)
			);
		}
		return count( $menus );
	}

	/**
	 * Yoast SEO settings: no author, date, category and tag archives (Yoast cannot remove the
	 * last two, so they are noindex), separator „|” (titles in #31), breadcrumbs with the posts
	 * page in the trail and Polish home / 404 crumbs (#79). No-op (0) when Yoast is inactive.
	 */
	private function seed_yoast(): int {
		if ( ! class_exists( \WPSEO_Options::class ) ) {
			return 0;
		}
		$settings = array(
			'disable-author'                => true,
			'disable-date'                  => true,
			'noindex-tax-category'          => true,
			'noindex-tax-post_tag'          => true,
			'separator'                     => 'sc-pipe',
			'breadcrumbs-enable'            => true,
			'breadcrumbs-display-blog-page' => true,
			'breadcrumbs-home'              => 'Strona główna',
			'breadcrumbs-404crumb'          => 'Nie znaleziono strony',
		);
		foreach ( $settings as $key => $value ) {
			\WPSEO_Options::set( $key, $value );
		}
		return count( $settings );
	}

	/**
	 * `core/navigation-link` block: a link to the page of the label by ID (`kind: post-type`,
	 * #93), a custom `#` link when that page does not exist (e.g. `--only=menu`).
	 *
	 * @param string $label Label.
	 * @return array<string, mixed> Parsed block.
	 */
	private function nav_link( string $label ): array {
		$page_id = pw_page_id_by_path( $this->menu_slug( $label ) );
		$attrs   = 0 === $page_id
			? array(
				'label' => $label,
				'url'   => '#',
				'kind'  => 'custom',
			)
			: array(
				'label' => $label,
				'type'  => 'page',
				'id'    => $page_id,
				'url'   => (string) get_permalink( $page_id ),
				'kind'  => 'post-type',
			);
		return array(
			'blockName'    => 'core/navigation-link',
			'attrs'        => $attrs,
			'innerBlocks'  => array(),
			'innerHTML'    => '',
			'innerContent' => array(),
		);
	}

	/**
	 * Page slug of a menu label ('' when unknown).
	 *
	 * @param string $label Menu label.
	 */
	private function menu_slug( string $label ): string {
		if ( isset( self::MENU_STRONY[ $label ] ) ) {
			return self::MENU_STRONY[ $label ];
		}
		$index = array_search( $label, array_merge( ...array_values( self::OFERTA ) ), true );
		return false === $index ? '' : PW_OFFER_PAGE_SLUGS[ $index ];
	}

	/**
	 * `core/navigation-submenu` block without a link (a group label, ADR 0014).
	 *
	 * @param string                           $label Label.
	 * @param array<int, array<string, mixed>> $links Inner `core/navigation-link` blocks.
	 * @return array<string, mixed> Parsed block.
	 */
	private function nav_submenu( string $label, array $links ): array {
		return array(
			'blockName'    => 'core/navigation-submenu',
			'attrs'        => array( 'label' => $label ),
			'innerBlocks'  => $links,
			'innerHTML'    => '',
			'innerContent' => array_fill( 0, count( $links ), null ),
		);
	}

	/**
	 * True when no Lokalizacja, no Karnet (any status but trash) and no published page other
	 * than the default sample page exist (ADR 0006: the stage seeds an empty database only).
	 */
	public function is_empty_database(): bool {
		$content = get_posts(
			array(
				'post_type'        => array( \PW\Data\Lokalizacja\POST_TYPE, PW_KARNET_POST_TYPE ),
				'post_status'      => 'any',
				'posts_per_page'   => 1,
				'fields'           => 'ids',
				'suppress_filters' => true,
			)
		);
		if ( array() !== $content ) {
			return false;
		}

		$pages = get_posts(
			array(
				'post_type'        => 'page',
				'post_status'      => 'publish',
				'posts_per_page'   => count( self::SAMPLE_PAGES ) + 1,
				'suppress_filters' => true,
			)
		);
		foreach ( $pages as $page ) {
			if ( ! in_array( $page->post_name, self::SAMPLE_PAGES, true ) ) {
				return false;
			}
		}
		return true;
	}

	/**
	 * Replaces the „Dane strony” option.
	 */
	private function seed_kontakt(): int {
		update_option( PW_KONTAKT_OPTION, self::KONTAKT );
		return count( self::KONTAKT );
	}

	/**
	 * Grupy terms with their order (`pw_kolejnosc` 1, 2, 3).
	 *
	 * @throws \RuntimeException When a term cannot be saved.
	 */
	private function seed_grupy(): int {
		$order = 0;
		foreach ( self::GRUPY as $slug => list( $nazwa, $wiek ) ) {
			$term   = get_term_by( 'slug', $slug, \PW\Data\Grafik\TAXONOMY );
			$args   = array(
				'slug'        => $slug,
				'description' => $wiek,
			);
			$result = $term instanceof \WP_Term
				? wp_update_term( $term->term_id, \PW\Data\Grafik\TAXONOMY, array( 'name' => $nazwa ) + $args )
				: wp_insert_term( $nazwa, \PW\Data\Grafik\TAXONOMY, $args );
			if ( is_wp_error( $result ) ) {
				throw new \RuntimeException( esc_html( "grupa {$slug}: " . $result->get_error_message() ) );
			}
			update_term_meta( (int) $result['term_id'], \PW\Data\Grafik\ORDER, ++$order );
		}
		return count( self::GRUPY );
	}

	/**
	 * Lokalizacje Chorzów and Katowice with placeholder addresses.
	 */
	private function seed_lokalizacje(): int {
		$miejscownik = array(
			'chorzow'  => 'Chorzowie',
			'katowice' => 'Katowicach',
		);
		$order       = 0;
		foreach ( self::LOKALIZACJE as $slug => $miasto ) {
			$this->upsert_post(
				\PW\Data\Lokalizacja\POST_TYPE,
				$slug,
				array(
					'post_title' => $miasto,
					'menu_order' => ++$order,
					'meta_input' => array(
						\PW\Data\Lokalizacja\ULICA   => '[...]',
						\PW\Data\Lokalizacja\MIASTO  => $miasto,
						\PW\Data\Lokalizacja\MIASTO_MIEJSCOWNIK => $miejscownik[ $slug ],
						\PW\Data\Lokalizacja\KOTWICA => $slug,
					),
				)
			);
		}
		return count( self::LOKALIZACJE );
	}

	/**
	 * Grafik rows of the seeded Lokalizacje (replaces the stored rows).
	 */
	private function seed_grafik(): int {
		$count = 0;
		foreach ( self::GRAFIK as $slug => $wiersze ) {
			$lokalizacja = $this->find_post( \PW\Data\Lokalizacja\POST_TYPE, $slug );
			if ( 0 === $lokalizacja ) {
				continue;
			}
			$rows = array();
			foreach ( $wiersze as list( $dzien, $od, $do, $grupa ) ) {
				$term   = get_term_by( 'slug', $grupa, \PW\Data\Grafik\TAXONOMY );
				$rows[] = array(
					'dzien' => $dzien,
					'od'    => $od,
					'do'    => $do,
					'grupa' => $term instanceof \WP_Term ? $term->term_id : 0,
				);
			}
			update_post_meta( $lokalizacja, \PW\Data\Grafik\META, $rows );
			$count += count( pw_grafik( $lokalizacja ) );
		}
		return $count;
	}

	/**
	 * Karnety `[...]`, exactly one polecany.
	 */
	private function seed_karnety(): int {
		$order = 0;
		foreach ( self::KARNETY as $slug => list( $miesiace, $cena, $etykieta, $polecany ) ) {
			$id = $this->upsert_post(
				PW_KARNET_POST_TYPE,
				$slug,
				array(
					'post_title' => '[...] ' . ( ++$order ),
					'menu_order' => $order,
					'meta_input' => array(
						PW_KARNET_CENA           => $cena,
						PW_KARNET_OKRES_MIESIACE => $miesiace,
						PW_KARNET_OKRES_ETYKIETA => $etykieta,
						PW_KARNET_OBEJMUJE       => array( '[...]', '[...]', '[...]' ),
					),
				)
			);
			if ( $polecany ) {
				update_post_meta( $id, PW_KARNET_POLECANY, true );
			} else {
				delete_post_meta( $id, PW_KARNET_POLECANY );
			}
		}
		return count( self::KARNETY );
	}

	/**
	 * Synced pattern „Trener” (#90): the same function as migration 0002, so it never duplicates
	 * and never overwrites an edited bio.
	 */
	private function seed_trener(): int {
		pw_ensure_pattern_trener();
		return 1;
	}

	/**
	 * Pages of the site map (#30) with their Sekcje (theme/inc/cli/seed-content/<slug>.php),
	 * meta (`pw_schema_typ`, `pw_lokalizacja`, `pw_reguly_uklad`), the reading and privacy
	 * options, the permalink structure (ADR 0016), the Strona oferty of each Lokalizacja, 4 Aktualności and the Trener link.
	 *
	 * Pages are found by slug; a page without `_pw_seed` (added by hand) is never touched. All
	 * pages are created first and filled afterwards, because the content links them by ID (Karty
	 * ofert, Teaser ceny) and reads the Lokalizacje of the page.
	 *
	 * @return int Number of seeded pages.
	 */
	private function seed_strony(): int {
		require_once __DIR__ . '/seed-helpers.php';

		$strony = array();
		foreach ( $this->strony() as $slug => $strona ) {
			$id = $this->upsert_seeded(
				'page',
				$slug,
				array(
					'post_title'   => $strona['tytul'],
					'post_excerpt' => 'aktualnosci' === $slug ? self::AKTUALNOSCI_ZAJAWKA : '',
					'meta_input'   => array(
						\PW\Schema\TYP_KEY                => $strona['typ'],
						\PW\Data\PageMeta\LOKALIZACJA_KEY => array_values( array_filter( array_map( fn( string $l ): int => $this->find_post( \PW\Data\Lokalizacja\POST_TYPE, $l ), $strona['lokalizacje'] ) ) ),
						\PW\Data\PageMeta\REGULY_KEY      => $strona['reguly_wylaczone'] ? \PW\Data\PageMeta\REGULY_WYLACZONE : '',
						'_yoast_wpseo_metadesc'           => self::OPISY_META[ $this->tresc_klucz( $slug ) ] ?? '',
					),
				)
			);
			if ( 0 !== $id ) {
				$strony[ $slug ] = $id;
			}
		}

		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $this->find_post( 'page', 'strona-glowna' ) );
		update_option( 'page_for_posts', $this->find_post( 'page', 'aktualnosci' ) );
		update_option( 'posts_per_page', PW_NEWS_PER_PAGE );
		update_option( 'wp_page_for_privacy_policy', $this->find_post( 'page', 'polityka-prywatnosci' ) );
		if ( get_option( 'permalink_structure' ) !== self::PERMALINK_STRUCTURE ) {
			update_option( 'permalink_structure', self::PERMALINK_STRUCTURE );
			$this->permalinks_changed = true;
		}

		foreach ( self::STRONA_OFERTY_LOKALIZACJI as $slug => $oferta ) {
			$lokalizacja = $this->find_post( \PW\Data\Lokalizacja\POST_TYPE, $slug );
			if ( 0 !== $lokalizacja ) {
				update_post_meta( $lokalizacja, \PW\Data\Lokalizacja\STRONA_OFERTY, $this->find_post( 'page', self::OFERTY[ $oferta ]['slug'] ) );
			}
		}

		foreach ( $strony as $slug => $id ) {
			wp_update_post(
				wp_slash(
					array(
						'ID'           => $id,
						'post_content' => $this->content( $slug, $id ),
					)
				)
			);
		}

		$this->seed_aktualnosci();
		pw_ensure_pattern_trener(); // Fills the „Więcej o trenerze” link now that /trener/ exists (#90).
		return count( $strony );
	}

	/**
	 * Every page: slug => `tytul`, `typ`, `lokalizacje`, `reguly_wylaczone`.
	 *
	 * @return array<string, array{tytul: string, typ: string, lokalizacje: list<string>, reguly_wylaczone: bool}>
	 */
	private function strony(): array {
		$strony = array();
		foreach ( self::STRONY as $slug => $strona ) {
			$strony[ $slug ] = $strona + array( 'lokalizacje' => array() );
		}
		foreach ( self::OFERTY as $oferta ) {
			$strony[ $oferta['slug'] ] = array(
				'tytul'            => $oferta['tytul'],
				'typ'              => $oferta['typ'],
				'lokalizacje'      => $oferta['lokalizacje'],
				'reguly_wylaczone' => false,
			);
		}
		return $strony;
	}

	/**
	 * Key of a page in the seed data – its content file and its OPISY_META entry: the OFERTY key
	 * of a Strona oferty, the slug of any other page.
	 *
	 * @param string $slug Page slug.
	 */
	private function tresc_klucz( string $slug ): string {
		$klucz = array_search( $slug, array_column( self::OFERTY, 'slug' ), true );
		return false === $klucz ? $slug : array_keys( self::OFERTY )[ $klucz ];
	}

	/**
	 * Block markup of a page from theme/inc/cli/seed-content/<key>.php (tresc_klucz()).
	 *
	 * @param string $slug Page slug.
	 * @param int    $id   Page ID (the content renders in its context, e.g. its Lokalizacje).
	 * @throws \RuntimeException When the content file is missing.
	 */
	private function content( string $slug, int $id ): string {
		$file = __DIR__ . '/seed-content/' . $this->tresc_klucz( $slug ) . '.php';
		if ( ! is_readable( $file ) ) {
			throw new \RuntimeException( esc_html( "No seed content for the page {$slug}." ) );
		}
		$previous        = $GLOBALS['post'] ?? null;
		$GLOBALS['post'] = get_post( $id ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- content files may read the page being seeded.
		$markup          = (string) include $file;
		$GLOBALS['post'] = $previous; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- restored.
		return $markup;
	}

	/**
	 * 4 Aktualności (#20, #21), placeholders only; the last one without a featured image (the
	 * default image of #87 shows instead).
	 */
	private function seed_aktualnosci(): void {
		$posts = require __DIR__ . '/seed-content/aktualnosci-wpisy.php';
		$image = $this->seed_image();
		foreach ( $posts as $i => $post ) {
			$id = $this->upsert_seeded(
				'post',
				$post['slug'],
				array(
					'post_title'   => $post['tytul'],
					'post_excerpt' => $post['zajawka'],
					'post_content' => $post['tresc'],
					'post_date'    => gmdate( 'Y-m-d H:i:s', time() - ( $i + 1 ) * DAY_IN_SECONDS ),
				)
			);
			if ( 0 === $id ) {
				continue;
			}
			if ( $post['zdjecie'] && 0 !== $image ) {
				set_post_thumbnail( $id, $image );
			} else {
				delete_post_thumbnail( $id );
			}
		}
	}

	/**
	 * Placeholder photo of the Aktualności: the default news image of the theme (#87) as one
	 * attachment, without sub-sizes (a placeholder, replaced by the Zleceniodawca). 0 on failure.
	 */
	private function seed_image(): int {
		$file  = 'aktualnosc-domyslna-1600x900.jpg';
		$found = get_posts(
			array(
				'post_type'        => 'attachment',
				'post_status'      => 'inherit',
				'posts_per_page'   => 1,
				'fields'           => 'ids',
				'meta_key'         => self::SEED_META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- one lookup per seed run.
				'meta_value'       => $file, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- as above.
				'suppress_filters' => true,
			)
		);
		if ( array() !== $found ) {
			return (int) $found[0];
		}

		$source = get_theme_file_path( 'assets/images/' . $file );
		$upload = wp_upload_bits( 'aktualnosc-zdjecie.jpg', null, (string) file_get_contents( $source ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local theme file.
		if ( ! empty( $upload['error'] ) ) {
			return 0;
		}
		$id = wp_insert_attachment(
			array(
				'post_title'     => '[Zdjęcie Aktualności]',
				'post_mime_type' => 'image/jpeg',
				'post_status'    => 'inherit',
			),
			$upload['file'],
			0,
			true
		);
		if ( is_wp_error( $id ) ) {
			return 0;
		}
		$size = wp_getimagesize( $upload['file'] );
		wp_update_attachment_metadata(
			$id,
			array(
				'width'  => (int) ( $size[0] ?? 0 ),
				'height' => (int) ( $size[1] ?? 0 ),
				'file'   => _wp_relative_upload_path( $upload['file'] ),
				'sizes'  => array(),
			)
		);
		update_post_meta( $id, self::SEED_META, $file );
		return $id;
	}

	/**
	 * Creates or updates a post found by slug, unless it exists without the seed mark (added by
	 * hand): then it is left as it is.
	 *
	 * @param string               $post_type Post type.
	 * @param string               $slug      `post_name`.
	 * @param array<string, mixed> $postarr   Fields for wp_insert_post().
	 * @return int Post ID, 0 when the post was left untouched.
	 */
	private function upsert_seeded( string $post_type, string $slug, array $postarr ): int {
		$id = $this->find_post( $post_type, $slug );
		if ( 0 !== $id && '1' !== (string) get_post_meta( $id, self::SEED_META, true ) ) {
			return 0;
		}
		$postarr['meta_input'] = array( self::SEED_META => '1' ) + (array) ( $postarr['meta_input'] ?? array() );
		return $this->upsert_post( $post_type, $slug, $postarr );
	}

	/**
	 * ID of the post of a type with the given slug (any status), 0 when missing.
	 *
	 * @param string $post_type Post type.
	 * @param string $slug      `post_name`.
	 */
	private function find_post( string $post_type, string $slug ): int {
		$ids = get_posts(
			array(
				'post_type'        => $post_type,
				'name'             => $slug,
				'post_status'      => 'any',
				'posts_per_page'   => 1,
				'fields'           => 'ids',
				'suppress_filters' => true,
			)
		);
		return (int) ( $ids[0] ?? 0 );
	}

	/**
	 * Creates or updates the published post of a type with the given slug.
	 *
	 * @param string               $post_type Post type.
	 * @param string               $slug      `post_name`.
	 * @param array<string, mixed> $postarr   Fields for wp_insert_post().
	 * @return int Post ID.
	 * @throws \RuntimeException When the post cannot be saved.
	 */
	private function upsert_post( string $post_type, string $slug, array $postarr ): int {
		$postarr = array_merge(
			$postarr,
			array(
				'ID'          => $this->find_post( $post_type, $slug ),
				'post_type'   => $post_type,
				'post_name'   => $slug,
				'post_status' => 'publish',
			)
		);

		$id = wp_insert_post( wp_slash( $postarr ), true );
		if ( is_wp_error( $id ) ) {
			throw new \RuntimeException( esc_html( "{$post_type} {$slug}: " . $id->get_error_message() ) );
		}
		return $id;
	}
}
