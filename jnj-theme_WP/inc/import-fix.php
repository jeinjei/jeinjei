<?php
/**
 * 동행의 기록 가져오기(WXR) 보조
 * 1) 가져오는 동안 제목·본문의 따옴표 앞에 역슬래시(\)가 붙는 문제를 막습니다.
 * 2) 도구 → "소식 가져오기 정리" 버튼: 이미 들어온 글의 역슬래시 제거, 중복 글 휴지통 이동, 빠진 대표 이미지 연결
 *
 * @package jnj-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jnj_strip_quote_slashes( $s ) {
	return str_replace( array( "\\'", '\\"' ), array( "'", '"' ), (string) $s );
}

/** 가져오기 중에만 동작 */
function jnj_import_unslash( $data ) {
	if ( ( ( defined( 'WP_IMPORTING' ) && WP_IMPORTING ) || ! empty( $GLOBALS['jnj_fixing'] ) ) && isset( $data['post_type'] ) && 'post' === $data['post_type'] ) {
		$data['post_title']   = jnj_strip_quote_slashes( $data['post_title'] );
		$data['post_content'] = jnj_strip_quote_slashes( $data['post_content'] );
	}
	return $data;
}
add_filter( 'wp_insert_post_data', 'jnj_import_unslash', 99 );

function jnj_import_fix_menu() {
	add_management_page( '소식 가져오기 정리', '소식 가져오기 정리', 'manage_options', 'jnj-import-fix', 'jnj_import_fix_page' );
}
add_action( 'admin_menu', 'jnj_import_fix_menu' );

function jnj_import_fix_run() {
	global $wpdb;
	$GLOBALS['jnj_fixing'] = true;
	$log   = array();
	$posts = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'meta_key'       => '_jnj_import_id', // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'        => 'ID',
			'order'          => 'ASC',
		)
	);

	// 1) 같은 소식이 두 번 들어온 경우: 대표 이미지가 있는 글을 남기고 나머지는 휴지통
	$groups = array();
	foreach ( $posts as $p ) {
		$groups[ get_post_meta( $p->ID, '_jnj_import_id', true ) ][] = $p;
	}
	$keep = array();
	foreach ( $groups as $iid => $list ) {
		usort(
			$list,
			function ( $a, $b ) {
				$ta = has_post_thumbnail( $a ) ? 0 : 1;
				$tb = has_post_thumbnail( $b ) ? 0 : 1;
				return $ta === $tb ? $a->ID - $b->ID : $ta - $tb;
			}
		);
		$keep[ $iid ] = array_shift( $list );
		foreach ( $list as $dup ) {
			wp_trash_post( $dup->ID );
			$log[] = "중복 글 휴지통 이동: {$iid} (#{$dup->ID})";
		}
	}

	foreach ( $keep as $iid => $p ) {
		$p      = get_post( $p->ID );
		$update = array( 'ID' => $p->ID );

		// 2) 역슬래시 제거
		$title   = jnj_strip_quote_slashes( $p->post_title );
		$content = jnj_strip_quote_slashes( $p->post_content );
		if ( $title !== $p->post_title ) {
			$update['post_title'] = $title;
		}
		if ( $content !== $p->post_content ) {
			$update['post_content'] = $content;
		}

		// 중복 정리로 붙은 "-2" 주소를 원래 주소로
		$want = sanitize_title( $title );
		if ( $want && $p->post_name !== $want && 0 === strpos( $p->post_name, $want . '-' ) ) {
			$update['post_name'] = wp_unique_post_slug( $want, $p->ID, $p->post_status, 'post', 0 );
		}

		if ( count( $update ) > 1 ) {
			wp_update_post( wp_slash( $update ) );
			$log[] = "글 고침: {$iid} " . implode( ', ', array_diff( array_keys( $update ), array( 'ID' ) ) );
		}

		// 3) 대표 이미지 연결 (첨부 이름 nXXX-01)
		if ( ! has_post_thumbnail( $p->ID ) ) {
			$aid = (int) $wpdb->get_var( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'attachment' AND post_title = %s ORDER BY ID ASC LIMIT 1", $iid . '-01' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			if ( $aid ) {
				set_post_thumbnail( $p->ID, $aid );
				$log[] = "대표 이미지 연결: {$iid}";
			}
		}

		// 4) 본문 사진 주소 고치기
		jnj_fix_body_images( $p->ID, $iid, $log );
	}
	$log[] = '가져온 소식: ' . count( $keep ) . '건';
	return $log;
}

