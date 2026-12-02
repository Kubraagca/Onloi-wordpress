<?php
namespace OnloiB2B\Infrastructure;

defined( 'ABSPATH' ) || exit;

final class Activator {
	public static function activate(): void {
		( new Installer() )->install();
		flush_rewrite_rules();
	}
}
