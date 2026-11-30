<?php get_header(); ?>

<div class="works_fv">
    <div class="works_fv-inner inner">
        <div class="works_fv-bg-sp"><img src="<?php echo get_template_directory_uri(); ?>/img/about_fv-bg-sp.png" alt=""></div>
        <div class="works_fv-bg"><img src="<?php echo get_template_directory_uri(); ?>/img/about_fv-bg.png" alt=""></div>
        <div class="works_fv-title">
            <div class="works_fv-title-main">CASE STUDY</div>
            <div class="works_fv-title-sub">導入事例</div>
        </div>
    </div>
</div>

<?php if (function_exists('bcn_display')) : ?>
    <div class="about-breadcrumb">
        <div class="inner">
            <!-- breadcrumb -->
            <div class="breadcrumb">
                <?php bcn_display(); ?>
            </div>
            <!-- /breadcrumb -->
        </div>
        <!-- /inner -->
    </div>
    <!-- /work-breadcrumb -->
<?php endif; ?>

<div class="works_category__buttons">
    <?php
    $terms = get_terms([
        'taxonomy'   => 'training_course',
        'hide_empty' => true, // ← 投稿が1件以上あるタームのみ
        'orderby'    => 'count',
        'order'      => 'DESC',
    ]);

    if (!is_wp_error($terms) && !empty($terms)):
        foreach ($terms as $term):
    ?>
            <a href="#term-<?php echo esc_attr($term->slug); ?>" class="works_category__button">
                <div class="works_category__text">
                    <?php echo esc_html($term->name); ?>
                </div>
            </a>
    <?php
        endforeach;
    endif;
    ?>
</div>


<section class="works_categorys">
    <div class="works_category__inner inner">

        <?php
        $terms = get_terms([
            'taxonomy'   => 'training_course',
            'hide_empty' => true,
            'orderby'    => 'count',
            'order'      => 'DESC',
        ]);

        if (is_wp_error($terms) || empty($terms)) {
            return;
        }
        ?>

        <?php foreach ($terms as $term): ?>

            <!-- タクソノミー見出し -->
            <div class="works_category__title" id="term-<?php echo esc_attr($term->slug); ?>">
                <div class="works_category__title--main">
                    <?php echo esc_html($term->name); ?>
                </div>
                <div class="works_category__title--sub">
                    <?php echo esc_html(str_replace('-', ' ', $term->slug)); ?>
                </div>
            </div>

            <?php
            $args = [
                'post_type' => 'works',
                'orderby'   => 'date',
                'order'     => 'ASC', // ← 古い → 新しい
                'tax_query' => [
                    [
                        'taxonomy' => 'training_course',
                        'field'    => 'slug',
                        'terms'    => $term->slug,
                    ],
                ],
            ];
            $works_query = new WP_Query($args);
            ?>

            <?php if ($works_query->have_posts()): ?>

                <!-- ▼ gridの親（1回だけ） -->
                <div class="works_category__cards">

                    <?php while ($works_query->have_posts()): $works_query->the_post(); ?>

                        <!-- ▼ card（ここが並ぶ） -->
                        <div class="works_category__card">

                            <!-- 企業名＋ロゴ -->
                            <div class="works_content__title">
                                <div class="works_content__title--texts">
                                    <div class="works_content__title--main">
                                        <?php the_field('company_business'); ?>
                                    </div>
                                    <div class="works_content__title--sub">
                                        <?php the_title(); ?>　<span class="works_content__title--text">様</span>
                                    </div>
                                </div>

                                <div class="works_content__logo">
                                    <?php if (has_post_thumbnail()): ?>
                                        <?php the_post_thumbnail('medium'); ?>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="works_category__content">

                                <div class="works_category__case">
                                    <div class="works_category__case--title">研修コース：</div>
                                    <div class="works_category__case--name">
                                        <?php echo esc_html($term->name); ?>
                                    </div>
                                </div>

                                <div class="works_training">
                                    <div class="works_training__title">
                                        <div class="works_training__title--image">
                                            <img src="<?php echo get_template_directory_uri(); ?>/img/works_image.png" alt="">
                                        </div>
                                        <div class="works_training__title--main">研修の目的</div>
                                    </div>
                                    <div class="works_training__text">
                                        <?php the_field('company_training'); ?>
                                    </div>
                                </div>

                                <div class="works_reason">
                                    <div class="works_reason__title">
                                        <div class="works_reason__title--image">
                                            <img src="<?php echo get_template_directory_uri(); ?>/img/works_image.png" alt="">
                                        </div>
                                        <div class="works_reason__title--main">選んだ理由</div>
                                    </div>
                                    <div class="works_reason__text">
                                        <?php the_field('company_reason'); ?>
                                    </div>
                                </div>

                                <div class="works_introduction">
                                    <div class="works_introduction__title">
                                        <div class="works_introduction__title--image">
                                            <img src="<?php echo get_template_directory_uri(); ?>/img/works_image.png" alt="">
                                        </div>
                                        <div class="works_introduction__title--main">導入後の成果・効果</div>
                                    </div>
                                    <div class="works_introduction__text">
                                        <?php the_field('company_introduction'); ?>
                                    </div>
                                </div>

                            </div>
                        </div>

                    <?php endwhile; ?>

                </div><!-- /.works_category__cards -->

                <?php
                wp_reset_postdata();
                $term_link = get_term_link($term);
                if (!is_wp_error($term_link)):
                ?>
                    <div class="works_button__wrapper">
                        <a href="<?php echo esc_url($term_link); ?>" class="works_button">
                            <div class="works_button-text">
                                <?php echo esc_html($term->name); ?>の詳細
                            </div>
                            <div class="works_button-arrow">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="12" viewBox="0 0 18 12" fill="none">
                                    <path class="works_button-arrow--path" d="M11.479 0.229762C11.1601 0.54224 11.1601 1.06095 11.4727 1.37968L15.2741 5.18565H0.80653C0.362626 5.18565 0 5.54812 0 5.99809C0 6.44806 0.362626 6.81053 0.80653 6.81053H15.2678L11.4665 10.6165C11.1539 10.9352 11.1601 11.4477 11.4727 11.7664C11.7916 12.0789 12.298 12.0789 12.6169 11.7602L17.7687 6.57305C17.8374 6.49805 17.8937 6.41681 17.9375 6.31682C17.9812 6.21683 18 6.11058 18 6.00434C18 5.79186 17.9187 5.59187 17.7687 5.43563L12.6169 0.248514C12.3105 -0.0764658 11.7978 -0.0827146 11.479 0.229762Z" fill="currentColor" />
                                </svg>
                            </div>
                        </a>
                    </div>
                <?php endif; ?>

            <?php endif; ?>

        <?php endforeach; ?>

    </div>
</section>


<?php get_footer(); ?>