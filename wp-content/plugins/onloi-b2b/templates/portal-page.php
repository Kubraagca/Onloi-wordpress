<?php
/**
 * Clean document shell for B2B portal pages.
 *
 * The corporate Elementor header/footer template intentionally is not loaded
 * here: hiding it with CSS leaves an empty layout reservation above the portal.
 *
 * @package OnloiB2B
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'onloi-b2b-page' ); ?>>
<?php wp_body_open(); ?>
<main id="content" class="onloi-b2b-document">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</main>
<?php wp_footer(); ?>
</body>
</html>
