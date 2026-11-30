<?php get_header(); ?>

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

<div class="home_news single-page_news">
  <div class="home_news__inner inner">

    <div class="home_news__news--pc-content single-page__pc-content">
      <div class="home_news__contents single_news__contents">

        <?php if (have_posts()) : ?>
          <?php while (have_posts()) : the_post(); ?>

            <div class="home_news__news single-page_news__news">
              <div class="home_news__news--content single_news__news--content">

                <div class="home_news__news--image single_news__news--image">
                  <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('medium'); ?>
                  <?php else : ?>
                    <img src="<?php echo get_template_directory_uri(); ?>/img/noimg.png" alt="">
                  <?php endif; ?>
                </div>

                <div class="single-page__news--texts">
                  <div class="home_news__news--dates single_news__news--dates">
                    <span class="home_news__news--category single_news__news--category">
                      <?php
                      $cat = get_the_category();
                      if (! empty($cat)) {
                        echo esc_html($cat[0]->name);
                      }
                      ?>
                    </span>
                    <div class="home_news__news--date">
                      <?php echo get_the_date('Y.m.d'); ?>
                    </div>
                  </div>

                  <div class="home_news__news--text single_news__news--text">
                    <?php the_title(); ?>
                  </div>
                </div>
              </div>

              <div class="single-page__content entry-body">
                <?php the_content(); ?>
              </div>

            </div>

          <?php endwhile; ?>
        <?php endif; ?>

        <div class="single-pagination">

          <?php if (get_previous_post()) : ?>
            <div class="single-pagination__prev">
              <?php previous_post_link('%link', '< 前の記事へ'); ?>
            </div>
          <?php endif; ?>

          <?php if (get_next_post()) : ?>
            <div class="single-pagination__next">
              <?php next_post_link('%link', '次の記事へ >'); ?>
            </div>
          <?php endif; ?>
        </div>

      </div>

      <div class="single-page__update-content">
        <?php get_template_part('template-parts/update'); ?>
      </div>

    </div>
  </div>
</div>

<?php get_footer(); ?>