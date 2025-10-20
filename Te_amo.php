<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Para Sara — Mensajes diarios</title>
  <style>
    :root{--bg:#fff8fb;--card:#ffffff;--accent:#ff6fa3;--muted:#6b6b6b}
    *{box-sizing:border-box}
    body{font-family:Inter,system-ui,Segoe UI,Roboto,Arial; margin:0; background:linear-gradient(180deg,#fff8fb 0%, #fff 60%); color:#222}
    .wrap{max-width:820px;margin:32px auto;padding:20px}
    header{display:flex;align-items:center;gap:16px}
    .logo{width:64px;height:64px;border-radius:16px;background:linear-gradient(135deg,#ffd2e8,#ffeadf);display:flex;align-items:center;justify-content:center;font-weight:700;color:#a40052}
    h1{margin:0;font-size:1.6rem}
    p.lead{color:var(--muted)}
    .card{background:var(--card);border-radius:16px;padding:18px;margin-top:18px;box-shadow:0 6px 18px rgba(170,80,120,0.08)}
    .big-msg{font-size:1.25rem;margin:0 0 12px}
    .nick{color:var(--accent);font-weight:700}
    .controls{display:flex;gap:12px;flex-wrap:wrap}
    label{display:block;font-size:0.85rem;color:var(--muted);margin-bottom:6px}
    input[type=time],select,input[type=text],textarea{padding:10px;border-radius:10px;border:1px solid #eee;width:100%}
    .cols{display:grid;grid-template-columns:1fr 240px;gap:12px}
    .buttons{display:flex;gap:8px;align-items:center}
    button{background:var(--accent);color:white;border:none;padding:10px 12px;border-radius:10px;cursor:pointer}
    button.ghost{background:transparent;color:var(--accent);border:1px solid rgba(160,80,120,0.12)}
    .small{font-size:0.9rem;color:var(--muted)}
    ul{padding-left:18px}
    .phrase{display:flex;justify-content:space-between;gap:8px;padding:8px 6px;border-radius:8px}
    .phrase:nth-child(odd){background:#fff5f9}
    footer{margin-top:22px;color:var(--muted);font-size:0.85rem}
  </style>
</head>
<body>
  <div class="wrap">
    <header>
      <div class="logo">S</div>
      <div>
        <h1>Para Sara — Mensajes diarios</h1>
        <p class="lead">Una app web que le recuerda cada día lo guapa que está. Personaliza frases, horario y habilita notificaciones del navegador.</p>
      </div>
    </header>

    <section class="card" id="todayCard">
      <p class="small">Mensaje de hoy para <span class="nick">Sara</span> (apodos: reina, mi chula, amor, cariño)</p>
      <p class="big-msg" id="todayMsg">Cargando mensaje...</p>
      <div class="buttons">
        <button id="nextBtn">Otra frase</button>
        <button class="ghost" id="copyBtn">Copiar al portapapeles</button>
        <button class="ghost" id="notifBtn">Activar notificaciones</button>
      </div>
    </section>

    <section class="card">
      <div class="cols">
        <div>
          <label for="timeInput">Hora diaria (local)</label>
          <input type="time" id="timeInput" />

          <p class="small" style="margin-top:12px">Modo de frases</p>
          <select id="modeSelect">
            <option value="random">Aleatorio cada vez</option>
            <option value="rotate">Rotar una por día (sin repetir hasta agotar)</option>
          </select>

          <p class="small" style="margin-top:12px">Añadir tu propia frase</p>
          <input type="text" id="newPhraseInput" placeholder="Ej: Buenos días, mi reina preciosa 🌞" />
          <div style="margin-top:8px;display:flex;gap:8px">
            <button id="addPhraseBtn">Añadir frase</button>
            <button class="ghost" id="resetBtn">Restablecer frases</button>
          </div>

          <p class="small" style="margin-top:12px">Notas</p>
          <ul>
            <li>La notificación del navegador funciona cuando ella visita la web y acepta notificaciones.</li>
            <li>Si quieres que reciba el mensaje aunque no abra la web, mira la sección "Servidor opcional" más abajo.</li>
          </ul>
        </div>

        <div>
          <label>Frases guardadas</label>
          <div style="max-height:320px;overflow:auto;padding-right:6px">
            <div id="phrasesList"></div>
          </div>
        </div>
      </div>
    </section>

    <section class="card">
      <h3 style="margin-top:0">Servidor opcional (envío automático cuando no está abierta)</h3>
      <p class="small">Si quieres que Sara reciba el mensaje aunque no abra la web, desplegué también un ejemplo de servidor Node.js que hace envío por correo con <code>nodemailer</code> usando una cuenta SMTP (o con Twilio para WhatsApp). Requiere desplegar en un servidor (Heroku, Vercel, Railway, un VPS) y añadir la cuenta SMTP / credenciales de Twilio.</p>
<pre style="background:#faf4f8;padding:10px;border-radius:8px;overflow:auto">// server.js (ejemplo)
const express = require('express');
const cron = require('node-cron');
const nodemailer = require('nodemailer');
const fs = require('fs');

const app = express();
app.use(express.json());

// Carga frases desde archivo (o configura aquí)
let phrases = JSON.parse(fs.readFileSync('./phrases.json','utf8'));

// Configura tu transporter SMTP
const transporter = nodemailer.createTransport({
  host: process.env.SMTP_HOST,
  port: Number(process.env.SMTP_PORT||587),
  secure: false,
  auth: {user: process.env.SMTP_USER, pass: process.env.SMTP_PASS}
});

// Destinatario
const TO_EMAIL = process.env.TO_EMAIL; // email de Sara

function pickMessage(){
  const idx = Math.floor(Math.random()*phrases.length);
  return phrases[idx];
}

// Cron: todos los días a las 08:00 (servidor en TZ adecuado)
cron.schedule('0 8 * * *', async () => {
  try{
    const text = pickMessage();
    await transporter.sendMail({from: process.env.SMTP_USER, to: TO_EMAIL, subject: 'Para Sara ❤️', text});
    console.log('Enviado:', text);
  }catch(e){console.error(e)}
});

app.get('/health',(req,res)=>res.send('ok'));
app.listen(process.env.PORT||3000,()=>console.log('Server running'));
</pre>

      <p class="small">Si quieres, te preparo ese servidor ya configurado para tu cuenta (te pediría las credenciales seguras). Si prefieres sólo la app web gratuita que ella puede instalar y usar, la parte de abajo ya funciona sin servidor.</p>
    </section>

    <footer class="small">Guardado localmente en tu navegador. Diseñado para <strong>Sara</strong> (apodos incorporados). Si quieres, te adapto el texto, la paleta de colores o lo transformo en React/PWA instalable.</footer>
  </div>

<script>
// --- Datos iniciales ---
const defaultPhrases = [
  'Buenos días, mi reina. Hoy vas a brillar como siempre. ❤️',
  'Hola mi chula, estás preciosa hoy. 😍',
  'Amor, cada día estás más guapa. Te adoro.',
  'Cariño, tu sonrisa ilumina mi día. 🌞',
  'Reina, no puedo dejar de pensar lo guapa que estás.',
  'Sara, eres increíble y hermosa en todo momento.'
];

// Utils
const $ = q=>document.querySelector(q);
const save = (k,v)=>localStorage.setItem(k,JSON.stringify(v));
const load = k=>{try{return JSON.parse(localStorage.getItem(k))}catch(e){return null}};

let phrases = load('phrases') || defaultPhrases.slice();
let mode = load('mode') || 'random';
let timePref = load('timePref') || '08:00';
let history = load('history') || {lastIndex:-1,used:[]};

// Elements
const todayMsgEl = $('#todayMsg');
const phrasesListEl = $('#phrasesList');
const timeInput = $('#timeInput');
const modeSelect = $('#modeSelect');
const newPhraseInput = $('#newPhraseInput');
const addPhraseBtn = $('#addPhraseBtn');
const resetBtn = $('#resetBtn');
const nextBtn = $('#nextBtn');
const copyBtn = $('#copyBtn');
const notifBtn = $('#notifBtn');

function renderPhrases(){
  phrasesListEl.innerHTML = phrases.map((p,i)=>`
    <div class="phrase"><div style="flex:1">${escapeHtml(p)}</div><div style="flex:0"><button data-i="${i}" class="ghost del">Eliminar</button></div></div>
  `).join('');
  Array.from(document.querySelectorAll('.del')).forEach(btn=>btn.addEventListener('click',e=>{const i=+e.target.dataset.i;phrases.splice(i,1);save('phrases',phrases);renderPhrases();}));
}

function escapeHtml(s){return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')}

function pickToday(){
  if(mode==='random'){
    const i = Math.floor(Math.random()*phrases.length);
    history.lastIndex=i; save('history',history); return phrases[i];
  }else{
    // rotate by day index to avoid repeating until all used
    const today = new Date();
    const daySeed = Math.floor(today/ (1000*60*60*24));
    const i = daySeed % phrases.length;
    history.lastIndex=i; save('history',history); return phrases[i];
  }
}

function showToday(){
  if(phrases.length===0){todayMsgEl.textContent='Añade alguna frase para empezar.';return}
  const msg = pickToday();
  // ensure Sara & nicknames present: replace placeholders if user used {name} etc
  const final = msg.replace(/\{name\}/gi,'Sara').replace(/\{nick\}/gi,'reina');
  todayMsgEl.textContent = final;
}

// Initial render
renderPhrases();
modeSelect.value = mode;
timeInput.value = timePref;
showToday();

// Events
addPhraseBtn.addEventListener('click',()=>{
  const t = newPhraseInput.value.trim();
  if(!t) return alert('Escribe una frase. Puedes usar {name} o {nick} como plantilla.');
  phrases.unshift(t); save('phrases',phrases); newPhraseInput.value=''; renderPhrases(); showToday();
});
resetBtn.addEventListener('click',()=>{if(confirm('Restablecer frases por defecto?')){phrases=defaultPhrases.slice();save('phrases',phrases);renderPhrases();showToday();}});
modeSelect.addEventListener('change',e=>{mode=e.target.value;save('mode',mode);showToday();});
nextBtn.addEventListener('click',()=>{showToday();});
copyBtn.addEventListener('click',async ()=>{try{await navigator.clipboard.writeText(todayMsgEl.textContent); alert('Copiado al portapapeles ✅')}catch(e){alert('No se pudo copiar: '+e.message)}});

timeInput.addEventListener('change',e=>{timePref=e.target.value;save('timePref',timePref); scheduleNotification();});

// Notification logic (client-side; funciona cuando la web está abierta o en segundo plano con PWA + service worker + push)
async function requestNotificationPermission(){
  if(!('Notification' in window)) return alert('Tu navegador no soporta notificaciones.');
  const perm = await Notification.requestPermission();
  if(perm==='granted') alert('Notificaciones activadas. Asegúrate de que Sara acepte notificaciones en su navegador.');
}
notifBtn.addEventListener('click',()=>{requestNotificationPermission()});

let nextTimeout = null;
function msUntilNext(timeStr){
  const [hh,mm] = timeStr.split(':').map(Number);
  const now = new Date();
  const target = new Date(now.getFullYear(),now.getMonth(),now.getDate(),hh,mm,0,0);
  if(target<=now) target.setDate(target.getDate()+1);
  return target - now;
}

function scheduleNotification(){
  if(nextTimeout) clearTimeout(nextTimeout);
  if(!timePref) return;
  // schedule for next occurrence
  const ms = msUntilNext(timePref);
  nextTimeout = setTimeout(()=>{
    showNotification();
    // schedule next day
    scheduleNotification();
  }, ms);
  console.log('Siguiente notificación en (ms):',ms);
}

function showNotification(){
  const text = todayMsgEl.textContent || pickToday();
  if('Notification' in window && Notification.permission==='granted'){
    try{navigator.serviceWorker.getRegistration().then(reg=>{
      if(reg){
        reg.showNotification('Para Sara ❤️', {body: text, icon: ''});
      }else{
        new Notification('Para Sara ❤️', {body: text});
      }
    })}catch(e){console.error(e)}
  }else{
    alert(text);
  }
}

// Start scheduler
scheduleNotification();

// Service worker registration for notifications when possible
if('serviceWorker' in navigator){
  navigator.serviceWorker.register('./sw.js').then(()=>console.log('SW registrado')).catch(e=>console.log('SW fallo',e));
}

// expose for debugging
window.__app = {phrases,showToday,scheduleNotification};
</script>

<!-- Simple service worker file: sw.js (servido desde el mismo hosting) -->
<script type="text/plain" id="sw">
self.addEventListener('install',event=>{self.skipWaiting();});
self.addEventListener('activate',event=>{self.clients.claim();});
self.addEventListener('notificationclick', function(event) {
  event.notification.close();
  event.waitUntil(clients.openWindow('/'));
});
</script>

<!-- Script to dynamically create sw.js from the inline template when hosted as single file (useful for testing local) -->
<script>
// Create sw.js file when running on a static server that allows blob URLs
(function(){
  const swTemplate = document.getElementById('sw').textContent;
  if(swTemplate && 'serviceWorker' in navigator){
    try{
      const blob = new Blob([swTemplate],{type:'application/javascript'});
      const url = URL.createObjectURL(blob);
      navigator.serviceWorker.register(url).then(()=>console.log('sw registered from blob'));
    }catch(e){console.log('sw blob fail',e)}
  }
})();
</script>
</body>
</html>
