<?php
/* Cookie Information support functions
------------------------------------------------------------------------------- */

// Theme init
if (!function_exists('reisen_wp_gdpr_compliance_theme_setup')) {
	add_action( 'reisen_action_before_init_theme', 'reisen_wp_gdpr_compliance_theme_setup', 1 );
	function reisen_wp_gdpr_compliance_theme_setup() {
		if (is_admin()) {
			add_filter( 'reisen_filter_required_plugins', 'reisen_wp_gdpr_compliance_required_plugins' );
		}
	}
}

// Check if Instagram Widget installed and activated
if ( !function_exists( 'reisen_exists_wp_gdpr_compliance' ) ) {
	function reisen_exists_wp_gdpr_compliance() {
		return defined( 'WP_GDPR_C_ROOT_FILE' ) || defined( 'WPGDPRC_ROOT_FILE' );
	}
}

// Filter to add in the required plugins list
if ( !function_exists( 'reisen_wp_gdpr_compliance_required_plugins' ) ) {
	//Handler of add_filter('reisen_filter_required_plugins',	'reisen_wp_gdpr_compliance_required_plugins');
	function reisen_wp_gdpr_compliance_required_plugins($list=array()) {
		if (in_array('wp-gdpr-compliance', (array)reisen_storage_get('required_plugins')))
			$list[] = array(
					'name' 		=> esc_html__('Cookie Information', 'reisen'),
					'slug' 		=> 'wp-gdpr-compliance',
					'required' 	=> false
				);
		return $list;
	}
}
