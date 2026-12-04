<?php
http_response_code(404);
/* One 404 for both languages: it answers in the language of the address that
   missed. $HC_NO_REDIRECT keeps lang.php from bouncing a lost English URL to
   the Spanish home, which would hide the error instead of reporting it. */
$HC_LANG = (strpos(isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '', '/es/') === 0) ? 'es' : 'en';
$HC_EN = '/'; $HC_ES = '/es/'; $HC_NO_REDIRECT = true;
include $_SERVER['DOCUMENT_ROOT'].'/_inc/lang.php';
$es = ($HC_LANG === 'es');
?><!DOCTYPE html><html lang="<?php echo $HC_LANG; ?>"><head>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-TBPM9KTK');</script>
<!-- End Google Tag Manager --><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<?php
$t404 = $es ? 'P&aacute;gina no encontrada | Hypercreative' : 'Page not found | Hypercreative';
$d404 = $es ? 'Esta p&aacute;gina se movi&oacute;, cambi&oacute; de nombre o nunca existi&oacute;. Aqu&iacute; tienes por d&oacute;nde seguir.'
            : 'This page moved, changed its name or never existed. Here is where to go instead.';
?>
<title><?php echo $t404; ?></title>
<meta name="description" content="<?php echo $d404; ?>"><meta name="robots" content="noindex,follow"><meta property="og:site_name" content="Hypercreative"><meta property="og:locale" content="<?php echo $HC_LOCALE; ?>"><meta property="og:type" content="website"><meta property="og:title" content="<?php echo $t404; ?>"><meta property="og:description" content="<?php echo $d404; ?>"><meta property="og:image" content="https://hypercreativemethod.com/assets/og-default.png"><meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="/favicon.svg" type="image/svg+xml"><link rel="icon" href="/favicon-32.png" sizes="32x32" type="image/png"><link rel="icon" href="/favicon-16.png" sizes="16x16" type="image/png"><link rel="apple-touch-icon" href="/apple-touch-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@200;300;400;500&family=Space+Mono:wght@400&display=swap" rel="stylesheet">
<style>
:root{--paper:#F7F6F3;--ink:#13130F;--soft:#56554E;--mute:#9a988f;--line:rgba(0,0,0,.10);--red:#E0463C;--fd:'Inter',system-ui,-apple-system,sans-serif;--fb:'Inter',system-ui,-apple-system,sans-serif;--fm:'Space Mono',monospace}
*{margin:0;padding:0;box-sizing:border-box}body{background:var(--paper);color:var(--ink);font-family:var(--fb);font-weight:300;line-height:1.7;-webkit-font-smoothing:antialiased}
a{color:inherit;text-decoration:none}
.wrap{max-width:760px;margin:0 auto;padding:4rem 1.5rem 1rem}
.code{font-family:var(--fd);font-weight:200;font-size:clamp(5.5rem,20vw,11rem);line-height:.86;letter-spacing:-.05em;display:flex;gap:.02em}
.code i{font-style:normal;display:inline-block}
.code .zero{color:var(--red);animation:blink 5.5s steps(1,end) infinite}
@keyframes blink{0%,88%{opacity:1}92%{opacity:.18}96%{opacity:1}}
@media(prefers-reduced-motion:reduce){.code .zero{animation:none}}
h1.t{font-family:var(--fd);font-weight:300;font-size:clamp(2.1rem,5vw,3.2rem);line-height:1.08;letter-spacing:-.02em;margin:2rem 0 1.1rem;max-width:16ch}
.dek{font-size:1.15rem;color:var(--soft);max-width:58ch;text-align:justify;hyphens:auto;-webkit-hyphens:auto}
.dek strong{font-weight:400;color:var(--ink)}
.lost{display:grid;gap:1px;background:var(--line);border-block:1px solid var(--line);margin:3rem 0 2rem}
.lost-link{background:var(--paper);padding:1.35rem .2rem;display:flex;align-items:baseline;gap:1.2rem;transition:background .2s ease}
.lost-link:hover{background:#fff}
.lost-k{font-family:var(--fd);font-weight:400;font-size:1.28rem;letter-spacing:-.01em;flex:0 0 auto;min-width:11.5rem;transition:color .2s ease}
.lost-link:hover .lost-k{color:var(--red)}
.lost-d{color:var(--soft);font-size:.98rem;line-height:1.5}
@media(max-width:600px){.lost-link{flex-direction:column;gap:.3rem}.lost-k{min-width:0}}
.talk{display:inline-flex;align-items:center;gap:.5rem;font-family:var(--fm);font-size:.7rem;letter-spacing:.14em;text-transform:uppercase;color:var(--ink);padding-bottom:.3rem;border-bottom:1px solid var(--line)}
.talk span{transition:transform .25s ease}.talk:hover span{transform:translateX(4px)}.talk:hover{border-color:var(--red)}
</style></head><body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TBPM9KTK"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<?php include $_SERVER['DOCUMENT_ROOT'].'/_inc/header.php'; ?>
<main class="wrap">
<p class="code" aria-hidden="true"><i>4</i><i class="zero">0</i><i>4</i></p>
<?php if ($es): ?>
<h1 class="t">El briefing cambi&oacute; a mitad.</h1>
<p class="dek">Error 404. Esta p&aacute;gina se movi&oacute;, cambi&oacute; de nombre o nunca existi&oacute;. As&iacute; que te has quedado mirando una en blanco con el reloj corriendo, que resulta ser <strong>exactamente la situaci&oacute;n para la que entrenamos</strong>. Coge una de estas.</p>
<nav class="lost" aria-label="P&aacute;ginas sugeridas">
<a class="lost-link" href="/es/#metodo"><span class="lost-k">El m&eacute;todo</span><span class="lost-d">Primero dentro, despu&eacute;s fuera: la mente y el equipo.</span></a>
<a class="lost-link" href="/es/que-hacemos/"><span class="lost-k">Qu&eacute; hacemos</span><span class="lost-d">Conferencias y programas a medida para directivos y equipos.</span></a>
<a class="lost-link" href="/es/perfil-creativo/"><span class="lost-k">Creative Profile</span><span class="lost-d">Mira en qu&eacute; perfil creativo est&aacute;s ahora mismo.</span></a>
<a class="lost-link" href="/es/blog/"><span class="lost-k">Blog</span><span class="lost-d">C&oacute;mo se hace de verdad el trabajo &uacute;til y original bajo presi&oacute;n.</span></a>
</nav>
<a class="talk" href="/es/#contacto">Empieza una conversaci&oacute;n <span aria-hidden="true">&#8594;</span></a>
<?php else: ?>
<h1 class="t">The brief changed halfway.</h1>
<p class="dek">Error 404. This page moved, changed its name or never existed. So you are staring at a blank one with the clock running, which happens to be <strong>the exact situation we train people for</strong>. Take one of these instead.</p>
<nav class="lost" aria-label="Suggested pages">
<a class="lost-link" href="/#method"><span class="lost-k">The method</span><span class="lost-d">First inside, then outside: the mind and the team.</span></a>
<a class="lost-link" href="/what-we-do/"><span class="lost-k">What we do</span><span class="lost-d">Keynotes and tailor made programs for leadership and teams.</span></a>
<a class="lost-link" href="/creative-profile/"><span class="lost-k">Creative Profile</span><span class="lost-d">See which creative profile you are in right now.</span></a>
<a class="lost-link" href="/blog/"><span class="lost-k">Blog</span><span class="lost-d">How useful, original work actually gets made under pressure.</span></a>
</nav>
<a class="talk" href="/#request">Start a conversation <span aria-hidden="true">&#8594;</span></a>
<?php endif; ?>
</main>
<?php include $_SERVER['DOCUMENT_ROOT'].'/_inc/footer.php'; ?>
</body></html>
