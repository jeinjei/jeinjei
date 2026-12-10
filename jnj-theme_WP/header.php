<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?> data-page="<?php echo esc_attr( jnj_page_key() ); ?>">
<?php wp_body_open(); ?>
<?php /* 상단 메뉴·모바일 메뉴·아이콘은 assets/js/layout.js가 그립니다 */ ?>
