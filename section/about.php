<section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- About Content -->
                <div>
                    <?php if(get_theme_mod('about_title')): ?>
                    <h2 class="text-3xl font-bold text-gray-900 mb-6"><?Php echo esc_html(get_theme_mod('about_title')) ?></h2>
                    <?php endif; ?>

                    <?php if(get_theme_mod('description_text_1')) : ?>
                    <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                        <?php echo esc_html(get_theme_mod('description_text_1'))?>
                    </p>
                    <?php endif; ?>
                    <?php if(get_theme_mod('description_text_2')) : ?>
                    <p class="text-gray-600 mb-8 leading-relaxed">
                       <?php echo esc_html(get_theme_mod('description_text_2'))?>
                    </p>
                    <?php endif; ?>
                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-6 mb-8">
                        <div class="text-center">
                            <?php if(get_theme_mod('about_articles_published_number')) : ?>
                            <div class="text-2xl font-bold text-blue-600 mb-1"><?php echo esc_html(get_theme_mod('about_articles_published_number'))?>+</div>
                            <?php endif ?>
                            <?php if(get_theme_mod('about_articles_published_text')) : ?>
                            <div class="text-sm text-gray-600"><?php echo esc_html(get_theme_mod('about_articles_published_text')) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="text-center">
                            <?php if(get_theme_mod('about_monthly_readers_number')) : ?>
                            <div class="text-2xl font-bold text-blue-600 mb-1"><?php echo esc_html(get_theme_mod('about_monthly_readers_number')) ?>K+</div>
                            <?php endif; ?>
                            <?php if(get_theme_mod('about_monthly_readers_text')) : ?>
                            <div class="text-sm text-gray-600"><?php echo esc_html(get_theme_mod('about_monthly_readers_text')) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="text-center">
                            <?php if(get_theme_mod('about_expert-writers_number')) : ?>
                            <div class="text-2xl font-bold text-blue-600 mb-1"><?php echo esc_html(get_theme_mod('about_expert-writers_number')) ?>+</div>
                            <?php endif; ?>
                            <?php if(get_theme_mod('about_expert-writers_text')) : ?>
                            <div class="text-sm text-gray-600"><?php echo esc_html(get_theme_mod('about_expert-writers_text')) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- CTA Button -->
                    <div class="flex space-x-4">
                        <a href="<?php echo esc_url(get_theme_mod('about_about_button_uri_1', '#')) ?>" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition-colors">
                            <?php echo esc_html(get_theme_mod('about_about_button_text_1')) ?>
                        </a>
                        <a href="<?php echo esc_url(get_theme_mod('about_about_button_uri_2', '#')) ?>" class="border border-gray-300 hover:border-gray-400 text-gray-700 font-medium py-3 px-6 rounded-lg transition-colors">
                            <?php echo esc_html(get_theme_mod('about_button_text_2')) ?>
                        </a>
                    </div>
                </div>

                <!-- About Image -->
                <div class="relative">
                    <img
                        src="<?php echo esc_url(get_theme_mod('about_image', get_stylesheet_directory_uri() . '/src/img/about-img.webp')) ?>"
                        alt="Team working on technology"
                        class="w-full h-96 object-cover rounded-lg shadow-lg"
                    />
                    <div class="absolute -bottom-6 -left-6 bg-white p-6 rounded-lg shadow-lg max-w-xs">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-quote-left text-blue-600 text-lg mr-2"></i>
                            <span class="font-semibold text-gray-900">Our Mission</span>
                        </div>
                        <p class="text-sm text-gray-600">
                            "To make complex technology topics accessible and actionable for everyone."
                        </p>
                    </div>
                </div>
            </div>

            
        </div>
    </section>
