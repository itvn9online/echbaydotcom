<?php

// set giãn cách xóa cache nếu chưa có
if (!isset($_GET['time_auto_cleanup_cache'])) {
	$_GET['time_auto_cleanup_cache'] = 30;
}
//print_r( $_GET ); exit();
//echo EB_THEME_CACHE . '<br>' . PHP_EOL;
//echo rtrim(EB_THEME_CACHE, '/') . '_m/' . '<br>' . PHP_EOL;
//die(__FILE__ . ':' . __LINE__);


$strCacheFilter = 'cleanup_cache';
$check_Cleanup_cache = _eb_get_static_html($strCacheFilter, '', '', $_GET['time_auto_cleanup_cache']);
if ($check_Cleanup_cache == false) {
	// cache riêng tư (ngoài ABSPATH) và cache public (css, js), mỗi loại có bản cho desktop (_) và mobile (_m)
	$arr_dir_cleanup_cache = [];
	foreach ([EB_THEME_CACHE, EB_THEME_PUBLIC_CACHE] as $v) {
		foreach (['_', '_m'] as $v2) {
			$v2 = dirname($v) . '/' . $v2 . '/';
			if (is_dir($v2)) {
				$arr_dir_cleanup_cache[] = $v2;
			}
		}
	}

	// nếu có lệnh xóa cache -> xóa luôn cả thư mục noclean
	if (isset($_GET['tab'])) {
		foreach ($arr_dir_cleanup_cache as $v) {
			_eb_remove_ebcache_content($v, 0, true);
		}
	}
	// còn xóa định kỳ thì thôi
	else {
		foreach ($arr_dir_cleanup_cache as $v) {
			_eb_remove_ebcache_content($v);
		}
		_eb_log_user('Cleanup cache (auto after ' . $_GET['time_auto_cleanup_cache'] . 's): ' . $_SERVER['REQUEST_URI']);
	}

	// ép lưu cache
	_eb_get_static_html($strCacheFilter, date('r', date_time), '', $_GET['time_auto_cleanup_cache']);


	// in thông báo nếu là xóa cache thủ công
	if (isset($_GET['tab'])) {
		//		echo '<p>Xóa bộ nhớ tạm thành công!</p>';

		_eb_alert('Xóa bộ nhớ tạm thành công!');
	}
} else {
	if (isset($_GET['tab'])) {
		_eb_alert('Giãn cách mỗi lần xóa tối thiểu là ' . $_GET['time_auto_cleanup_cache'] . ' giây!');
	}
}
//exit();
