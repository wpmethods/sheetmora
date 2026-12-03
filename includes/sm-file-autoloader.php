<?php
/**
 * Load the plugin's classes.
 *
 * @package SheetMora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

spl_autoload_register(
	static function ( $class_name ) {
		$classes = array(
			'SheetMora\\Sheetmora_To_Google_Sheets' => 'class-sm-to-google-sheets.php',
			'SheetMora\\Sheetmora_Script_Generator' => 'class-sm-script-generator.php',
		);
		if ( isset( $classes[ $class_name ] ) ) {
			require_once SHEETMORA_PATH . 'includes/' . $classes[ $class_name ];
		}
	}
);
