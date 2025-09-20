<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo('name'); ?> - <?php bloginfo('description'); ?></title>
    <?php wp_head(); ?>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet"> -->
</head>
<body class="bg-white">
    <!-- Header -->
    <header class="border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <?php if(has_custom_logo()) : ?>
                        <?php the_custom_logo(); ?>
                        <?php else : ?>
                             <a href="<?php echo esc_url(home_url('/')); ?>">
                        <img src="<?php  echo get_stylesheet_directory_uri('src/img/logo.png') ?>/src/img/logo.png" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" class="h-8 w-auto">
                    </a>
                        <?php endif; ?>
                   
                </div>

                <!-- Navigation -->
                <nav class=" flex md:flex space-x-8">
                    <?php wp_nav_menu(array(
                        'theme_location' => 'primary_menu',
                        'menu_class'     => 'flex space-x-8',
                    ))
                    ?>
                  <!-- <a href="#" class="text-gray-900 hover:text-blue-600 font-medium">Home</a> -->
                     <!-- <a href="#" class="text-gray-600 hover:text-blue-600">About</a> -->
                     <!-- <a href="#" class="text-gray-600 hover:text-blue-600">Articles</a> -->
                     <!-- <a href="#" class="text-gray-600 hover:text-blue-600">Contact</a> -->
                </nav>

                <!-- Right side -->
                <div class="flex items-center space-x-4">
                    <i class="fas fa-search text-gray-600 cursor-pointer hover:text-blue-600"></i>
                    <i class="fas fa-user text-gray-600 cursor-pointer hover:text-blue-600"></i>
                    <i class="fas fa-bars text-gray-600 cursor-pointer md:hidden"></i>
                </div>
            </div>
        </div>
    </header>