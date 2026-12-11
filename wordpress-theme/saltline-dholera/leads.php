<?php
/**
 * Leads: every website enquiry saved, with deal stage, assignment to a partner and an activity log.
 * The owner (administrator) sees all leads. A "Partner" user sees and updates only leads assigned to them,
 * cannot delete or reassign, and every change they make is written to a log they cannot edit.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

const SD_STAGES  = array( 'New', 'Contacted', 'Site visit', 'Negotiation', 'Token paid', 'Registered', 'Lost' );
const SD_SOURCES = array( 'Website form', 'Phone call', 'WhatsApp', 'Walk-in', 'Referral' );

function sd_lead_fields() {
	return array(
		'name'      => 'Name',
		'phone'     => 'Phone',
		'intent'    => 'Wants to (buy / sell)',
		'type'      => 'Plot type',
		'budget'    => 'Budget or asking price',
		'plot'      => 'Plot of interest',
		'msg'       => 'Message',
		'deal'      => 'Deal value (₹)',
		'brokerage' => 'Brokerage (₹)',
	);
}

add_action( 'init', function () {
	register_post_type( 'lead', array(
		'labels'          => array(
			'name' => 'Leads', 'singular_name' => 'Lead', 'add_new' => 'Add lead', 'add_new_item' => 'Add lead (phone call, WhatsApp, walk-in)',
			'edit_item' => 'Lead', 'all_items' => 'All leads', 'search_items' => 'Search leads', 'not_found' => 'No leads yet',
		),
		'public'          => false,
		'show_ui'         => true,
		'menu_icon'       => 'dashicons-phone',
		'menu_position'   => 4,
		'supports'        => array( 'title' ),
		'capability_type' => array( 'lead', 'leads' ),
		'map_meta_cap'    => true,
	) );
	// Roles: owner gets everything; partner can add leads and edit only their own.
	$admin = get_role( 'administrator' );
	if ( $admin && ! $admin->has_cap( 'edit_others_leads' ) ) {
		foreach ( array( 'edit_leads', 'edit_others_leads', 'edit_published_leads', 'edit_private_leads', 'publish_leads', 'read_private_leads', 'delete_leads', 'delete_others_leads', 'delete_published_leads', 'delete_private_leads' ) as $c ) {
			$admin->add_cap( $c );
		}
	}
	if ( ! get_role( 'sd_partner' ) ) {
		add_role( 'sd_partner', 'Partner', array( 'read' => true, 'edit_leads' => true, 'edit_published_leads' => true, 'publish_leads' => true, 'upload_files' => false ) );
	}
} );

function sd_lead_log( $id, $text ) {
	$u    = wp_get_current_user();
	$who  = $u && $u->ID ? $u->display_name : 'Website';
	$log  = (array) get_post_meta( $id, 'sd_log', true );
	$log  = array_filter( $log );
	$log[] = array( 't' => time(), 'u' => $who, 'x' => $text );
	update_post_meta( $id, 'sd_log', $log );
}

function sd_owner_id() {
	$a = get_users( array( 'role' => 'administrator', 'number' => 1, 'orderby' => 'ID', 'order' => 'ASC', 'fields' => 'ID' ) );
	return $a ? (int) $a[0] : 0;
}

/** Website form: save the enquiry, email the owner, return the lead number. */
function sd_lead_capture() {
	if ( ! empty( $_POST['website'] ) ) { wp_send_json_success( array( 'ref' => 0 ) ); } // honeypot
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'sd_rl_' . md5( $ip );
	$n   = (int) get_transient( $key );
	if ( $n >= 8 ) { wp_send_json_error( array( 'm' => 'Too many enquiries. Please call us.' ), 429 ); }
	set_transient( $key, $n + 1, HOUR_IN_SECONDS );
	$v = array();
	foreach ( array( 'name', 'phone', 'intent', 'type', 'budget', 'plot' ) as $k ) {
		$v[ $k ] = isset( $_POST[ $k ] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST[ $k ] ) ), 0, 120 ) : '';
	}
	$v['msg'] = isset( $_POST['msg'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['msg'] ) ), 0, 1000 ) : '';
	if ( '' === $v['name'] || strlen( preg_replace( '/\D/', '', $v['phone'] ) ) < 7 ) { wp_send_json_error( array( 'm' => 'Name and phone are required.' ), 400 ); }
	$id = wp_insert_post( array( 'post_type' => 'lead', 'post_status' => 'publish', 'post_title' => $v['name'] . ' · ' . $v['phone'], 'post_author' => sd_owner_id() ) );
	if ( ! $id || is_wp_error( $id ) ) { wp_send_json_error( array( 'm' => 'Could not save.' ), 500 ); }
	foreach ( $v as $k => $x ) { update_post_meta( $id, 'sd_l_' . $k, $x ); }
	update_post_meta( $id, 'sd_l_stage', 'New' );
	update_post_meta( $id, 'sd_l_source', 'Website form' );
	sd_lead_log( $id, 'Enquiry received from the website form' );
	$body = "New enquiry #$id\n\n";
	foreach ( $v as $k => $x ) { if ( '' !== $x ) { $body .= ucfirst( $k ) . ": $x\n"; } }
	$body .= "\nOpen: " . admin_url( "post.php?post=$id&action=edit" );
	wp_mail( get_option( 'admin_email' ), "New Dholera enquiry #$id: " . $v['name'], $body );
	wp_send_json_success( array( 'ref' => $id ) );
}
add_action( 'wp_ajax_nopriv_sd_lead', 'sd_lead_capture' );
add_action( 'wp_ajax_sd_lead', 'sd_lead_capture' );

