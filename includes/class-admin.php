<?php
/**
 * Settings page under Settings → KIscore.
 *
 * @package Kiscore
 */

namespace Kiscore;

defined( 'ABSPATH' ) || exit;

/**
 * Settings form, connection check and setup hints.
 */
final class Admin {

	const PAGE = 'kiscore';

	const CHECK_ACTION = 'kiscore_check_connection';

	const DASHBOARD_URL = 'https://toolkit.kiscore.ai/dashboard/integration';

	/**
	 * Hooks the page, the setting, the notice and the connection check into the admin.
	 */
	public static function register(): void {
		add_action( 'admin_menu', array( __CLASS__, 'add_page' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_styles' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_setting' ) );
		add_action( 'admin_notices', array( __CLASS__, 'setup_notice' ) );
		add_action( 'admin_post_' . self::CHECK_ACTION, array( __CLASS__, 'check_connection' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( KISCORE_FILE ), array( __CLASS__, 'action_links' ) );
	}

	/**
	 * Adds Settings → KIscore.
	 */
	public static function add_page(): void {
		add_options_page( 'KIscore', 'KIscore', 'manage_options', self::PAGE, array( __CLASS__, 'render' ) );
	}

	/**
	 * Load the settings layout only on this plugin's admin page.
	 *
	 * @param string $hook Current admin page.
	 */
	public static function enqueue_styles( string $hook ): void {
		if ( 'settings_page_' . self::PAGE === $hook ) {
			wp_enqueue_style( 'kiscore-settings', plugins_url( 'includes/admin.css', KISCORE_FILE ), array(), KISCORE_VERSION );
		}
	}

	/**
	 * Registers the option behind the settings form.
	 */
	public static function register_setting(): void {
		register_setting(
			self::PAGE,
			Settings::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( Settings::class, 'sanitize' ),
				'default'           => array(),
			)
		);
	}

	/**
	 * Adds a settings link to the plugin list.
	 *
	 * @param string[] $links Links below the plugin name.
	 * @return string[]
	 */
	public static function action_links( array $links ): array {
		array_unshift( $links, sprintf( '<a href="%s">%s</a>', esc_url( self::page_url() ), esc_html__( 'Settings', 'kiscore' ) ) );
		return $links;
	}

