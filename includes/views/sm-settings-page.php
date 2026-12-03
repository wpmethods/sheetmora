<?php
/**
 * Integration settings and a clearly labeled, informational Pro preview.
 *
 * @package SheetMora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap sm-settings-wrapper">
	<header class="sm-header">
		<div class="sm-brand-icon"><span class="dashicons dashicons-media-spreadsheet" aria-hidden="true"></span></div>
		<div class="sm-heading">
			<div class="sm-eyebrow"><?php esc_html_e( 'WP Methods / WooCommerce integration', 'sheetmora' ); ?></div>
			<h1><?php esc_html_e( 'SheetMora', 'sheetmora' ); ?></h1>
			<p><?php esc_html_e( 'Less manual work. Every order, neatly organized.', 'sheetmora' ); ?></p>
		</div>
		<div class="sm-header-actions">
			<span class="sm-badge sm-badge-ready"><?php echo $extended ? esc_html__( 'Pro add-on enabled', 'sheetmora' ) : esc_html__( 'Free edition', 'sheetmora' ); ?></span>
			<a class="sm-text-link" href="#sm-setup"><span class="dashicons dashicons-editor-help" aria-hidden="true"></span><?php esc_html_e( 'Setup guide', 'sheetmora' ); ?></a>
		</div>
	</header>

	<?php settings_errors(); ?>

	<?php
	$sheetmora_queue_url = admin_url( 'admin.php?page=wc-status&tab=action-scheduler&status=pending&s=sheetmora_deliver_order' );
	$sheetmora_log_url   = admin_url( 'admin.php?page=wc-status&tab=logs&source=sheetmora' );
	$sheetmora_cards     = array(
		array(
			'tone'  => 'success',
			'icon'  => 'yes-alt',
			'value' => number_format_i18n( $delivery['delivered'] ),
			'label' => __( 'Delivered', 'sheetmora' ),
			/* translators: %s: number of deliveries today. */
			'note'  => sprintf( __( '%s today', 'sheetmora' ), number_format_i18n( $delivery['today'] ) ),
		),
		array(
			'tone'  => 'waiting',
			'icon'  => 'clock',
			'value' => number_format_i18n( $delivery['waiting'] ),
			'label' => __( 'Waiting', 'sheetmora' ),
			'note'  => $delivery['waiting'] ? __( 'In the queue now', 'sheetmora' ) : __( 'Queue is clear', 'sheetmora' ),
			'link'  => $delivery['waiting'] ? $sheetmora_queue_url : '',
		),
		array(
			'tone'  => 'failed',
			'icon'  => 'warning',
			'value' => number_format_i18n( $delivery['failed'] ),
			'label' => __( 'Failed', 'sheetmora' ),
			/* translators: %s: number of failed deliveries today. */
			'note'  => sprintf( __( '%s today, after 3 attempts', 'sheetmora' ), number_format_i18n( $delivery['today_failed'] ) ),
			'link'  => $delivery['failed'] ? $sheetmora_log_url : '',
		),
		array(
			'tone'  => 'info',
			'icon'  => 'update',
			/* translators: %s: human readable time difference. */
			'value' => $delivery['last'] ? sprintf( __( '%s ago', 'sheetmora' ), human_time_diff( $delivery['last'] ) ) : __( 'Never', 'sheetmora' ),
			'label' => __( 'Last delivery', 'sheetmora' ),
			'note'  => $delivery['last'] ? wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $delivery['last'] ) : __( 'Waiting for the first order', 'sheetmora' ),
		),
	);
	?>
	<section class="sm-delivery" aria-labelledby="sm-delivery-title">
		<div class="sm-delivery-heading">
			<h2 id="sm-delivery-title"><span class="dashicons dashicons-chart-bar" aria-hidden="true"></span><?php esc_html_e( 'Delivery status', 'sheetmora' ); ?></h2>
		</div>
		<div class="sm-delivery-grid">
			<?php foreach ( $sheetmora_cards as $sheetmora_card ) : ?>
			<div class="sm-delivery-card sm-tone-<?php echo esc_attr( $sheetmora_card['tone'] ); ?>">
				<span class="sm-delivery-icon dashicons dashicons-<?php echo esc_attr( $sheetmora_card['icon'] ); ?>" aria-hidden="true"></span>
				<div>
					<span class="sm-delivery-label"><?php echo esc_html( $sheetmora_card['label'] ); ?></span>
					<strong><?php echo esc_html( $sheetmora_card['value'] ); ?></strong>
					<span class="sm-delivery-note">
						<?php if ( ! empty( $sheetmora_card['link'] ) ) : ?>
						<a href="<?php echo esc_url( $sheetmora_card['link'] ); ?>"><?php echo esc_html( $sheetmora_card['note'] ); ?></a>
						<?php else : ?>
							<?php echo esc_html( $sheetmora_card['note'] ); ?>
						<?php endif; ?>
					</span>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</section>

	<?php if ( has_action( 'sheetmora_navigation' ) ) : ?>
		<?php do_action( 'sheetmora_navigation' ); ?>
	<?php else : ?>
	<nav class="sm-workspace-nav" aria-label="<?php esc_attr_e( 'Integration navigation', 'sheetmora' ); ?>"><a href="#sm-configuration"><span class="dashicons dashicons-admin-settings" aria-hidden="true"></span><?php esc_html_e( 'Configuration', 'sheetmora' ); ?></a><a href="#sm-script-setup"><span class="dashicons dashicons-editor-code" aria-hidden="true"></span><?php esc_html_e( 'Script setup', 'sheetmora' ); ?></a><a href="#sm-pro-preview"><span class="dashicons dashicons-star-empty" aria-hidden="true"></span><?php esc_html_e( 'Explore Pro', 'sheetmora' ); ?></a></nav>
	<?php endif; ?>

	<div class="sm-overview" aria-label="<?php esc_attr_e( 'Configuration overview', 'sheetmora' ); ?>">
		<?php foreach ( $overview as $sheetmora_stat ) : ?>
		<div class="sm-stat"><span class="sm-stat-icon dashicons dashicons-<?php echo esc_attr( $sheetmora_stat['icon'] ); ?>" aria-hidden="true"></span><div><strong class="<?php echo ! empty( $sheetmora_stat['metric'] ) ? esc_attr( 'sm-' . $sheetmora_stat['metric'] . '-count' ) : ''; ?>"><?php echo esc_html( $sheetmora_stat['value'] ); ?></strong><span><?php echo esc_html( $sheetmora_stat['label'] ); ?></span></div></div>
		<?php endforeach; ?>
	</div>

	<div class="sm-layout">
		<main class="sm-main">
			<?php do_action( 'sheetmora_connection_panel', $this ); ?>
			<?php if ( has_action( 'sheetmora_render_configuration' ) ) : ?>
				<?php do_action( 'sheetmora_render_configuration', $this ); ?>
			<?php else : ?>
			<form action="options.php" method="post" class="sm-card sm-settings-card" id="sm-configuration">
				<div class="sm-card-heading">
					<div><span class="sm-eyebrow"><?php esc_html_e( 'Make it yours', 'sheetmora' ); ?></span><h2><?php esc_html_e( 'Integration settings', 'sheetmora' ); ?></h2><p><?php esc_html_e( 'Choose which orders to send and the details you need.', 'sheetmora' ); ?></p></div>
					<span class="sm-section-icon dashicons dashicons-admin-settings" aria-hidden="true"></span>
				</div>
				<div class="sm-settings-body">
					<?php
					settings_fields( 'sheetmora_gs_settings' );
					do_settings_sections( 'sheetmora_gs_settings' );
					?>
				</div>
				<div class="sm-save-bar">
					<span><span class="dashicons dashicons-info-outline" aria-hidden="true"></span><?php esc_html_e( 'Save your configuration to apply changes.', 'sheetmora' ); ?></span>
					<?php submit_button( __( 'Save settings', 'sheetmora' ), 'primary', 'submit', false ); ?>
				</div>
			</form>
			<?php endif; ?>

			<?php if ( apply_filters( 'sheetmora_show_script_setup', true ) ) : ?>
			<section class="sm-card" id="sm-script-setup" aria-labelledby="sm-script-title">
				<div class="sm-card-heading"><div><span class="sm-eyebrow"><?php esc_html_e( 'Connect your spreadsheet', 'sheetmora' ); ?></span><h2 id="sm-script-title"><?php esc_html_e( 'Generate Google Apps Script', 'sheetmora' ); ?></h2><p><?php esc_html_e( 'Your saved fields, ready for Google Sheets.', 'sheetmora' ); ?></p></div><span class="sm-section-icon dashicons dashicons-editor-code" aria-hidden="true"></span></div>
				<div class="sm-card-body">
					<p><?php esc_html_e( 'Generate your script, paste it into your spreadsheet’s Apps Script editor, then deploy it as a web app. Follow the setup guide for the deployment options.', 'sheetmora' ); ?></p>
					<div class="sm-inline-note"><span class="dashicons dashicons-shield" aria-hidden="true"></span><p><?php esc_html_e( 'Keep the generated script private. It contains your connection secret. After changing fields or sheet settings, save and deploy a new script version.', 'sheetmora' ); ?></p></div>
					<button type="button" id="sm-generate-script" class="button button-primary"><?php esc_html_e( 'Generate Google Apps Script', 'sheetmora' ); ?></button>
					<div id="sm-script-output" hidden>
						<div class="sm-output-heading"><label for="sm-generated-script"><?php esc_html_e( 'Your generated script', 'sheetmora' ); ?></label><span class="sm-badge"><?php esc_html_e( 'Google Apps Script', 'sheetmora' ); ?></span></div>
						<textarea id="sm-generated-script" class="large-text code" rows="18" readonly spellcheck="false"></textarea>
						<button type="button" id="sm-copy-script" class="button"><?php esc_html_e( 'Copy to clipboard', 'sheetmora' ); ?></button>
						<span id="sm-copy-status" role="status" hidden><?php esc_html_e( 'Copied!', 'sheetmora' ); ?></span>
					</div>
				</div>
			</section>
			<?php endif; ?>
		</main>

		<aside class="sm-sidebar" aria-label="<?php esc_attr_e( 'Setup and add-on information', 'sheetmora' ); ?>">
			<section class="sm-card sm-guide" id="sm-setup" aria-labelledby="sm-guide-title">
				<?php if ( has_action( 'sheetmora_render_setup_guide' ) ) : ?>
					<?php do_action( 'sheetmora_render_setup_guide' ); ?>
				<?php else : ?>
				<div class="sm-sidebar-heading"><span class="sm-eyebrow"><?php esc_html_e( 'A few simple steps', 'sheetmora' ); ?></span><h2 id="sm-guide-title"><?php esc_html_e( 'From store to spreadsheet', 'sheetmora' ); ?></h2></div>
				<ol class="sm-steps">
					<li><span>1</span><div><h3><?php esc_html_e( 'Choose & save', 'sheetmora' ); ?></h3><p><?php esc_html_e( 'Select your statuses, categories and fields. Save your settings.', 'sheetmora' ); ?></p></div></li>
					<li><span>2</span><div><h3><?php esc_html_e( 'Create your web app', 'sheetmora' ); ?></h3><p><?php esc_html_e( 'Generate the script. In your spreadsheet, open Extensions > Apps Script and paste the code.', 'sheetmora' ); ?></p><p><?php esc_html_e( 'Deploy as a web app: execute as yourself, access Anyone. Requests are protected by your generated secret.', 'sheetmora' ); ?></p></div></li>
					<li><span>3</span><div><h3><?php esc_html_e( 'Connect & sync', 'sheetmora' ); ?></h3><p><?php esc_html_e( 'Paste the deployment’s /exec URL into settings and save. Matching status changes will send orders in the background.', 'sheetmora' ); ?></p></div></li>
				</ol>
				<?php endif; ?>
			</section>

			<?php require SHEETMORA_PATH . 'includes/views/sm-admin-resources.php'; ?>

			<?php if ( ! $extended ) : ?>
			<section class="sm-card sm-pro-preview" id="sm-pro-preview" aria-labelledby="sm-pro-title">
				<div class="sm-pro-heading"><span class="sm-badge sm-badge-pro"><?php esc_html_e( 'PRO ADD-ON', 'sheetmora' ); ?></span><span class="dashicons dashicons-star-empty" aria-hidden="true"></span><h2 id="sm-pro-title"><?php esc_html_e( 'More ways to organize.', 'sheetmora' ); ?></h2><p><?php esc_html_e( 'Pro Features Preview', 'sheetmora' ); ?></p></div>
				<div class="sm-pro-body">
					<p class="sm-preview-disclosure"><?php esc_html_e( 'Available in the separately installed Pro add-on. The features below are a preview, not settings.', 'sheetmora' ); ?></p>
					<h3><?php esc_html_e( 'Organize your sheets', 'sheetmora' ); ?></h3>
					<div class="sm-preview-modes">
						<div><span class="dashicons dashicons-google" aria-hidden="true"></span><span><strong><?php esc_html_e( 'Connect with Google', 'sheetmora' ); ?></strong><small><?php esc_html_e( 'Create and sync sheets without Apps Script', 'sheetmora' ); ?></small></span></div>
						<div><span class="dashicons dashicons-category" aria-hidden="true"></span><span><strong><?php esc_html_e( 'Category-wise', 'sheetmora' ); ?></strong><small><?php esc_html_e( 'A separate tab for every category', 'sheetmora' ); ?></small></span></div>
						<div><span class="dashicons dashicons-calendar-alt" aria-hidden="true"></span><span><strong><?php esc_html_e( 'Daily, Weekly & Monthly', 'sheetmora' ); ?></strong><small><?php esc_html_e( 'Keep orders organized by date', 'sheetmora' ); ?></small></span></div>
						<div><span class="dashicons dashicons-edit" aria-hidden="true"></span><span><strong><?php esc_html_e( 'Custom sheet names', 'sheetmora' ); ?></strong><small><?php esc_html_e( 'Your naming style, automatically', 'sheetmora' ); ?></small></span></div>
					</div>
					<p class="sm-preview-disclosure"><?php esc_html_e( 'Multiple configuration profiles: choose different rules, fields and destinations for each spreadsheet.', 'sheetmora' ); ?></p>
					<h3><?php esc_html_e( 'Extra checkout fields', 'sheetmora' ); ?></h3>
					<ul class="sm-preview-fields">
						<li><?php esc_html_e( 'Product Image Link', 'sheetmora' ); ?></li>
						<li><?php esc_html_e( 'Product Quantity', 'sheetmora' ); ?></li>
						<li><?php esc_html_e( 'Product Price', 'sheetmora' ); ?></li>
						<li><?php esc_html_e( 'Product Total', 'sheetmora' ); ?></li>
						<li><?php esc_html_e( 'Customer ID', 'sheetmora' ); ?></li>
						<li><?php esc_html_e( 'Product SKU', 'sheetmora' ); ?></li>
						<li><?php esc_html_e( 'Coupon Used', 'sheetmora' ); ?></li>
					</ul>
					<div class="sm-pro-extra"><span class="dashicons dashicons-networking" aria-hidden="true"></span><p><?php esc_html_e( 'Plus multiple spreadsheet destinations and optional webhook forwarding.', 'sheetmora' ); ?></p></div>
					<a class="sm-pro-link" href="https://wpmethods.com/product/sheetmora/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Explore Pro', 'sheetmora' ); ?><span class="dashicons dashicons-arrow-right-alt" aria-hidden="true"></span></a>
					<p class="sm-free-reminder"><?php esc_html_e( 'Single Sheet is included in Free.', 'sheetmora' ); ?></p>
				</div>
			</section>
			<?php endif; ?>
		</aside>
	</div>
	<footer class="sm-footer"><span class="dashicons dashicons-privacy" aria-hidden="true"></span><p><?php esc_html_e( 'Order data is sent to Google only after you configure a destination. Review your store privacy policy and spreadsheet access before enabling.', 'sheetmora' ); ?> <a href="https://policies.google.com/privacy" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Google Privacy Policy', 'sheetmora' ); ?></a></p></footer>
</div>
