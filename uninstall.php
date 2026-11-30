<?php
/**
 * Runs when the plugin is deleted from the Plugins screen. Removes the one
 * thing the plugin keeps: which aqui account the site was connected to.
 *
 * @package AquiDesignTool
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'aquidt_connection' );
delete_transient( 'aquidt_just_activated' );
