<?php
// データの修正モード用にコード記載
// GETメソッドでURLに$edit_idがあれば取得し、$isEditをTrueに変更（＝修正モード）
require_once('funcs.php');
$pdo = local_db_connect();

$editRow = null;
$isEdit = false;
$editId = $_GET['edit_id'] ?? '';

if ($editId !== '' && ctype_digit($editId)) {
    $stmt = $pdo->prepare('SELECT * FROM coffee_logs WHERE id = :id');
    $stmt->bindValue(':id', (int) $editId, PDO::PARAM_INT);
    $stmt->execute();
    $fetchedRow = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($fetchedRow !== false) {
        $editRow = $fetchedRow;
        $isEdit = true;
    }
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="お気に入りのコーヒーを記録する、私だけのコーヒー図鑑">
    <title>MYコーヒー図鑑</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="index.php" aria-label="MYコーヒー図鑑 トップ">
            <span class="brand-mark" aria-hidden="true"></span>
            <span class="brand-name">MY COFFEE LIBRARY</span>
        </a>
        <p class="header-note">A small record of good coffee.</p>
    </header>

    <main class="page-grid">
        <section class="entry-panel" aria-labelledby="entry-title">
            <div class="section-heading">
                <div class="heading-top">
                    <p class="eyebrow">NEW ENTRY</p>
                    <button class="panel-toggle" id="panelToggle" type="button" aria-expanded="true" aria-label="登録画面をたたむ">
                        <span class="toggle-icon" aria-hidden="true"></span>
                    </button>
                </div>
                <h1 id="entry-title">今日の一杯を記録する</h1>
                <p class="lead">おいしかった記憶を、少しずつ集めていきましょう。</p>
            </div>

            <?php if (($_GET['error'] ?? '') === 'required'): ?>
                <p class="form-error" role="alert">店名と総合評価を入力してください。</p>
            <?php elseif (($_GET['error'] ?? '') === 'invalid_date'): ?>
                <p class="form-error" role="alert">日付は正しい形式で入力してください。</p>
            <?php endif; ?>

            <form class="coffee-form" action="<?= $isEdit ? 'update.php' : 'insert.php' ?>" method="post">
                <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?= h($editRow['id']) ?>">
                <?php endif; ?>

                <div class="form-field">
                    <label for="shop">店名  <span class="required-label">(必須)</span></label>
                    <input id="shop" type="text" name="shop" value="<?= h($editRow['shop'] ?? '') ?>" placeholder="例：清澄ロースタリー" required>
                </div>

                <div class="form-row">
                    <div class="form-field">
                        <label for="date">日付</label>
                        <input id="date" type="date" name="date" value="<?= h($editRow['date'] ?? '') ?>">
                    </div>
                    <div class="form-field">
                        <label for="price">価格</label>
                        <div class="input-with-unit">
                            <input id="price" type="number" name="price" min="0" step="1" value="<?= h($editRow['price'] ?? '') ?>" placeholder="600">
                            <span>円</span>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-field">
                        <label for="origin">産地</label>
                        <input id="origin" type="text" name="origin" value="<?= h($editRow['origin'] ?? '') ?>" placeholder="例：Ethiopia">
                    </div>
                    <div class="form-field">
                        <label for="brew">抽出方法</label>
                        <input id="brew" type="text" name="brew" value="<?= h($editRow['brew'] ?? '') ?>" placeholder="例：Pour Over">
                    </div>
                </div>

                <div class="form-field">
                    <label for="note">テイスティングメモ</label>
                    <textarea id="note" name="note" rows="3" placeholder="香りや味わい、その日の気分など"><?= h($editRow['note'] ?? '') ?></textarea>
                </div>

                <div class="form-field">
                    <label for="overall">総合評価  <span class="required-label">(必須)</span></label>
                    <select id="overall" name="overall" required>
                        <option value="">選択してください</option>
                        <option value="5" <?= ($editRow['overall'] ?? '') == '5' ? 'selected' : '' ?>>5 — またすぐ飲みたい</option>
                        <option value="4" <?= ($editRow['overall'] ?? '') == '4' ? 'selected' : '' ?>>4 — とてもおいしい</option>
                        <option value="3" <?= ($editRow['overall'] ?? '') == '3' ? 'selected' : '' ?>>3 — おいしい</option>
                        <option value="2" <?= ($editRow['overall'] ?? '') == '2' ? 'selected' : '' ?>>2 — まずまず</option>
                        <option value="1" <?= ($editRow['overall'] ?? '') == '1' ? 'selected' : '' ?>>1 — 好みと少し違う</option>
                    </select>
                </div>

                <button class="submit-button <?= $isEdit ? 'update-button' : '' ?>" type="submit">
                    <span><?= $isEdit ? 'この一杯に修正' : 'この一杯を登録' ?></span>
                    <span aria-hidden="true">→</span>
                </button>
            </form>
        </section>

        <section class="list-panel" aria-labelledby="list-title">
            <div class="list-header">
                <div>
                    <p class="eyebrow">COFFEE LOG</p>
                    <h2 id="list-title">これまでの一杯</h2>
                </div>
                <span class="list-caption">MY COLLECTION</span>
            </div>

            <div class="table-shell">
                <?php include 'list.php'; ?>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <small>&copy; Coffee Finder 2026</small>
        <span>BREW · TASTE · REMEMBER</span>
    </footer>

    <script>
        const pageGrid = document.querySelector('.page-grid');
        const panelToggle = document.querySelector('#panelToggle');

        if (pageGrid && panelToggle) {
            panelToggle.addEventListener('click', () => {
                const isCollapsed = pageGrid.classList.toggle('is-collapsed');
                panelToggle.setAttribute('aria-expanded', String(!isCollapsed));
                panelToggle.setAttribute('aria-label', isCollapsed ? '登録画面を開く' : '登録画面をたたむ');
            });
        }
    </script>
</body>
</html>
