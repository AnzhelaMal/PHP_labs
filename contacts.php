<<<<<<< HEAD
<?php
$x="Read. Think. Repeat."; $y="© ".date("Y")." BookNest";
$t0 = microtime(true);
$menu=[["Головна","index.php"],["Бібліотека","library.php"],["Рецензії","review.php"],["Плани читання","plans.php"],["Контакти","contacts.php"]];
$current=basename($_SERVER['PHP_SELF']);

$contacts=[
  ["name"=>"Email","href"=>"mailto:booknest@example.com","icon"=>"photo/email.png"],
  ["name"=>"Instagram","href"=>"https://instagram.com/booknest","icon"=>"photo/insta.png"],
  ["name"=>"Telegram","href"=>"https://t.me/booknest","icon"=>"photo/telegram.png"]
];

$lat = 50.450;
$lng = 30.460; 
$embed = "https://www.google.com/maps?q={$lat},{$lng}&z=17&hl=uk&output=embed";
?>
<!doctype html><html lang="uk"><head>
<meta charset="utf-8"><title>Контакти — BookNest</title>
<style>
:root{--gap:14px;--r:12px;--ink:#1e1e20;--paper:#f7f8fc;--blue:#cfe1f7}
*{box-sizing:border-box}body{margin:0;font:16px/1.55 system-ui,Segoe UI,Arial;background:#fbfbfd;color:var(--ink)}
.wrap{max-width:980px;margin:24px auto;padding:0 var(--gap)}
.frame{background:var(--paper);border:2px solid #0001;border-radius:14px;padding:var(--gap);display:grid;grid-template-rows:auto 1fr auto;gap:var(--gap)}
header{background:var(--blue);border-radius:var(--r);padding:16px;min-height:66px;position:relative;display:flex;align-items:center;justify-content:center;padding-right:80px}
header h1{margin:0}.badge{position:absolute;background:#fff;border:2px solid #0001;padding:6px 10px;border-radius:8px;font-weight:600}
.badge.x{left:16px;top:14px}.badge.y{right:16px;top:14px}
main{background:#fff;border-radius:var(--r);padding:18px}
footer{background:var(--blue);border-radius:var(--r);padding:16px;position:relative;padding-right:160px}
ul,ol{margin:0 0 14px 22px}
.card{background:#fafbff;border:1px solid #e6e8ef;border-radius:12px;padding:12px;margin:12px 0}
.contact li{display:flex;align-items:center;gap:10px;margin:8px 0}
.contact img{width:22px;height:22px;object-fit:contain}
.hamburger{position:absolute;right:16px;top:14px;width:38px;height:38px;border-radius:8px;border:2px solid #0001;background:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;z-index:3}
.hamburger span,.hamburger::before,.hamburger::after{content:"";display:block;width:20px;height:2px;background:#333;position:absolute}
.hamburger::before{transform:translateY(-6px)}.hamburger::after{transform:translateY(6px)}
.overlay{position:fixed;inset:0;background:rgba(0,0,0,.25);opacity:0;pointer-events:none;transition:opacity .2s;z-index:9}
.overlay.open{opacity:1;pointer-events:auto}
.sidebar{position:fixed;top:0;right:-320px;width:300px;height:100vh;z-index:10;background:#fff;box-shadow:-8px 0 24px rgba(0,0,0,.12);transition:right .25s;padding:18px}
.sidebar.open{right:0}.sidebar header{background:none;padding:0;min-height:auto;display:flex;align-items:center;justify-content:space-between}
.sidebar h3{margin:0;font-size:18px}.sidebar .close{background:#f3f3f3;border:1px solid #ddd;border-radius:8px;width:34px;height:34px;cursor:pointer}
.menu-list{list-style:none;padding:8px 0 0;margin:0}
.menu-list li{margin:6px 0}
.menu-list a{display:block;padding:10px 12px;border-radius:8px;text-decoration:none;color:#111;background:#f7f8fc;border:1px solid #e6e8ef}
.menu-list a:hover{background:#eef2ff}.menu-list a.active{font-weight:700;border-color:#cbd5ff}
.map-wrap{border:1px dashed #d6dae8;border-radius:10px;padding:10px;display:inline-block;background:#fff}

/* картаа */
.map-embed{position:relative;padding-bottom:56%;height:0;overflow:hidden;border-radius:12px;border:1px solid #e6e8ef;background:#fff;}
.map-embed iframe{position:absolute;inset:0;width:100%;height:100%;border:0;}
.note{ font-size:13px; color:#5c6270; }

</style>
</head><body>
<div class="wrap"><div class="frame">
<header>
  <div class="badge x"><?= htmlspecialchars($x) ?></div>
  <h1>Контакти</h1>
  <button class="hamburger" id="hamburger" aria-label="Меню"><span></span></button>
</header>
<main>
  <section class="card">
    <h2>Соцмережі</h2>
    <ul class="contact">
      <?php foreach($contacts as $c): ?>
        <li>
          <img src="<?= htmlspecialchars($c['icon']) ?>" alt="<?= htmlspecialchars($c['name']) ?>">
          <a href="<?= htmlspecialchars($c['href']) ?>" target="_blank"><?= htmlspecialchars($c['name']) ?></a>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>

    <section class="card">
    <h2>Наше місцезнаходження</h2>

    <div class="map-embed">
        <iframe src="<?= htmlspecialchars($embed) ?>" loading="lazy" allowfullscreen></iframe>
    </div>
    <p class="note">Якщо карта не відображається, 
        <a href="https://share.google/jQmqH3UfgnTdd1080" target="_blank" rel="noopener">відкрити у новій вкладці</a>.
    </p>
    </section>
</main>
<footer><button onclick="resetAllEdits()">Скинути всі зміни</button><div class="badge y"><?= htmlspecialchars($y) ?></div></footer>
</div>
</div>

<div class="overlay" id="overlay"></div>
<aside class="sidebar" id="sidebar" role="dialog" aria-modal="true" aria-hidden="true">
  <header><h3>Меню</h3><button class="close" id="closeBtn" aria-label="Закрити">✕</button></header>
  <ul class="menu-list">
    <?php foreach($menu as [$label,$href]): $active=($current===basename($href))?'active':''; ?>
      <li><a class="<?= $active ?>" href="<?= htmlspecialchars($href) ?>"><?= htmlspecialchars($label) ?></a></li>
    <?php endforeach; ?>
  </ul>
</aside>
<script>
(()=>{const b=document.getElementById('hamburger'),s=document.getElementById('sidebar'),o=document.getElementById('overlay'),c=document.getElementById('closeBtn');
const open=()=>{s.classList.add('open');o.classList.add('open');s.setAttribute('aria-hidden','false')};
const close=()=>{s.classList.remove('open');o.classList.remove('open');s.setAttribute('aria-hidden','true')};
b.addEventListener('click',open);o.addEventListener('click',close);c.addEventListener('click',close);window.addEventListener('keydown',e=>{if(e.key==='Escape')close();});})();

function resetAllEdits(){
  for (let key in localStorage){
    if (key.startsWith('bn:edit:')) localStorage.removeItem(key);
  }
  location.reload(); // перезавантажити сторінку з початковим PHP-вмістом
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
$x="Read. Think. Repeat."; $y="© ".date("Y")." BookNest";
$menu=[["Головна","index.php"],["Бібліотека","library.php"],["Рецензії","review.php"],["Плани читання","plans.php"],["Контакти","contacts.php"]];
$current=basename($_SERVER['PHP_SELF']);

$contacts=[
  ["name"=>"Email","href"=>"mailto:booknest@example.com","icon"=>"photo/email.png"],
  ["name"=>"Instagram","href"=>"https://instagram.com/booknest","icon"=>"photo/insta.png"],
  ["name"=>"Telegram","href"=>"https://t.me/booknest","icon"=>"photo/telegram.png"]
];

$lat = 50.450;
$lng = 30.460; 
$embed = "https://www.google.com/maps?q={$lat},{$lng}&z=17&hl=uk&output=embed";
?>
<!doctype html><html lang="uk"><head>
<meta charset="utf-8"><title>Контакти — BookNest</title>
<style>
:root{--gap:14px;--r:12px;--ink:#1e1e20;--paper:#f7f8fc;--blue:#cfe1f7}
*{box-sizing:border-box}body{margin:0;font:16px/1.55 system-ui,Segoe UI,Arial;background:#fbfbfd;color:var(--ink)}
.wrap{max-width:980px;margin:24px auto;padding:0 var(--gap)}
.frame{background:var(--paper);border:2px solid #0001;border-radius:14px;padding:var(--gap);display:grid;grid-template-rows:auto 1fr auto;gap:var(--gap)}
header{background:var(--blue);border-radius:var(--r);padding:16px;min-height:66px;position:relative;display:flex;align-items:center;justify-content:center;padding-right:80px}
header h1{margin:0}.badge{position:absolute;background:#fff;border:2px solid #0001;padding:6px 10px;border-radius:8px;font-weight:600}
.badge.x{left:16px;top:14px}.badge.y{right:16px;top:14px}
main{background:#fff;border-radius:var(--r);padding:18px}
footer{background:var(--blue);border-radius:var(--r);padding:16px;position:relative;padding-right:160px}
ul,ol{margin:0 0 14px 22px}
.card{background:#fafbff;border:1px solid #e6e8ef;border-radius:12px;padding:12px;margin:12px 0}
.contact li{display:flex;align-items:center;gap:10px;margin:8px 0}
.contact img{width:22px;height:22px;object-fit:contain}
.hamburger{position:absolute;right:16px;top:14px;width:38px;height:38px;border-radius:8px;border:2px solid #0001;background:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;z-index:3}
.hamburger span,.hamburger::before,.hamburger::after{content:"";display:block;width:20px;height:2px;background:#333;position:absolute}
.hamburger::before{transform:translateY(-6px)}.hamburger::after{transform:translateY(6px)}
.overlay{position:fixed;inset:0;background:rgba(0,0,0,.25);opacity:0;pointer-events:none;transition:opacity .2s;z-index:9}
.overlay.open{opacity:1;pointer-events:auto}
.sidebar{position:fixed;top:0;right:-320px;width:300px;height:100vh;z-index:10;background:#fff;box-shadow:-8px 0 24px rgba(0,0,0,.12);transition:right .25s;padding:18px}
.sidebar.open{right:0}.sidebar header{background:none;padding:0;min-height:auto;display:flex;align-items:center;justify-content:space-between}
.sidebar h3{margin:0;font-size:18px}.sidebar .close{background:#f3f3f3;border:1px solid #ddd;border-radius:8px;width:34px;height:34px;cursor:pointer}
.menu-list{list-style:none;padding:8px 0 0;margin:0}
.menu-list li{margin:6px 0}
.menu-list a{display:block;padding:10px 12px;border-radius:8px;text-decoration:none;color:#111;background:#f7f8fc;border:1px solid #e6e8ef}
.menu-list a:hover{background:#eef2ff}.menu-list a.active{font-weight:700;border-color:#cbd5ff}
.map-wrap{border:1px dashed #d6dae8;border-radius:10px;padding:10px;display:inline-block;background:#fff}

/* картаа */
.map-embed{position:relative;padding-bottom:56%;height:0;overflow:hidden;border-radius:12px;border:1px solid #e6e8ef;background:#fff;}
.map-embed iframe{position:absolute;inset:0;width:100%;height:100%;border:0;}
.note{ font-size:13px; color:#5c6270; }

</style>
</head><body>
<div class="wrap"><div class="frame">
<header>
  <div class="badge x"><?= htmlspecialchars($x) ?></div>
  <h1>Контакти</h1>
  <button class="hamburger" id="hamburger" aria-label="Меню"><span></span></button>
</header>
<main>
  <section class="card">
    <h2>Соцмережі</h2>
    <ul class="contact">
      <?php foreach($contacts as $c): ?>
        <li>
          <img src="<?= htmlspecialchars($c['icon']) ?>" alt="<?= htmlspecialchars($c['name']) ?>">
          <a href="<?= htmlspecialchars($c['href']) ?>" target="_blank"><?= htmlspecialchars($c['name']) ?></a>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>

    <section class="card">
    <h2>Наше місцезнаходження</h2>

    <div class="map-embed">
        <iframe src="<?= htmlspecialchars($embed) ?>" loading="lazy" allowfullscreen></iframe>
    </div>
    <p class="note">Якщо карта не відображається, 
        <a href="https://share.google/jQmqH3UfgnTdd1080" target="_blank" rel="noopener">відкрити у новій вкладці</a>.
    </p>
    </section>
</main>
<footer><strong>Буду рада зворотному зв’язку</strong><div class="badge y"><?= htmlspecialchars($y) ?></div></footer>
</div></div>

<div class="overlay" id="overlay"></div>
<aside class="sidebar" id="sidebar" role="dialog" aria-modal="true" aria-hidden="true">
  <header><h3>Меню</h3><button class="close" id="closeBtn" aria-label="Закрити">✕</button></header>
  <ul class="menu-list">
    <?php foreach($menu as [$label,$href]): $active=($current===basename($href))?'active':''; ?>
      <li><a class="<?= $active ?>" href="<?= htmlspecialchars($href) ?>"><?= htmlspecialchars($label) ?></a></li>
    <?php endforeach; ?>
  </ul>
</aside>
<script>
(()=>{const b=document.getElementById('hamburger'),s=document.getElementById('sidebar'),o=document.getElementById('overlay'),c=document.getElementById('closeBtn');
const open=()=>{s.classList.add('open');o.classList.add('open');s.setAttribute('aria-hidden','false')};
const close=()=>{s.classList.remove('open');o.classList.remove('open');s.setAttribute('aria-hidden','true')};
b.addEventListener('click',open);o.addEventListener('click',close);c.addEventListener('click',close);window.addEventListener('keydown',e=>{if(e.key==='Escape')close();});})();
</script>
</body></html>
>>>>>>> 7a6aed0bac4ba8c07f40f78ef15439c263558658
