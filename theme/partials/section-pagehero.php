<!-- Hero Section -->

<?php 
          $image = get_field('banner_image');
          $size = 'full'; // (thumbnail, medium, large, full or custom size)
          if( $image ) {
              echo wp_get_attachment_image_url( $image, $size );
          }
      ?>
      <div
        class="relative h-[60vh] bg-cover bg-center" style="background-image: url('<?php echo $image; ?>');">
        <div class="absolute inset-0 bg-[#0000008c] bg-opacity-40 flex items-center justify-center">
          <div class="text-center text-white max-w-4xl px-4">
            <h1 class="text-4xl md:text-5xl font-serif font-bold mb-4">
              <?php echo esc_html( get_field('main_title') ); ?>
            </h1>
            <p class="text-xl md:text-2xl">
            <?php echo esc_html( get_field('intro_text') ); ?>
            </p>
          </div>
        </div>
      </div>