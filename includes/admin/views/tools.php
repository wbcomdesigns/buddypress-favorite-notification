<?php
/**
 * Tools tab: migration + database maintenance (cleanup).
 *
 * Reskins the legacy "Tools & Maintenance" section into the card-panel
 * layout. The cleanup form preserves the exact field names + nonce so the
 * legacy save handler (BPFN_Module_Admin::handle_cleanup_settings_save,
 * nonce `bpfn_cleanup_settings`, cap manage_options) keeps working.
 *
 * @package BuddyPress_Favorite_Notification
 * @since   2.0.0
 */

defined( 'ABSPATH' ) || exit;

require_once BPFN_INCLUDES_PATH . 'migrations/class-favorites-migration.php';
$bpfn_migration = new BPFN_Favorites_Migration();
$bpfn_mstats    = $bpfn_migration->get_migration_stats();

// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display-only flash check.
$bpfn_saved = isset( $_GET['settings_updated'] ) && 'true' === sanitize_text_field( wp_unslash( $_GET['settings_updated'] ) );

$bpfn_auto_enabled = BPFN_Module_Admin::is_auto_cleanup_enabled();
$bpfn_cleanup_days = BPFN_Module_Admin::get_retention_days();
$bpfn_last_cleanup = get_option( 'bpfn_last_auto_cleanup', array() );
$bpfn_next_cleanup = wp_next_scheduled( 'bpfn_auto_cleanup_notifications' );
// Stored as UTC in 'date_gmt' since 2.2.2; earlier versions stored site-local time in 'date'.
if ( isset( $bpfn_last_cleanup['date_gmt'] ) ) {
	$bpfn_last_date = bpfn_date_label( $bpfn_last_cleanup['date_gmt'] );
} elseif ( isset( $bpfn_last_cleanup['date'] ) ) {
	$bpfn_last_date = bpfn_date_label( get_gmt_from_date( $bpfn_last_cleanup['date'] ) );
} else {
	$bpfn_last_date = '';
}
?>

<?php if ( $bpfn_saved ) : ?>
	<?php // .notice.is-dismissible gets core's close button; .inline stops core moving it above the shell. ?>
	<div class="bpfn-notice bpfn-notice--success notice is-dismissible inline">
		<p><?php esc_html_e( 'Settings saved successfully!', 'buddypress-favorite-notification' ); ?></p>
	</div>
<?php endif; ?>

<div class="bpfn-card">
	<div class="bpfn-card__head">
		<p class="bpfn-card__title"><?php esc_html_e( 'Migrate Favorites', 'buddypress-favorite-notification' ); ?></p>
		<p class="bpfn-card__desc"><?php esc_html_e( 'Move legacy usermeta favorites into the optimized custom table.', 'buddypress-favorite-notification' ); ?></p>
	</div>
	<div class="bpfn-card__body">
		<?php if ( $bpfn_mstats['migrated'] && ! $bpfn_mstats['migration_pending'] ) : ?>
			<div class="bpfn-notice bpfn-notice--success">
				<p><strong><?php esc_html_e( 'Migration completed.', 'buddypress-favorite-notification' ); ?></strong></p>
			</div>
			<?php
			$bpfn_log = $bpfn_migration->get_migration_log();
			if ( ! empty( $bpfn_log ) ) :
				?>
				<p>
					<?php
					echo esc_html( BPFN_Favorites_Migration::completion_message( isset( $bpfn_log['favorites_added'] ) ? (int) $bpfn_log['favorites_added'] : 0 ) );
					?>
				</p>
			<?php endif; ?>
		<?php elseif ( $bpfn_mstats['migration_pending'] ) : ?>
			<p>
				<?php
				printf(
					/* translators: %d: number of favorites not yet in the favorites table. */
					esc_html( _n( 'Found %d favorite to migrate.', 'Found %d favorites to migrate.', (int) $bpfn_mstats['missing_count'], 'buddypress-favorite-notification' ) ),
					(int) $bpfn_mstats['missing_count']
				);
				?>
			</p>
			<div class="bpfn-save-bar">
				<button type="button" class="bpfn-btn bpfn-btn-primary" id="bpfn-migrate-favorites">
					<?php esc_html_e( 'Run Migration', 'buddypress-favorite-notification' ); ?>
				</button>
			</div>
			<div id="bpfn-migrate-result" style="margin-top: 12px;"></div>
		<?php else : ?>
			<p><?php esc_html_e( 'No favorites found to migrate.', 'buddypress-favorite-notification' ); ?></p>
		<?php endif; ?>
	</div>
</div>

