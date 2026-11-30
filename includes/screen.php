<?php
/**
 * The plugin's one screen. Three faces: not connected, connected, and the
 * question before taking it off.
 *
 * Drawn by aquidt_render_page(), which sets:
 *
 * @var string $slug   The connected account's public code, or ''.
 * @var string $notice 'connected', 'disconnected', 'retry' or ''.
 * @var string $view   'disconnect' or ''.
 *
 * WordPress's own lettering is used on purpose: aqui's typeface would have to
 * be fetched from outside the site, and nothing leaves the site before Connect.
 *
 * @package AquiDesignTool
 */

defined( 'ABSPATH' ) || exit;

$aquidt_logo = plugins_url( 'assets/aqui-wordmark.png', AQUIDT_FILE );
$aquidt_host = wp_parse_url( home_url( '/' ), PHP_URL_HOST );
$aquidt_host = $aquidt_host ? preg_replace( '/^www\./i', '', $aquidt_host ) : home_url( '/' );
?>
<div class="wrap aquidt-wrap">
	<h1 class="screen-reader-text"><?php esc_html_e( 'aqui Design Tool', 'aqui-design-tool' ); ?></h1>

	<?php if ( 'disconnected' === $notice ) : ?>
		<div class="notice notice-success aquidt-notice"><p>
			<?php esc_html_e( 'Your design tool is off this site. Your aqui account, your leads and your plan are not affected.', 'aqui-design-tool' ); ?>
		</p></div>
	<?php endif; ?>

	<div class="aquidt-card">
		<img class="aquidt-mark" src="<?php echo esc_url( $aquidt_logo ); ?>" alt="aqui" width="71" height="34">

		<?php if ( '' === $slug ) : ?>

			<?php if ( 'retry' === $notice ) : ?>
				<p class="aquidt-problem">
					<strong><?php esc_html_e( "That didn't connect.", 'aqui-design-tool' ); ?></strong>
					<?php esc_html_e( 'Your site has not changed. Press Connect and try again.', 'aqui-design-tool' ); ?>
				</p>
			<?php endif; ?>

			<h2 class="aquidt-big"><?php esc_html_e( 'Put your design tool on this site', 'aqui-design-tool' ); ?></h2>
			<p class="aquidt-body">
				<?php esc_html_e( 'Homeowners upload a photo of their yard and see a design, right on your website. You get their details and what they picked.', 'aqui-design-tool' ); ?>
			</p>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="aquidt_connect">
				<?php wp_nonce_field( 'aquidt_connect' ); ?>
				<button type="submit" class="aquidt-go"><?php esc_html_e( 'Connect to aqui', 'aqui-design-tool' ); ?></button>
			</form>

			<p class="aquidt-small"><?php esc_html_e( 'Nothing is sent to aqui until you press Connect.', 'aqui-design-tool' ); ?></p>
			<p class="aquidt-small">
				<?php esc_html_e( 'No aqui account yet? aqui is a paid service.', 'aqui-design-tool' ); ?>
				<a href="https://aquihere.com/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'See plans at aquihere.com', 'aqui-design-tool' ); ?></a>
			</p>

		<?php elseif ( 'disconnect' === $view ) : ?>

			<h2 class="aquidt-big"><?php esc_html_e( 'Take your design tool off this site?', 'aqui-design-tool' ); ?></h2>
			<p class="aquidt-body">
				<?php esc_html_e( 'Your aqui account, your leads and your plan are not affected.', 'aqui-design-tool' ); ?>
			</p>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="aquidt-row">
				<input type="hidden" name="action" value="aquidt_disconnect">
				<?php wp_nonce_field( 'aquidt_disconnect' ); ?>
				<button type="submit" class="aquidt-go"><?php esc_html_e( 'Take it off', 'aqui-design-tool' ); ?></button>
				<a class="aquidt-keep" href="<?php echo esc_url( aquidt_page_url() ); ?>"><?php esc_html_e( 'Keep it', 'aqui-design-tool' ); ?></a>
			</form>

		<?php else : ?>

			<div class="aquidt-done">
				<span class="aquidt-tick<?php echo 'connected' === $notice ? ' aquidt-tick-new' : ''; ?>" aria-hidden="true">
					<svg width="22" height="22" viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</span>
				<h2 class="aquidt-big"><?php esc_html_e( 'Connected. Your button is on your site.', 'aqui-design-tool' ); ?></h2>
			</div>
			<p class="aquidt-body">
				<?php
				printf(
					/* translators: %s: the site's address, such as example.com */
					esc_html__( 'Every page of %s now has your design button. New leads show up in your aqui account.', 'aqui-design-tool' ),
					esc_html( $aquidt_host )
				);
				?>
			</p>

			<div class="aquidt-row">
				<a class="aquidt-go" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'See it on your site', 'aqui-design-tool' ); ?></a>
				<a class="aquidt-quiet" href="<?php echo esc_url( aquidt_page_url( array( 'aquidt_view' => 'disconnect' ) ) ); ?>"><?php esc_html_e( 'Disconnect', 'aqui-design-tool' ); ?></a>
			</div>

			<p class="aquidt-small">
				<?php esc_html_e( "Move the button to the other corner", 'aqui-design-tool' ); ?>
				<a href="https://aquihere.com/install" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'at aquihere.com', 'aqui-design-tool' ); ?></a>
			</p>
			<p class="aquidt-small">
				<?php esc_html_e( "Don't see it? If your hosting company keeps its own stored copy of your pages, clear it once from your hosting panel.", 'aqui-design-tool' ); ?>
			</p>

			<?php // A small drawing of a page with the button in its corner. No image, nothing fetched. ?>
			<div class="aquidt-peek" aria-hidden="true">
				<span class="aquidt-peek-bar"></span>
				<span class="aquidt-peek-line aquidt-peek-wide"></span>
				<span class="aquidt-peek-line"></span>
				<span class="aquidt-peek-line aquidt-peek-short"></span>
				<span class="aquidt-peek-button"></span>
			</div>

		<?php endif; ?>
	</div>
</div>
