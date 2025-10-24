<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>入力内容確認</title>
    <link rel="stylesheet"href="style.css">
</head>
<body>
    <h1>入力内容確認</h1>

    <?php
        $name=htmlspecialchars($_POST["name"]);
        $age=htmlspecialchars($_POST["age"]);
        $phone=htmlspecialchars($POST["phone"]);
        $email=htmlspecialchars($POST["email"]);
        $address=htmlspecialchars($POST["address"]);
        $question=htmlspecialchars($POST["question"]);
        $gender=htmlspecialchars($POST["gender"]);
    ?>

        <p>名前:<?= $name ?></p>
        <p>年齢:<?= $age ?></p>
        <p>電話番号:<?= $phone ?></p>
        <p>メールアドレス:<?= $email ?></p>
        <p>住所:<?= $address ?></p>
        <p>質問:<?= $question ?></p>
        <p>性別:<?= $gender ?></p>
</body>
</html>

