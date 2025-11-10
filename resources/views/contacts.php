
<div class="card">
  <h2>Контакты</h2>
  <form method="post" action="/contacts">
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($_SESSION['_csrf'] ?? '') ?>">
    <label>Email<br><input name="email" type="email" required></label><br><br>
    <label>Сообщение<br><textarea name="message" required></textarea></label><br><br>
    <button class="btn">Отправить</button>
  </form>
</div>
