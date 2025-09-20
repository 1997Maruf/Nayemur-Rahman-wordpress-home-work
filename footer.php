 <footer class="bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid md:grid-cols-2 lg:grid-cols-5 gap-8">
                <!-- About Section -->
                <div class="lg:col-span-2">
                    <div class="flex items-center mb-4">
                        <?php if(get_theme_mod('footer_logo')): ?>
                            <img src="<?php echo esc_url(get_theme_mod('footer_logo')); ?>" alt="<?php bloginfo('name'); ?>" class="h-8">
                        <?php endif; ?>
                    </div>
                    <?php if(get_theme_mod('footer_about_text')): ?>
                    <p class="text-gray-400 mb-6 leading-relaxed">
                        <?php echo esc_html(get_theme_mod('footer_about_text')); ?>
                    </p>
                    <?php endif;?>
                    <!-- <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <div class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-600 transition-colors">
                                <i class="fab fa-facebook-f text-sm"></i>
                            </div>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <div class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-600 transition-colors">
                                <i class="fab fa-twitter text-sm"></i>
                            </div>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <div class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-600 transition-colors">
                                <i class="fab fa-linkedin-in text-sm"></i>
                            </div>
                        </a>
                    </div> -->
                </div>

                <!-- Quick Links -->
                <div>
                    <?php if(get_theme_mod('footer_menu_1')): ?>
                    <h3 class="font-semibold mb-4"><?php echo esc_html(get_theme_mod('footer_menu_1')); ?></h3>
                    <?php endif; ?>
                    <ul class="space-y-2">
                        <?php wp_nav_menu(array(
                            'theme_location' => 'footer_menu_1',
                            'menu_class'     => 'space-y-2 text-gray-400 hover:text-white transition-colors',
                        ))
                        ?>
                        <!-- // <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Home</a></li>
                        // <li><a href="#" class="text-gray-400 hover:text-white transition-colors">About</a></li>
                        // <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Blog</a></li>
                        
       
                        // <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Contact</a></li> -->
                    </ul>
                </div>

                <!-- Category -->
                <div>
                    <?php if(get_theme_mod('footer_menu_2')): ?>
                    <h3 class="font-semibold mb-4"><?php echo esc_html(get_theme_mod('footer_menu_2')); ?></h3>
                    <?php endif; ?>
                    <ul class="space-y-2">
                        <?php 
                         wp_nav_menu(array(
                            'theme_location' => 'footer_menu_2',
                            'menu_class'     => 'space-y-2 text-gray-400 hover:text-white transition-colors',
                         ))
                        ?>
                        <!-- <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Lifestyle</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Technology</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Travel</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Business</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Economy</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Sports</a></li> -->
                    </ul>
                </div>

                <!-- Newsletter -->
                <div>
                    <?php if(get_theme_mod('footer_weekly_newsletter')): ?>
                    <h3 class="font-semibold mb-4"><?php echo esc_html(get_theme_mod('footer_weekly_newsletter')); ?></h3>
                    <?php endif; ?>

                    <?php if(get_theme_mod('footer_weekly_promotional__text')): ?>
                    <h3 class="font-semibold mb-4"><?php echo esc_html(get_theme_mod('footer_weekly_promotional__text')); ?></h3>
                    <?php endif; ?>

                    <p class="text-gray-400 mb-4">Get blog articles and offers via email</p>
                    <div class="space-y-2">
                        <input
                            type="email"
                            placeholder="Your Email"
                            class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-blue-500"
                        />
                        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg transition-colors">
                            Subscribe
                        </button>
                    </div>
                </div>
            </div>

            <!-- Bottom Footer -->
            <div class="border-t border-gray-800 mt-8 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400 text-sm mb-4 md:mb-0">
                    &copy; <?php echo date("Y"); ?> <?php bloginfo('name'); ?>. All rights reserved.
                </p>
                <div class="flex space-x-6 text-sm">
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">Terms of Use</a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">Privacy Policy</a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">Cookie Policy</a>
                </div>
            </div>
        </div>
    </footer>
    </body>
    <?php wp_footer();?>
</html>