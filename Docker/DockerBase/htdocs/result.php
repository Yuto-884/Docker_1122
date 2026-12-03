
<?php
require_once 'db_connect.php';

$user_id = 1;

// URLからカードIDを取得
$target_id = $_GET['target_id'] ?? 0;
$material_id = $_GET['material_id'] ?? 0;

try {
    // トランザクション開始
    $pdo->beginTransaction();

    // 強化対象カードを取得
    $sql = "
        SELECT *
        FROM user_cards
        WHERE id = :id
        AND user_id = :user_id
        FOR UPDATE
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'id' => $target_id,
        'user_id' => $user_id
    ]);

    $target = $stmt->fetch(PDO::FETCH_ASSOC);

    // 素材カードを取得
    $stmt->execute([
        'id' => $material_id,
        'user_id' => $user_id
    ]);

    $material = $stmt->fetch(PDO::FETCH_ASSOC);

    // カードの存在と指定を確認
    if (
        !$target ||
        !$material ||
        $target_id == $material_id ||
        $target['card_id'] != $material['card_id']
    ) {
        throw new Exception('カードの指定が正しくありません。');
    }

    // 素材カードが編成中か確認
    $sql = "
        SELECT COUNT(*)
        FROM team_members
        WHERE user_card_id = :material_id
        AND user_id = :user_id
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'material_id' => $material_id,
        'user_id' => $user_id
    ]);

    $is_in_team = $stmt->fetchColumn();

    if ($is_in_team > 0) {
        throw new Exception('編成中のカードは素材にできません。');
    }

    // 強化後のカードIDを取得
    $sql = "
        SELECT limit_break_card_id
        FROM cards
        WHERE id = :card_id
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'card_id' => $target['card_id']
    ]);

    $new_card = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$new_card || !$new_card['limit_break_card_id']) {
        throw new Exception('このカードは強化できません。');
    }

    // 素材カードを削除
    $sql = "
        DELETE FROM user_cards
        WHERE id = :id
        AND user_id = :user_id
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'id' => $material_id,
        'user_id' => $user_id
    ]);

    // 強化対象カードのカードIDを変更
    $sql = "
        UPDATE user_cards
        SET card_id = :new_card_id
        WHERE id = :target_id
        AND user_id = :user_id
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'new_card_id' => $new_card['limit_break_card_id'],
        'target_id' => $target_id,
        'user_id' => $user_id
    ]);

    // 変更を確定
    $pdo->commit();

    $message = '限界突破成功！';

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $message = '限界突破失敗：' . $e->getMessage();
}

// 結果のカード情報を取得
$sql = "
    SELECT
        user_cards.id,
        user_cards.card_id,
        cards.name,
        cards.hp,
        cards.atk,
        cards.def
    FROM user_cards
    JOIN cards
        ON user_cards.card_id = cards.id
    WHERE user_cards.id = :target_id
    AND user_cards.user_id = :user_id
";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    'target_id' => $target_id,
    'user_id' => $user_id
]);

$result = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>限界突破結果</title>
</head>
<body>

<h1>限界突破結果</h1>

<h2><?= htmlspecialchars($message) ?></h2>

<?php if ($result): ?>
    <p>カード名：<?= htmlspecialchars($result['name']) ?></p>
    <p>新しいカードID：<?= htmlspecialchars($result['card_id']) ?></p>
    <p>HP：<?= htmlspecialchars($result['hp']) ?></p>
    <p>攻撃力：<?= htmlspecialchars($result['atk']) ?></p>
    <p>防御力：<?= htmlspecialchars($result['def']) ?></p>
<?php endif; ?>

<a href="index.php">カード一覧に戻る</a>

</body>
</html>

