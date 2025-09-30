<<<<<<< HEAD
<?php
$x = "Read. Think. Repeat.";
$y = "© " . date("Y") . " BookNest";
$t0 = microtime(true);

$blocks = [
  1 => ["title"=>"BookNest — блог про книги","text"=>"Онлайн-щоденник для всіх книголюбів."],
  2 => ["title"=>"Що читаю зараз","text"=>"«Дюна», «Project Hail Mary», «Тіні вітру»"],
  3 => ["title"=>"Статистика","text"=>"Прочитано 27 книжок у цьому році."],
  4 => ["title"=>"Анонси","text"=>"Книжковий ярмарок у Львові."],
  5 => ["title"=>"Огляд дня","text"=>"Сьогодні: «Дюна» — класична наукова фантастика."],
  6 => ["title"=>"Цитати","text"=>"«Читання — це бесіда з наймудрішими…»"],
  7 => ["title"=>"Пиши рецензії — надихай інших читати","text"=>""],
];

$paras = [
  2 => [
    "Зараз у фокусі — всесвіт «Дюни»: політика, екологія і сила міфу.",
    "Паралельно тримаю в руках «Project Hail Mary» — за науковим драйвом.",
    "Для душі — «Тіні вітру», щоб не забути смак бібліотечних провулків."
  ],
  3 => [
    "Цього року вдалось втримати темп читання без марафонів за одну ніч.",
    "Серед жанрів лідирують фантастика і нон-фікшн про мислення."
  ],
  4 => [
    "Найближча подія: ярмарок.",
    "Зустріч з автором."
  ],
  5 => [
    "«Дюна» вражає масштабом світу та дисципліною деталей.",
    "Найбільше чіпляє питання влади над ресурсами й пам’яттю спільнот."
  ],
  6 => [
    "«Ми — це те, що ми читаємо, і як ми це осмислюємо».",
    "«Книга — це розмова, яку можна почати будь-коли»."
  ],
  7 => [
    "Опиши враження просто: що сподобалось, що ні, і для кого ця книга.",
    "Коротко сформулюй думку: одна теза — один абзац.",
    "Додай цитату, яка підсумовує тон або ідею твору."
  ],
];

