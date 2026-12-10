<?php
/**
 * 동행의 기록 101건을 워드프레스 글로 가져오기 (한 번만 실행, 다시 실행해도 중복 생성 안 됨)
 * 사용: php import-news.php /path/to/wp  /path/to/project
 *   - 글 데이터: 프로젝트/js/seed.js
 *   - 사진: 프로젝트/images/news/n번호/
 */
if ( PHP_SAPI !== 'cli' ) { exit; }
[ , $jnj_wp_path, $project ] = $argv;
define( 'WP_USE_THEMES', false );
require rtrim( $jnj_wp_path, '/' ) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

// seed.js → JSON
$js   = file_get_contents( "$project/js/seed.js" );
$json = substr( $js, strpos( $js, 'news:' ) + 5 );
$json = substr( $json, 0, strrpos( $json, 'notice:' ) );
$news = json_decode( rtrim( trim( $json ), ',' ), true );
if ( ! $news ) { exit( "seed.js를 읽지 못했습니다\n" ); }

$admin = get_users( array( 'role' => 'administrator', 'number' => 1 ) );
wp_set_current_user( $admin ? $admin[0]->ID : 1 );

function jnj_import_image( $path, $post_id ) {
	$tmp = wp_tempnam( basename( $path ) );
	copy( $path, $tmp );
	$id = media_handle_sideload( array( 'name' => basename( dirname( $path ) ) . '-' . basename( $path ), 'tmp_name' => $tmp ), $post_id );
	return is_wp_error( $id ) ? 0 : $id;
}

$made = 0;
foreach ( array_reverse( $news ) as $n ) {
	$exists = get_posts( array( 'post_type' => 'post', 'post_status' => 'any', 'meta_key' => '_jnj_import_id', 'meta_value' => $n['id'], 'numberposts' => 1 ) );
	if ( $exists ) { continue; }

	$term = term_exists( $n['category'], 'category' ) ?: wp_insert_term( $n['category'], 'category' );
	$cat  = is_array( $term ) ? (int) $term['term_id'] : (int) $term;

	// 같은 날짜 글은 번호 순서대로 정렬되도록 시각을 다르게
	$no      = (int) substr( $n['id'], 1 );
	$post_id = wp_insert_post( array(
		'post_title'    => $n['title'],
		'post_content'  => '',
		'post_status'   => 'publish',
		'post_date'     => sprintf( '%s %02d:%02d:00', $n['date'], 9 + intdiv( $no % 600, 60 ), $no % 60 ),
		'post_category' => array( $cat ),
	) );
	update_post_meta( $post_id, '_jnj_import_id', $n['id'] );

	$content = trim( $n['content'] );
	foreach ( $n['images'] as $i => $rel ) {
		$att = jnj_import_image( "$project/$rel", $post_id );
		if ( ! $att ) { echo "사진 실패: $rel\n"; continue; }
		if ( 0 === $i ) {
			set_post_thumbnail( $post_id, $att ); // 대표 사진 = 첫 사진
		} else {
			$content .= "\n\n" . '<figure class="wp-block-image size-full"><img src="' . esc_url( wp_get_attachment_url( $att ) ) . '" alt="" class="wp-image-' . $att . '"/></figure>';
		}
	}
	wp_update_post( array( 'ID' => $post_id, 'post_content' => $content ) );
	$made++;
	echo "{$n['id']} {$n['title']}\n";
}
echo "새로 만든 글: {$made}건\n";
