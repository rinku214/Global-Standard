    <?php get_header() ?>

    <div class="fv">
      <div class="fv_inner">

        <div class="swiper fv-swiper">
          <div class="swiper-wrapper">
            <div class="swiper-slide fv-slide">
              <picture>
                <source
                  media="(min-width: 768px)"
                  srcset="<?php echo get_template_directory_uri(); ?>/img/fv_img.png">

                <img src="<?php echo get_template_directory_uri(); ?>/img/fv_img-sp.png">
              </picture>
            </div>
            <div class="swiper-slide fv-slide">
              <picture>
                <source
                  media="(min-width: 768px)"
                  srcset="<?php echo get_template_directory_uri(); ?>/img/fv_img2.png">

                <img src="<?php echo get_template_directory_uri(); ?>/img/fv_img-sp2.png">
              </picture>
            </div>
            <div class="swiper-slide fv-slide">
              <picture>
                <source
                  media="(min-width: 768px)"
                  srcset="<?php echo get_template_directory_uri(); ?>/img/fv_img3.png">

                <img src="<?php echo get_template_directory_uri(); ?>/img/fv_img-sp3.png">
              </picture>
            </div>
          </div>
        </div>

        <div class="fv_texts">
          <div class="fv_text-main">
            <div class="fv_pc">
              <div class="fv_text fv_text-pc">YOU CAN CHANGE</div>
            </div>
            <div class="fv_text fv_text-top">YOU CAN</div>
            <div class="fv_text fv_text-center">CHANGE</div>
            <div class="fv_text fv_text-bottom">THE WORLD</div>
          </div>
          <div class="fv_text-sub">世界で活躍できるグローバルな人材を育てる</div>
        </div>
      </div>
    </div>

    <div class="c-demo__banner">
      <div class="c-demo__banner--check">×</div>
      <div class="c-demo__banner--text">このサイトは実在しないサイトです</div>
    </div>
    <style>
      main {
        position: relative;
      }

      .c-demo__banner {
        position: fixed;
        bottom: 3%;
        right: 0%;
        z-index: 9999;
        display: block;
        background: #fff;
        border: 1px solid #000;
        color: #000;
        font-size: 14px;
        text-align: center;
        padding: 5px 10px;
        max-width: 100%;
        width: fit-content;
        border-radius: 5px 0px 5px 5px;
      }

      .c-demo__banner--check {
        position: absolute;
        top: -20px;
        right: -1px;
        background: #3d2817;
        border: 1px solid #000;
        font-size: 20px;
        width: 20px;
        height: 20px;
        text-align: center;
        align-items: center;
        display: flex;
        justify-content: center;
        cursor: pointer;
      }

      .c-demo__banner--text {
        -webkit-user-select: none;
        user-select: none;

      }
    </style>

    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const banner = document.querySelector('.c-demo__banner');
        const closeButton = document.querySelector('.c-demo__banner--check');

        closeButton.addEventListener('click', function() {
          banner.style.display = 'none';
        });
      });
    </script>

    <section class="about">
      <div class="about_inner inner">
        <div class="about_header">
          <div class="about_title">
            <div class="about_title-main title_main">ABOUT US</div>
            <div class="about_title-sub title_sub">当社について</div>
          </div>
        </div>
        <div class="about_texts-pc">
          <div class="about_text">急速に広がったグローバル社会に対応できる人材を育成する<br class="br_pc">ことで、文化・言語の垣根を越えたコミュニケーションを活<br class="br_pc">発にし、一人でも多くの人が豊かに暮らせる世界を実現する<br class="br_pc">ことを使命とする。<br>
            <br>
            コミュニケーションスキル習得をサポートすることで一人で<br class="br_pc">も多くのビジネスパーソンの視野を広げ、世界を舞台に新し<br class="br_pc">い相乗効果を生む未来を創造する。<br>
            <br>
            文化の垣根を越えた人と人とのつながりが新しい価値を生む<br class="br_pc">ことを信念とする。
          </div>
          <div class="about_img"><img src="<?php echo get_template_directory_uri(); ?>/img/about-img.png" alt=""></div>
        </div>
        <div class="about_view viewW">
          <a class="about_view-link viewW_link" href="<?php echo home_url('/about/'); ?>">
            <span class="about_view-text viewW_text">View more</span>

            <svg
              class="about_view-svg viewW_svg"
              width="123"
              height="54"
              viewBox="0 0 123 54"
              xmlns="http://www.w3.org/2000/svg"
              aria-hidden="true">
              <!-- circle -->
              <circle
                class="line-circleW"
                cx="95.5"
                cy="27"
                r="25.5"
                fill="none"
                stroke="#FFF400"
                stroke-width="3" />

              <!-- main line -->
              <line
                class="line-mainW"
                x1="0"
                y1="27"
                x2="95"
                y2="27"
                stroke="#ffffff"
                stroke-width="2" />

              <!-- slash line -->
              <line
                class="line-slashW"
                x1="95"
                y1="27"
                x2="82"
                y2="18"
                stroke="#ffffff"
                stroke-width="2" />
            </svg>
          </a>
        </div>
        <div class="about_view-img"><img src="<?php echo get_template_directory_uri(); ?>/img/about-bg1.png" alt=""></div>

      </div>
    </section>

    <section class="service">
      <div class="service_inner inner">
        <div class="service_title">
          <div class="service_title-main title_main">SERVICE</div>
          <div class="service_title-sub title_sub">サービス</div>
        </div>
        <div class="service_card">
          <div class="service_card-item">
            <div class="service_card-numbers">
              <div class="service_card-number-top">01</div>
              <div class="service_card-number-bottom">01</div>
            </div>
            <div class="service_card-content">
              <div class="service_card-img"><img src="<?php echo get_template_directory_uri(); ?>/img/service_card-1.png" alt=""></div>
              <div class="service_card-title">ビジネス英語研修</div>
            </div>
            <div class="service_card-text">ビジネス英会話はこれからの時代、すべてのビジネスパーソンが学ぶべき必須スキルと考えおります。海外にビジネス展開する際にはもちろんのこと、日本国内でも英会話コミュニケーションができることによってチャンスが掴める場面があります。</div>

          </div>
          <div class="service_card-item">
            <div class="service_card-numbers">
              <div class="service_card-number-top">02</div>
              <div class="service_card-number-bottom">02</div>
            </div>
            <div class="service_card-content">
              <div class="service_card-img"><img src="<?php echo get_template_directory_uri(); ?>/img/service_card-2.png" alt=""></div>
              <div class="service_card-title service_card-title2 service_card-title-top">異文化</div>
              <div class="service_card-title service_card-title2">コミュニケーション研修</div>
            </div>
            <div class="service_card-text service_card-text2">急速にグローバル化が進んでおり、ビジネスの場<br class="br_pc">面に限らず様々な文化的背景を持つ者同士の交流<br class="br_pc">はもはや日常的な光景となりました。<br>
              言語や文化が異なる相手を理解することで世界が<br class="br_pc">広がり、新たなビジネスチャンスに巡り会うこと<br class="br_pc">は少なくありません。</div>
          </div>
          <div class="service_card-item">
            <div class="service_card-numbers">
              <div class="service_card-number-top">03</div>
              <div class="service_card-number-bottom">03</div>
            </div>
            <div class="service_card-content">
              <div class="service_card-img"><img src="<?php echo get_template_directory_uri(); ?>/img/service_card-3.png" alt=""></div>
              <div class="service_card-title service_card-title3 service_card-title-top service_card-title-top2">ビジネス留学</div>
              <div class="service_card-title service_card-title3">サポートプログラム</div>
            </div>
            <div class="service_card-text">
              将来的に海外で働きたい方に向けた講座をご用意しております。一般的には3ヶ月〜1年の期間で基本的な英会話スキルと、海外でのビジネスマナー習得を目指します。<br>
              通常の語学留学では得られないビジネスの場で通用するコミュニケーションスキル習得に重点をおいておりますので、海外でビジネス展開する際に自信を持って活動することができるようになります。</div>
          </div>
        </div>
        <div class="service_view view_B">
          <a class="service_view-link viewB_link" href="<?php echo home_url('/service/'); ?>">
            <span class="service_view-text viewB_text">View more</span>

            <svg
              class="service_view-svg viewB_svg"
              width="123"
              height="54"
              viewBox="0 0 123 54"
              xmlns="http://www.w3.org/2000/svg"
              aria-hidden="true">
              <!-- circle -->
              <circle
                class="service_view-line-circleB line-circleB"
                cx="64.4941"
                cy="20"
                r="29"
                fill="#FFF400" />

              <!-- main line -->
              <line
                class="service_view-line-mainB line-mainB"
                x1="0"
                y1="27"
                x2="94" y2="27"
                stroke="#023E78"
                stroke-width="2" />

              <!-- slash line -->
              <line
                class="service_view-line-slashB line-slashB"
                x1="95"
                y1="27"
                x2="82"
                y2="18"
                stroke="#023E78"
                stroke-width="2" />
            </svg>

          </a>
        </div>
      </div>
    </section>



    <section class="case">
      <div class="case_inner inner">
        <div class="case_title">
          <div class="case_title-main title_main">CASE STUDY</div>
          <div class="case_title-sub title_sub">導入事例</div>
        </div>
        <div class="case_content-box">
          <?php
          $args = [
            'post_type' => 'works',
            'posts_per_page' => 6,
          ];
          $query = new WP_Query($args);
          ?>

          <?php if ($query->have_posts()): ?>
            <?php while ($query->have_posts()): $query->the_post(); ?>

              <div class="case_content">
                <div class="case_content-inner">

                  <div class="case_content-img">
                    <?php if (has_post_thumbnail()): ?>
                      <?php the_post_thumbnail('full'); ?>
                    <?php endif; ?>
                  </div>


                  <a href="<?php echo home_url('/case/'); ?>" class="case_svg-link">

                    <div class="case_content-title">
                      <?php the_title(); ?>　様
                    </div>

                    <div class="case_subs">
                      <div class="case_content-sub-title">
                        <?php
                        $terms = get_the_terms(get_the_ID(), 'training_course');
                        if (!empty($terms) && !is_wp_error($terms)) {
                          echo esc_html($terms[0]->name);
                        }
                        ?>
                      </div>


                      <div class="case_content-arrow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30" fill="none">
                          <path class="case_svg-arrow" d="M11.4398 7.00293C11.9672 6.47559 12.832 6.47559 13.3594 7.00293L20.0672 13.7318C20.5805 14.2451 20.5945 15.0748 20.1094 15.6021L13.5 22.2326C13.2328 22.4998 12.8883 22.6334 12.5367 22.6334C12.1922 22.6334 11.8406 22.4998 11.5805 22.2396C11.0531 21.7123 11.0461 20.8545 11.5805 20.3201L17.1984 14.6178L11.4398 8.91543C10.9055 8.39512 10.9055 7.5373 11.4398 7.00293Z" fill="currentColor" />
                          <path class="case_svg-circle" d="M0 15C0 23.2861 6.71394 30 15 30C23.2861 30 30 23.2861 30 15C30 6.71394 23.2861 0 15 0C6.71394 0 0 6.71394 0 15ZM2.30769 15C2.30769 11.6106 3.6274 8.42308 6.02885 6.02885C8.42308 3.6274 11.6106 2.30769 15 2.30769C18.3894 2.30769 21.5769 3.6274 23.9712 6.02885C26.3726 8.42308 27.6923 11.6106 27.6923 15C27.6923 18.3894 26.3726 21.5769 23.9712 23.9712C21.5769 26.3726 18.3894 27.6923 15 27.6923C11.6106 27.6923 8.42308 26.3726 6.02885 23.9712C3.6274 21.5769 2.30769 18.3894 2.30769 15Z" fill="currentColor" />
                        </svg>
                      </div>
                    </div>

                  </a>
                </div>
              </div>

            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
          <?php endif; ?>
        </div>

        <div class="case_view viewW">
          <a class="case_view-link viewW_link" href="<?php echo home_url('/case/'); ?>">
            <span class="case_view-text viewW_text">View more</span>

            <svg
              class="about_view-svg viewW_svg"
              width="123"
              height="54"
              viewBox="0 0 123 54"
              xmlns="http://www.w3.org/2000/svg"
              aria-hidden="true">
              <!-- circle -->
              <circle
                class="line-circleW"
                cx="95.5"
                cy="27"
                r="25.5"
                fill="none"
                stroke="#FFF400"
                stroke-width="3" />

              <!-- main line -->
              <line
                class="line-mainW"
                x1="0"
                y1="27"
                x2="95"
                y2="27"
                stroke="#ffffff"
                stroke-width="2" />

              <!-- slash line -->
              <line
                class="line-slashW"
                x1="95"
                y1="27"
                x2="82"
                y2="18"
                stroke="#ffffff"
                stroke-width="2" />
            </svg>
          </a>
        </div>

      </div>
    </section>

    <section class="news">
      <div class="news_inner inner">
        <div class="news_title">
          <div class="news_main-title title_main">NEWS</div>
          <div class="news_sub-title title_sub">新着情報</div>
          <div class="news_sub-title-pc title_sub">お知らせ</div>
        </div>
        <div class="news_content-box">
          <?php
          $args = [
            'post_type'      => 'post',
            'posts_per_page' => 3,
          ];
          $query = new WP_Query($args);
          ?>

          <?php if ($query->have_posts()): ?>
            <?php while ($query->have_posts()): $query->the_post(); ?>

              <div class="news_content">
                <div class="news_sub-content">
                  <div class="news_label">
                    <?php
                    $cats = get_the_category();
                    if (!empty($cats)) {
                      echo esc_html($cats[0]->name);
                    }
                    ?>
                  </div>
                  <div class="news_date">
                    <?php echo get_the_date('Y.m.d'); ?>
                  </div>
                </div>

                <div class="news_text">
                  <a href="<?php the_permalink(); ?>">
                    <?php the_title(); ?>
                  </a>
                </div>
              </div>

            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
          <?php endif; ?>
        </div>

        <div class="news_view view_B">
          <a class="news_view-link viewB_link" href="<?php echo home_url('/news/'); ?>">
            <span class="news_view-text viewB_text">View more</span>

            <svg
              class="news_view-svg viewB_svg"
              width="123"
              height="54"
              viewBox="0 0 123 54"
              xmlns="http://www.w3.org/2000/svg"
              aria-hidden="true">
              <!-- circle -->
              <circle
                class="news_view-line-circleB line-circleB"
                cx="64.4941"
                cy="20"
                r="29"
                fill="#FFF400" />

              <!-- main line -->
              <line
                class="news_view-line-mainB line-mainB"
                x1="0"
                y1="27"
                x2="94" y2="27"
                stroke="#023E78"
                stroke-width="2" />

              <!-- slash line -->
              <line
                class="news_view-line-slashB line-slashB"
                x1="95"
                y1="27"
                x2="82"
                y2="18"
                stroke="#023E78"
                stroke-width="2" />
            </svg>

          </a>
        </div>
      </div>
    </section>

    <?php get_footer() ?>