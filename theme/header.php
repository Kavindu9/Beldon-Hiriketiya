<?php
/**
 * The header for our theme
 *
 * This is the template that displays the `head` element and everything up
 * until the `#content` element.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Beldon-lk
 */

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

	<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

	<?php wp_head(); ?>

	<style type="text/tailwindcss">
		@theme {
			 /* --font-herotitle: "Bodoni-moda", "sans-serif"; */
			--font-title: "GTSuperDisplay", "sans-serif";
			--font-body: "CerebriSansPro", "sans-serif"; 

			--color-fade-yellow-50: #ffe3a4;
			--color-fade-yellow-100: #f1d384;
			--color-fade-yellow-200: #f6da40;
			--color-fade-yellow-300: #fff7e8
			--color-dark-blue: #047F8A;

		}

	</style>

<style>

	.box-shadow-3d-right {
  height: 600px;
  width: 600px;
    box-shadow: 31px 31px 8px #999,
                32px 32px 8px #999,
                33px 33px 8px #999,
                34px 34px 8px #999,
                35px 35px 8px #999,
                36px 36px 8px #999;
}

	.box-shadow-3d-left {
  height: 600px;
  width: 600px;
    box-shadow: -31px 25px 8px #999,
                -32px 26px 8px #999,
                -33px 27px 8px #999,
                -34px 28px 8px #999,
                -35px 29px 8px #999,
                -36px 30px 8px #999;
}

		.pros li{
            list-style-type: disc;
            list-style-position: inside;
        }

</style>

</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<div id="page">
	<a href="#content" class="sr-only"><?php esc_html_e( 'Skip to content', 'beldon-lk' ); ?></a>

	<?php get_template_part( 'template-parts/layout/header', 'content' ); ?>




<div id="content">