/** 주소가 깨진 본문 사진인지 (가져오기 때 주소가 여러 번 이어 붙은 경우 등) */
function jnj_is_broken_img_src( $src ) {
	return substr_count( $src, 'wp-content/uploads/' ) > 1
		|| false !== strpos( $src, 'images/news/' )
		|| false !== strpos( $src, 'mycafe24.com' );
}

/**
 * 가져온 소식의 본문 사진은 원본의 2번째 사진부터 순서대로 들어 있습니다.
 * k번째 본문 사진 = 첨부 이름 nXXX-(k+1). 첨부가 없으면 정적 사이트 원본에서 다시 내려받습니다.
 */
function jnj_fix_body_images( $pid, $iid, &$log ) {
	global $wpdb;
	$p = get_post( $pid );
	if ( ! $p || ! preg_match( '/^n\d{3}$/', (string) $iid ) || false === strpos( $p->post_content, '<img' ) ) {
		return;
	}
	$pos     = 0;
	$fixed   = 0;
	$missing = array();
	$content = preg_replace_callback(
		'/<img([^>]*?)\ssrc="([^"]*)"/',
		function ( $m ) use ( $pid, $iid, &$pos, &$fixed, &$missing, $wpdb ) {
			$pos++;
			if ( ! jnj_is_broken_img_src( $m[2] ) ) {
				return $m[0];
			}
			$name = sprintf( '%s-%02d', $iid, $pos + 1 );
			$aid  = (int) $wpdb->get_var( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'attachment' AND post_title = %s ORDER BY ID ASC LIMIT 1", $name ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			if ( ! $aid ) {
				require_once ABSPATH . 'wp-admin/includes/media.php';
				require_once ABSPATH . 'wp-admin/includes/file.php';
				require_once ABSPATH . 'wp-admin/includes/image.php';
				$src = sprintf( 'https://ohhanil.github.io/jeinjei/images/news/%s/%02d.jpg', $iid, $pos + 1 );
				$aid = media_sideload_image( $src, $pid, $name, 'id' );
				if ( is_wp_error( $aid ) ) {
					$missing[] = $name;
					return $m[0];
				}
				wp_update_post( array( 'ID' => $aid, 'post_title' => $name ) );
			}
			$url = wp_get_attachment_url( $aid );
			if ( ! $url ) {
				$missing[] = $name;
				return $m[0];
			}
			$fixed++;
			return '<img' . $m[1] . ' src="' . esc_url( $url ) . '"';
		},
		$p->post_content
	);
	if ( $fixed && $content !== $p->post_content ) {
		wp_update_post( wp_slash( array( 'ID' => $pid, 'post_content' => $content ) ) );
		$log[] = "본문 사진 주소 고침: {$iid} ({$fixed}장)";
	}
	if ( $missing ) {
		$log[] = "본문 사진을 찾지 못함: {$iid} (" . implode( ', ', $missing ) . ')';
	}
}

function jnj_import_fix_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$log = null;
	if ( isset( $_POST['jnj_fix'] ) && check_admin_referer( 'jnj_import_fix' ) ) {
		$log = jnj_import_fix_run();
	}
	echo '<div class="wrap"><h1>소식 가져오기 정리</h1>';
	echo '<p>가져온 소식 글의 따옴표 앞 역슬래시(\\)를 지우고, 두 번 들어온 글은 휴지통으로 옮기고, 빠진 대표 이미지를 연결하고, 주소가 깨진 본문 사진을 고칩니다. 여러 번 눌러도 안전합니다.</p>';
	echo '<form method="post">';
	wp_nonce_field( 'jnj_import_fix' );
	echo '<p><button class="button button-primary" name="jnj_fix" value="1">정리 실행</button></p></form>';
	if ( null !== $log ) {
		echo '<h2>결과</h2><ul style="list-style:disc;padding-left:20px">';
		foreach ( $log as $line ) {
			echo '<li>' . esc_html( $line ) . '</li>';
		}
		echo '</ul>';
	}
	echo '</div>';
}