/** Partners see only their own leads. */
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() && $q->is_main_query() && 'lead' === $q->get( 'post_type' ) ) {
		if ( ! current_user_can( 'edit_others_leads' ) ) { $q->set( 'author', get_current_user_id() ); }
		$st = isset( $_GET['sd_stage'] ) ? sanitize_text_field( wp_unslash( $_GET['sd_stage'] ) ) : '';
		if ( in_array( $st, SD_STAGES, true ) ) { $q->set( 'meta_key', 'sd_l_stage' ); $q->set( 'meta_value', $st ); }
	}
} );
add_filter( 'views_edit-lead', function ( $v ) { return current_user_can( 'edit_others_leads' ) ? $v : array(); } );

add_action( 'add_meta_boxes', function () {
	remove_meta_box( 'slugdiv', 'lead', 'normal' );
	add_meta_box( 'sd_lead', 'Lead details', 'sd_lead_box', 'lead', 'normal', 'high' );
	add_meta_box( 'sd_lead_log', 'Activity log', 'sd_lead_log_box', 'lead', 'normal', 'default' );
} );

function sd_lead_box( $post ) {
	wp_nonce_field( 'sd_lead', 'sd_lead_nonce' );
	$m     = function ( $k ) use ( $post ) { return get_post_meta( $post->ID, 'sd_l_' . $k, true ); };
	$owner = current_user_can( 'edit_others_leads' );
	echo '<table class="form-table">';
	echo '<tr><th><label for="sd_l_stage">Stage</label></th><td><select id="sd_l_stage" name="sd_l_stage">';
	foreach ( SD_STAGES as $s ) { echo '<option' . selected( $m( 'stage' ) ?: 'New', $s, false ) . '>' . esc_html( $s ) . '</option>'; }
	echo '</select></td></tr>';
	echo '<tr><th><label for="sd_l_source">Source</label></th><td><select id="sd_l_source" name="sd_l_source"' . ( $owner || 'auto-draft' === $post->post_status ? '' : ' disabled' ) . '>';
	foreach ( SD_SOURCES as $s ) { echo '<option' . selected( $m( 'source' ) ?: 'Phone call', $s, false ) . '>' . esc_html( $s ) . '</option>'; }
	echo '</select></td></tr>';
	if ( $owner ) {
		echo '<tr><th><label for="sd_assign">Assigned to</label></th><td><select id="sd_assign" name="sd_assign">';
		foreach ( get_users( array( 'role__in' => array( 'administrator', 'sd_partner' ) ) ) as $u ) {
			echo '<option value="' . (int) $u->ID . '"' . selected( (int) $post->post_author, (int) $u->ID, false ) . '>' . esc_html( $u->display_name . ( in_array( 'sd_partner', $u->roles, true ) ? ' (partner)' : ' (owner)' ) ) . '</option>';
		}
		echo '</select><p class="description">A partner sees only the leads assigned to them. Add partners under Users, Add New, with the role Partner.</p></td></tr>';
	}
	foreach ( sd_lead_fields() as $k => $label ) {
		echo '<tr><th><label for="sd_l_' . esc_attr( $k ) . '">' . esc_html( $label ) . '</label></th><td>';
		if ( 'msg' === $k ) {
			echo '<textarea class="large-text" rows="3" id="sd_l_msg" name="sd_l_msg">' . esc_textarea( $m( $k ) ) . '</textarea>';
		} else {
			echo '<input class="regular-text" id="sd_l_' . esc_attr( $k ) . '" name="sd_l_' . esc_attr( $k ) . '" value="' . esc_attr( $m( $k ) ) . '">';
		}
		echo '</td></tr>';
	}
	echo '<tr><th><label for="sd_note">Add a note</label></th><td><textarea class="large-text" rows="2" id="sd_note" name="sd_note" placeholder="Call summary, next step, visit date"></textarea><p class="description">Notes are added to the activity log with your name and the time. They cannot be edited later.</p></td></tr>';
	echo '</table>';
}

