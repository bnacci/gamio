# Gamio 変更履歴

[English](CHANGELOG.md) · [Português (Brasil)](CHANGELOG.pt-BR.md) · [Español](CHANGELOG.es.md) · [日本語](CHANGELOG.ja.md)

## [未リリース](https://github.com/bnacci/gamio/compare/v1.0.0...main)

v1.0.0 以降の変更は、テスト、CI、コントリビューションガイドに限られます。パッケージの API とデータベーススキーマに変更はありません。

### テストと CI

- レベル 2 に必要な XP を 1 下回る場合、ちょうど満たす場合、1 上回る場合のテストを追加しました。ユーザーを再読み込みし、保存されたレベル、残り XP、累計 XP を確認します。
- 一度に複数レベル上がる場合、XP を受け取れないユーザーの残高が維持される場合、最大レベルで余剰 XP が発生する場合のテストを追加しました。
- CI では PHP 8.4 と 8.5 で SQLite を使って Pest を実行し、Composer のメタデータと PHP の構文を検証します。PHPUnit に単体テストと機能テストのスイートを定義し、テストが見つからなければ失敗するようにしました。
- GitHub Actions のワークフローを `actionlint` で検証する処理と、`main` ブランチの保護ルールを定義するファイルを追加しました。

### コミュニティ

- コントリビューションガイド、行動規範、貢献者一覧、Issue フォーム、プルリクエスト用チェックリストを追加しました。

## [1.0.0](https://github.com/bnacci/gamio/releases/tag/v1.0.0) - 2025-09-29

### 追加

- Laravel モデル向けに `Leveable` トレイトを追加しました。XP の付与、レベルの進捗確認、XP の受け取り資格とコインの管理、進捗のリセットができます。
- プレイヤーの順位、ランキング、レベルに応じたバッジを追加しました。バッジは `php artisan gamio:badge` で作成できます。
- 設定、データベースマイグレーション、ビューを同梱しました。`php artisan vendor:publish` でアプリケーションにコピーできます。
