<?php

session_start();

$results = $_SESSION['gacha_results'] ?? [];

if (empty($results)) {
    exit('ガチャ結果がありません。先にガチャを引いてください。');
}

?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>10連ガチャ結果</title>
    <style>
        body {
            font-family: sans-serif;
            background: #f2f2f2;
            text-align: center;
            padding: 30px;
        }

        h1 {
            color: #333;
        }

        .result {
            background: white;
            border-radius: 10px;
            padding: 15px;
            margin: 10px auto;
            max-width: 400px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .result img {
            width: 150px;
            height: 150px;
            object-fit: contain;
            display: block;
            margin: 10px auto;
        }

        .N {
            color: gray;
        }

        .R {
            color: blue;
        }

        .SR {
            color: purple;
        }

        .SSR {
            color: orange;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 25px;
            background: #333;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

    <h1>10連ガチャ結果</h1>

    <?php foreach ($results as $index => $item): ?>
        <div class="result">
            <h2 class="<?= htmlspecialchars($item['rarity'], ENT_QUOTES, 'UTF-8') ?>">
                <?= $index + 1 ?>回目：<?= htmlspecialchars($item['rarity'], ENT_QUOTES, 'UTF-8') ?>
            </h2>

            <img
                src="images/<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($item['item_name'], ENT_QUOTES, 'UTF-8') ?>"
            >

            <p>
                <?= htmlspecialchars($item['item_name'], ENT_QUOTES, 'UTF-8') ?>
            </p>
        </div>
    <?php endforeach; ?>

    <a href="gacha_form.html">もう一度10連ガチャを引く</a>

</body>
</html>