function sd_lead_log_box( $post ) {
	$log = array_filter( (array) get_post_meta( $post->ID, 'sd_log', true ) );
	if ( ! $log ) { echo '<p>No activity yet.</p>'; return; }
	echo '<table class="widefat striped"><thead><tr><th>When</th><th>Who</th><th>What</th></tr></thead><tbody>';
	foreach ( array_reverse( $log ) as $e ) {
		echo '<tr><td style="white-space:nowrap">' . esc_html( wp_date( 'j M Y, g:i a', (int) $e['t'] ) ) . '</td><td>' . esc_html( $e['u'] ) . '</td><td>' . esc_html( $e['x'] ) . '</td></tr>';
	}
	echo '</tbody></table>';
}

add_filter( 'wp_insert_post_data', function ( $data ) {
	if ( 'lead' === $data['post_type'] && isset( $_POST['sd_assign'], $_POST['sd_lead_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sd_lead_nonce'] ) ), 'sd_lead' ) && current_user_can( 'edit_others_leads' ) ) {
		$u = get_userdata( absint( $_POST['sd_assign'] ) );
		if ( $u && array_intersect( array( 'administrator', 'sd_partner' ), $u->roles ) ) { $data['post_author'] = $u->ID; }
	}
	return $data;
} );

add_action( 'save_post_lead', function ( $id, $post ) {
	if ( ! isset( $_POST['sd_lead_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sd_lead_nonce'] ) ), 'sd_lead' ) ) { return; }
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $id ) ) { return; }
	$new = ! get_post_meta( $id, 'sd_l_stage', true );
	$get = function ( $k ) { return isset( $_POST[ $k ] ) ? sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) : null; };
	foreach ( array_keys( sd_lead_fields() ) as $k ) {
		$v = 'msg' === $k ? ( isset( $_POST['sd_l_msg'] ) ? sanitize_textarea_field( wp_unslash( $_POST['sd_l_msg'] ) ) : null ) : $get( 'sd_l_' . $k );
		if ( null === $v ) { continue; }
		$old = (string) get_post_meta( $id, 'sd_l_' . $k, true );
		if ( $old !== $v ) {
			update_post_meta( $id, 'sd_l_' . $k, $v );
			if ( ! $new ) { sd_lead_log( $id, sd_lead_fields()[ $k ] . ' changed from "' . $old . '" to "' . $v . '"' ); }
		}
	}
	$src = $get( 'sd_l_source' );
	if ( $src && in_array( $src, SD_SOURCES, true ) ) { update_post_meta( $id, 'sd_l_source', $src ); }
	$st  = $get( 'sd_l_stage' );
	$old = (string) get_post_meta( $id, 'sd_l_stage', true );
	if ( $st && in_array( $st, SD_STAGES, true ) && $st !== $old ) {
		update_post_meta( $id, 'sd_l_stage', $st );
		sd_lead_log( $id, $new ? 'Lead added by hand, stage ' . $st : 'Stage changed from ' . $old . ' to ' . $st );
	}
	$as = (int) get_post_meta( $id, 'sd_l_assigned', true );
	if ( $as !== (int) $post->post_author ) {
		update_post_meta( $id, 'sd_l_assigned', (int) $post->post_author );
		$u = get_userdata( $post->post_author );
		if ( $as || ! $new ) { sd_lead_log( $id, 'Assigned to ' . ( $u ? $u->display_name : 'nobody' ) ); }
	}
	$note = isset( $_POST['sd_note'] ) ? trim( sanitize_textarea_field( wp_unslash( $_POST['sd_note'] ) ) ) : '';
	if ( '' !== $note ) { sd_lead_log( $id, 'Note: ' . $note ); }
}, 10, 2 );

