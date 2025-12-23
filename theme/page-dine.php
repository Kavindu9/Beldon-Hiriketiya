<?php 
/* 
    Template Name: Dine Page
*/ ?>

<?php get_header(); ?>
<?php if ( have_posts()) : while ( have_posts() ) : the_post(); ?>


<?php 
        get_template_part( 'partials/section-hero' );
?>

<section>
    <div class="max-w-screen-xl mx-auto px-4 lg:py-12 py-8">

        <?php if ( have_rows('dining') ) : ?>
            <?php while ( have_rows('dining') ) : the_row(); ?>

            <?php
                $title    = get_sub_field('title_dine');
                $sec_desc = get_sub_field('desc_dine');
                $image_dine   = get_sub_field('img_dine');
                //$gallery = get_sub_field('room_gallery');

                $index   = get_row_index();

                $is_even     = $index % 2 === 0;
                $row_class   = $is_even ? 'lg:flex-row-reverse' : '';
                $shadow_class = $is_even ? 'box-shadow-3d-right' : 'box-shadow-3d-left';
            ?>
                
                <div class="flex flex-col lg:flex-row <?php echo esc_attr( $row_class ); ?> gap-12 items-start py-12">
                    <div class="lg:w-1/2">

                        <?php if ( $image_dine ) : ?>
                            <img
                                src="<?php echo esc_url( $image_dine['sizes']['large'] ); ?>" data-aos="fade-down"
                                data-aos-easing="linear"
                                data-aos-duration="1500"
                                class="<?php echo esc_attr( $shadow_class ); ?> shadow-xl w-full h-auto object-cover"
                            />  
                        <?php endif; ?>
                    </div>

                    <div class="md:w-1/2">
                        <h2 class="font-title lg:text-5xl text-4xl font-bold text-blue-grey mb-6">
                            <?php echo esc_html( $title ); ?>
                        </h2>
                        <div class="text-gray-600 mb-6 font-body lg:text-base text-lg leading-relaxed">
                            <?php echo wp_kses_post( $sec_desc ); ?>
                        </div>
                    </div>
                </div>

        <?php endwhile; ?>
    <?php endif; ?>

    </div>
</section>

<?php endwhile; ?>
<?php else : ?>

<!-- article -->
<article>

    <h2><?php esc_html_e( 'Sorry, nothing to display.', 'html5blank' ); ?></h2>

</article>
<!-- /article -->

<?php endif; ?>

<?php get_footer(); ?>