 <section class="relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="relative">
                <img
                    src="<?php echo esc_url(get_theme_mod('hero_image', get_stylesheet_directory_uri() . '/src/img/hero-image.webp')) ?>"
                    alt="Technology in workplace"
                    class="w-full h-96 object-cover rounded-lg"
                />
                <div class="absolute inset-0 bg-black bg-opacity-40 rounded-lg flex items-end">
                    <div class="p-8 text-white">
                       <?php if(get_theme_mod('hero_title')) : ?>
                        <h1 class="text-4xl font-bold mb-4 leading-tight w-[600px]">
                            <?php echo esc_html(get_theme_mod('hero_title')) ?>
                        </h1>
                        <?php endif; ?>
                        
                    </div>
                </div>
            </div>
        </div>
    </section>
