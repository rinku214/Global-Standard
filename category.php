<?php get_header() ?>

<section class="news_fv">
  <div class="news_fv__inner">
    <div class="news_fv__bg-sp"><img src="<?php echo get_template_directory_uri(); ?>/img/about_fv-bg-sp.png" alt=""></div>
    <div class="news_fv__bg"><img src="<?php echo get_template_directory_uri(); ?>/img/about_fv-bg.png" alt=""></div>
    <div class="news_fv__title">
      <div class="news_fv__title--main">NEWS</div>
      <div class="news_fv__title--sub">お知らせ</div>
    </div>
  </div>
</section>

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

<div class="home_news">
  <div class="home_news__inner inner">

    <div class="home_news__title">
      <?php single_cat_title(); ?>
    </div>

    <div class="home_news__news--pc-content">
      <div class="home_news__contents">

        <?php if (have_posts()) : ?>
          <?php while (have_posts()) : the_post(); ?>

            <a href="<?php the_permalink(); ?>" class="home_news__content">
              <div class="home_news__news">
                <div class="home_news__news--content">

                  <div class="home_news__news--image">
                    <?php if (has_post_thumbnail()) : ?>
                      <?php the_post_thumbnail('medium'); ?>
                    <?php else : ?>
                      <img src="<?php echo get_template_directory_uri(); ?>/img/noimg.png" alt="">
                    <?php endif; ?>
                  </div>

                  <div class="home_news__news--texts category_news__news--texts">
                    <div class="home_news__news--dates">
                      <span class="home_news__news--category">
                        <?php single_cat_title(); ?>
                      </span>
                      <div class="home_news__news--date">
                        <?php echo get_the_date('Y.m.d'); ?>
                      </div>
                    </div>

                    <div class="home_news__news--text">
                      <?php the_title(); ?>
                    </div>
                  </div>

                </div>
              </div>
            </a>

          <?php endwhile; ?>

          <?php get_template_part('template-parts/pagination') ?>

        <?php endif; ?>

      </div>

      <?php get_template_part('template-parts/update'); ?>

    </div>
  </div>
</div>

<?php get_footer(); ?>