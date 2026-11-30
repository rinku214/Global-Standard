<?php

function my_setup()
{
  add_theme_support('post-thumbnails');
  add_theme_support('automatic-feed-links');
  add_theme_support('title-tag');
  add_theme_support('html5', array('comment-list', 'comment-form', 'search-form', 'gallery', 'caption', 'style', 'script'));
}
add_action("after_setup_theme", "my_setup");

function my_theme_scripts()
{

  // Google Fonts
  wp_enqueue_style(
    'google-fonts',
    'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@100..900&family=Fira+Sans:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap',
    array(),
    null
  );

  // reset.css
  wp_enqueue_style(
    'reset',
    get_template_directory_uri() . '/css/reset.css',
    array(),
    filemtime(get_theme_file_path() . '/css/reset.css'),
    'all'
  );

  // CSS
  wp_enqueue_style(
    'main-style',
    get_template_directory_uri() . '/css/style.css',
    array(),
    filemtime(get_template_directory() . '/css/style.css')
  );

  // view.css
  wp_enqueue_style(
    'view',
    get_template_directory_uri() . '/css/view.css',
    array(),
    filemtime(get_template_directory() . '/css/view.css')
  );

  //共通 JS
  wp_enqueue_script(
    'main-js',
    get_template_directory_uri() . '/js/script.js',
    array('jquery'),
    filemtime(get_theme_file_path('/js/script.js')),
    true
  );
}

add_action('wp_enqueue_scripts', 'my_theme_scripts');

//投稿順
function change_old( $query ) {
  if (
    !is_admin() &&
    $query->is_main_query() &&
    (
      $query->get('post_type') === 'post' ||
      $query->get('post_type') === '導入事例'
    )
  ) {
    $query->set('orderby', 'date');
    $query->set('order', 'ASC');
  }
}
add_action( 'pre_get_posts', 'change_old' );

function change_news_category_order( $query ) {
  if (
    !is_admin() &&
    $query->is_main_query() &&
    is_category()
  ) {
    $query->set( 'orderby', 'date' );
    $query->set( 'order', 'ASC' ); // 古い → 新しい
  }
}
add_action( 'pre_get_posts', 'change_news_category_order' );


//導入事例
function register_works_post_type()
{
  register_post_type('works', [
    'label' => '導入事例',
    'public' => true,
    'has_archive' => true,
    'rewrite' => [
      'slug' => 'case'
    ],
    'menu_position' => 5,
    'supports' => ['title', 'editor', 'thumbnail'],
  ]);
}
add_action('init', 'register_works_post_type');

// 研修コース（カスタムタクソノミー）
function register_training_course_taxonomy()
{
  register_taxonomy(
    'training_course',
    'works',
    [
      'label' => '研修コース',
      'public' => true,
      'hierarchical' => true, // カテゴリー型
      'show_admin_column' => true,
      'rewrite' => ['slug' => 'training-course'],
    ]
  );
}
add_action('init', 'register_training_course_taxonomy');

add_action('wp_footer', function () {
?>
  <script>
    document.addEventListener('wpcf7mailsent', function(event) {
      location.href = '/download-thanks/';
    }, false);
  </script>
<?php
});

add_action('wp_footer', function () {
?>
  <script>
    document.addEventListener('wpcf7mailsent', function(event) {
      location.href = '/contact-thanks/';
    }, false);
  </script>
<?php
});
