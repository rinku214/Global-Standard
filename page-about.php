<?php get_header() ?>

<div class="about_fv">
    <div class="about_fv-inner inner">
        <div class="about_fv-bg-sp"><img src="<?php echo get_template_directory_uri(); ?>/img/about_fv-bg-sp.png" alt=""></div>
        <div class="about_fv-bg"><img src="<?php echo get_template_directory_uri(); ?>/img/about_fv-bg.png" alt=""></div>
        <div class="about_fv-title">
            <div class="about_fv-title-main">ABOUT US</div>
            <div class="about_fv-title-sub">当社について</div>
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

<div class="about_contents">
    <div class="about_contents-box">
        <div class="about_content">
            <div class="about_content-title">
                <div class="about_content-title-main">MISSION</div>
                <div class="about_content-title-sub">社会的使命</div>
            </div>
            <div class="about_content-textbox-inner">
                <div class="about_content-textbox">
                    <div class="about_content-text-main">人財育成を通じて、<br class="br_sp">豊かな世界を創造する</div>
                    <div class="about_content-text-sub">急速に広がったグローバル社会に対応できる人材を育成することで、文化・言語の垣根を越えたコミュニケーションを活発にし、一人でも多くの人が豊かに暮らせる世界を実現することを使命とする。</div>
                </div>
            </div>
        </div>
        <div class="about_content about_content-bg2">
            <div class="about_content-title">
                <div class="about_content-title-main">VISION</div>
                <div class="about_content-title-sub">企業理念</div>
            </div>
            <div class="about_content-textbox-inner about_content-textbox-inner-2nd">
                <div class="about_content-textbox">
                    <div class="about_content-text-main">文化の垣根を越えた<br class="br_pc">人と人との<br class="br_sp">つながりが新しい価値を生む</div>
                    <div class="about_content-text-sub">コミュニケーションスキル習得をサポートすることで一人でも多くのビジネスパーソンの視野を広げ、世界を舞台に新しい相乗効果を生む未来を創造する。文化の垣根を越えた人と人とのつながりが新しい価値を生むことを信念とする。</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="about_company">
    <div class="about_company-inner">
        <div class="about_company-content">
            <div class="about_company-title">会社概要</div>
            <div class="about_company-box">
                <table class="about_company-table">
                    <tr>
                        <th class="top about_company__cell about_company__cell--right">代表</th>
                        <td class="top about_company__cell about_company__cell--left">波瑠　慶太</td>
                    </tr>
                    <tr>
                        <th>
                            <div class="about_company__cell--business">
                                事業内容
                            </div>
                        </th>
                        <td>
                            <ul>
                                <li>ビジネス英会話教育事業</li>
                                <li>異文化交流サポート事業</li>
                                <li>ビジネス留学事業</li>
                            </ul>
                        </td>
                    </tr>
                    <tr>
                        <th class="about_company__cell--Establishment">
                            設立
                        </th>
                        <td class="about_company__cell--Establishment-date">
                            2012年10月03日
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <div class="about_company__cell--location">
                                所在地
                            </div>
                        </th>
                        <td>
                            <div class="about_company__cell--location-date">
                                〒550-1000<br>
                                大阪市西区土佐堀9-5-5
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <th class="about_company__cell--tel">
                            TEL
                        </th>
                        <td class="about_company__cell--tel about_company__cell--tel-date">
                            06-123-4567（代表）
                        </td>
                    </tr>
                    <tr>
                        <th class="about_company__cell--fax">
                            FAX
                        </th>
                        <td class="about_company__cell--fax about_company__cell--fax-date">
                            06-123-4568（代表）
                        </td>
                    </tr>
                    <tr>
                        <th class="about_company__cell--email">
                            E-mail
                        </th>
                        <td class="about_company__cell--email about_company__cell--email-date">
                            globalstandard@example.com
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="about_member">
    <div class="about_member-inner">
        <div class="about_member-title">役員紹介</div>
        <div class="about_member-contents">
            <div class="about_member-content">
                <div class="about_member-image"><img src="<?php echo get_template_directory_uri(); ?>/img/about_post-1.png" alt=""></div>
                <div class="about_member-texts-content">
                    <div class="about_member-texts">
                        <div class="about_member-post-name">
                            <div class="about_member-post">代表取締役社長</div>
                            <div class="about_member-name">波瑠　慶太</div>
                        </div>
                        <div class="about_member-text">
                            20年間外資系企業に勤務し、世界17カ国でビジネスを展開。<br>
                            様々な文化に触れ、コミュニケーションスキルを磨き、同時にその必要性を実感する。<br>
                            自身も講師を務め、実体験から得られた知見を皆様に還元し、グローバルなビジネス展開をサポートいたします。
                        </div>
                    </div>
                    <div class="about_member-sns-icons">
                        <a href="#" class="about_member-sns-icon"><img src="<?php echo get_template_directory_uri(); ?>/img/about_icon-twitter.png" alt=""></a>
                        <a href="#" class="about_member-sns-icon"><img src="<?php echo get_template_directory_uri(); ?>/img/about_icon-facebook.png" alt=""></a>
                        <a href="#" class="about_member-sns-icon"><img src="<?php echo get_template_directory_uri(); ?>/img/about_icon-instagram.png" alt=""></a>
                    </div>
                </div>
            </div>
            <div class="about_member-content">
                <div class="about_member-image about_member__image"><img src="<?php echo get_template_directory_uri(); ?>/img/about_post-2.png" alt=""></div>
                <div class="about_member-texts-content">
                    <div class="about_member-texts">
                        <div class="about_member-post-name">
                            <div class="about_member-post">取締役</div>
                            <div class="about_member-name">ジャック・スミス</div>
                        </div>
                        <div class="about_member-text about_member__text">
                            オーストラリア出身。<br>
                            英会話の講師として13年のキャリアがあります。<br>
                            翻訳業務も担当しており、外国映画の日本版DVDの字幕やテレビ番組の英語をヒヤリングなども行なっております。<br>
                            皆様に「より気持ちの伝わる英会話」を習得していただくサポートをいたします。
                        </div>
                    </div>
                    <div class="about_member-sns-icons">
                        <a href="#" class="about_member-sns-icon"><img src="<?php echo get_template_directory_uri(); ?>/img/about_icon-twitter.png" alt=""></a>
                        <a href="#" class="about_member-sns-icon"><img src="<?php echo get_template_directory_uri(); ?>/img/about_icon-facebook.png" alt=""></a>
                        <a href="#" class="about_member-sns-icon"><img src="<?php echo get_template_directory_uri(); ?>/img/about_icon-instagram.png" alt=""></a>
                    </div>
                </div>
            </div>
            <div class="about_member--content">
                <div class="about_member-content">
                    <div class="about_member-image about_member-image-bottom"><img src="<?php echo get_template_directory_uri(); ?>/img/about_post-3.png" alt=""></div>
                    <div class="about_member-texts-content">
                        <div class="about_member-texts">
                            <div class="about_member-post-name">
                                <div class="about_member-post">取締役</div>
                                <div class="about_member-name">メアリー・ジャクソン</div>
                            </div>
                            <div class="about_member-text about_member__text">
                                アメリカ出身。<br>
                                メジャーリーグ球団「ニューヨークヤンキース」の通訳担当として7年間チームに在籍。<br>
                                数多くの契約交渉の経験を活かし、国際ビジネスにおけるコミュニケーションのマナーから応用までお伝えいたします。
                            </div>
                        </div>
                        <div class="about_member-sns-icons">
                            <a href="#" class="about_member-sns-icon"><img src="<?php echo get_template_directory_uri(); ?>/img/about_icon-twitter.png" alt=""></a>
                            <a href="#" class="about_member-sns-icon"><img src="<?php echo get_template_directory_uri(); ?>/img/about_icon-facebook.png" alt=""></a>
                            <a href="#" class="about_member-sns-icon"><img src="<?php echo get_template_directory_uri(); ?>/img/about_icon-instagram.png" alt=""></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php get_footer() ?>