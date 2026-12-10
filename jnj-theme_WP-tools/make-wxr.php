<?php
/**
 * 동행의 기록 101건 → 워드프레스 가져오기(WXR) 파일 만들기
 * 사진은 GitHub Pages 주소에서 내려받도록 연결 (도구 → 가져오기 → WordPress, "첨부 파일 다운로드" 체크)
 * 사용: php make-wxr.php /path/to/local-wp /path/to/project [파일당 글 수] [파일당 사진 최대] [시작 번호(n022 → 22)] [파일 이름 앞부분]
 */
if ( PHP_SAPI !== 'cli' ) { exit; }
[ , $jnj_wp_path, $project ] = $argv;
$per  = (int) ( $argv[3] ?? 20 );
define( 'WP_USE_THEMES', false );
require rtrim( $jnj_wp_path, '/' ) . '/wp-load.php';

$base = 'https://ohhanil.github.io/jeinjei/';
$js   = file_get_contents( "$project/js/seed.js" );
$json = substr( $js, strpos( $js, 'news:' ) + 5 );
$json = substr( $json, 0, strrpos( $json, 'notice:' ) );
$news = array_reverse( json_decode( rtrim( trim( $json ), ',' ), true ) ); // 오래된 글부터

$cdata = function ( $s ) { return '<![CDATA[' . str_replace( ']]>', ']]]]><![CDATA[>', $s ) . ']]>'; };
$cats  = array();
foreach ( jnj_news_categories() as $name ) {
	$t = get_term_by( 'name', $name, 'category' );
	$cats[ $name ] = $t ? $t->slug : sanitize_title( $name );
}

