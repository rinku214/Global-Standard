<div class="update_contents">
  <div class="update_title home_news__title">新着情報</div>
  <?php
  $args = [
    'post_type'      => 'post',
    'posts_per_page' => 4,
    'category_name'  => 'new-post',
  ];

  $query = new WP_Query($args);
  ?>

  <?php if ($query->have_posts()): ?>
    <?php while ($query->have_posts()): $query->the_post(); ?>

      <a href="<?php the_permalink(); ?>" class="home_news__content update_contents__content">
        <div class="home_news__news">
          <div class="home_news__news--content update_contents__news--content">

            <div class="home_news__news--image update_news__image">
              <?php if (has_post_thumbnail()): ?>
                <?php the_post_thumbnail('medium'); ?>
              <?php else: ?>
                <img src="<?php echo get_template_directory_uri(); ?>/img/update_image.png" alt="">
              <?php endif; ?>
            </div>

            <div class="home_news__news--texts update_news__news--texts">
              <div class="home_news__news--dates update_contents__news--dates">
                <span class="home_news__news--category update_contents__news--category">
                  <?php
                  $cat = get_the_category();
                  echo esc_html($cat[0]->name);
                  ?>
                </span>
                <div class="home_news__news--date">
                  <?php the_field('y-m-d'); ?>
                </div>
              </div>

              <div class="home_news__news--text update_contents__news--text">
                <?php the_title(); ?>
              </div>
            </div>

          </div>
        </div>
      </a>

    <?php endwhile; ?>
    <?php wp_reset_postdata(); ?>
  <?php endif; ?>

  <div class="update_category">
    <div class="update_category__title">カテゴリ</div>
    <div class="update_category__contents">
      <?php
      $categories = get_categories([
        'orderby' => 'name',
        'order'   => 'ASC',
        'hide_empty' => true,
      ]);

      foreach ($categories as $category) :
      ?>
        <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>"
          class="update_category__content">
          <div class="update_category__arrow">
            <img src="<?php echo get_template_directory_uri(); ?>/img/update__arrow.png" alt="">
          </div>
          <div class="update_category__content--title">
            <?php echo esc_html($category->name); ?>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>

</div>