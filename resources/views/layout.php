
<?php $title = $title ?? 'ATU'; $view = $view ?? (basename(__FILE__)); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($title) ?></title>
<meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['_csrf'] ?? '') ?>">
<style>
body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,'Helvetica Neue',Arial,sans-serif;margin:0;padding:0;background:#f7f7f9;}
header,footer{background:#111827;color:#fff;padding:12px 20px;}
main{padding:20px;max-width:1000px;margin:0 auto;}
a{color:#2563eb;text-decoration:none;margin-right:12px}
.card{background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:16px;box-shadow:0 1px 2px rgba(0,0,0,.04);}
.grid{display:grid;gap:16px;grid-template-columns: repeat(auto-fit,minmax(260px,1fr));}
.btn{display:inline-block;background:#2563eb;color:#fff;padding:8px 12px;border-radius:8px}
.btn-ghost{background:transparent;border:1px solid #2563eb;color:#2563eb}
input,textarea,select{width:100%;padding:8px;border:1px solid #e5e7eb;border-radius:8px}
.kanban{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;}
.col{background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:10px;min-height:300px}
.task{background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;padding:8px;margin-bottom:8px;cursor:grab}
.small{color:#6b7280;font-size:12px}
</style>
</head>
<body>
<header>
  <strong>ATU PHP App</strong>
  <nav style="display:inline-block;margin-left:16px;">
    <a href="/">Главная</a>
    <a href="/about">О нас</a>
    <a href="/contacts">Контакты</a>
    <a href="/admin">Админ</a>
    <a href="/admin/kanban">Kanban</a>
    <?php if(isset($_SESSION['user'])): ?>
      <form action="/logout" method="post" style="display:inline;">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($_SESSION['_csrf'] ?? '') ?>">
        <button class="btn btn-ghost" style="margin-left:8px;">Выход</button>
      </form>
    <?php else: ?>
      <a href="/login" style="margin-left:8px;">Вход</a>
    <?php endif; ?>
  </nav>
</header>
<main>
<?php require __DIR__ . '/'.($view ?? 'home').'.php'; ?>
</main>
<footer><span class="small">© ATU · <?= date('Y') ?></span></footer>
<script>
function csrfToken(){return document.querySelector('meta[name="csrf-token"]').getAttribute('content')||'';}
async function api(url, method='GET', data=null){
  const opt={method, headers:{'Content-Type':'application/json','X-CSRF-Token':csrfToken()}};
  if(data) opt.body=JSON.stringify(data);
  const r=await fetch(url,opt); return await r.json();
}
</script>
</body>
</html>
