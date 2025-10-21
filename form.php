<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>フォーム入力<title>
</head>
<body>
    <h1>フォーム入力<</h1>
    <form action="confirm_book.php"method="post>
    　<label for="username">名前:</label>
      <input type="text"id="username"name="username"><br><br>


      <label for="age">年齢:</label>
      <input type="text"id="age"name="age"><br><br>


      <label for="tel">電話番号:</label>
      <input type="text"id="tel"name="tel"><br><br>

      <label for="mail">メールアドレス:</label>
      <input type="text"id="mail"name="mail"><br><br>

      <label for="address">住所:</label>
      <input type="text"id="address"name="address"><br><br>

      <label for="question">質問:</label>
      <input type="text"id="question"name="question"><br><br>

      <label for="gender">性別:</label>
      <input type="rabio"id="male"name="gender" value=male"><br><br>
      <label for="male">男性</label>

      <input type="radio" id="femele" name="gender" value="female"><br><br>
      <label for="female">女性</label>

      <button type="submit">送信</buttou>
   </form>
</body>
</html>



