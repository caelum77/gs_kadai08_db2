<?php

# DB接続
require_once('funcs.php');
$pdo = local_db_connect();

$stmt = $pdo->prepare('SELECT * FROM coffee_logs ORDER BY id DESC');
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php if (count($rows) > 0): ?>
    <table>
        <thead>
            <tr>
                <th class="actions-header" aria-label="操作"></th>
                <th>店名</th>
                <th>日付</th>
                <th>産地</th>
                <th>抽出方法</th>
                <th>価格</th>
                <th>メモ</th>
                <th>評価</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td class="actions-cell">
                        <div class="row-actions" aria-label="<?= h($row['shop']) ?>の操作">
                            <!-- 修正アイコンを押したら、index.php?edit_id=●に遷移する -->
                            <a class="action-icon" href="index.php?edit_id=<?= h($row['id']) ?>" aria-label="<?= h($row['shop']) ?>を修正">
                                <img src="src/icon_pen.svg" alt="" aria-hidden="true">
                            </a>
                            <!-- 削除アイコンを押したら、delete.php に id をPOSTで送る -->
                            <form method="post" action="delete.php" onsubmit="return confirm('本当にこの一杯を削除しますか？');">
                                <input type="hidden" name="id" value="<?= h($row['id']) ?>">
                                <button type="submit" class="action-icon delete-action" aria-label="<?= h($row['shop']) ?>を削除">
                                    <img src="src/icon_bin.svg" alt="" aria-hidden="true">
                                </button>
                            </form>
                        </div>
                    </td>
                    <td class="shop-cell"><?= h($row['shop']) ?></td>
                    <td>
                        <?php if ($row['date'] !== null && $row['date'] !== ''): ?>
                            <?= h($row['date']) ?>
                        <?php endif; ?>
                    </td>
                    <td><?= h($row['origin']) ?></td>
                    <td><?= h($row['brew']) ?></td>
                    <td>
                        <?php if ($row['price'] !== null && $row['price'] !== ''): ?>
                            <?= h($row['price']) ?>円
                        <?php endif; ?>
                    </td>
                    <td class="note-cell"><?= h($row['note']) ?></td>
                    <td class="rating-cell">
                        <?php $ratingValue = is_numeric($row['overall']) ? max(0, min(5, (int) $row['overall'])) : 0; ?>
                        <?php if ($ratingValue > 0): ?>
                            <span class="bean-rating" aria-label="5段階評価で<?= $ratingValue ?>">
                                <?php for ($i = 0; $i < $ratingValue; $i++): ?>
                                    <span class="brand-mark rating-bean" aria-hidden="true"></span>
                                <?php endfor; ?>
                            </span>
                        <?php else: ?>
                            <span class="empty-value">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <div class="empty-state">
        <span class="empty-state-mark" aria-hidden="true"></span>
        <p>まだ記録がありません。</p>
        <small>最初の一杯を左のフォームから登録してください。</small>
    </div>
<?php endif; ?>
