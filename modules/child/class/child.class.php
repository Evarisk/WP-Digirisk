<?php
/**
 * Classe gérant les enfants (Liaison avec DigiRisk Dashboard)
 *
 * @author    Evarisk <dev@evarisk.com>
 * @copyright (c) 2006-2018 Evarisk <dev@evarisk.com>.
 *
 * @license   AGPLv3 <https://spdx.org/licenses/AGPL-3.0-or-later.html>
 *
 * @package   DigiRisk\Class
 *
 * @since     7.1.0
 */

namespace digi;

defined( 'ABSPATH' ) || exit;

/**
 * Child class.
 */
class Child_Class extends \eoxia\Singleton_Util {

	/**
	 * Construct
	 *
	 * @since 7.1.0
	 */
	protected function construct() {}

	public function generate_security_id() {
		return wp_generate_password( 24, false, false );
	}

	/**
	 * Found instance by hash.
	 *
	 * @since 7.4.0
	 *
	 * @param string $hash Hash to check.
	 *
	 * @return bool
	 */
	public function check_hash( $hash ) {
		if ( empty( $hash ) || ! is_string( $hash ) ) {
			return false;
		}

		$site_key = \eoxia\Config_Util::$init['digirisk']->child->site_parent_key;
		$sites    = get_option( $site_key, array() );

		if ( ! empty( $sites ) ) {
			foreach ( $sites as $key => $site ) {
				if ( ! empty( $site['hash'] ) && hash_equals( (string) $site['hash'], $hash ) ) {
					return true;
				}
			}
		}

		return false;
	}

	public function delete_site_by_hash( $hash ) {
		if ( empty( $hash ) || ! is_string( $hash ) ) {
			return false;
		}

		$site_key = \eoxia\Config_Util::$init['digirisk']->child->site_parent_key;
		$sites    = get_option( $site_key, array() );
		$founded  = false;
		$status   = false;

		if ( ! empty( $sites ) ) {
			foreach ( $sites as $key => $site ) {
				if ( ! empty( $site['hash'] ) && hash_equals( (string) $site['hash'], $hash ) ) {
					$founded = true;
					unset( $sites[ $key ] );
					break;
				}
			}
		}

		if ( $founded ) {
			$status = update_option( $site_key, $sites );
		}

		return $status;
	}
}

new Child_Action();
