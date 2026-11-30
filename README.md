# Global Standard WordPress Theme

デイトラ(デイリートライアル)にて卒業課題として制作した WordPress カスタムテーマです。
トップページ、会社案内、サービス、導入事例、お知らせ、お問い合わせ、資料ダウンロードを含む企業サイト向けの構成になっています。

## 主な機能

- レスポンシブ対応の固定ページとトップページ
- トップページの Swiper ファーストビュー
- 導入事例のカスタム投稿タイプと研修コースタクソノミー
- お知らせ記事・カテゴリ一覧・ページネーション
- サービスページの Q&A 展開
- モバイル用ドロワーメニューとトップへ戻るボタン
- Contact Form 7 によるお問い合わせ・資料ダウンロードフォーム
- Breadcrumb NavXT に対応したパンくずリスト

## ディレクトリ構成

```text
global_standard/
├── css/                 # コンパイル済み CSS
├── img/                 # テーマで使用する画像
├── js/script.js         # jQuery / Swiper / DOM 操作
├── sass/                # SCSS ソース
├── template-parts/      # 共通テンプレートパーツ
├── functions.php        # テーマ設定・投稿タイプ・タクソノミー
├── header.php
├── footer.php
├── front-page.php       # トップページ
├── home.php             # お知らせ一覧
├── archive-works.php    # 導入事例一覧
├── category.php
├── single.php
└── page-*.php           # 固定ページテンプレート
```

## 動作環境

- WordPress 6.x 以上推奨
- PHP 8.x 推奨（テーマの基本動作確認目安）
- WordPress コアの jQuery
- インターネット接続（Google Fonts / Swiper CDN を利用）

## インストール

1. このディレクトリを WordPress のテーマディレクトリへ配置します。

   ```text
   wp-content/themes/global_standard
   ```

2. WordPress 管理画面の「外観」→「テーマ」で **Global Standard** を有効化します。
3. 必要なプラグインを有効化します。
4. 固定ページを作成し、下記のスラッグを設定します。
5. 「設定」→「パーマリンク設定」で変更を保存し、パーマリンクを更新します。

## 必要プラグイン

| プラグイン | 用途 |
| --- | --- |
| Contact Form 7 | お問い合わせ・資料ダウンロードフォーム |
| Advanced Custom Fields（ACF） | 導入事例・お知らせ・サービス Q&A のカスタムフィールド |
| Breadcrumb NavXT | パンくずリスト（未導入時はパンくず部分を表示しません） |

### 必要なカスタムフィールド

テーマ内で次のフィールド名を参照しています。

**導入事例（カスタム投稿タイプ `works`）**

- `company_business`
- `company_training`
- `company_reason`
- `company_introduction`

**お知らせ**

- `y-m-d`

**サービスページの Q&A**

- `question_1` ～ `question_5`
- `answer_1` ～ `answer_5`

フィールドグループは各投稿タイプ・固定ページに紐づけて設定してください。

## 固定ページ

テーマ内のハードコーディングされたリンクに対応するため、固定ページは次のスラッグで作成します。

| スラッグ | テンプレート | 表示 |
| --- | --- | --- |
| `/` | `front-page.php` | トップページ |
| `about` | `page-about.php` | 当社について |
| `service` | `page-service.php` | サービス |
| `case` | `archive-works.php` | 導入事例 |
| `news` | `home.php` | お知らせ |
| `contact` | `page-contact.php` | お問い合わせ |
| `contact-thanks` | `page-contact-thanks.php` | お問い合わせ完了 |
| `download` | `page-download.php` | 資料ダウンロード |
| `download-thanks` | `page-download-thanks.php` | 資料ダウンロード完了 |

## Contact Form 7

固定ページ内で次のショートコードが使用されています。

- お問い合わせ: `[contact-form-7 id="123" title="contact"]`
- 資料ダウンロード: `[contact-form-7 id="9f9c746" title="資料ダウンロード"]`

管理画面で実際のフォームを作成し、ショートコードの ID を各固定ページに合わせて変更してください。

送信完了時の遷移先は `functions.php` で次のパスに設定されています。

- `/download-thanks/`
- `/contact-thanks/`

## 導入事例・お知らせ

テーマ有効化後、管理画面に次が登録されます。

- カスタム投稿タイプ: `works`
- 投稿タイプ表示名: 「導入事例」
- アーカイブ URL: `/case/`
- カスタムタクソノミー: `training_course`
- タクソノミー URL: `/training-course/`

「導入事例」を作成する際は、サムネイル、研修コース、上記のカスタムフィールドを設定します。

お知らせは通常投稿を使用します。投稿は古い記事から新しい記事の順に表示される設定です。

## SCSS の編集とビルド

テーマには Dart Sass で生成できる SCSS ソースと、WordPress に読み込むコンパイル済み CSS が含まれています。

プロジェクトルートへ移動し、Dart Sass をインストールした環境で実行します。

```bash
npm install --global sass

sass sass/style.scss css/style.css --style expanded
sass sass/view.scss css/view.css --style expanded
```

開発中は監視モードを利用できます。

```bash
sass --watch sass/style.scss:css/style.css sass/view.scss:css/view.css
```

`css/reset.css` はリセット用スタイルです。
テーマでは `css/style.css` と `css/view.css` を読み込みます。

## 外部リソース

- Swiper 12（jsDelivr CDN）
- Google Fonts
  - Noto Sans JP
  - Fira Sans

## ブラウザキャッシュ

`functions.php` のスタイル・スクリプト登録では `filemtime()` をバージョン値として使用しています。
ファイル更新後はブラウザキャッシュを更新しやすくなります。

## ライセンス

このリポジトリにはライセンス情報が明示されていません。公開・再配布する場合は、プロジェクトオーナー([rinku214](https://github.com/rinku214))へライセンスを確認してください。