<?php
namespace OnloiB2B\Support;

defined( 'ABSPATH' ) || exit;

final class ExternalIO {
	public static function allowed(): bool {
		return defined( 'ONLOI_B2B_ALLOW_EXTERNAL_IO' ) && ONLOI_B2B_ALLOW_EXTERNAL_IO;
	}
}
