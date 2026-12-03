<?php
require_once 'db_connect.php';

$card_id = $_GET['card_id'] ?? 0;
$user_id = 1;

// 強化対象カードを1枚取得
$sql = "
    SELECT
        user_cards.id AS user_card_id,
        cards.name
    FROM user_cards
    JOIN cards
        ON user_cards.card_id = cards.id
    WHERE user_cards.user_id = :user_id
    AND user_cards.card_id = :card_id
    ORDER BY user_cards.id
    LIMIT 1
";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    'user_id' => $user_id,
    'card_id' => $card_id
]);

$target_card = $stmt->fetch(PDO::FETCH_ASSOC);

// 素材候補を取得（編成中のカードは除外）
$sql = "
    SELECT
        user_cards.id AS user_card_id,
        cards.name
    FROM user_cards
    JOIN cards
        ON user_cards.card_id = cards.id
    WHERE user_cards.user_id = :user_id
    AND user_cards.card_id = :card_id
    AND user_cards.id != :target_id
    AND NOT EXISTS (
        SELECT 1
        FROM team_members
        WHERE team_members.user_card_id = user_cards.id
    )
";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    'user_id' => $user_id,
    'card_id' => $card_id,
    'target_id' => $target_card['user_card_id'] ?? 0
]);

$materials = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>限界突破 - 素材選択</title>
</head>
<body>

<h1>限界突破</h1>
<h2>素材カードを選択してください</h2>

<?php if ($target_card): ?>
    <h3>強化対象：<?= htmlspecialchars($target_card['name']) ?></h3>

    <?php if ($materials): ?>
        <?php foreach ($materials as $material): ?>
            <div>
                <a href="result.php?target_id=<?= htmlspecialchars($target_card['user_card_id']) ?>&material_id=<?= htmlspecialchars($material['user_card_id']) ?>">
                    <?= htmlspecialchars($material['name']) ?>
                    （所持カードID：<?= htmlspecialchars($material['user_card_id']) ?>）
                </a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>素材にできるカードがありません。</p>
    <?php endif; ?>

<?php else: ?>
    <p>カードが見つかりません。</p>
<?php endif; ?>

<a href="index.php">戻る</a>

</body>
</html>
