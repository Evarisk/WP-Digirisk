<?php
/**
 * Classe principale de DigiRisk
 * Contient la méthode qui fait l'affichage principale de DigiRisk.
 *
 * @author    Evarisk <dev@evarisk.com>
 * @copyright (c) 2006 2018 Evarisk <dev@evarisk.com>.
 *
 * @license   AGPLv3 <https://spdx.org/licenses/AGPL-3.0-or-later.html>
 *
 * @package   DigiRisk\Classes
 *
 * @since     6.0.0
 */

namespace digi;

use eoxia\Custom_Menu_Handler as CMH;

defined( 'ABSPATH' ) || exit;

/**
 * Classe gérant le boot de l'application DigiRisk.
 * Appelle la vue permettant d'afficher la navigation
 */
class Digirisk extends \eoxia\Singleton_Util {

	public $menu = array();

	public $menu_bottom = array();

	/**
	 * Le constructeur
	 *
	 * @since 6.0.0
	 */
	protected function construct() {
		add_image_size( 'digirisk-element-thumbnail', 200, 150, true );
		add_image_size( 'digirisk-element-miniature', 50, 50, true );
		add_filter( 'eo_model_check_cap', array( $this, 'filter_eo_model_check_cap' ), 10, 2 );
	}

	/**
	 * Restreint l'accès aux routes REST eo-framework aux utilisateurs autorisés sur DigiRisk.
	 *
	 * @param bool             $can     Autorisation courante.
	 * @param \WP_REST_Request $request Requête REST.
	 *
	 * @return bool
	 */
	public function filter_eo_model_check_cap( $can, $request ) {
		if ( $request instanceof \WP_REST_Request && 0 === strpos( $request->get_route(), '/digi/' ) ) {
			return current_user_can( 'manage_digirisk' ) || current_user_can( 'manage_options' );
		}

		return $can;
	}

	/**
	 * La méthode qui permet d'afficher la page
	 *
	 * $request_uri est utilisé
	 *
	 * @since 6.0.0
	 *
	 * @param integer $id L'ID de la société à afficher.
	 */
	public function display() {
		$request_uri     = ! empty( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : ''; // WPCS: input var ok, CSRF ok.
		$waiting_updates = get_option( '_digi_waited_updates', array() );

		$user_information = get_the_author_meta( 'digirisk_user_information_meta', get_current_user_id() );
		$auto_connect     = isset( $user_information['auto_connect'] ) ? $user_information['auto_connect'] : false;
		$ask_auto_connect = isset( $user_information['ask_auto_connect'] ) ? $user_information['ask_auto_connect'] : true;

		require PLUGIN_DIGIRISK_PATH . '/core/view/main.view.php';
	}

	/**
	 * Affiches le contenu principale de l'application.
	 *
	 * @since 7.0.0
	 *
	 * @param  integer $id L'ID de la société.
	 */
	public function display_main_container( $id = 0 ) {
		if ( 0 === $id ) {
			$society = Society_Class::g()->get_current_society();
		} else {
			$society = Society_Class::g()->show_by_type( $id );
		}

		$tab_data = Tab_Class::g()->build_tab_to_display( $society );

		require PLUGIN_DIGIRISK_PATH . '/core/view/main-content.view.php';
	}

	/**
	 * Récupères le patch note pour la version actuelle.
	 *
	 * @since 6.3.0
	 *
	 * @return array
	 */
	public function get_patch_note() {
		$patch_note_url = 'https://www.evarisk.com/wp-json/eoxia/v1/change_log/' . \eoxia\Config_Util::$init['digirisk']->version;

		$json = wp_remote_get( $patch_note_url, array(
			'headers' => array(
				'Content-Type' => 'application/json',
			),
		) );


		$result = null;

		if ( 200 === wp_remote_retrieve_response_code( $json ) ) {
			$result = json_decode( wp_remote_retrieve_body( $json ) );
		}

		$status = is_object( $result ) && ! empty( $result->numero_de_version );

		return array(
			'status'  => $status,
			'content' => $status ? $result : __( 'No update notes for this version.', 'digirisk' ),
		);
	}

	/**
	 * Ajoutes la capacité "manage_digirisk" à l'activation de DigiRisk.
	 *
	 * @since 6.0.0
	 */
	public function activation() {
		/** Set capability to administrator by default */
		$admin_role = get_role( 'administrator' );
		if ( ! $admin_role->has_cap( 'manage_digirisk' ) ) {
			$admin_role->add_cap( 'manage_digirisk' );
		}
	}

}

new Digirisk();
