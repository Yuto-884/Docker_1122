p<?php
require_once 'db_connect.php';

// ユーザーID
$user_id = 1;

// 2枚以上持っているカードを取得
$sql = "
    SELECT
        cards.id,
        cards.name,
        COUNT(user_cards.id) AS card_count
    FROM user_cards
    JOIN cards
        ON user_cards.card_id = cards.id
    WHERE user_cards.user_id = :user_id
    GROUP BY cards.id, cards.name
    HAVING COUNT(user_cards.id) >= 2
";

$stmt = $pdo->prepare($sql);
$stmt->execute(['user_id' => $user_id]);

$cards = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>限界突破 - カード選択</title>
</head>
<body>

    <h1>限界突破</h1>
    <h2>強化するカードを選択してください</h2>

    <?php foreach ($cards as $card): ?>
        <div>
            <a href="material.php?card_id=<?= htmlspecialchars($card['id']) ?>">
                <?= htmlspecialchars($card['name']) ?>
            </a>

            （所持枚数：<?= htmlspecialchars($card['card_count']) ?>枚）
        </div>
    <?php endforeach; ?>

</body>
</html>
