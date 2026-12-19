<?php
/**
 * Gestion de l'export des données de DigiRisk.
 *
 * @author Evarisk <dev@evarisk.com>
 * @since 6.1.9
 * @version 6.4.1
 * @copyright 2015-2017
 * @package DigiRisk
 */

namespace digi;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Gestion de l'export des données de DigiRisk.
 */
class Export_Action {

	/**
	 * Initialise l'action 'wp_ajax_digi_export_data'
	 *
	 * @since 6.1.9
	 * @version 6.4.1
	 */
	public function __construct() {
		add_action( 'wp_ajax_digi_export_data', array( $this, 'callback_export_data' ) );
		add_action( 'wp_ajax_digi_export_tree_data', array( $this, 'callback_export_tree_data' ) );
		add_action( 'wp_ajax_digi_export_risks_data', array( $this, 'callback_export_risks_data' ) );
		add_action( 'wp_ajax_digi_export_risksigns_data', array( $this, 'callback_export_risksigns_data' ) );
		add_action( 'wp_ajax_digi_export_global_data', array( $this, 'callback_export_global_data' ) );
	}

	/**
	 * Fonction de rappel pour l'export des données
	 *
	 * @since 6.1.9
	 * @version 6.1.9
	 */
	public function callback_export_data() {
		check_ajax_referer( 'digi_export_data' );

		if ( ! current_user_can( 'manage_digirisk' ) && ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error();
		}

		$response = Export_Class::g()->exec();

		wp_send_json_success( $response );
	}

	/**
	 * Fonction de rappel pour l'export des données
	 *
	 * @since 6.1.9
	 * @version 6.1.9
	 */
	public function callback_export_tree_data() {
		check_ajax_referer( 'digi_export_tree_data' );

		if ( ! current_user_can( 'manage_digirisk' ) && ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error();
		}

		$response = Export_Class::g()->exec_tree();

		wp_send_json_success( $response );
	}

	/**
	 * Fonction de rappel pour l'export des données
	 *
	 * @since 6.1.9
	 * @version 6.1.9
	 */
	public function callback_export_risks_data() {
		check_ajax_referer( 'digi_export_risks_data' );

		if ( ! current_user_can( 'manage_digirisk' ) && ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error();
		}

		$response = Export_Class::g()->exec_risks();

		wp_send_json_success( $response );
	}

	/**
	 * Fonction de rappel pour l'export des données des signalisations
	 *
	 * @since 7.7.5
	 * @version 7.7.5
	 */
	public function callback_export_risksigns_data() {
		check_ajax_referer( 'digi_export_risksigns_data' );

		if ( ! current_user_can( 'manage_digirisk' ) && ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error();
		}

		$response = Export_Class::g()->exec_risksigns();

		wp_send_json_success( $response );
	}

	/**
	 * Fonction de rappel pour l'export des données des signalisations
	 *
	 * @since 7.7.5
	 * @version 7.7.5
	 */
	public function callback_export_global_data() {
		check_ajax_referer( 'digi_export_global_data' );

		if ( ! current_user_can( 'manage_digirisk' ) && ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error();
		}

		$response = Export_Class::g()->exec_global();

		wp_send_json_success( $response );
	}
}

new export_action();