<div class="bpfn-card">
	<div class="bpfn-card__head">
		<p class="bpfn-card__title"><?php esc_html_e( 'Database Maintenance', 'buddypress-favorite-notification' ); ?></p>
		<p class="bpfn-card__desc"><?php esc_html_e( 'Remove read notifications older than the retention period to keep the database lean.', 'buddypress-favorite-notification' ); ?></p>
	</div>
	<div class="bpfn-card__body">
		<form method="post" action="">
			<?php wp_nonce_field( 'bpfn_cleanup_settings', 'bpfn_cleanup_nonce' ); ?>
			<table class="form-table">
				<tr>
					<th scope="row">
						<label for="bpfn_auto_cleanup_enabled"><?php esc_html_e( 'Automatic Cleanup', 'buddypress-favorite-notification' ); ?></label>
					</th>
					<td>
						<label>
							<input type="checkbox"
								name="bpfn_auto_cleanup_enabled"
								id="bpfn_auto_cleanup_enabled"
								value="yes"
								<?php checked( $bpfn_auto_enabled ); ?> />
							<?php esc_html_e( 'Enable automatic monthly cleanup', 'buddypress-favorite-notification' ); ?>
						</label>
						<p class="description"><?php esc_html_e( 'Automatically remove old read notifications once per month via WP Cron.', 'buddypress-favorite-notification' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="bpfn_auto_cleanup_days"><?php esc_html_e( 'Retention Period', 'buddypress-favorite-notification' ); ?></label>
					</th>
					<td>
						<select name="bpfn_auto_cleanup_days" id="bpfn_auto_cleanup_days">
							<?php foreach ( BPFN_Module_Admin::RETENTION_DAYS as $bpfn_days_opt ) : ?>
								<option value="<?php echo esc_attr( (string) $bpfn_days_opt ); ?>" <?php selected( $bpfn_cleanup_days, $bpfn_days_opt ); ?>>
									<?php
									printf(
										/* translators: %d: number of days. */
										esc_html( _n( '%d day', '%d days', (int) $bpfn_days_opt, 'buddypress-favorite-notification' ) ),
										(int) $bpfn_days_opt
									);
									?>
								</option>
							<?php endforeach; ?>
						</select>
						<p class="description"><?php esc_html_e( 'Only read/dismissed notifications older than this will be deleted.', 'buddypress-favorite-notification' ); ?></p>
					</td>
				</tr>
			</table>
			<div class="bpfn-save-bar">
				<button type="submit" name="bpfn_save_cleanup_settings" class="bpfn-btn bpfn-btn-primary">
					<?php esc_html_e( 'Save Settings', 'buddypress-favorite-notification' ); ?>
				</button>
			</div>
		</form>

		<?php if ( ! empty( $bpfn_last_cleanup['error'] ) ) : ?>
			<div class="bpfn-notice bpfn-notice--warn" style="margin-top: 16px;">
				<p>
					<strong><?php esc_html_e( 'Last automatic cleanup failed:', 'buddypress-favorite-notification' ); ?></strong><br>
					<?php
					printf(
						/* translators: 1: Date, 2: Error message. */
						esc_html__( '%1$s - %2$s. No notifications were removed.', 'buddypress-favorite-notification' ),
						esc_html( $bpfn_last_date ),
						esc_html( $bpfn_last_cleanup['error'] )
					);
					?>
				</p>
			</div>
		<?php elseif ( ! empty( $bpfn_last_cleanup ) ) : ?>
			<div class="bpfn-notice bpfn-notice--info" style="margin-top: 16px;">
				<p>
					<strong><?php esc_html_e( 'Last automatic cleanup:', 'buddypress-favorite-notification' ); ?></strong><br>
					<?php
					$bpfn_deleted   = isset( $bpfn_last_cleanup['deleted'] ) ? (int) $bpfn_last_cleanup['deleted'] : 0;
					$bpfn_remaining = isset( $bpfn_last_cleanup['remaining'] ) ? (int) $bpfn_last_cleanup['remaining'] : 0;
					echo esc_html( '' !== $bpfn_last_date ? $bpfn_last_date : __( 'N/A', 'buddypress-favorite-notification' ) ) . '<br>';
					// Two counts, two full sentences, each with its own plural form.
					printf(
						/* translators: %d: number of notifications deleted. */
						esc_html( _n( 'Deleted %d notification.', 'Deleted %d notifications.', $bpfn_deleted, 'buddypress-favorite-notification' ) ),
						(int) $bpfn_deleted
					);
					echo ' ';
					printf(
						/* translators: %d: number of favorite notifications still stored. */
						esc_html( _n( '%d notification remains.', '%d notifications remain.', $bpfn_remaining, 'buddypress-favorite-notification' ) ),
						(int) $bpfn_remaining
					);
					?>
				</p>
			</div>
		<?php endif; ?>

		<?php if ( $bpfn_next_cleanup && $bpfn_auto_enabled ) : ?>
			<p style="margin-top: 8px;">
				<small>
					<?php
					printf(
						/* translators: %s: Next cleanup date/time. */
						esc_html__( 'Next automatic cleanup: %s', 'buddypress-favorite-notification' ),
						esc_html( bpfn_date_label( $bpfn_next_cleanup ) )
					);
					?>
				</small>
			</p>
		<?php endif; ?>
	</div>
</div>

<div class="bpfn-card">
	<div class="bpfn-card__head">
		<p class="bpfn-card__title"><?php esc_html_e( 'Manual Cleanup', 'buddypress-favorite-notification' ); ?></p>
		<p class="bpfn-card__desc"><?php esc_html_e( 'Run cleanup immediately without waiting for the automatic schedule.', 'buddypress-favorite-notification' ); ?></p>
	</div>
	<div class="bpfn-card__body">
		<div class="bpfn-save-bar">
			<button type="button" class="bpfn-btn bpfn-btn-secondary" id="bpfn-clear-old-notifications" <?php disabled( ! bp_is_active( 'notifications' ) ); ?>>
				<?php esc_html_e( 'Clear Old Notifications Now', 'buddypress-favorite-notification' ); ?>
			</button>
		</div>
		<div id="bpfn-clear-result" style="margin-top: 12px;"></div>
	</div>
</div>
