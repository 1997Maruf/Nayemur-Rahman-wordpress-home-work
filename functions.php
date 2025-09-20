<?php

function myblog_theme_scripts(){
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css', array(), '1.0', 'all');
    wp_enqueue_style('tailwindcss', 'https://cdn.tailwindcss.com', array(), '1.0', 'all');
}

add_action('wp_enqueue_scripts', 'myblog_theme_scripts');



function myblog_theme_registration(){
  add_theme_support('custom-logo', array(
    'height'    => 30,
    'width'     => 80,
  ));

  register_nav_menus(array(
    'primary_menu' => __('Primary Menu', 'myblog'),
    'footer_menu_1' => __('Footer Menu 1', 'myblog'),
    'footer_menu_2' => __('Footer Menu 2', 'myblog'),
  ));

  add_theme_support('post-thumbnails');
};

add_action('after_setup_theme', 'myblog_theme_registration');





function myblog_customize_register($wp_customize){

//Hero Setting
$wp_customize -> add_section('hero_setting', array(
    'title' => __('Hero Setting', 'myblog'),
    'priority' => 90,
));
//hero title text
$wp_customize -> add_setting('hero_title', array(
    'default' => 'The Impact of Technology on
the Workplace: How
Technology is Changing',
));

$wp_customize -> add_control('hero_title', array(
   'label' => __('Hero Title', 'myblog'),
   'section' => 'hero_setting',
  ' type' => 'text'

));
 //  Hero Background  image
    $wp_customize->add_setting('hero_image', array(
        'default' => get_stylesheet_directory_uri() . '/src/img/hero-image.webp',
    ));

     $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'hero_image_control', array(
        'label'       => __('Hero Background Image', 'myblog'),
        'section'     => 'hero_setting',
        'settings'    => 'hero_image',
        'priority'    => 1,
    )));








//About Setting
$wp_customize -> add_section('about_setting', array(
    'title' => __('About Setting', 'myblog'),
    'priority' => 100,
));
//about title text
$wp_customize -> add_setting('about_title', array(
    'default' => 'About Our Blog',
));

$wp_customize -> add_control('about_title', array(
   'label' => __('About Title', 'myblog'),
   'section' => 'about_setting',
  ' type' => 'text'

));
//about description text 1
$wp_customize -> add_setting('description_text_1', array(
    'default' => 'Welcome to our technology and innovation blog, where we explore the latest trends, insights, and breakthroughs that are shaping our digital future. Our mission is to provide thoughtful analysis and practical perspectives on how technology impacts our daily lives and work environments.',
));

$wp_customize -> add_control('description_text_1', array(
   'label' => __('Description Text 1', 'myblog'),
   'section' => 'about_setting',
   'type' => 'textarea',

));
//about description text 2
$wp_customize -> add_setting('description_text_2', array(
    'default' => 'Welcome to our technology and innovation blog, where we explore the latest trends, insights, and breakthroughs that are shaping our digital future. Our mission is to provide thoughtful analysis and practical perspectives on how technology impacts our daily lives and work environments.',
));

$wp_customize -> add_control('description_text_2', array(
   'label' => __('Description Text 2', 'myblog'),
   'section' => 'about_setting',
   'type' => 'textarea',

));
//about Articles Published number
$wp_customize -> add_setting('about_articles_published_number', array(
    'default' => '500',
));

$wp_customize -> add_control('about_articles_published_number', array(
   'label' => __('Articles Published number', 'myblog'),
   'section' => 'about_setting',
   'type' => 'number',

));
//about Articles Published text
$wp_customize -> add_setting('about_articles_published_text', array(
    'default' => 'Articles Published',
));

$wp_customize -> add_control('about_articles_published_text', array(
   'label' => __('Articles Published Text', 'myblog'),
   'section' => 'about_setting',
   'type' => 'text',

));
//about Monthly Readers number
$wp_customize -> add_setting('about_monthly_readers_number', array(
    'default' => '50',
));

$wp_customize -> add_control('about_monthly_readers_number', array(
   'label' => __('Monthly Readers number', 'myblog'),
   'section' => 'about_setting',
   'type' => 'number',

));
//about Articles Published text
$wp_customize -> add_setting('about_monthly_readers_text', array(
    'default' => 'Monthly Readers text',
));

$wp_customize -> add_control('about_monthly_readers_text', array(
   'label' => __('Monthly Readers Text', 'myblog'),
   'section' => 'about_setting',
   'type' => 'text',

));
//about Expert Writers number
$wp_customize -> add_setting('about_expert-writers_number', array(
    'default' => '15',
));

$wp_customize -> add_control('about_expert-writers_number', array(
   'label' => __('Expert Writers number', 'myblog'),
   'section' => 'about_setting',
   'type' => 'number',

));
//about Expert Writers text
$wp_customize -> add_setting('about_expert-writers_text', array(
    'default' => 'Expert Writers text',
));