add_filter( 'manage_lead_posts_columns', function ( $c ) {
	return array( 'cb' => $c['cb'], 'sd_ref' => '#', 'title' => 'Lead', 'sd_l_plot' => 'Plot', 'sd_l_stage' => 'Stage', 'sd_l_source' => 'Source', 'sd_who' => 'Assigned to', 'sd_last' => 'Last activity', 'date' => 'Received' );
} );
add_action( 'manage_lead_posts_custom_column', function ( $c, $id ) {
	if ( 'sd_ref' === $c ) { echo (int) $id; return; }
	if ( 'sd_who' === $c ) { echo esc_html( get_the_author_meta( 'display_name', get_post_field( 'post_author', $id ) ) ); return; }
	if ( 'sd_last' === $c ) {
		$log = array_filter( (array) get_post_meta( $id, 'sd_log', true ) );
		$e   = end( $log );
		if ( $e ) { echo esc_html( human_time_diff( (int) $e['t'] ) . ' ago, ' . $e['u'] ); }
		return;
	}
	echo esc_html( get_post_meta( $id, $c, true ) );
}, 10, 2 );

add_action( 'restrict_manage_posts', function ( $type ) {
	if ( 'lead' !== $type ) { return; }
	$cur = isset( $_GET['sd_stage'] ) ? sanitize_text_field( wp_unslash( $_GET['sd_stage'] ) ) : '';
	echo '<select name="sd_stage"><option value="">All stages</option>';
	foreach ( SD_STAGES as $s ) { echo '<option' . selected( $cur, $s, false ) . '>' . esc_html( $s ) . '</option>'; }
	echo '</select>';
} );

/** Dashboard summary: leads by stage, and leads with no activity for 3 days. */
add_action( 'wp_dashboard_setup', function () {
	if ( ! current_user_can( 'edit_leads' ) ) { return; }
	wp_add_dashboard_widget( 'sd_leads', 'Leads', function () {
		$args = array( 'post_type' => 'lead', 'post_status' => 'publish', 'numberposts' => 500 );
		if ( ! current_user_can( 'edit_others_leads' ) ) { $args['author'] = get_current_user_id(); }
		$n = array_fill_keys( SD_STAGES, 0 );
		$stale = 0;
		foreach ( get_posts( $args ) as $p ) {
			$s = get_post_meta( $p->ID, 'sd_l_stage', true ) ?: 'New';
			if ( isset( $n[ $s ] ) ) { $n[ $s ]++; }
			$log = array_filter( (array) get_post_meta( $p->ID, 'sd_log', true ) );
			$e   = end( $log );
			if ( ! in_array( $s, array( 'Registered', 'Lost' ), true ) && $e && time() - (int) $e['t'] > 3 * DAY_IN_SECONDS ) { $stale++; }
		}
		echo '<table class="widefat striped"><tbody>';
		foreach ( $n as $s => $c ) {
			echo '<tr><td><a href="' . esc_url( admin_url( 'edit.php?post_type=lead&sd_stage=' . rawurlencode( $s ) ) ) . '">' . esc_html( $s ) . '</a></td><td style="text-align:right"><strong>' . (int) $c . '</strong></td></tr>';
		}
		echo '</tbody></table><p>' . (int) $stale . ' open lead(s) with no activity for 3 days or more.</p>';
	} );
} );
