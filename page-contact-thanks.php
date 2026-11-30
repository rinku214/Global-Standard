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

<div class="contact_thanks">

    お問い合わせありがとうございました。<br>
    2日以内に担当者からメールにてご連絡いたしますので、しばらくお待ちいただけますと幸いです。

    <a href="<?php echo home_url(); ?>" class="contact_thanks__text">
        トップへ戻る
    </a>
</div>
<?php get_footer(); ?>