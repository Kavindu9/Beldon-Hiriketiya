<section class="lg:py-8 py-6">
    <div class="max-w-screen-xl mx-auto px-4">
        <div class="text-center mb-16">
          <h2 class="font-title lg:text-5xl text-4xl font-bold text-blue-grey mb-4">
            <?php echo esc_html( get_field('title_heading') ); ?>
          </h2>
          <div class="w-20 h-1 bg-blue-grey mx-auto mb-6"></div>
          <p class="text-gray-600 max-w-2xl mx-auto font-body lg:text-base text-lg">
            <?php echo esc_html( get_field('package_description') ); ?>
          </p>
        </div>
        <div class="text-center mb-16">
            <a href="<?php echo esc_html( get_field('package_cta') ); ?>" class="bg-blue-grey hover:bg-teal-700 text-white px-8 py-3 rounded-md transition duration-300 whitespace-nowrap">
                More
            </a>
        </div>
        <div class="lg:py-8 py-6">
            <?php 
            $images = get_field('offer_gallery');
            if( $images ): ?>
                <div class="carousel" data-flickity='{ "wrapAround": true }'>
                    <?php foreach( $images as $image ): ?>
                        
                        <img src="<?php echo esc_url($image['sizes']['large']); ?>" class="w-full h-full object-cover carousel-cell aspect-[16/9]" />
                        
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        
        </div>
    </div>
</section>