$wp_customize -> add_control('about_expert-writers_text', array(
   'label' => __('Monthly Readers Text', 'myblog'),
   'section' => 'about_setting',
   'type' => 'text',

));
//about button text 1
$wp_customize -> add_setting('about_about_button_text_1', array(
    'default' => 'Subscribe to Newsletter',
));

$wp_customize -> add_control('about_about_button_text_1', array(
   'label' => __('Subscribe to Newsletter', 'myblog'),
   'section' => 'about_setting',
   'type' => 'text',

));
 //  About Button link 1
    $wp_customize->add_setting('about_about_button_uri_1', array(
        'default' => '#',
    ));

    $wp_customize->add_control('about_about_button_uri_1', array(
        'label' => __('About Button 1 URL','myblog'),
        'section' => 'about_setting',
        'type' => 'url',
    ));
//about button text 2
$wp_customize -> add_setting('about_button_text_2', array(
    'default' => 'View All Articles',
));

$wp_customize -> add_control('about_button_text_2', array(
   'label' => __('About Button 2 URL', 'myblog'),
   'section' => 'about_setting',
   'type' => 'text',

));
 //  About Button link 1
    $wp_customize->add_setting('about_about_button_uri_2', array(
        'default' => '#',
    ));

    $wp_customize->add_control('about_about_button_uri_2', array(
        'label' => __('About Button 2 URL','myblog'),
        'section' => 'about_setting',
        'type' => 'url',
    ));

 //  About image
    $wp_customize->add_setting('about_image', array(
        'default' => get_stylesheet_directory_uri() . '/src/img/about-img.webp',
    ));

     $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'about_image_control', array(
        'label'       => __('About Image', 'myblog'),
        'section'     => 'about_setting',
        'settings'    => 'about_image',
        'priority'    => 1,
    )));


//about Our Mission title
$wp_customize -> add_setting('about_our_mission_title', array(
    'default' => 'Our Mission',
));

$wp_customize -> add_control('about_our_mission_title', array(
   'label' => __('Our Mission Title', 'myblog'),
   'section' => 'about_setting',
   'type' => 'text',

));
//about Our Mission description
$wp_customize -> add_setting('about_our_mission_description', array(
    'default' => 'To make complex technology topics accessible and actionable for everyone.',
));

$wp_customize -> add_control('about_our_mission_description', array(
   'label' => __('Our Mission Description', 'myblog'),
   'section' => 'about_setting',
   'type' => 'textarea',

));



//Blog Setting
$wp_customize -> add_section('blog_setting', array(
    'title' => __('Blog Setting', 'myblog'),
    'priority' => 100,
));

//Blog Title
$wp_customize -> add_setting('blog_title', array(
    'default' => 'Latest Post',
));

$wp_customize -> add_control('blog_title', array(
   'label' => __('Blog Title', 'myblog'),
   'section' => 'blog_setting',
   'type' => 'text',

));







   $wp_customize -> add_section('footer_setting', array(
     'title' => __('Footer Settings', 'myblog'),
    'priority' => 130,
   ));

//footer logo
$wp_customize -> add_setting('footer_logo');
$wp_customize -> add_control(new WP_Customize_Image_Control($wp_customize, 'footer_logo', array(
    'label' => __('Footer Logo', 'myblog'),
    'section' => 'footer_setting',
    'settings' => 'footer_logo',
)));

//footer about text
$wp_customize -> add_setting('footer_about_text', array(
    'default' =>  'Discover the latest insights, trends, and stories from our community of writers and thought leaders. Join us on a journey of knowledge and inspiration.',
));

$wp_customize -> add_control('footer_about_text', array(
    'label' => __('footer about text', 'myblog'),
    'section' => 'footer_setting',
    'type' => 'textarea',
));

//footer menu 1 title text
$wp_customize -> add_setting('footer_menu_1', array(
    'default' =>  'Quick Links',
));

$wp_customize -> add_control('footer_menu_1', array(
    'label' => __('footer menu 1 title text', 'myblog'),
    'section' => 'footer_setting',
    'type' => 'text',
));
//footer menu 2 title text
$wp_customize -> add_setting('footer_menu_2', array(
    'default' =>  'Category',
));

$wp_customize -> add_control('footer_menu_2', array(
    'label' => __('footer menu 2 title text', 'myblog'),
    'section' => 'footer_setting',
    'type' => 'text',
));
//footer Weekly promotional text
$wp_customize -> add_setting('footer_weekly_promotional__text', array(
    'default' =>  'Weekly Newsletter',
));

$wp_customize -> add_control('footer_weekly_promotional__text', array(
    'label' => __('footer Weekly promotional text', 'myblog'),
    'section' => 'footer_setting',
    'type' => 'textarea',
));

};
add_action('customize_register', 'myblog_customize_register');