<?php
/**
 * Plugin Name: Digirisk
 * Plugin URI:  https://evarisk.com/logiciel-document-unique/
 * Description: Avec le plugin Digirisk vous pourrez réaliser, de façon simple et intuitive, le ou les documents uniques de vos entreprises et gérer toutes les données liées à la sécurité de votre personnel.
 * Version:     7.7.8
 * Requires at least: 4.7
 * Requires PHP: 7.4
 * Author:      Evarisk
 * Author URI:  https://evarisk.com/
 * License:     AGPLv3
 * License URI: https://spdx.org/licenses/AGPL-3.0-or-later.html
 * Domain Path: /core/assets/languages
 * Text Domain: digirisk
 *
 * @package DigiRisk.
 */

namespace digi;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

DEFINE( 'PLUGIN_DIGIRISK_PATH', realpath( plugin_dir_path( __FILE__ ) ) . '/' );
DEFINE( 'PLUGIN_DIGIRISK_URL', plugins_url( basename( __DIR__ ) ) . '/' );
DEFINE( 'PLUGIN_DIGIRISK_DIR', basename( __DIR__ ) );
DEFINE( 'PLUGIN_DIGIRSK_DEV_MODE', false );

if ( ! PLUGIN_DIGIRSK_DEV_MODE ) {
	require_once 'core/external/eo-framework/eo-framework.php';
}

\eoxia\Init_Util::g()->exec( PLUGIN_DIGIRISK_PATH, basename( __FILE__, '.php' ) );

register_activation_hook( __FILE__, array( Digirisk::g(), 'activation' ) );
