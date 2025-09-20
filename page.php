<?php 
get_header();
?>

<section>
     <div class="container w-[1200px] mx-auto my-20">
      <?php  if(have_posts()): ?>
     <?php while(have_posts()): the_post();?>
      <h2 class="text-2xl font-bold mb-4"><?php the_title(); ?></h2>
<?php endwhile; ?>
<?php endif; ?>
     </div>
</section>


<?php get_footer(); ?>
  