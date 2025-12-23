<section id="about" class="py-20 bg-white">
  <div class="container max-w-7xl mx-auto px-4">
    <div class="flex flex-col md:flex-row gap-10 items-start">

      <div class="md:w-1/2">
        <h2 class="font-title lg:text-5xl text-4xl font-bold text-blue-grey mb-6">
            <?php echo esc_html( get_field('about_title') ); ?>
        </h2>
        <div class="text-gray-600 mb-6 font-body lg:text-base text-lg leading-relaxed">
          <?php the_field('about_short_desc'); ?>
        </div>
              <!-- <a href="<?php echo esc_html( get_field('acco_cta') ); ?>" class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-3 rounded-md transition duration-300 uppercase">
                Explore
              </a> -->
      </div>

      <div class="md:w-1/2">

        <?php 
              $image = get_field('about_image');
              $size = 'full'; // (thumbnail, medium, large, full or custom size)
              if( $image ) {
                  echo wp_get_attachment_image_url( $image, $size );
        ?>

          <img
            src="<?php echo $image; ?>" data-aos="fade-down"
     data-aos-easing="linear"
     data-aos-duration="1500"
            class="w-full h-auto object-cover"
          />  

        <?php } ?>
            
              
      </div>
          
      
    </div>
  </div>
</section>