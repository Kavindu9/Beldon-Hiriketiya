<div data-aos="zoom-out" data-aos-offset="500" class="site-hero relative h-screen overflow-hidden">
  <?php if ( wp_is_mobile() ) : ?>
    <img src="<?php the_field('hero_img_mob'); ?>" class="w-full h-screen object-cover parallax-img" >
  <?php else : ?>
    <img src="<?php the_field('hero_img'); ?>" class="w-full h-screen object-cover parallax-img" >
  <?php endif; ?>
    <h3 class="hero-wrap absolute bottom-2 right-4 p-4 text-white font-title lg:text-[6rem] text-[3rem] font-semibold text-shadow-lg">
      <?php echo esc_html( get_field('hero_title') ); ?>
    </h3>

</div>