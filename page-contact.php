<?php get_header(); ?>

<div class="contact_fv">
    <div class="contact_fv-inner inner">
        <div class="contact_fv-bg-sp"><img src="<?php echo get_template_directory_uri(); ?>/img/about_fv-bg-sp.png" alt=""></div>
        <div class="contact_fv-bg"><img src="<?php echo get_template_directory_uri(); ?>/img/about_fv-bg.png" alt=""></div>
        <div class="contact_fv-title">
            <div class="contact_fv-title-main">CONTACT</div>
            <div class="contact_fv-title-sub">お問い合わせ</div>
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

<div class="contact_text">
    研修のお申し込み、その他お問い合わせは、下記のフォームからお問い合わせ内容をご記入ください。
    <br>
    2日以内に担当者からメールにてご連絡いたします。
</div>

    <?php echo do_shortcode('[contact-form-7 id="123" title="contact"]'); ?>

<?php get_footer(); ?> 

