
<?php

require_once 'db_connect.php';

session_start();

// ガチャアイテムを取得
$stmt = $pdo->query("SELECT * FROM gacha_items");
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 景品が登録されていない場合
if (empty($items)) {
    exit('ガチャアイテムが登録されていません。');
}

// 重みの合計を計算
$totalWeight = 0;

foreach ($items as $item) {
    $totalWeight += (int)$item['weight'];
}

// 10連ガチャ
$results = [];

for ($i = 0; $i < 10; $i++) {
    $random = random_int(1, $totalWeight);
    $currentWeight = 0;

    foreach ($items as $item) {
        $currentWeight += (int)$item['weight'];

        if ($random <= $currentWeight) {
            $results[] = $item;
            break;
        }
    }
}

// ガチャ履歴をデータベースに保存
$userId = 1;

$historyStmt = $pdo->prepare(
    "INSERT INTO gacha_history (user_id, gacha_item_id)
     VALUES (:user_id, :gacha_item_id)"
);

foreach ($results as $result) {
    $historyStmt->execute([
        ':user_id' => $userId,
        ':gacha_item_id' => $result['id']
    ]);
}

// 結果をセッションに保存
$_SESSION['gacha_results'] = $results;

// 結果画面へ移動
header('Location: gacha_result.php');
exit;

