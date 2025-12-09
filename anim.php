<?php
// anim.php
?>
<!doctype html>
<html lang="uk">
<head>
  <meta charset="utf-8">
  <title>Варіант 9 – анімація</title>
  <style>
    *{box-sizing:border-box;margin:0;padding:0}
    body{
      font-family:system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
      background:#f3f4f8;
      color:#111827;
      padding:20px;
    }
    h1{margin-bottom:12px;font-size:22px;}
    .desc{margin-bottom:16px;max-width:780px;font-size:14px;line-height:1.5}

    /* --- робоче поле work --- */
    #workWrapper{
      margin:0 auto;
      max-width:900px;
    }
    #work{
      position:relative;
      margin:0 auto;
      border:1px dashed #9ca3af;
      background:#fff;
      overflow:hidden;
      display:none;           /* зʼявляється тільки після натискання Play */
    }

    /* --- область anim --- */
    #anim{
      position:absolute;
      left:10px;
      right:10px;
      bottom:10px;
      border:5px solid #2563eb;
      background:#e5f0ff;
      overflow:hidden;
    }

    /* --- controls (верхня частина work) --- */
    #controls{
      position:absolute;
      left:10px;
      right:10px;
      top:10px;
      height:50px;
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:10px;
      font-size:13px;
    }
    #msg{
      flex:1;
      padding:4px 6px;
      background:#f9fafb;
      border-radius:6px;
      border:1px solid #e5e7eb;
      min-height:40px;
      overflow:auto;
      white-space:pre-line;
    }
    .btns{
      display:flex;
      gap:6px;
      flex-wrap:wrap;
    }
    button{
      padding:5px 10px;
      border-radius:6px;
      border:1px solid #d1d5db;
      background:#fff;
      cursor:pointer;
      font-size:13px;
    }
    button.primary{background:#2563eb;color:#fff;border-color:#2563eb;}
    button:disabled{opacity:.5;cursor:default;}

    /* --- квадрат --- */
    #square{
      position:absolute;
      width:10px;
      height:10px;
      background:#16a34a;
    }

    /* --- табличка для логів (пункт 1h + завдання 2) --- */
    .logsWrap{
      margin-top:18px;
      display:grid;
      gap:12px;
      grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    }
    table{
      width:100%;
      border-collapse:collapse;
      font-size:12px;
      background:#fff;
    }
    th,td{
      border:1px solid #e5e7eb;
      padding:4px 6px;
      text-align:left;
    }
    th{background:#eff6ff;font-weight:600}
    caption{font-weight:600;margin-bottom:4px;text-align:left;}
  </style>
</head>
<body>
<h1>Варіант 9. Анімаційний об’єкт</h1>
<p class="desc">
Кнопка <b>Play</b> створює робоче поле <code>work</code>. Усередині нього розміщена
область <code>anim</code> з синьою рамкою, де рухається зелений квадрат за принципом
ідеального фізичного відбивання. Верхня частина поля – область <code>controls</code>,
де розташовані кнопки керування та повідомлення. Усі зіткнення квадрата зі
стінами записуються як події: окремо в <b>LocalStorage</b> та на <b>сервер</b>.
</p>

<div id="workWrapper">
  <p style="margin-bottom:10px;">
    <button id="playTop" class="primary">Play</button>
    <button id="closeTop">Close</button>
  </p>

  <div id="work">
    <div id="controls">
      <div id="msg">Натисніть <b>Start</b>, щоб розпочати анімацію.</div>
      <div class="btns">
        <button id="startBtn" class="primary">Start</button>
        <button id="stopBtn" disabled>Stop</button>
        <button id="reloadBtn" disabled>Reload</button>
      </div>
    </div>
    <div id="anim">
      <div id="square"></div>
    </div>
  </div>
</div>

<div class="logsWrap">
  <table id="serverTable">
    <caption>Події, збережені на сервері</caption>
    <thead>
      <tr>
        <th>#</th><th>Сторона</th><th>Крок</th><th>t сервера</th><th>t клієнта</th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>

  <table id="localTable">
    <caption>Події, збережені тільки в LocalStorage</caption>
    <thead>
      <tr>
        <th>#</th><th>Сторона</th><th>Крок</th><th>t клієнта</th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>
</div>

<script>
(()=>{

// --------- ГЛОБАЛЬНІ ЕЛЕМЕНТИ ---------
const work   = document.getElementById('work');
const anim   = document.getElementById('anim');
const square = document.getElementById('square');
const msg    = document.getElementById('msg');

const playTop   = document.getElementById('playTop');
const closeTop  = document.getElementById('closeTop');
const startBtn  = document.getElementById('startBtn');
const stopBtn   = document.getElementById('stopBtn');
const reloadBtn = document.getElementById('reloadBtn');

const serverTableBody = document.querySelector('#serverTable tbody');
const localTableBody  = document.querySelector('#localTable tbody');

let animTimer = null;
let x = 0, y = 0;        // координати квадрата
let vx = 2, vy = 2;      // швидкості
let step = 0;            // номер кроку

// --------- ДОПОМІЖНІ ФУНКЦІЇ ---------
function layoutWork(){
  const W = window.innerWidth  * 0.65;
  const H = window.innerHeight * 0.75;
  work.style.width  = W + 'px';
  work.style.height = H + 'px';
  // anim: W(65%) - 2*10px, H(75%) - 50px
  anim.style.width  = (W - 20) + 'px';
  anim.style.height = (H - 50) + 'px';
}
layoutWork();
window.addEventListener('resize',layoutWork);

function setMessage(text){
  msg.textContent = text;
}

// запис події в LocalStorage (для 2-го способу)
function saveEventToLocal(side){
  const item = {
    side,
    step,
    tClient: new Date().toISOString()
  };
  const arr = JSON.parse(localStorage.getItem('animLocalEvents')||'[]');
  arr.push(item);
  localStorage.setItem('animLocalEvents', JSON.stringify(arr));
}

// відправка однієї події на сервер (1-й спосіб)
async function sendEventToServer(side){
  const payload = {
    mode: 'direct',   // перший спосіб
    side,
    step,
    tClient: new Date().toISOString()
  };
  try{
    const res = await fetch('events.php', {
      method:'POST',
      headers:{'Content-Type':'application/json'},
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if(data.success && data.event){
      addServerRow(data.event);
    }
  }catch(e){
    console.error('Помилка надсилання', e);
  }
}

// 3-й спосіб: одночасно LocalStorage + сервер
function logEventBoth(side){
  saveEventToLocal(side);
  sendEventToServer(side);
}

// показ запису на клієнті (таблиця сервера)
function addServerRow(ev){
  const tr=document.createElement('tr');
  tr.innerHTML = `
    <td>${ev.id}</td>
    <td>${ev.side}</td>
    <td>${ev.step}</td>
    <td>${ev.tServer}</td>
    <td>${ev.tClient}</td>
  `;
  serverTableBody.appendChild(tr);
}

// показ записів з LocalStorage
function renderLocalTable(){
  localTableBody.innerHTML='';
  const arr = JSON.parse(localStorage.getItem('animLocalEvents')||'[]');
  arr.forEach((ev,idx)=>{
    const tr=document.createElement('tr');
    tr.innerHTML = `
      <td>${idx+1}</td>
      <td>${ev.side}</td>
      <td>${ev.step}</td>
      <td>${ev.tClient}</td>
    `;
    localTableBody.appendChild(tr);
  });
}
renderLocalTable();

// ---------- АНІМАЦІЯ КВАДРАТА ----------
function resetSquare(){
  x = anim.clientWidth  - square.offsetWidth  - 1;
  y = 1;
  vx = 2; vy = 2;
  step = 0;
  square.style.left = x+'px';
  square.style.top  = y+'px';
}

function tick(){
  step++;
  x += vx;
  y += vy;

  const maxX = anim.clientWidth  - square.offsetWidth;
  const maxY = anim.clientHeight - square.offsetHeight;

  let sideHit = null;

  if (x <= 0) {
    x = 0;
    vx = Math.abs(vx);        // відбиваємось від лівої
    sideHit = 'left';
  }
  if (x >= maxX) {
    x = maxX;
    vx = -Math.abs(vx);       // права
    sideHit = 'right';
  }
  if (y <= 0) {
    y = 0;
    vy = Math.abs(vy);        // верх
    sideHit = 'top';
  }
  if (y >= maxY) {
    y = maxY;
    vy = -Math.abs(vy);       // низ
    sideHit = 'bottom';
  }

  square.style.left = x+'px';
  square.style.top  = y+'px';

  if(sideHit){
    setMessage(`Крок ${step}: квадрат вдарився об стінку "${sideHit}".`);
    // третій спосіб: одночасно LocalStorage + сервер
    logEventBoth(sideHit);
  }
}

// ---------- КНОПКИ ----------

// показати/сховати work (play / close з умови 1d)
playTop.addEventListener('click',()=>{
  work.style.display='block';
  layoutWork();
  resetSquare();
  setMessage('Робоче поле створено. Натисніть Start для запуску анімації.');
});
closeTop.addEventListener('click',()=>{
  work.style.display='none';
  stopAnimation();
});

// запуск / зупинка / перезапуск
function startAnimation(){
  if(animTimer) return;
  animTimer = setInterval(tick,20);
  startBtn.disabled = true;
  stopBtn.disabled  = false;
  reloadBtn.disabled= false;
  setMessage('Анімація запущена.');
}
function stopAnimation(){
  if(animTimer){
    clearInterval(animTimer);
    animTimer=null;
    setMessage('Анімація зупинена кнопкою Stop.');
  }
  startBtn.disabled=false;
  stopBtn.disabled=true;
}
function reloadAnimation(){
  resetSquare();
  setMessage('Початкове положення відновлено, анімацію можна знову запустити.');
}

startBtn.addEventListener('click', startAnimation);
stopBtn.addEventListener('click', stopAnimation);
reloadBtn.addEventListener('click', reloadAnimation);

resetSquare();

})();
</script>
</body>
</html>
