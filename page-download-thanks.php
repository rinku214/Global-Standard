<?php get_header(); ?>

<div class="download_fv">
    <div class="download_fv-inner inner">
        <div class="download_fv-bg-sp"><img src="<?php echo get_template_directory_uri(); ?>/img/about_fv-bg-sp.png" alt=""></div>
        <div class="download_fv-bg"><img src="<?php echo get_template_directory_uri(); ?>/img/about_fv-bg.png" alt=""></div>
        <div class="download_fv-title">
            <div class="download_fv-title-main">DOWNLOAD</div>
            <div class="download_fv-title-sub">資料ダウンロード</div>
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

<div class="download_contents download-thanks_contents">
    <div class="download_content">
        <div class="download_title">
            世界で活躍できるグローバルな人材を育てる３つの研修プログラムをご用意しております。
        </div>
        <div class="download_content__image"><img src="<?php echo get_template_directory_uri(); ?>/img/download_content__image.png" alt="ビジネス英語研修の本"></div>
        <div class="download_content__text">
            急速にグローバルに活躍できる企業が生き残る時代と移り変わりました。
            <br>
            ビジネス英語や経営学を効率よく学びながら、世界各国から集まるビジネスパーソンと交流し、世界レベルでの人脈を構築する研修をご用意しております。
            <br>
            <br>
            英語に苦手意識のある方でもご安心ください。
            <br>
            ビジネスで必要なコミュニケーションが取れるようになるまで実績豊富な講師陣がサポートいたします。
            <br class="br_pc">
            まずはこちらの資料をごらんください。
        </div>
    </div>

    <div class="thanks_contents__text">
        <div class="thanks_content">
            <div class="thanks_content__title">
                資料請求いただき<br>
                ありがとうございました！
            </div>
            <div class="thanks_content__texts">
                <div class="thanks_content__text--top">
                    資料は以下のリンクよりダウンロードください。</div>
                <a href="#" class="thanks_content__text--center">
                    資料のダウンロードリンクはこちら</a>
                <div class="thanks_content__text--bottom">
                    また、ご入力いただいたメールアドレスの方へもダウンロードリンクを送付しておりますので、ご確認いただけますと幸いです。
                </div>
            </div>
        </div>
    </div>



</div>

<?php get_footer(); ?>