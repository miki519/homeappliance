<?php
/**
 * Plugin Name: 大台北日昇家電 - 產品 CPT
 * Description: 註冊「產品」自訂文章類型，供 Astro 前台透過 REST API 讀取。
 */

add_action('init', function () {
    register_post_type('product', [
        'labels' => [
            'name'          => '產品',
            'singular_name' => '產品',
            'add_new'       => '新增產品',
            'add_new_item'  => '新增產品',
            'edit_item'     => '編輯產品',
            'all_items'     => '所有產品',
            'menu_name'     => '產品',
        ],
        'public'       => true,
        'show_in_rest' => true,        // 開啟 REST API
        'rest_base'    => 'products',  // /wp/v2/products
        'menu_icon'    => 'dashicons-products',
        'menu_position'=> 5,
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'has_archive'  => false,
    ]);

    register_post_type('case', [
        'labels' => [
            'name'          => '成功案例',
            'singular_name' => '案例',
            'add_new'       => '新增案例',
            'add_new_item'  => '新增案例',
            'edit_item'     => '編輯案例',
            'all_items'     => '所有案例',
            'menu_name'     => '成功案例',
        ],
        'public'       => true,
        'show_in_rest' => true,        // 開啟 REST API
        'rest_base'    => 'cases',     // /wp/v2/cases
        'menu_icon'    => 'dashicons-portfolio',
        'menu_position'=> 6,
        'supports'     => ['title', 'editor', 'thumbnail'],
        'has_archive'  => false,
    ]);
});

// 讓 REST 直接回傳特色圖片網址，前台一次取得不用二次查詢
add_action('rest_api_init', function () {
    register_rest_field(['product', 'post', 'case'], 'featured_image_url', [
        'get_callback' => function ($post) {
            $thumb_id = get_post_thumbnail_id($post['id']);
            if (!$thumb_id) return '';
            return wp_get_attachment_image_url($thumb_id, 'large') ?: '';
        },
    ]);
});

// ACF Local JSON：欄位群組自動存成 JSON 並版控，換環境自動同步
add_filter('acf/settings/save_json', fn () => __DIR__ . '/acf-json');
add_filter('acf/settings/load_json', function ($paths) {
    $paths[] = __DIR__ . '/acf-json';
    return $paths;
});
