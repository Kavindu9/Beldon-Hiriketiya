<section id="about" class="py-20 bg-white">
      <div class="container mx-auto max-w-7xl px-4">
        <div class="">
            <h2 class="font-title lg:text-5xl text-4xl font-bold text-blue-grey text-center mb-6">
                <?php echo esc_html( get_field('intro_title') ); ?>
            </h2>
            <div class="text-gray-600 mb-6 font-body lg:text-base text-lg text-center leading-relaxed">
                <?php the_field('intro_details'); ?>
            </div>
        </div>
      </div>
    </section>