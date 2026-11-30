<?php
/**
 * Page d'un livre blanc sectoriel (/livre-blanc/<cle>/) : contenu indexable +
 * formulaire visible. Inclus par livre-blanc/<cle>/index.php qui définit $lbKey.
 */
require_once __DIR__ . '/env.php';
require_once __DIR__ . '/supabase.php';
require_once __DIR__ . '/i18n.php';
require_once __DIR__ . '/livres-blancs.php';
loadEnv(__DIR__ . '/../.env');
$lang = initI18n();
$rcSite = $_ENV['RECAPTCHA_SITE_KEY'] ?? '';
$all = sk_livres_blancs();
$g = $all[$lbKey];
$e = fn($s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
$pdf = '/assets/livres-blancs/livre-blanc-sparklin-' . $lbKey . '-2026.pdf';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= $e($g['seo_title']) ?></title>
  <meta name="description" content="<?= $e($g['seo_desc']) ?>"/>
  <link rel="icon" href="/favicon.ico" sizes="any"/>
  <link rel="icon" type="image/png" sizes="32x32" href="/assets/images/favicon-32.png"/>
  <link rel="apple-touch-icon" sizes="180x180" href="/assets/images/apple-touch-icon.png"/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Wix+Madefor+Display:wght@400;500;600;700;800&family=Wix+Madefor+Text:wght@300;400;500&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="/assets/css/style.css">
  <?php require_once __DIR__ . '/seo.php'; sk_seo_head(['title'=>$g['seo_title'], 'desc'=>$g['seo_desc'], 'langs'=>['fr'], 'image'=>'https://sparklin.io/assets/images/livres-blancs/mockup-' . $lbKey . '.webp']); ?>
  <script type="application/ld+json">
  <?= json_encode(['@context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>[
    ['@type'=>'ListItem','position'=>1,'name'=>'Accueil','item'=>'https://sparklin.io/'],
    ['@type'=>'ListItem','position'=>2,'name'=>'Livres blancs','item'=>'https://sparklin.io/livre-blanc/'],
    ['@type'=>'ListItem','position'=>3,'name'=>$g['sector'],'item'=>'https://sparklin.io/livre-blanc/' . $lbKey . '/'],
  ]], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
  </script>
  <style>
    .lbx-hero{background:var(--dark);padding:96px clamp(20px,5vw,80px) 72px;text-align:center}
    .lbx-hero h1{font-family:var(--font-display);font-size:clamp(2rem,4vw,3.1rem);font-weight:800;color:#fff;line-height:1.12;margin:0 auto 16px;max-width:820px}
    .lbx-hero h1 em{color:var(--orange);font-style:normal}
    .lbx-hero p{font-size:16px;line-height:1.7;color:rgba(255,255,255,.62);max-width:620px;margin:0 auto 26px}
    .lbx-chips{display:flex;flex-wrap:wrap;justify-content:center;gap:8px}
    .lbx-chips a{background:rgba(255,255,255,.1);color:rgba(255,255,255,.78);font-size:13px;padding:6px 14px;border-radius:100px;text-decoration:none;transition:background .15s}
    .lbx-chips a:hover{background:rgba(232,86,58,.35);color:#fff}
    .lbx-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,420px),1fr));gap:28px}
    .lbx-card{display:flex;flex-direction:column;background:#fff;border:1px solid var(--border);border-radius:20px;overflow:hidden;scroll-margin-top:90px;transition:box-shadow .2s,transform .2s}
    .lbx-card:hover{box-shadow:0 18px 50px rgba(26,26,46,.1);transform:translateY(-3px)}
    .lbx-visual{background:linear-gradient(180deg,#fbf7f5 0%,#fff 100%);padding:18px 18px 0;display:flex;justify-content:center}
    .lbx-visual img{display:block;width:100%;max-width:400px;height:auto;aspect-ratio:1/1;object-fit:contain}
    .lbx-body{display:flex;flex-direction:column;gap:12px;padding:8px 26px 26px;flex:1}
    .lbx-tag{align-self:flex-start;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:var(--orange);background:rgba(232,86,58,.1);padding:4px 11px;border-radius:100px}
    .lbx-body h2{font-family:var(--font-display);font-size:1.18rem;font-weight:800;line-height:1.3;color:var(--dark);margin:0}
    .lbx-hook{font-size:14px;line-height:1.6;color:var(--text-mid);margin:0}
    .lbx-body ul{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:7px}
    .lbx-body li{font-size:13.5px;line-height:1.5;color:var(--text-mid);padding-left:22px;position:relative}
    .lbx-body li::before{content:"";position:absolute;left:0;top:.45em;width:12px;height:12px;border-radius:50%;background:rgba(232,86,58,.16) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12'%3E%3Cpath d='M3 6.2l2 2 4-4.2' fill='none' stroke='%23E8563A' stroke-width='1.6' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E") center/12px no-repeat}
    .lbx-meta{font-size:12px;color:var(--text-light);margin-top:auto;padding-top:6px}
    .lbx-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;background:var(--orange);color:#fff;border:none;padding:13px 22px;border-radius:12px;font-family:inherit;font-size:15px;font-weight:700;cursor:pointer;transition:background .15s,transform .15s}
    .lbx-btn:hover{background:#c94b31;transform:translateY(-1px)}
    .lbx-btn[disabled]{opacity:.65;cursor:wait}
    .lbx-modal{position:fixed;inset:0;z-index:500;display:none;align-items:center;justify-content:center;padding:20px;background:rgba(10,10,24,.62);backdrop-filter:blur(4px)}
    .lbx-modal.open{display:flex}
    .lbx-dialog{position:relative;background:#fff;border-radius:22px;max-width:760px;width:100%;max-height:calc(100vh - 40px);overflow:auto;display:grid;grid-template-columns:.9fr 1.1fr;box-shadow:0 40px 100px rgba(0,0,0,.35)}
    .lbx-dialog-visual{background:linear-gradient(180deg,#fbf7f5,#fff);display:flex;align-items:center;justify-content:center;padding:18px}
    .lbx-dialog-visual img{width:100%;height:auto;display:block}
    .lbx-dialog-form{padding:34px 30px 28px;display:flex;flex-direction:column;gap:14px}
    .lbx-dialog-form h3{font-family:var(--font-display);font-size:1.3rem;font-weight:800;line-height:1.25;color:var(--dark);margin:0}
    .lbx-dialog-form .sub{font-size:13.5px;color:var(--text-mid);margin:0;line-height:1.55}
    .lbx-dialog-form label{display:block;font-size:12px;font-weight:600;color:var(--text-mid);margin-bottom:5px}
    .lbx-dialog-form input{width:100%;padding:12px 15px;border:1.5px solid var(--border);border-radius:10px;font-family:inherit;font-size:14px;outline:none;box-sizing:border-box}
    .lbx-dialog-form input:focus{border-color:var(--orange)}
    .lbx-close{position:absolute;top:12px;right:14px;width:34px;height:34px;border-radius:50%;border:none;background:rgba(26,26,46,.07);font-size:18px;line-height:1;cursor:pointer;color:var(--dark)}
    .lbx-err{display:none;background:#FEF2F2;color:#DC2626;border:1px solid rgba(220,38,38,.2);border-radius:8px;padding:9px 13px;font-size:13px}
    .lbx-priv{font-size:11px;line-height:1.5;color:var(--text-light);margin:0}
    .lbx-priv a{color:var(--orange)}
    .lbx-ok{display:none;flex-direction:column;gap:14px;align-items:flex-start}
    .lbx-ok .tick{width:46px;height:46px;border-radius:50%;background:rgba(34,160,90,.14);color:#1c8a4d;display:flex;align-items:center;justify-content:center;font-size:24px}
    .lbx-ok a.dl{display:inline-flex;align-items:center;gap:8px;color:var(--orange);font-weight:700;font-size:14px;text-decoration:none}
    @media(max-width:700px){.lbx-dialog{grid-template-columns:1fr}.lbx-dialog-visual{display:none}.lbx-dialog-form{padding:30px 22px 24px}}
    @keyframes lbx-spin{to{transform:rotate(360deg)}}
  </style>
  <style>
    .lbg-hero{background:var(--dark);padding:56px clamp(20px,5vw,80px) 60px}
    .lbg-crumb{font-size:12.5px;color:rgba(255,255,255,.5);margin-bottom:20px}
    .lbg-crumb a{color:rgba(255,255,255,.7);text-decoration:none}
    .lbg-hero h1{font-family:var(--font-display);font-size:clamp(1.8rem,3.4vw,2.7rem);font-weight:800;color:#fff;line-height:1.15;margin:0 0 14px;max-width:820px}
    .lbg-hero p{font-size:16px;line-height:1.7;color:rgba(255,255,255,.65);margin:0;max-width:640px}
    .lbg-layout{display:grid;grid-template-columns:minmax(0,1.5fr) minmax(0,1fr);gap:48px;align-items:start}
    .lbg-text h2{font-family:var(--font-display);font-size:1.35rem;font-weight:800;color:var(--dark);margin:34px 0 10px}
    .lbg-text h2:first-of-type{margin-top:28px}
    .lbg-text h3{font-size:1rem;font-weight:700;color:var(--dark);margin:20px 0 6px}
    .lbg-text p,.lbg-text li{font-size:15.5px;line-height:1.75;color:var(--text-mid);margin:0 0 10px}
    .lbg-side{position:sticky;top:88px;background:#fff;border:1px solid var(--border);border-radius:20px;overflow:hidden;scroll-margin-top:90px}
    .lbg-side .lbx-dialog-form{padding:12px 26px 26px}
    .lbg-more{display:flex;flex-wrap:wrap;gap:10px;margin-top:12px}
    .lbg-more a{border:1px solid var(--border);border-radius:100px;padding:8px 16px;font-size:13.5px;color:var(--text-mid);text-decoration:none}
    .lbg-jump{display:none;margin-top:20px}
    @media(max-width:900px){.lbg-layout{grid-template-columns:1fr}.lbg-side{position:static}.lbg-jump{display:inline-flex;text-decoration:none}}
  </style>
</head>
<body>
<?php require __DIR__ . '/header.php'; ?>

<main style="padding-top:64px;">
  <header class="lbg-hero">
    <div class="sk-wrap">
      <nav class="lbg-crumb" aria-label="Fil d’Ariane"><a href="/">Accueil</a> › <a href="/livre-blanc/">Livres blancs</a> › <?= $e($g['sector']) ?></nav>
      <h1><?= $e($g['h1']) ?></h1>
      <p><?= $e($g['hook']) ?></p>
      <a class="lbx-btn lbg-jump" href="#recevoir">📥 Recevoir le guide gratuit</a>
    </div>
  </header>

  <section style="padding:48px clamp(20px,5vw,80px) 80px;">
    <div class="sk-wrap lbg-layout">
      <div class="lbg-text">
        <?php foreach ($g['intro'] as $p): ?><p><?= $e($p) ?></p><?php endforeach; ?>
        <?php foreach ($g['sections'] as [$h, $p]): ?><h2><?= $e($h) ?></h2><p><?= $e($p) ?></p><?php endforeach; ?>
        <h2>Au sommaire du livre blanc</h2>
        <ul><?php foreach ($g['points'] as $pt): ?><li><?= $e($pt) ?></li><?php endforeach; ?></ul>
        <h2>Questions fréquentes</h2>
        <?php foreach ($g['faq'] as [$q, $a]): ?><h3><?= $e($q) ?></h3><p><?= $e($a) ?></p><?php endforeach; ?>
        <p style="font-size:13px;color:var(--text-light);margin-top:24px;">Informations générales issues du livre blanc, édition 2026. Elles ne remplacent pas un conseil juridique ou une étude technique de votre site.</p>
        <h2>Les autres guides</h2>
        <div class="lbg-more"><?php foreach ($all as $k => $o): if ($k === $lbKey) continue; ?><a href="/livre-blanc/<?= $k ?>/"><?= $e($o['sector']) ?></a><?php endforeach; ?></div>
      </div>

      <aside class="lbg-side" id="recevoir">
        <div class="lbx-visual"><img src="<?= sk_lb_cover($lbKey) ?>" alt="Couverture du livre blanc Sparklin — <?= $e($g['sector']) ?>" width="640" height="640"/></div>
        <div class="lbx-dialog-form">
          <div id="lbx-form-wrap" style="display:flex;flex-direction:column;gap:14px;">
            <h3><?= $e($g['title']) ?></h3>
            <p class="sub">PDF · <?= (int)$g['pages'] ?> pages · Gratuit. Recevez-le par e-mail et téléchargez-le immédiatement.</p>
            <form id="lbx-form" style="display:flex;flex-direction:column;gap:12px;" novalidate>
              <div><label for="lbx-email">E-mail professionnel *</label><input id="lbx-email" type="email" name="email" required autocomplete="email" placeholder="vous@entreprise.fr"/></div>
              <div><label for="lbx-prenom">Prénom</label><input id="lbx-prenom" type="text" name="prenom" autocomplete="given-name" placeholder="Jean"/></div>
              <div><label for="lbx-company">Établissement / organisation</label><input id="lbx-company" type="text" name="company" autocomplete="organization" placeholder="Nom de votre structure"/></div>
              <div class="lbx-err" id="lbx-err" role="alert"></div>
              <button type="submit" class="lbx-btn" id="lbx-btn">📥 Recevoir le guide</button>
              <p class="lbx-priv">En validant, vous acceptez que vos données (e-mail, prénom, établissement) soient utilisées par Sparklin pour vous envoyer ce document et, le cas échéant, vous informer de ses offres. Voir notre <a href="/politique-confidentialite/">politique de confidentialité</a>.</p>
            </form>
          </div>
          <div class="lbx-ok" id="lbx-ok">
            <div class="tick">✓</div>
            <h3>C’est parti&nbsp;! Vérifiez votre boîte mail.</h3>
            <p class="sub">Le guide vient d’être envoyé à <strong id="lbx-ok-mail"></strong>. Pensez à regarder vos courriers indésirables si besoin.</p>
            <a class="dl" href="<?= $pdf ?>" download target="_blank" rel="noopener">📄 Télécharger le PDF maintenant</a>
          </div>
        </div>
      </aside>
    </div>
  </section>
</main>

<?php require __DIR__ . '/footer.php'; ?>
<?php if ($rcSite): ?><script src="https://www.google.com/recaptcha/api.js?render=<?= htmlspecialchars($rcSite, ENT_QUOTES) ?>"></script><?php endif; ?>
<script>
(function(){
  var RC_KEY = <?= json_encode($rcSite) ?>;
  var current = <?= json_encode($lbKey) ?>;
  var $ = function(id){ return document.getElementById(id); };

  function recaptcha(action){
    if(!RC_KEY || typeof grecaptcha==='undefined') return Promise.resolve('');
    return new Promise(function(res){ try{ grecaptcha.ready(function(){ grecaptcha.execute(RC_KEY,{action:action}).then(res).catch(function(){res('');}); }); }catch(e){ res(''); } });
  }

  $('lbx-form').addEventListener('submit', async function(e){
    e.preventDefault();
    var email = $('lbx-email').value.trim(), err = $('lbx-err'), btn = $('lbx-btn');
    if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)){ err.textContent = 'Merci de saisir une adresse e-mail valide.'; err.style.display = 'block'; $('lbx-email').focus(); return; }
    err.style.display = 'none';
    var label = btn.innerHTML; btn.disabled = true;
    btn.innerHTML = '<span style="display:inline-block;width:16px;height:16px;border:2px solid rgba(255,255,255,.35);border-top-color:#fff;border-radius:50%;animation:lbx-spin .7s linear infinite;"></span> Envoi…';
    try{
      var token = await recaptcha('livre_blanc');
      var resp = await fetch('/.netlify/functions/send-livre-blanc', {
        method: 'POST', headers: {'Content-Type':'application/json'},
        body: JSON.stringify({ guide: current, email: email, prenom: $('lbx-prenom').value.trim(), company: $('lbx-company').value.trim(), recaptcha_token: token })
      });
      var data = {}; try{ data = await resp.json(); }catch(x){}
      if(!resp.ok){ err.textContent = data.error || 'Une erreur est survenue, merci de réessayer.'; err.style.display = 'block'; btn.disabled = false; btn.innerHTML = label; return; }
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push({event:'form_submission', form_name:'livre_blanc_'+current});
      window.dataLayer.push({event:'livre_blanc_download', guide:current});
      if(typeof gtag==='function') gtag('event','lead_form_submit',{form_name:'livre_blanc_'+current});
      $('lbx-ok-mail').textContent = email;
      $('lbx-form-wrap').style.display = 'none'; $('lbx-ok').style.display = 'flex';
      $('lbx-form').reset();
    }catch(ex){
      err.textContent = 'Connexion impossible, merci de réessayer.'; err.style.display = 'block';
    }
    btn.disabled = false; btn.innerHTML = label;
  });
})();
</script>
</body>
</html>
