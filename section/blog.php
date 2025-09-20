 <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <?php if(get_theme_mod('blog_title')) : ?>
            <h2 class="text-2xl font-bold text-gray-900 mb-8"><?php echo esc_html(get_theme_mod('blog_title')) ?></h2>
            <?php endif; ?>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Article 1 -->
                 <?php 
                  $post_query = new WP_Query(array(
                    'post_type'      => 'post',
                    'posts_per_page' => 8,
                    'orderby'        => 'date',
                    'order'          => 'DESC',
                ));
                 ?>
                 <?php if ($post_query->have_posts()) :
                    while ($post_query->have_posts()) : $post_query->the_post();
                ?>
                <article class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                   <a href="<?php the_permalink(); ?>">
                                <?php
                                if (has_post_thumbnail()) {
                                    the_post_thumbnail('full', ['class' => 'w-full h-56 object-cover']);
                                } else {
                                    echo '<img class="w-full h-56 object-cover" src="' . get_stylesheet_directory_uri() . '/src/img/blog1.webp" alt="Default Image">';
                                }
                                ?>
                            </a>
                    <div class="p-6">
                        <h3 class="font-semibold text-lg mb-2 text-gray-900 line-clamp-2">
                           <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        <div class="flex mt-10 items-center space-x-3 text-sm text-gray-600">
                            <div class="flex items-center">
                                <div class="w-6 h-6 bg-gray-300 rounded-full mr-2"></div>
                                <span><?php the_author()?></span>
                            </div>
                            <span><?php echo get_the_date('d F Y'); ?></span>
                        </div>
                       
                    </div>
                     <button class="w-full sm:w-[118px] h-[50px] rounded-full  text-black text-sm font-semibold leading-6  transition">
                          <a href="<?php the_permalink(); ?>"><?php _e('Read More...', 'myblog'); ?></a>
                       </button>
                </article>
                <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    ?>
                    <p><?php _e('No posts found', 'myblog'); ?></p>
                <?php endif; ?>
               
            </div>

            <!-- Load More Button -->
            <!-- Load More Button -->
      <div class="text-center mt-12">
          <button class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-3 px-8 rounded-lg transition-colors">
            <a href="<?php echo get_permalink( get_option('page_for_posts') ); ?>">View All</a>
          </button>
       </div>
        </div>
    </section>