<section class="lg:py-8 py-6 bg-gray-50">
    <div class="max-w-screen-xl mx-auto px-4">
        <div class="lg:grid grid-cols-3 gap-5 flex content-center place-content-center">
            <div class="col-start-1 col-span-2">
                <?php 
                    $image = get_field('Excursion_image');
                    $size = 'thumbnail'; // (thumbnail, medium, large, full or custom size)
                    if( $image ) {
                        echo wp_get_attachment_image_url( $image, $size );
                    }
                ?>

                <img
                src="<?php echo $image; ?>"
                class="rounded-lg w-full h-auto object-cover aspect-[3/2]"
                />
            </div>
            <div class="col-start-3 place-self-center">
                <div class="text-left mb-16">
                    <h2 class="font-title lg:text-5xl text-4xl font-bold text-blue-grey mb-4">
                        <?php echo esc_html( get_field('excursion_title') ); ?>
                    </h2>
                    <div class="w-20 h-1 bg-blue-grey mx-right mb-6"></div>
                    <p class="text-gray-600 max-w-2xl mx-auto font-body lg:text-base text-lg">
                        <?php echo esc_html( get_field('excur_short_description') ); ?>
                    </p>
                </div>
                <div class="text-left mb-16">
                    <!-- <a href="<?php //echo esc_html( get_field('excur_button_url') ); ?>" class="bg-blue-grey hover:bg-teal-700 text-white px-8 py-3 rounded-md transition duration-300 whitespace-nowrap">
                        <?php //echo esc_html( get_field('excu_button_text') ); ?>
                    </a> -->
                </div>
            </div>
        </div>
    </div>
</section>