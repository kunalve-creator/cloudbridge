<?php
/**
 * Saltline Dholera theme: plots post type, plot fields, business details, sample data.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
} );

const SD_KINDS = array( 'Residential', 'Commercial', 'Industrial', 'Agricultural' );

add_action( 'init', function () {
	register_post_type( 'plot', array(
		'labels'        => array(
			'name' => 'Plots', 'singular_name' => 'Plot', 'add_new' => 'Add new plot', 'add_new_item' => 'Add new plot',
			'edit_item' => 'Edit plot', 'all_items' => 'All plots', 'featured_image' => 'Main photo',
			'set_featured_image' => 'Set main photo',
		),
		'public'        => false,
		'show_ui'       => true,
		'menu_icon'     => 'dashicons-location-alt',
		'menu_position' => 5,
		'supports'      => array( 'title', 'thumbnail', 'page-attributes' ),
	) );
} );

function sd_fields() {
	return array(
		'kind'  => array( 'Plot type', 'select' ),
		'zone'  => array( 'Zone and TP scheme (e.g. Residential, TP2)', 'text' ),
		'size'  => array( 'Size in sq yd', 'number' ),
		'rate'  => array( 'Rate per sq yd (₹)', 'number' ),
		'note'  => array( 'Short description (road width, facing, status)', 'text' ),
		'x'     => array( 'Map position across, 0 (left) to 1 (right). Activation Area is about 0.47–0.60', 'number' ),
		'y'     => array( 'Map position down, 0 (top) to 1 (bottom). Activation Area is about 0.45–0.66', 'number' ),
		'photos'=> array( 'More photo IDs (use the button to pick from Media)', 'photos' ),
	);
}

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'sd_plot', 'Plot details', 'sd_plot_box', 'plot', 'normal', 'high' );
} );

function sd_plot_box( $post ) {
	wp_nonce_field( 'sd_plot', 'sd_plot_nonce' );
	wp_enqueue_media();
	echo '<table class="form-table">';
	foreach ( sd_fields() as $k => $f ) {
		$v = get_post_meta( $post->ID, 'sd_' . $k, true );
		echo '<tr><th><label for="sd_' . esc_attr( $k ) . '">' . esc_html( $f[0] ) . '</label></th><td>';
		if ( 'select' === $f[1] ) {
			echo '<select id="sd_kind" name="sd_kind">';
			foreach ( SD_KINDS as $o ) {
				echo '<option' . selected( $v, $o, false ) . '>' . esc_html( $o ) . '</option>';
			}
			echo '</select>';
		} elseif ( 'photos' === $f[1] ) {
			echo '<input class="regular-text" id="sd_photos" name="sd_photos" value="' . esc_attr( $v ) . '"> <button type="button" class="button" id="sd_pick">Choose photos</button>';
			echo '<p class="description">The main photo (right-hand box) shows first; these follow in the gallery.</p>';
			echo "<script>jQuery(function($){\$('#sd_pick').on('click',function(e){e.preventDefault();var f=wp.media({title:'Plot photos',multiple:true,library:{type:'image'}});f.on('select',function(){\$('#sd_photos').val(f.state().get('selection').map(function(a){return a.id}).join(','))});f.open()})});</script>";
		} else {
			$step = 'number' === $f[1] ? ' step="any"' : '';
			echo '<input class="regular-text" type="' . esc_attr( $f[1] ) . '"' . $step . ' id="sd_' . esc_attr( $k ) . '" name="sd_' . esc_attr( $k ) . '" value="' . esc_attr( $v ) . '">';
		}
		echo '</td></tr>';
	}
	echo '</table>';
}

add_action( 'save_post_plot', function ( $id ) {
	if ( ! isset( $_POST['sd_plot_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sd_plot_nonce'] ) ), 'sd_plot' ) ) { return; }
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
	if ( ! current_user_can( 'edit_post', $id ) ) { return; }
	foreach ( array_keys( sd_fields() ) as $k ) {
		if ( ! isset( $_POST[ 'sd_' . $k ] ) ) { continue; }
		$v = sanitize_text_field( wp_unslash( $_POST[ 'sd_' . $k ] ) );
		if ( 'kind' === $k && ! in_array( $v, SD_KINDS, true ) ) { $v = 'Residential'; }
		if ( 'photos' === $k ) { $v = implode( ',', array_filter( array_map( 'absint', explode( ',', $v ) ) ) ); }
		update_post_meta( $id, 'sd_' . $k, $v );
	}
} );

add_filter( 'manage_plot_posts_columns', function ( $c ) {
	return array_merge( $c, array( 'sd_kind' => 'Type', 'sd_size' => 'Sq yd', 'sd_rate' => '₹ / sq yd' ) );
} );
add_action( 'manage_plot_posts_custom_column', function ( $c, $id ) {
	echo esc_html( get_post_meta( $id, $c, true ) );
}, 10, 2 );

/** Business details in the Customizer. */
function sd_defaults() {
	return array(
		'brand' => array( 'Brand name', 'Saltline Estates' ),
		'phone' => array( 'Phone (as shown)', '+91 90000 00000' ),
		'wa'    => array( 'WhatsApp number, digits only with country code', '919000000000' ),
		'email' => array( 'Email', 'desk@example.com' ),
		'addr'  => array( 'Office address', 'Dholera Road, Ahmedabad, Gujarat' ),
	);
}
add_action( 'customize_register', function ( $wp ) {
	$wp->add_section( 'sd_biz', array( 'title' => 'Business details', 'priority' => 30 ) );
	foreach ( sd_defaults() as $k => $d ) {
		$wp->add_setting( 'sd_' . $k, array( 'default' => $d[1], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp->add_control( 'sd_' . $k, array( 'label' => $d[0], 'section' => 'sd_biz', 'type' => 'text' ) );
	}
} );
function sd_config() {
	$o = array();
	foreach ( sd_defaults() as $k => $d ) { $o[ $k ] = get_theme_mod( 'sd_' . $k, $d[1] ); }
	$o['wa'] = preg_replace( '/\D/', '', $o['wa'] );
	$o['ajax'] = admin_url( 'admin-ajax.php' );
	return $o;
}

/** Plots for the page, as plain data for the map script. */
function sd_plots() {
	$out = array();
	$q   = get_posts( array( 'post_type' => 'plot', 'post_status' => 'publish', 'numberposts' => 200, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'ASC' ) ) );
	foreach ( $q as $p ) {
		$m   = function ( $k ) use ( $p ) { return get_post_meta( $p->ID, 'sd_' . $k, true ); };
		$ids = array_filter( array_map( 'absint', explode( ',', (string) $m( 'photos' ) ) ) );
		if ( has_post_thumbnail( $p ) ) { array_unshift( $ids, get_post_thumbnail_id( $p ) ); }
		$ph = array();
		foreach ( array_unique( $ids ) as $i ) {
			$u = wp_get_attachment_image_url( $i, 'large' );
			if ( $u ) { $ph[] = $u; }
		}
		$kind  = $m( 'kind' );
		$out[] = array(
			't'  => get_the_title( $p ),
			'k'  => in_array( $kind, SD_KINDS, true ) ? $kind : 'Residential',
			'z'  => (string) $m( 'zone' ),
			'sz' => (float) $m( 'size' ),
			'r'  => (float) $m( 'rate' ),
			'x'  => min( .95, max( .05, (float) ( '' === $m( 'x' ) ? .5 : $m( 'x' ) ) ) ),
			'y'  => min( .95, max( .05, (float) ( '' === $m( 'y' ) ? .55 : $m( 'y' ) ) ) ),
			'n'  => (string) $m( 'note' ),
			'ph' => $ph,
		);
	}
	return $out;
}

/** Sample plots on first activation, so the map is not empty. Delete or edit them under Plots. */
add_action( 'after_switch_theme', function () {
	if ( get_option( 'sd_seeded' ) || get_posts( array( 'post_type' => 'plot', 'numberposts' => 1, 'post_status' => 'any' ) ) ) { return; }
	$rows = array(
		array( 'Corner residential plot', 'Residential', 'Residential, TP2', 300, 9500, .42, .47, '18 m road, east facing, NA and title cleared' ),
		array( 'City-centre commercial plot', 'Commercial', 'City centre, TP2', 600, 18500, .53, .53, 'Opposite planned central park, 30 m road' ),
		array( 'Industrial plot near fab cluster', 'Industrial', 'General industrial, TP3', 2000, 6800, .56, .70, 'Close to the semiconductor site, power corridor adjacent' ),
		array( 'Residential plot in Activation Area', 'Residential', 'Residential, TP2', 200, 11000, .50, .60, 'Trunk utilities in place, resale from first allottee' ),
		array( 'Expressway-facing commercial', 'Commercial', 'High-access corridor, TP1', 450, 15000, .60, .43, 'Frontage on the access road to the expressway' ),
		array( 'Large residential parcel', 'Residential', 'Residential, TP5', 1000, 5200, .36, .60, 'Suits a family holding or a small layout' ),
		array( 'Plot near the airport', 'Commercial', 'Logistics, TP4', 800, 9000, .42, .30, 'Within a short drive of the airport site' ),
		array( 'Agricultural land, outside SIR', 'Agricultural', 'Agricultural, NA pending', 5000, 2400, .22, .40, 'Long-horizon holding; conversion not guaranteed' ),
	);
	foreach ( $rows as $i => $r ) {
		$id = wp_insert_post( array( 'post_type' => 'plot', 'post_status' => 'publish', 'post_title' => $r[0] . ' (sample)', 'menu_order' => $i ) );
		if ( ! $id || is_wp_error( $id ) ) { continue; }
		foreach ( array( 'kind', 'zone', 'size', 'rate', 'x', 'y', 'note' ) as $j => $k ) { update_post_meta( $id, 'sd_' . $k, $r[ $j + 1 ] ); }
	}
	update_option( 'sd_seeded', 1 );
} );

function sd_has_samples() {
	foreach ( sd_plots() as $p ) {
		if ( false !== strpos( $p['t'], '(sample)' ) ) { return true; }
	}
	return false;
}

require_once get_template_directory() . '/leads.php';
