<?php
/**
 * Page « Ressources · Livres blancs » (/livre-blanc/).
 * Liste des guides ; le formulaire de chacun est sur sa page /livre-blanc/<cle>/.
 */
require_once __DIR__ . '/../includes/env.php';
require_once __DIR__ . '/../includes/supabase.php';
require_once __DIR__ . '/../includes/i18n.php';
loadEnv(__DIR__ . '/../.env');
$lang = initI18n();

require_once __DIR__ . '/../includes/livres-blancs.php';
$guides = sk_livres_blancs();
?>
<!DOCTYPE html>
<html lang="<?= lang() ?>">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Livres blancs : bornes de recharge par secteur — Sparklin</title>
  <meta name="description" content="Téléchargez gratuitement nos livres blancs : installer des bornes de recharge en entreprise, dans un restaurant, un hôtel, un gîte, un golf ou une collectivité."/>
  <link rel="icon" href="/favicon.ico" sizes="any"/>
  <link rel="icon" type="image/png" sizes="32x32" href="/assets/images/favicon-32.png"/>
  <link rel="apple-touch-icon" sizes="180x180" href="/assets/images/apple-touch-icon.png"/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Wix+Madefor+Display:wght@400;500;600;700;800&family=Wix+Madefor+Text:wght@300;400;500&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="/assets/css/style.css">
  <?php require_once $_SERVER['DOCUMENT_ROOT'].'/includes/seo.php'; sk_seo_head(['langs'=>['fr'],'title'=>'Livres blancs : bornes de recharge par secteur — Sparklin','desc'=>'Téléchargez gratuitement nos livres blancs : installer des bornes de recharge en entreprise, dans un restaurant, un hôtel, un gîte, un golf ou une collectivité.']); ?>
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
  </style>
</head>
<body>
<?php require __DIR__ . '/../includes/header.php'; ?>

<main style="padding-top:64px;">
  <header class="lbx-hero">
    <span style="display:inline-block;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.12em;color:var(--orange);margin-bottom:16px;">Ressources · Livres blancs</span>
    <h1>Votre guide pour installer des bornes de recharge, <em>secteur par secteur.</em></h1>
    <p>Réglementation, choix des bornes, installation, supervision et financement : un guide gratuit, écrit pour votre métier.</p>
    <nav class="lbx-chips" aria-label="Aller à un guide">
      <?php foreach ($guides as $k => $g): ?><a href="#guide-<?= $k ?>"><?= htmlspecialchars($g['sector']) ?></a><?php endforeach; ?>
    </nav>
  </header>

  <section style="padding:72px clamp(20px,5vw,80px) 40px;">
    <div class="sk-wrap">
      <div class="lbx-grid">
        <?php foreach ($guides as $k => $g): ?>
        <article class="lbx-card" id="guide-<?= $k ?>">
          <div class="lbx-visual"><img src="/assets/images/livres-blancs/mockup-<?= $k ?>.webp?v=2" alt="Couverture du livre blanc Sparklin — <?= htmlspecialchars($g['sector']) ?>" width="640" height="640" loading="lazy"/></div>
          <div class="lbx-body">
            <span class="lbx-tag"><?= htmlspecialchars($g['sector']) ?></span>
            <h2><?= htmlspecialchars($g['title']) ?></h2>
            <p class="lbx-hook"><?= htmlspecialchars($g['hook']) ?></p>
            <ul><?php foreach ($g['points'] as $pt): ?><li><?= htmlspecialchars($pt) ?></li><?php endforeach; ?></ul>
            <div class="lbx-meta">PDF · <?= (int)$g['pages'] ?> pages · Édition 2026 · Gratuit</div>
            <a class="lbx-btn" style="text-decoration:none" href="/livre-blanc/<?= $k ?>/">📥 Télécharger le guide</a>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section style="padding:24px clamp(20px,5vw,80px) 90px;">
    <div class="sk-wrap" style="background:var(--bg-off);border-radius:20px;padding:34px clamp(22px,4vw,48px);display:flex;flex-wrap:wrap;gap:20px;align-items:center;justify-content:space-between;">
      <div style="max-width:560px;">
        <h3 style="font-family:var(--font-display);font-size:1.25rem;font-weight:800;color:var(--dark);margin:0 0 6px;">Votre secteur n’est pas dans la liste&nbsp;?</h3>
        <p style="font-size:14px;color:var(--text-mid);margin:0;line-height:1.6;">Parlez-nous de votre site : nous dimensionnons l’installation et chiffrons le projet avec vous. </p>
      </div>
      <div style="display:flex;flex-wrap:wrap;gap:10px;">
        <a class="btn-primary" href="/contact/">Parler à un expert →</a>
      </div>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
