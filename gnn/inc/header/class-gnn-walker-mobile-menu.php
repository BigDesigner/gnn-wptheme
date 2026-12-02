<?php
/**
 * Mobile navigation uses the same featured cards and badges as desktop.
 *
 * @package GNN
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Mobile menu walker with accordion branches.
 */
class GNN_Walker_Mobile_Menu extends GNN_Walker_Nav_Menu {
	/**
	 * Give mega headings their own accordion controls.
	 *
	 * @var bool
	 */
	protected $accordion = true;
}