$menu = [
  ["Головна", "index.php"],
  ["Бібліотека", "library.php"],
  ["Рецензії", "review.php"],
  ["Плани читання", "plans.php"],
  ["Контакти", "contacts.php"]
];
?>
<!doctype html>
<html lang="uk">
<head>
<meta charset="utf-8">
<title>Варіант 9 — без перегородок</title>
<style>
  :root{ --gap:12px; --r:12px; --blue:#cfe1f7; --peach:#fde5d7; --sage:#e8f0d9; --ink:#1e1e20; --paper:#f7f8fc; }
  *{box-sizing:border-box}
  body{margin:0;font:16px/1.5 system-ui,Segoe UI,Arial;background:#fbfbfd;color:var(--ink)}
  .wrap{max-width:980px;margin:24px auto;padding:0 var(--gap)}
  .frame{background:var(--paper);border:2px solid #0001;border-radius:14px;padding:var(--gap);
         display:grid;grid-template-rows:auto auto 1fr auto;gap:var(--gap)}

  header{background:var(--blue);border-radius:var(--r);padding:16px;min-height:66px;position:relative;display:flex;align-items:center;justify-content:flex-end;padding-right:80px;}
  header h1{margin:0;font-size:20px}
  .badge{position:absolute;background:#fff;border:2px solid #0001;padding:6px 10px;border-radius:8px;font-weight:600}
  .badge.x{left:16px;top:14px}
  .badge.y{right:16px;top:14px}

  .middle{
    display:grid; gap:var(--gap);
    grid-template-columns: 1.15fr 0.95fr 1.4fr;
    grid-template-rows: 80px 1fr;
  }
  .b2{ grid-column:1; grid-row:1 / span 2; background:var(--peach); border-radius:var(--r); padding:16px; }
  .b3{ grid-column:2; grid-row:1 / span 2; background:var(--sage);  border-radius:var(--r); padding:16px; }

  .right{ grid-column:3; grid-row:1 / span 2; display:grid; gap:var(--gap);
          grid-template-rows: 80px 1fr; }
  .b4{ background:var(--peach); border-radius:var(--r); padding:12px 16px; display:flex;align-items:center;}
  .bottom{ display:grid; gap:var(--gap); grid-template-columns: 1fr 1fr; }
  .b5{ background:#fff; border-radius:var(--r); padding:16px;}
  .b6{ background:var(--sage); border-radius:var(--r); padding:16px;}


  footer{
    background:var(--blue);
    border-radius:var(--r);
    padding:16px;
    min-height:66px;
    position:relative;
    display:block;           
    padding-right:160px;      
  }
  footer p{ margin:0 0 8px; }

  h2{margin:0 0 10px;font-size:18px}
  p{margin:0}

  /* --- ГАМБУРГЕР ТА САЙДБАР ---- */
  .hamburger{
    position:absolute; right:16px; top:14px; width:38px; height:38px;
    border-radius:8px; border:2px solid #0001; background:#fff; cursor:pointer;
    display:flex; align-items:center; justify-content:center; z-index:3;
  }
  .hamburger span, .hamburger::before, .hamburger::after{
    content:""; display:block; width:20px; height:2px; background:#333; position:absolute;
  }
  .hamburger span{transform:none}
  .hamburger::before{transform:translateY(-6px)}
  .hamburger::after {transform:translateY(6px)}

  .overlay{
    position:fixed; inset:0; background:rgba(0,0,0,.25); opacity:0; pointer-events:none; transition:opacity .2s ease; z-index:9;
  }
  .overlay.open{opacity:1; pointer-events:auto;}

  .sidebar{
    position:fixed; top:0; right:-320px; width:300px; height:100vh; z-index:10;
    background:#fff; box-shadow:-8px 0 24px rgba(0,0,0,.12); transition:right .25s ease;
    padding:18px;
  }
  .sidebar.open{ right:0; }
  .sidebar header{ background:none; border-radius:0; padding:0; min-height:auto; justify-content:space-between}
  .sidebar h3{ margin:0; font-size:18px}
  .sidebar .close{ background:#f3f3f3; border:1px solid #ddd; border-radius:8px; width:34px; height:34px; cursor:pointer}
  .menu-list{ list-style:none; padding:8px 0 0 0; margin:0}
  .menu-list li{ margin:6px 0 }
  .menu-list a{ display:block; padding:10px 12px; border-radius:8px; text-decoration:none; color:#111; background:#f7f8fc; border:1px solid #e6e8ef}
  .menu-list a:hover{ background:#eef2ff }
</style>
</head>
<body>
<div class="wrap">
  <div class="frame">

    <!-- 1 -->
    <header>
      <div class="badge x"><?= htmlspecialchars($x) ?></div>
      <h1><?= htmlspecialchars($blocks[1]["title"]) ?></h1>

      <!-- Гамбургер -->
      <button class="hamburger" id="hamburger" aria-label="Меню" title="Меню">
        <span></span>
      </button>
    </header>

    <!-- 2–6 -->
    <main class="middle">
      <section class="b2">
        <h2><?= htmlspecialchars($blocks[2]["title"]) ?></h2>
        <?php foreach(($paras[2] ?? []) as $p): ?>
          <p><?= htmlspecialchars($p) ?></p>
        <?php endforeach; ?>
      </section>

      <section class="b3">
        <h2><?= htmlspecialchars($blocks[3]["title"]) ?></h2>
        <?php foreach(($paras[3] ?? []) as $p): ?>
          <p><?= htmlspecialchars($p) ?></p>
        <?php endforeach; ?>
      </section>

      <section class="right">
        <div class="b4">
          <div>
            <strong><?= htmlspecialchars($blocks[4]["title"]) ?></strong>
            <?php foreach(($paras[4] ?? []) as $p): ?>
              <p><?= htmlspecialchars($p) ?></p>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="bottom">
          <article class="b5">
            <h2><?= htmlspecialchars($blocks[5]["title"]) ?></h2>
            <?php foreach(($paras[5] ?? []) as $p): ?>
              <p><?= htmlspecialchars($p) ?></p>
            <?php endforeach; ?>
          </article>
          <aside class="b6">
            <h2><?= htmlspecialchars($blocks[6]["title"]) ?></h2>
            <?php foreach(($paras[6] ?? []) as $p): ?>
              <p><?= htmlspecialchars($p) ?></p>
            <?php endforeach; ?>
          </aside>
        </div>
      </section>
    </main>

    <!-- 7 -->
    <footer>
      <strong><?= htmlspecialchars($blocks[7]["title"]) ?></strong>
      <?php foreach(($paras[7] ?? []) as $p): ?>
        <p><?= htmlspecialchars($p) ?></p>
      <?php endforeach; ?>
      <div class="badge y"><?= htmlspecialchars($y) ?></div>

      <button onclick="resetAllEdits()">Скинути всі зміни</button>
    </footer>

  </div>
</div>

<!-- --Оверлей + меню-- -->
<div class="overlay" id="overlay"></div>
<aside class="sidebar" id="sidebar" role="dialog" aria-modal="true" aria-hidden="true">
  <header>
    <h3>Меню</h3>
    <button class="close" id="closeBtn" aria-label="Закрити">✕</button>
  </header>
  <ul class="menu-list">
    <?php foreach($menu as [$label,$href]): ?>
      <li><a href="<?= htmlspecialchars($href) ?>"><?= htmlspecialchars($label) ?></a></li>
    <?php endforeach; ?>
  </ul>
</aside>

<script>
(function(){
  const btn = document.getElementById('hamburger');
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('overlay');
  const closeBtn = document.getElementById('closeBtn');

  function openMenu(){
    sidebar.classList.add('open');
    overlay.classList.add('open');
    sidebar.setAttribute('aria-hidden','false');
  }
  function closeMenu(){
    sidebar.classList.remove('open');
    overlay.classList.remove('open');
    sidebar.setAttribute('aria-hidden','true');
  }

  btn.addEventListener('click', openMenu);
  overlay.addEventListener('click', closeMenu);
  closeBtn.addEventListener('click', closeMenu);

  window.addEventListener('keydown', (e)=>{ if(e.key === 'Escape') closeMenu(); });

  ['dragenter','dragover'].forEach(ev=>{
    btn.addEventListener(ev, (e)=>{ e.preventDefault(); openMenu(); });
  });
  btn.addEventListener('drop', (e)=>{ e.preventDefault(); });
})();

function resetAllEdits(){
  for (let key in localStorage){
    if (key.startsWith('bn:edit:')) localStorage.removeItem(key);
  }
  location.reload(); 
}
</script>

<script>
  window.__serverGenMs = Math.round((<?= json_encode(microtime(true)) ?> - <?= json_encode($t0) ?>) * 1000);
</script>
<script src="js/editable.js"></script>

</body>
</html>
=======
<?php
$x = "Read. Think. Repeat.";
$y = "© " . date("Y") . " BookNest";

$blocks = [
  1 => ["title"=>"BookNest — блог про книги","text"=>"Онлайн-щоденник для всіх книголюбів."],
  2 => ["title"=>"Що читаю зараз","text"=>"«Дюна», «Project Hail Mary», «Тіні вітру»"],
  3 => ["title"=>"Статистика","text"=>"Прочитано 27 книжок у цьому році."],
  4 => ["title"=>"Анонси","text"=>"Книжковий ярмарок у Львові."],
  5 => ["title"=>"Огляд дня","text"=>"Сьогодні: «Дюна» — класична наукова фантастика."],
  6 => ["title"=>"Цитати","text"=>"«Читання — це бесіда з наймудрішими…»"],
  7 => ["title"=>"Пиши рецензії — надихай інших читати","text"=>""],
];

$paras = [
  2 => [
    "Зараз у фокусі — всесвіт «Дюни»: політика, екологія і сила міфу.",
    "Паралельно тримаю в руках «Project Hail Mary» — за науковим драйвом.",
    "Для душі — «Тіні вітру», щоб не забути смак бібліотечних провулків."
  ],
  3 => [
    "Цього року вдалось втримати темп читання без марафонів за одну ніч.",
    "Серед жанрів лідирують фантастика і нон-фікшн про мислення."
  ],
  4 => [
    "Найближча подія: ярмарок.",
    "Зустріч з автором."
  ],
  5 => [
    "«Дюна» вражає масштабом світу та дисципліною деталей.",
    "Найбільше чіпляє питання влади над ресурсами й пам’яттю спільнот."
  ],
  6 => [
    "«Ми — це те, що ми читаємо, і як ми це осмислюємо».",
    "«Книга — це розмова, яку можна почати будь-коли»."
  ],
  7 => [
    "Опиши враження просто: що сподобалось, що ні, і для кого ця книга.",
    "Коротко сформулюй думку: одна теза — один абзац.",
    "Додай цитату, яка підсумовує тон або ідею твору."
  ],
];

$menu = [
  ["Головна", "index.php"],
  ["Бібліотека", "library.php"],
  ["Рецензії", "review.php"],
  ["Плани читання", "plans.php"],
  ["Контакти", "contacts.php"]
];
?>
<!doctype html>
<html lang="uk">
<head>
<meta charset="utf-8">
<title>Варіант 9 — без перегородок</title>
<style>
  :root{ --gap:12px; --r:12px; --blue:#cfe1f7; --peach:#fde5d7; --sage:#e8f0d9; --ink:#1e1e20; --paper:#f7f8fc; }
  *{box-sizing:border-box}
  body{margin:0;font:16px/1.5 system-ui,Segoe UI,Arial;background:#fbfbfd;color:var(--ink)}
  .wrap{max-width:980px;margin:24px auto;padding:0 var(--gap)}
  .frame{background:var(--paper);border:2px solid #0001;border-radius:14px;padding:var(--gap);
         display:grid;grid-template-rows:auto auto 1fr auto;gap:var(--gap)}

  header{background:var(--blue);border-radius:var(--r);padding:16px;min-height:66px;position:relative;display:flex;align-items:center;justify-content:flex-end;padding-right:80px;}
  header h1{margin:0;font-size:20px}
  .badge{position:absolute;background:#fff;border:2px solid #0001;padding:6px 10px;border-radius:8px;font-weight:600}
  .badge.x{left:16px;top:14px}
  .badge.y{right:16px;top:14px}

  .middle{
    display:grid; gap:var(--gap);
    grid-template-columns: 1.15fr 0.95fr 1.4fr;
    grid-template-rows: 80px 1fr;
  }
  .b2{ grid-column:1; grid-row:1 / span 2; background:var(--peach); border-radius:var(--r); padding:16px; }
  .b3{ grid-column:2; grid-row:1 / span 2; background:var(--sage);  border-radius:var(--r); padding:16px; }

  .right{ grid-column:3; grid-row:1 / span 2; display:grid; gap:var(--gap);
          grid-template-rows: 80px 1fr; }
  .b4{ background:var(--peach); border-radius:var(--r); padding:12px 16px; display:flex;align-items:center;}
  .bottom{ display:grid; gap:var(--gap); grid-template-columns: 1fr 1fr; }
  .b5{ background:#fff; border-radius:var(--r); padding:16px;}
  .b6{ background:var(--sage); border-radius:var(--r); padding:16px;}


  footer{
    background:var(--blue);
    border-radius:var(--r);
    padding:16px;
    min-height:66px;
    position:relative;
    display:block;           
    padding-right:160px;      
  }
  footer p{ margin:0 0 8px; }

  h2{margin:0 0 10px;font-size:18px}
  p{margin:0}

  /* --- ГАМБУРГЕР ТА САЙДБАР ---- */
  .hamburger{
    position:absolute; right:16px; top:14px; width:38px; height:38px;
    border-radius:8px; border:2px solid #0001; background:#fff; cursor:pointer;
    display:flex; align-items:center; justify-content:center; z-index:3;
  }
  .hamburger span, .hamburger::before, .hamburger::after{
    content:""; display:block; width:20px; height:2px; background:#333; position:absolute;
  }
  .hamburger span{transform:none}
  .hamburger::before{transform:translateY(-6px)}
  .hamburger::after {transform:translateY(6px)}

  .overlay{
    position:fixed; inset:0; background:rgba(0,0,0,.25); opacity:0; pointer-events:none; transition:opacity .2s ease; z-index:9;
  }
  .overlay.open{opacity:1; pointer-events:auto;}

  .sidebar{
    position:fixed; top:0; right:-320px; width:300px; height:100vh; z-index:10;
    background:#fff; box-shadow:-8px 0 24px rgba(0,0,0,.12); transition:right .25s ease;
    padding:18px;
  }
  .sidebar.open{ right:0; }
  .sidebar header{ background:none; border-radius:0; padding:0; min-height:auto; justify-content:space-between}
  .sidebar h3{ margin:0; font-size:18px}
  .sidebar .close{ background:#f3f3f3; border:1px solid #ddd; border-radius:8px; width:34px; height:34px; cursor:pointer}
  .menu-list{ list-style:none; padding:8px 0 0 0; margin:0}
  .menu-list li{ margin:6px 0 }
  .menu-list a{ display:block; padding:10px 12px; border-radius:8px; text-decoration:none; color:#111; background:#f7f8fc; border:1px solid #e6e8ef}
  .menu-list a:hover{ background:#eef2ff }
</style>
</head>
<body>
<div class="wrap">
  <div class="frame">

    <!-- 1 -->
    <header>
      <div class="badge x"><?= htmlspecialchars($x) ?></div>
      <h1><?= htmlspecialchars($blocks[1]["title"]) ?></h1>

      <!-- Гамбургер -->
      <button class="hamburger" id="hamburger" aria-label="Меню" title="Меню">
        <span></span>
      </button>
    </header>

    <!-- 2–6 -->
    <main class="middle">
      <section class="b2">
        <h2><?= htmlspecialchars($blocks[2]["title"]) ?></h2>
        <?php foreach(($paras[2] ?? []) as $p): ?>
          <p><?= htmlspecialchars($p) ?></p>
        <?php endforeach; ?>
      </section>

      <section class="b3">
        <h2><?= htmlspecialchars($blocks[3]["title"]) ?></h2>
        <?php foreach(($paras[3] ?? []) as $p): ?>
          <p><?= htmlspecialchars($p) ?></p>
        <?php endforeach; ?>
      </section>

      <section class="right">
        <div class="b4">
          <div>
            <strong><?= htmlspecialchars($blocks[4]["title"]) ?></strong>
            <?php foreach(($paras[4] ?? []) as $p): ?>
              <p><?= htmlspecialchars($p) ?></p>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="bottom">
          <article class="b5">
            <h2><?= htmlspecialchars($blocks[5]["title"]) ?></h2>
            <?php foreach(($paras[5] ?? []) as $p): ?>
              <p><?= htmlspecialchars($p) ?></p>
            <?php endforeach; ?>
          </article>
          <aside class="b6">
            <h2><?= htmlspecialchars($blocks[6]["title"]) ?></h2>
            <?php foreach(($paras[6] ?? []) as $p): ?>
              <p><?= htmlspecialchars($p) ?></p>
            <?php endforeach; ?>
          </aside>
        </div>
      </section>
    </main>

    <!-- 7 -->
    <footer>
      <strong><?= htmlspecialchars($blocks[7]["title"]) ?></strong>
      <?php foreach(($paras[7] ?? []) as $p): ?>
        <p><?= htmlspecialchars($p) ?></p>
      <?php endforeach; ?>
      <div class="badge y"><?= htmlspecialchars($y) ?></div>
    </footer>

  </div>
</div>

<!-- --Оверлей + меню-- -->
<div class="overlay" id="overlay"></div>
<aside class="sidebar" id="sidebar" role="dialog" aria-modal="true" aria-hidden="true">
  <header>
    <h3>Меню</h3>
    <button class="close" id="closeBtn" aria-label="Закрити">✕</button>
  </header>
  <ul class="menu-list">
    <?php foreach($menu as [$label,$href]): ?>
      <li><a href="<?= htmlspecialchars($href) ?>"><?= htmlspecialchars($label) ?></a></li>
    <?php endforeach; ?>
  </ul>
</aside>

<script>
(function(){
  const btn = document.getElementById('hamburger');
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('overlay');
  const closeBtn = document.getElementById('closeBtn');

  function openMenu(){
    sidebar.classList.add('open');
    overlay.classList.add('open');
    sidebar.setAttribute('aria-hidden','false');
  }
  function closeMenu(){
    sidebar.classList.remove('open');
    overlay.classList.remove('open');
    sidebar.setAttribute('aria-hidden','true');
  }

  btn.addEventListener('click', openMenu);
  overlay.addEventListener('click', closeMenu);
  closeBtn.addEventListener('click', closeMenu);

  window.addEventListener('keydown', (e)=>{ if(e.key === 'Escape') closeMenu(); });

  ['dragenter','dragover'].forEach(ev=>{
    btn.addEventListener(ev, (e)=>{ e.preventDefault(); openMenu(); });
  });
  btn.addEventListener('drop', (e)=>{ e.preventDefault(); });
})();
</script>
</body>
</html>
>>>>>>> 7a6aed0bac4ba8c07f40f78ef15439c263558658