$out_dir = "$project/jnj-theme_WP-tools/upload";
$max_photos = (int) ( $argv[4] ?? 0 );
$from       = (int) ( $argv[5] ?? 1 );
$prefix     = $argv[6] ?? 'jnj-news';
$news       = array_values( array_filter( $news, function ( $n ) use ( $from ) { return (int) substr( $n['id'], 1 ) >= $from; } ) );
$files      = array();
$cur        = array();
$cur_photos = 0;
foreach ( $news as $n ) {
	$c = count( $n['images'] );
	if ( $cur && ( count( $cur ) >= $per || ( $max_photos && $cur_photos + $c > $max_photos ) ) ) {
		$files[]    = $cur;
		$cur        = array();
		$cur_photos = 0;
	}
	$cur[]       = $n;
	$cur_photos += $c;
}
if ( $cur ) {
	$files[] = $cur;
}
foreach ( $files as $fi => $chunk ) {
	$x  = '<?xml version="1.0" encoding="UTF-8" ?>' . "\n";
	$x .= '<rss version="2.0" xmlns:excerpt="http://wordpress.org/export/1.2/excerpt/" xmlns:content="http://purl.org/rss/1.0/modules/content/" xmlns:wfw="http://wellformedweb.org/CommentAPI/" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:wp="http://wordpress.org/export/1.2/">' . "\n<channel>\n";
	$x .= "<title>제이앤제이(J&amp;J)</title>\n<link>{$base}</link>\n<description></description>\n<language>ko-KR</language>\n<wp:wxr_version>1.2</wp:wxr_version>\n<wp:base_site_url>{$base}</wp:base_site_url>\n<wp:base_blog_url>{$base}</wp:base_blog_url>\n";
	$x .= "<wp:author><wp:author_id>1</wp:author_id><wp:author_login>{$cdata('jnj')}</wp:author_login><wp:author_email>{$cdata('')}</wp:author_email><wp:author_display_name>{$cdata('제이앤제이')}</wp:author_display_name><wp:author_first_name>{$cdata('')}</wp:author_first_name><wp:author_last_name>{$cdata('')}</wp:author_last_name></wp:author>\n";
	$i = 1;
	foreach ( $cats as $name => $slug ) {
		$x .= "<wp:category><wp:term_id>{$i}</wp:term_id><wp:category_nicename>{$cdata($slug)}</wp:category_nicename><wp:category_parent>{$cdata('')}</wp:category_parent><wp:cat_name>{$cdata($name)}</wp:cat_name></wp:category>\n";
		$i++;
	}
	foreach ( $chunk as $n ) {
		$no   = (int) substr( $n['id'], 1 );
		$pid  = 10000 + $no;
		$date = sprintf( '%s %02d:%02d:00', $n['date'], 9 + intdiv( $no % 600, 60 ), $no % 60 );
		$content = trim( $n['content'] );
		$atts    = array();
		foreach ( $n['images'] as $k => $rel ) {
			$aid    = 20000 + $no * 100 + $k + 1;
			$url    = $base . $rel;
			$atts[] = array( $aid, $url, "{$n['id']}-" . sprintf( '%02d', $k + 1 ) );
			if ( $k > 0 ) {
				$content .= "\n\n" . '<figure class="wp-block-image size-full"><img src="' . $url . '" alt=""/></figure>';
			}
		}
		$slug = sanitize_title( $n['title'] );
		$x .= "<item>\n<title>{$cdata($n['title'])}</title>\n<link>{$base}</link>\n<pubDate>" . gmdate( 'D, d M Y H:i:s +0000', strtotime( $date ) - 9 * 3600 ) . "</pubDate>\n<dc:creator>{$cdata('jnj')}</dc:creator>\n<guid isPermaLink=\"false\">{$base}news.html?id={$n['id']}</guid>\n<description></description>\n";
		$x .= "<content:encoded>{$cdata($content)}</content:encoded>\n<excerpt:encoded>{$cdata('')}</excerpt:encoded>\n";
		$x .= "<wp:post_id>{$pid}</wp:post_id>\n<wp:post_date>{$cdata($date)}</wp:post_date>\n<wp:post_date_gmt>{$cdata(gmdate('Y-m-d H:i:s', strtotime($date) - 9 * 3600))}</wp:post_date_gmt>\n<wp:comment_status>{$cdata('closed')}</wp:comment_status>\n<wp:ping_status>{$cdata('closed')}</wp:ping_status>\n<wp:post_name>{$cdata($slug)}</wp:post_name>\n<wp:status>{$cdata('publish')}</wp:status>\n<wp:post_parent>0</wp:post_parent>\n<wp:menu_order>0</wp:menu_order>\n<wp:post_type>{$cdata('post')}</wp:post_type>\n<wp:post_password>{$cdata('')}</wp:post_password>\n<wp:is_sticky>0</wp:is_sticky>\n";
		$x .= "<category domain=\"category\" nicename=\"{$cats[$n['category']]}\">{$cdata($n['category'])}</category>\n";
		$x .= "<wp:postmeta><wp:meta_key>{$cdata('_jnj_import_id')}</wp:meta_key><wp:meta_value>{$cdata($n['id'])}</wp:meta_value></wp:postmeta>\n";
		if ( $atts ) {
			$x .= "<wp:postmeta><wp:meta_key>{$cdata('_thumbnail_id')}</wp:meta_key><wp:meta_value>{$cdata((string) $atts[0][0])}</wp:meta_value></wp:postmeta>\n";
		}
		$x .= "</item>\n";
		foreach ( $atts as [ $aid, $url, $name ] ) {
			$x .= "<item>\n<title>{$cdata($name)}</title>\n<link>{$url}</link>\n<pubDate>" . gmdate( 'D, d M Y H:i:s +0000', strtotime( $date ) - 9 * 3600 ) . "</pubDate>\n<dc:creator>{$cdata('jnj')}</dc:creator>\n<guid isPermaLink=\"false\">{$url}</guid>\n<description></description>\n<content:encoded>{$cdata('')}</content:encoded>\n<excerpt:encoded>{$cdata('')}</excerpt:encoded>\n";
			$x .= "<wp:post_id>{$aid}</wp:post_id>\n<wp:post_date>{$cdata($date)}</wp:post_date>\n<wp:post_date_gmt>{$cdata(gmdate('Y-m-d H:i:s', strtotime($date) - 9 * 3600))}</wp:post_date_gmt>\n<wp:comment_status>{$cdata('closed')}</wp:comment_status>\n<wp:ping_status>{$cdata('closed')}</wp:ping_status>\n<wp:post_name>{$cdata($name)}</wp:post_name>\n<wp:status>{$cdata('inherit')}</wp:status>\n<wp:post_parent>{$pid}</wp:post_parent>\n<wp:menu_order>0</wp:menu_order>\n<wp:post_type>{$cdata('attachment')}</wp:post_type>\n<wp:post_password>{$cdata('')}</wp:post_password>\n<wp:is_sticky>0</wp:is_sticky>\n<wp:attachment_url>{$cdata($url)}</wp:attachment_url>\n</item>\n";
		}
	}
	$x .= "</channel>\n</rss>\n";
	$f = sprintf( '%s/%s-%02d-of-%02d.xml', $out_dir, $prefix, $fi + 1, count( $files ) );
	file_put_contents( $f, $x );
	echo basename( $f ), ': 글 ', count( $chunk ), '건 (', $chunk[0]['id'], '~', end( $chunk )['id'], '), 사진 ', array_sum( array_map( function ( $n ) { return count( $n['images'] ); }, $chunk ) ), "장\n";
}
