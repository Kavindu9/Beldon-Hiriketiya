<section id="about" class="py-20 bg-white">
    <div class="container max-w-7xl mx-auto px-4">
        <div class="flex flex-col md:flex-row gap-10 items-start">

            <div class="md:w-1/2">

                <?php 
                    $image = get_field('dine_img');
                    $size = 'full'; // (thumbnail, medium, large, full or custom size)
                    if( $image ) {
                        echo wp_get_attachment_image_url( $image, $size );
                    
                ?>

                <img
                    src="<?php echo $image; ?>" data-aos="fade-down"
     data-aos-easing="linear"
     data-aos-duration="1500"
                    class="box-shadow-3d-left shadow-xl w-full h-auto object-cover"
                />  

                <?php } ?>
        
            </div>


            <div class="md:w-1/2">
                <h2 class="font-title lg:text-5xl text-4xl font-bold text-blue-grey mb-6">
                    <?php echo esc_html( get_field('main_title_dine') ); ?>
                </h2>
                <div class="text-gray-600 mb-6 font-body lg:text-base text-lg leading-relaxed">
                    <?php the_field('section_desc_dine'); ?>
                </div>
                <a href="<?php echo esc_html( get_field('dine_cta') ); ?>" class="middle none center rounded-lg bg-fade-yellow-50 py-3 px-6 font-sans text-xs font-bold uppercase text-black shadow-md shadow-fade-yellow/20 transition-all hover:shadow-lg hover:shadow-fade-yellow/200 focus:opacity-[0.85] focus:shadow-none active:opacity-[0.85] active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none"
    data-ripple-light="true">
                    Explore
                </a>
            </div>
          
        </div>
    </div>
</section>