	/**
	 * Reminds administrators on the dashboard and the plugin list to connect the site.
	 */
	public static function setup_notice(): void {
		$screen = get_current_screen();
		if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'plugins' ), true )
			|| ! current_user_can( 'manage_options' ) || Settings::is_configured() ) {
			return;
		}

		printf(
			'<div class="notice notice-warning"><p>%s <a href="%s">%s</a></p></div>',
			esc_html__( 'KIscore is active but not connected yet.', 'kiscore' ),
			esc_url( self::page_url() ),
			esc_html__( 'Enter the connection key', 'kiscore' )
		);
	}

	/**
	 * Handles the "Check connection" button and returns to the settings page.
	 */
	public static function check_connection(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'kiscore' ), 403 );
		}
		check_admin_referer( self::CHECK_ACTION );

		set_transient( self::check_transient(), Tracker::check_connection(), MINUTE_IN_SECONDS );
		wp_safe_redirect( self::page_url() );
		exit;
	}

	/**
	 * Renders the settings page.
	 */
	public static function render(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$check = get_transient( self::check_transient() );
		delete_transient( self::check_transient() );
		?>
		<div class="wrap kiscore-settings">
			<h1>KIscore</h1>
			<p class="kiscore-intro"><?php esc_html_e( 'See which AI crawlers read your pages and which AI assistants send you visitors. Tracking runs on your server without adding scripts or cookies.', 'kiscore' ); ?></p>

			<?php
			if ( is_array( $check ) ) {
				self::render_check_result( $check );
			}
			self::render_proxy_hint();
			?>

			<div class="kiscore-panels">
				<section class="card">
					<h2><?php esc_html_e( '1. Connect WordPress', 'kiscore' ); ?></h2>
					<form method="post" action="options.php">
						<?php
						settings_fields( self::PAGE );
						self::render_connection_key_field();
						?>
					</form>
				</section>

				<section class="card">
					<h2><?php esc_html_e( '2. Check the connection', 'kiscore' ); ?></h2>
					<p><?php esc_html_e( 'Check the saved key without sending visitor data or adding a visit to Analytics.', 'kiscore' ); ?></p>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="<?php echo esc_attr( self::CHECK_ACTION ); ?>">
						<?php wp_nonce_field( self::CHECK_ACTION ); ?>
						<?php submit_button( __( 'Check connection', 'kiscore' ), 'secondary', 'submit', false, Settings::is_configured() ? array() : array( 'disabled' => 'disabled' ) ); ?>
					</form>
					<h3><?php esc_html_e( 'Last delivery status', 'kiscore' ); ?></h3>
					<p class="description"><?php self::render_last_delivery(); ?></p>
				</section>

				<section class="card kiscore-visit">
					<h2><?php esc_html_e( '3. Verify a visit in Analytics', 'kiscore' ); ?></h2>
					<p><?php esc_html_e( 'Append these parameters to a page URL and open it in a browser. If the URL already has a question mark, start with & instead.', 'kiscore' ); ?></p>
					<p><code dir="ltr">?utm_source=chatgpt.com&amp;utm_campaign=kiscore-integration-test</code></p>
					<p>
						<?php
						printf(
							/* translators: %s: link to the AI referrals page in KIscore */
							esc_html__( 'The test counts as a ChatGPT visit under %s. Each visitor counts once per source per day.', 'kiscore' ),
							'<a href="https://toolkit.kiscore.ai/dashboard/ai-referrals" target="_blank" rel="noopener">' . esc_html__( 'Analytics → AI referrals', 'kiscore' ) . '</a>'
						);
						?>
					</p>
					<?php if ( defined( 'WP_CACHE' ) && WP_CACHE ) : ?>
						<p class="description"><?php esc_html_e( 'A page cache is active. Cached pages can bypass WordPress. Check cache exclusions for AI crawlers and requests with utm_source.', 'kiscore' ); ?></p>
					<?php endif; ?>
				</section>
			</div>
		</div>
		<?php
	}

	/**
	 * The connection key field. The key holds the tracking secret, so the page
	 * never prints it; it shows the site ID it belongs to instead. A key set in
	 * wp-config.php or the environment locks the field.
	 */
	private static function render_connection_key_field(): void {
		$source = Settings::source( 'tracking_secret' );
		$locked = in_array( $source, array( 'constant', 'environment' ), true );
		$site   = Settings::get( 'site_id' );
		?>
		<p>
			<label for="kiscore-connection-key"><strong><?php esc_html_e( 'Connection key', 'kiscore' ); ?></strong></label>
			<input
				type="password"
				id="kiscore-connection-key"
				class="large-text code"
				aria-describedby="kiscore-key-hint"
				autocomplete="off"
				spellcheck="false"
				<?php if ( $locked ) : ?>
					readonly
				<?php else : ?>
					name="<?php echo esc_attr( Settings::OPTION . '[connection_key]' ); ?>"
				<?php endif; ?>
				value=""
				placeholder="<?php echo esc_attr( Settings::is_configured() ? '••••••••' : '' ); ?>"
			>
		</p>
		<p class="description" id="kiscore-key-hint">
			<?php
			if ( $locked ) {
				echo esc_html(
					'constant' === $source
						? __( 'The key is managed in wp-config.php.', 'kiscore' )
						: __( 'The key is managed through a server environment variable.', 'kiscore' )
				);
			} else {
				printf(
					/* translators: %s: link to the KIscore dashboard */
					esc_html__( 'Copy the key for this site from %s. The saved key stays hidden.', 'kiscore' ),
					'<a href="' . esc_url( self::DASHBOARD_URL ) . '" target="_blank" rel="noopener">' . esc_html__( 'Settings → Traffic tracking → WordPress', 'kiscore' ) . '</a>'
				);
			}
			?>
		</p>
		<?php if ( '' !== $site ) : ?>
			<p class="description">
				<?php
				printf(
					/* translators: %s: site ID */
					esc_html__( 'Configured for site ID %s.', 'kiscore' ),
					'<code>' . esc_html( $site ) . '</code>'
				);
				?>
			</p>
		<?php endif; ?>
		<?php
		if ( ! $locked ) {
			submit_button();
		}
	}

	/**
	 * Shows the result of the connection check.
	 *
	 * @param array $check Result of Tracker::check_connection().
	 */
	private static function render_check_result( array $check ): void {
		printf(
			'<div class="notice notice-%s"><p>%s</p></div>',
			$check['ok'] ? 'success' : 'error',
			esc_html( self::describe( (int) $check['status'], (string) $check['error'] ) )
		);
	}

	/**
	 * Shows when KIscore last answered a page view report and how.
	 */
	private static function render_last_delivery(): void {
		$last = get_option( Tracker::LAST_DELIVERY_OPTION );
		if ( ! is_array( $last ) ) {
			esc_html_e( 'No delivery status is available yet. Some servers send reports without waiting for a response.', 'kiscore' );
			return;
		}

		printf(
			/* translators: 1: time span such as "5 mins", 2: result of the report */
			esc_html__( '%1$s ago · %2$s', 'kiscore' ),
			esc_html( human_time_diff( (int) $last['time'] ) ),
			esc_html( self::describe( (int) $last['status'], '' ) )
		);
	}

	/**
	 * Explains an answer of the tracking API.
	 *
	 * @param int    $status HTTP status, 0 when KIscore was unreachable.
	 * @param string $error  Transport error, if any.
	 */
	private static function describe( int $status, string $error ): string {
		if ( Tracker::accepted( $status ) ) {
			return __( 'KIscore accepted the request.', 'kiscore' );
		}

		switch ( $status ) {
			case 401:
				return __( 'KIscore rejected the connection key (HTTP 401). Copy it again from the KIscore dashboard.', 'kiscore' );
			case 403:
				return __( 'The current plan does not include AI traffic analytics (HTTP 403).', 'kiscore' );
			case 413:
				return __( 'A field in this report exceeds the size limit (HTTP 413).', 'kiscore' );
			case 422:
				return __( 'KIscore could not process or save this request (HTTP 422). Check the project and try again.', 'kiscore' );
			case 429:
				return __( 'This site reached the request limit (HTTP 429). Try again in a minute.', 'kiscore' );
			case 500:
				return __( 'KIscore encountered an internal error (HTTP 500). Try again later.', 'kiscore' );
			case 0:
				/* translators: %s: error message of the HTTP request */
				return sprintf( __( 'KIscore could not be reached (%s).', 'kiscore' ), '' === $error ? __( 'no answer', 'kiscore' ) : $error );
			default:
				/* translators: %d: HTTP status code */
				return sprintf( __( 'KIscore answered with HTTP %d.', 'kiscore' ), $status );
		}
	}

	/**
	 * Warns when WordPress only sees a private address, which means a proxy
	 * stands in front of it, and names the headers that carry a visitor IP.
	 * Cloudflare's header is used without configuration.
	 */
	private static function render_proxy_hint(): void {
		$remote = (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- validated below
		if ( '' !== Settings::get( 'client_ip_header' )
			|| isset( $_SERVER['HTTP_CF_CONNECTING_IP'] )
			|| false === filter_var( $remote, FILTER_VALIDATE_IP )
			|| false !== filter_var( $remote, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE ) ) {
			return;
		}

		$server    = wp_unslash( $_SERVER );
		$available = array_filter(
			Page_View::KNOWN_IP_HEADERS,
			static function ( string $header ) use ( $server ): bool {
				return null !== Page_View::client_ip( $server, $header );
			}
		);

		printf(
			'<div class="notice notice-warning"><p>%s %s</p></div>',
			esc_html(
				sprintf(
					/* translators: %s: IP address */
					__( 'WordPress sees a private IP (%s). If you use a proxy, set KISCORE_CLIENT_IP_HEADER in wp-config.php to a header the proxy overwrites with one visitor IP.', 'kiscore' ),
					$remote
				)
			),
			$available
				? esc_html(
					sprintf(
						/* translators: %s: list of header names */
						__( 'Headers on this request include %s.', 'kiscore' ),
						implode( ', ', $available )
					)
				)
				: ''
		);
	}

	/**
	 * URL of the settings page.
	 */
	private static function page_url(): string {
		return admin_url( 'options-general.php?page=' . self::PAGE );
	}

	/**
	 * Transient holding the connection check result of the current user.
	 */
	private static function check_transient(): string {
		return 'kiscore_check_' . get_current_user_id();
	}
}
