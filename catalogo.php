<?php
/* Catálogo gerado no servidor a partir de catalogo/produtos.json.
   Para mudar os produtos, editem só o JSON: esta página não precisa de ser alterada. */
function h($texto) { return htmlspecialchars((string)$texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

$pasta = __DIR__ . '/catalogo';
$dados = is_readable($pasta . '/produtos.json') ? json_decode((string)file_get_contents($pasta . '/produtos.json'), true) : null;
$erro = !is_array($dados) || !isset($dados['produtos']) || !is_array($dados['produtos']);

$categorias = array(); /* id => nome, pela ordem do JSON */
$produtos = array();
$usadas = array();
if (!$erro) {
  foreach ((array)($dados['categorias'] ?? array()) as $c) {
    if (is_array($c) && isset($c['id'], $c['nome'])) $categorias[(string)$c['id']] = (string)$c['nome'];
  }
  foreach ($dados['produtos'] as $p) {
    /* Ficam de fora produtos sem nome ou com um id fora do formato (minúsculas, números e hífenes). */
    if (!is_array($p) || empty($p['nome']) || !preg_match('/^[a-z0-9-]+$/', (string)($p['id'] ?? ''))) continue;
    $foto = $pasta . '/' . $p['id'] . '.webp';
    /* O ?v= muda quando a fotografia é substituída, para o browser não mostrar a antiga. */
    $p['foto'] = is_file($foto) ? 'catalogo/' . $p['id'] . '.webp?v=' . filemtime($foto) : null;
    $p['categoria'] = (string)($p['categoria'] ?? '');
    $produtos[] = $p;
    $usadas[$p['categoria']] = true;
  }
  $erro = count($produtos) === 0;
}
$filtros = array();
foreach ($categorias as $id => $nome) if (isset($usadas[$id])) $filtros[$id] = $nome;
$total = count($produtos);
?>
<!doctype html>
<html lang="pt-PT">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Catálogo de equipamentos de laboratório | CVMED</title>
<meta name="description" content="Catálogo CVMED: analisadores de imunoensaio, hematologia, bioquímica, coagulação e point-of-care para laboratórios em Cabo Verde, com assistência técnica.">
<link rel="canonical" href="https://cvmed.cv/catalogo.php">
<meta property="og:type" content="website">
<meta property="og:title" content="Catálogo de equipamentos de laboratório | CVMED">
<meta property="og:description" content="Catálogo CVMED: analisadores de imunoensaio, hematologia, bioquímica, coagulação e point-of-care para laboratórios em Cabo Verde, com assistência técnica.">
<meta property="og:url" content="https://cvmed.cv/catalogo.php">
<meta property="og:locale" content="pt_PT">
<script type="application/ld+json">
{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"Início","item":"https://cvmed.cv/"},{"@type":"ListItem","position":2,"name":"Catálogo","item":"https://cvmed.cv/catalogo.php"}]}
</script>
<script>try{if(localStorage.getItem("cvmed-tema")==="escuro")document.documentElement.classList.add("tema-escuro")}catch(e){}</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700;800&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
/* Mesma identidade da página principal: banda clara de abertura, cartões brancos e etiquetas em mono, como uma ficha técnica. */
:root{
  --azul:#00aaec; --verde:#38a15d; --lima:#87c340; --verde-vivo:#38af48;
  --bg:#f4f9fa; --surface:#ffffff; --ink:#0b2530; --muted:#45606b; --line:#d2e1e6;
  --link:#00729e; --tint:#e6f5fb;
  --band:#e8f5fa; --band-ink:#0b2530; --band-muted:#45606b; --band-line:#c6dce4;
  --eyebrow-hero:#2a7d46; --azul-texto:#007fb5;
  --on-azul:#03202b; --on-verde:#04210f;
  color-scheme:light;
  --font-display:"TT Interphases","Hanken Grotesk",system-ui,-apple-system,"Segoe UI",sans-serif;
  --font-body:"TT Interphases","Hanken Grotesk",system-ui,-apple-system,"Segoe UI",sans-serif;
  --font-mono:"IBM Plex Mono",ui-monospace,"SFMono-Regular",Menlo,monospace;
  --r:12px;
}
/* Modo claro é o padrão. O modo escuro só se aplica quando o visitante o escolhe no botão. */
:root.tema-escuro{
  --bg:#071920; --surface:#0e242c; --ink:#e3eff2; --muted:#9db7c0; --line:#1f3d48;
  --link:#5ccbf6; --tint:#0c2e3b;
  --band:#03121a; --band-ink:#eaf4f7; --band-muted:#a8c2cb; --band-line:#1f3d48;
  --eyebrow-hero:#87c340; --azul-texto:#33bdf2;
  color-scheme:dark;
}

*,*::before,*::after{box-sizing:border-box}
body{background:var(--bg);color:var(--ink);font-family:var(--font-body);font-size:17px;line-height:1.6;-webkit-font-smoothing:antialiased}
h1,h2,h3{font-family:var(--font-display);line-height:1.12;text-wrap:balance;margin:0;letter-spacing:-.015em}
h2{font-size:clamp(1.75rem,1.2rem + 2vw,2.6rem);font-weight:800}
h3{font-size:1.2rem;font-weight:700}
p{margin:0}
a{color:var(--link)}
:focus-visible{outline:3px solid var(--azul);outline-offset:3px;border-radius:4px}

.wrap{max-width:1160px;margin-inline:auto;padding-left:max(20px,env(safe-area-inset-left,0px));padding-right:max(20px,env(safe-area-inset-right,0px))}
.skip{position:absolute;left:-999px;top:0;background:var(--azul);color:var(--on-azul);padding:10px 16px;z-index:50}
.skip:focus{left:16px;top:16px}
.eyebrow{font-family:var(--font-mono);font-size:.78rem;letter-spacing:.08em;text-transform:uppercase;color:var(--muted)}
.section{padding-block:clamp(56px,7vw,96px)}
.section + .section{border-top:1px solid var(--line)}
.lead{font-size:1.15rem;color:var(--muted);max-width:62ch}
.stack{display:flex;flex-direction:column;gap:20px}

/* Botões */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:48px;padding:12px 22px;border-radius:999px;font-family:var(--font-display);font-weight:700;font-size:1rem;text-decoration:none;border:2px solid transparent;cursor:pointer;transition:transform .15s ease,background-color .15s ease}
.btn-primary{background:var(--azul);color:var(--on-azul)}
.btn-primary:hover{background:#33bdf2}
.btn-ghost{border-color:var(--band-line);color:var(--band-ink);background:transparent}
.btn-ghost:hover{border-color:var(--band-muted)}
.btn:active{transform:translateY(1px)}

/* Abertura */
.hero{background:var(--band);color:var(--band-ink);border-bottom:1px solid var(--band-line)}
.topbar{display:flex;align-items:center;justify-content:space-between;gap:16px;padding-block:20px;flex-wrap:wrap}
.logo{font-family:var(--font-display);font-weight:800;font-size:1.5rem;letter-spacing:.02em;color:var(--band-ink);text-decoration:none;display:inline-flex;align-items:center;gap:10px}
.logo-mark{width:30px;height:30px;border-radius:8px;background:conic-gradient(from 210deg,var(--azul),var(--verde-vivo),var(--lima),var(--azul));display:grid;place-items:center}
.logo-mark::after{content:"";width:12px;height:12px;border-radius:50%;background:var(--band)}
.nav{display:flex;gap:6px 22px;flex-wrap:wrap;align-items:center}
.nav a{color:var(--band-muted);text-decoration:none;font-weight:500;font-size:.95rem;padding-block:10px}
.nav a:hover,.nav a[aria-current]{color:var(--band-ink)}
.nav a[aria-current]{text-decoration:underline;text-underline-offset:6px;text-decoration-thickness:2px}
.nav .btn{min-height:44px;padding:8px 18px;font-size:.92rem;color:var(--on-azul)}
@media (max-width:760px){.nav a:not(.btn){display:none}}
.tema{display:inline-flex;align-items:center;gap:8px;min-height:44px;padding:8px 14px;border-radius:999px;border:1.5px solid var(--band-line);background:transparent;color:var(--band-ink);font:inherit;font-size:.9rem;font-weight:600;cursor:pointer}
.tema:hover{border-color:var(--band-muted)}
.tema svg{width:18px;height:18px}

.migalhas{font-family:var(--font-mono);font-size:.8rem;color:var(--band-muted);padding-top:clamp(20px,3vw,36px)}
.migalhas ol{list-style:none;margin:0;padding:0;display:flex;gap:8px;flex-wrap:wrap}
.migalhas li+li::before{content:"/";margin-right:8px;color:var(--band-line)}
.migalhas a{color:var(--band-muted)}
.cabeca{padding-block:clamp(20px,3vw,32px) clamp(48px,6vw,80px);display:flex;flex-direction:column;gap:20px;max-width:820px}
.cabeca .eyebrow{color:var(--eyebrow-hero)}
.cabeca h1{font-size:clamp(2.1rem,1.3rem + 3vw,3.4rem);font-weight:800;letter-spacing:-.025em}
.cabeca .lead{color:var(--band-muted)}

/* Filtros */
.filtros-barra{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:32px}
.filtros{display:flex;gap:8px;flex-wrap:wrap}
.filtros[hidden]{display:none}
.filtro{display:inline-flex;align-items:center;gap:6px;min-height:44px;padding:8px 16px;border-radius:999px;border:1.5px solid var(--line);background:var(--surface);color:var(--ink);font:inherit;font-size:.92rem;font-weight:600;cursor:pointer}
.filtro:hover{border-color:var(--muted)}
.filtro[aria-pressed="true"]{background:var(--ink);border-color:var(--ink);color:var(--bg)}
.filtro[aria-pressed="true"]::before{content:"✓";font-size:.85em}
.contagem{font-family:var(--font-mono);font-size:.8rem;color:var(--muted)}

/* Produtos */
.produtos{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,330px),1fr));gap:24px}
.produtos>li[hidden]{display:none}
.produto{background:var(--surface);border:1px solid var(--line);border-radius:var(--r);overflow:hidden;display:flex;flex-direction:column;height:100%}
/* Espaço da fotografia: enquanto não houver foto, mostra o nome da linha como numa etiqueta de equipamento. */
.produto-foto{aspect-ratio:16/10;background:linear-gradient(135deg,var(--tint),var(--band));border-bottom:1px solid var(--line);display:grid;place-items:center;position:relative}
.produto-foto img{position:absolute;inset:0;width:100%;height:100%;object-fit:contain;background:#fff;display:block}
.produto-foto .marca{font-family:var(--font-mono);font-size:clamp(1.4rem,1rem + 1.5vw,1.9rem);font-weight:500;letter-spacing:.04em;color:var(--azul-texto)}
.produto-foto .cat{position:absolute;left:16px;top:16px;z-index:1}
.erro-catalogo{background:var(--surface);border:1px solid var(--line);border-radius:var(--r);padding:20px 24px;color:var(--muted)}
.produto-corpo{padding:24px;display:flex;flex-direction:column;gap:16px;flex:1}
.produto h2{font-size:1.35rem;font-weight:800}
.produto dl{display:grid;grid-template-columns:auto minmax(0,1fr);gap:6px 16px;margin:0;font-size:.92rem}
.produto dt{font-family:var(--font-mono);font-size:.74rem;text-transform:uppercase;letter-spacing:.08em;color:var(--muted);padding-top:3px}
.produto dd{margin:0}
.produto p{color:var(--muted)}
.funcoes{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:6px;font-size:.9rem}
.funcoes li{display:grid;grid-template-columns:18px minmax(0,1fr);gap:8px}
.funcoes li::before{content:"✓";color:var(--verde);font-weight:700}
/* Menu de parâmetros: fechado por omissão, para os cartões não ficarem enormes. */
/* Botões no fundo do cartão: "Ver parâmetros" fica sempre logo acima de "Pedir proposta", em todos os cartões da fila. */
.produto-acoes{margin-top:auto;display:flex;flex-direction:column;align-items:flex-start;gap:12px}
.ver-parametros{width:100%;min-height:44px;padding:10px 14px;border:1px solid var(--line);border-radius:8px;background:var(--bg);color:var(--ink);font-family:var(--font-display);font-weight:700;font-size:.95rem;text-align:left;cursor:pointer;display:flex;justify-content:space-between;align-items:center;gap:12px}
.ver-parametros::after{content:"+";font-family:var(--font-mono);font-weight:400;font-size:1.2rem;color:var(--link)}
.ver-parametros:hover{border-color:var(--link)}
/* Janela dos parâmetros: o topo e o botão ficam fixos e só a lista rola. */
.janela{width:min(760px,calc(100% - 32px));max-height:min(86vh,860px);max-height:min(86dvh,860px);padding:0;border:1px solid var(--line);border-radius:var(--r);background:var(--surface);color:var(--ink);box-shadow:0 24px 64px rgba(3,18,26,.28)}
.janela[open]{display:flex;flex-direction:column}
.janela::backdrop{background:rgba(3,18,26,.6)}
.janela-topo{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;padding:22px 24px 16px;border-bottom:1px solid var(--line)}
.janela-topo h2{font-size:clamp(1.2rem,1rem + 1vw,1.5rem);font-weight:800}
.janela-conta{margin-top:6px;font-family:var(--font-mono);font-size:.78rem;letter-spacing:.06em;text-transform:uppercase;color:var(--muted)}
.fechar{flex:none;width:44px;height:44px;margin:-8px -10px 0 0;display:grid;place-items:center;border:0;border-radius:999px;background:transparent;color:var(--ink);cursor:pointer}
.fechar:hover{background:var(--bg)}
.janela-corpo{overflow-y:auto;overscroll-behavior:contain;padding:4px 24px 22px}
.janela-corpo h3{font-family:var(--font-mono);font-size:.72rem;font-weight:500;letter-spacing:.08em;text-transform:uppercase;color:var(--muted);margin:18px 0 8px}
.janela-corpo ul{list-style:none;margin:0;padding:0;display:flex;flex-wrap:wrap;gap:6px}
.janela-corpo li{font-family:var(--font-mono);font-size:.78rem;padding:4px 10px;border-radius:999px;background:var(--bg);border:1px solid var(--line)}
.janela-rodape{padding:14px 24px;border-top:1px solid var(--line)}
.janela-rodape .btn{min-height:44px;padding:10px 20px;font-size:.95rem}
html:has(.janela[open]){overflow:hidden}
@media (prefers-reduced-motion:no-preference){
  .janela[open]{animation:janela-entra .18s ease-out}
  .janela[open]::backdrop{animation:fundo-entra .18s ease-out}
}
@keyframes janela-entra{from{opacity:0;transform:translateY(12px)}}
@keyframes fundo-entra{from{opacity:0}}
@media (max-width:620px){
  .janela{width:100%;max-width:none;max-height:90dvh;margin:auto 0 0;border-radius:var(--r) var(--r) 0 0}
  .janela-topo,.janela-rodape{padding-inline:18px}
  .janela-corpo{padding-inline:18px}
}
.tag{font-family:var(--font-mono);font-size:.75rem;padding:4px 10px;border-radius:999px;background:var(--surface);border:1px solid var(--line);color:var(--ink)}
.produto .btn{min-height:44px;padding:10px 20px;font-size:.95rem}

/* Incluído */
.incluido{list-style:none;margin:40px 0 0;padding:0;display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:16px}
@media (max-width:880px){.incluido{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media (max-width:480px){.incluido{grid-template-columns:minmax(0,1fr)}}
.incluido li{background:var(--surface);border:1px solid var(--line);border-radius:var(--r);padding:20px;display:flex;flex-direction:column;gap:8px}
.incluido .passo{font-family:var(--font-mono);font-size:.74rem;color:var(--muted);letter-spacing:.06em}
.incluido h3{font-size:1.05rem}

/* Chamada final */
.chamada{background:var(--tint);border-radius:var(--r);padding:clamp(28px,5vw,56px);display:grid;grid-template-columns:minmax(0,1.4fr) minmax(0,1fr);gap:24px 48px;align-items:center}
@media (max-width:880px){.chamada{grid-template-columns:minmax(0,1fr)}}
.chamada p{color:var(--muted);margin-top:16px}
.chamada .acoes{display:flex;gap:12px;flex-wrap:wrap;justify-content:flex-end}
@media (max-width:880px){.chamada .acoes{justify-content:flex-start}}
.chamada .btn-ghost{border-color:var(--line);color:var(--ink)}

/* Rodapé */
footer{background:var(--band);color:var(--band-muted);font-size:.9rem}
.rodape{display:flex;justify-content:space-between;gap:16px 40px;flex-wrap:wrap;padding-block:36px 96px}
footer .logo{font-size:1.2rem}

/* WhatsApp */
.wa{position:fixed;right:calc(16px + env(safe-area-inset-right,0px));bottom:calc(16px + env(safe-area-inset-bottom,0px));z-index:20;display:inline-flex;align-items:center;gap:10px;min-height:52px;padding:10px 20px 10px 16px;border-radius:999px;background:var(--verde-vivo);color:var(--on-verde);font-weight:700;text-decoration:none;box-shadow:0 10px 30px -10px rgba(3,18,26,.55)}
.wa svg{width:24px;height:24px}
.wa:hover{background:var(--lima)}
</style>
</head>
<body style="margin:0">
<a class="skip" href="#conteudo">Saltar para o conteúdo</a>

<header class="hero">
  <div class="wrap">
    <div class="topbar">
      <a class="logo" href="cvmed-index.html" aria-label="CVMED, início"><span class="logo-mark" aria-hidden="true"></span>CVMED</a>
      <nav class="nav" aria-label="Principal">
        <a href="cvmed-index.html#como-trabalhamos">Como trabalhamos</a>
        <a href="cvmed-index.html#equipamentos">Equipamentos</a>
        <a href="catalogo.php" aria-current="page">Catálogo</a>
        <a href="cvmed-index.html#clientes">Clientes</a>
        <a href="cvmed-index.html#perguntas">Perguntas</a>
        <button class="tema" type="button" id="tema" aria-pressed="false">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 14.5A8 8 0 1 1 9.5 4a6.5 6.5 0 0 0 10.5 10.5z"/></svg>
          <span id="tema-txt">Modo escuro</span>
        </button>
        <a class="btn btn-primary" href="cvmed-index.html#contacto">Pedir uma proposta</a>
      </nav>
    </div>

    <nav class="migalhas" aria-label="Localização">
      <ol><li><a href="cvmed-index.html">Início</a></li><li aria-current="page">Catálogo</li></ol>
    </nav>
    <div class="cabeca">
      <span class="eyebrow">Catálogo · Equipamento de laboratório em Cabo Verde</span>
      <h1>Catálogo de equipamentos e reagentes para laboratório clínico</h1>
      <p class="lead">Analisadores e reagentes das marcas com que trabalhamos, para laboratórios clínicos e hospitalares em todas as ilhas. Para cada equipamento, podem contar com a CVMED para a instalação, a formação da equipa, a manutenção e a assistência técnica.</p>
    </div>
  </div>
</header>

<main id="conteudo">

  <section class="section" aria-label="Produtos">
    <div class="wrap">
      <div class="filtros-barra">
        <div class="filtros" id="filtros" role="group" aria-label="Filtrar por tipo de análise" hidden>
          <button class="filtro" type="button" data-filtro="todos" aria-pressed="true">Todos</button>
<?php foreach ($filtros as $id => $nome): ?>
          <button class="filtro" type="button" data-filtro="<?= h($id) ?>" aria-pressed="false"><?= h($nome) ?></button>
<?php endforeach; ?>
        </div>
        <p class="contagem" id="contagem" role="status" aria-live="polite"><?= $erro ? '' : ($total === 1 ? '1 produto' : $total . ' produtos') ?></p>
      </div>

      <!--
        OS PRODUTOS VÊM DE catalogo/produtos.json (esta página é gerada no servidor, em PHP)
        - Para acrescentar um produto, copiem um bloco { … } da lista "produtos" no JSON e alterem os textos.
        - "id": só letras minúsculas, números e hífenes (ex.: "humastar-200"). Também é o endereço do produto: catalogo.php#humastar-200
        - Fotografia: catalogo/<id>.webp (ex.: catalogo/humastar-200.webp), de preferência 1600 × 1000 px.
          Sem fotografia, o cartão mostra o valor de "marca" no lugar da imagem.
        - "categoria": tem de ser o "id" de uma das "categorias" do JSON. Os filtros são criados a partir delas.
        - "interesse": tem de ser igual a uma opção do campo Interesse do formulário da página principal.
        - "ficha": as linhas da ficha técnica, por ordem; podem ter quantas quiserem.
        - "funcionalidades" (opcional): lista de frases curtas, mostradas com um visto.
        - "parametros" (opcional): grupos { "grupo": "…", "itens": ["…"] }, mostrados numa janela com o título
          "Parâmetros de medição do <nome>".
      -->
<?php if ($erro): ?>
      <p class="erro-catalogo">Não foi possível carregar o catálogo. Peçam a lista de produtos pelo <a href="https://wa.me/2389574394" target="_blank" rel="noopener">WhatsApp</a> ou pelo <a href="cvmed-index.html#contacto">formulário de contacto</a>.</p>
<?php else: ?>
      <ul class="produtos" id="produtos">
<?php foreach ($produtos as $p):
  $id = $p['id'];
  $categoria = $categorias[$p['categoria']] ?? $p['categoria'];
  $interesse = (string)($p['interesse'] ?? 'Ajuda para escolher o equipamento');
?>
        <li id="<?= h($id) ?>" data-categoria="<?= h($p['categoria']) ?>">
          <article class="produto" aria-labelledby="<?= h($id) ?>-t">
            <div class="produto-foto">
<?php if ($categoria !== ''): ?>
              <span class="tag cat"><?= h($categoria) ?></span>
<?php endif; ?>
<?php if ($p['foto']): ?>
              <img src="<?= h($p['foto']) ?>" alt="<?= h($p['fotoAlt'] ?? $p['nome']) ?>" width="1600" height="1000" loading="lazy">
<?php else: ?>
              <span class="marca" aria-hidden="true"><?= h($p['marca'] ?? $p['nome']) ?></span>
<?php endif; ?>
            </div>
            <div class="produto-corpo">
              <h2 id="<?= h($id) ?>-t"><?= h($p['nome']) ?></h2>
<?php if (!empty($p['ficha']) && is_array($p['ficha'])): ?>
              <dl>
<?php foreach ($p['ficha'] as $linha): if (!is_array($linha)) continue; ?>
                <dt><?= h($linha['rotulo'] ?? '') ?></dt><dd><?= h($linha['valor'] ?? '') ?></dd>
<?php endforeach; ?>
              </dl>
<?php endif; ?>
<?php if (!empty($p['descricao'])): ?>
              <p><?= h($p['descricao']) ?></p>
<?php endif; ?>
<?php if (!empty($p['funcionalidades']) && is_array($p['funcionalidades'])): ?>
              <ul class="funcoes" aria-label="Principais funcionalidades">
<?php foreach ($p['funcionalidades'] as $funcao): ?>
                <li><?= h($funcao) ?></li>
<?php endforeach; ?>
              </ul>
<?php endif; ?>
<?php
  /* Parâmetros: grupos com itens; a contagem do botão vem dos próprios itens do JSON. */
  $grupos = array();
  foreach ((array)($p['parametros'] ?? array()) as $g) {
    if (is_array($g) && !empty($g['itens']) && is_array($g['itens'])) $grupos[] = $g;
  }
  $nParametros = 0;
  foreach ($grupos as $g) $nParametros += count($g['itens']);
  $pedido = 'cvmed-index.html?interesse=' . rawurlencode($interesse) . '#contacto';
?>
              <div class="produto-acoes">
<?php if ($grupos): ?>
                <button type="button" class="ver-parametros" data-abre="<?= h($id) ?>-parametros" aria-haspopup="dialog">Ver <?= $nParametros === 1 ? 'o parâmetro' : 'os ' . $nParametros . ' parâmetros' ?></button>
<?php endif; ?>
                <a class="btn btn-primary" href="<?= h($pedido) ?>" aria-label="Pedir proposta: <?= h($p['nome']) ?>">Pedir proposta</a>
              </div>
            </div>
          </article>
<?php if ($grupos): ?>
          <dialog class="janela" id="<?= h($id) ?>-parametros" aria-labelledby="<?= h($id) ?>-parametros-t">
            <div class="janela-topo">
              <div>
                <h2 id="<?= h($id) ?>-parametros-t">Parâmetros de medição do <?= h($p['nome']) ?></h2>
                <p class="janela-conta"><?= $nParametros === 1 ? '1 parâmetro' : $nParametros . ' parâmetros' ?></p>
              </div>
              <button type="button" class="fechar" data-fecha aria-label="Fechar"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
            </div>
            <div class="janela-corpo">
<?php foreach ($grupos as $g): ?>
              <h3><?= h($g['grupo'] ?? '') ?></h3>
              <ul>
<?php foreach ($g['itens'] as $item): ?>
                <li><?= h($item) ?></li>
<?php endforeach; ?>
              </ul>
<?php endforeach; ?>
            </div>
            <div class="janela-rodape">
              <a class="btn btn-primary" href="<?= h($pedido) ?>" aria-label="Pedir proposta: <?= h($p['nome']) ?>">Pedir proposta</a>
            </div>
          </dialog>
<?php endif; ?>
        </li>
<?php endforeach; ?>
      </ul>
<?php endif; ?>
    </div>
  </section>

  <section class="section" aria-labelledby="incluido-t">
    <div class="wrap">
      <div class="stack" style="max-width:760px">
        <span class="eyebrow">Em todos os equipamentos</span>
        <h2 id="incluido-t">Não vendemos só o analisador. Acompanhamo-lo.</h2>
        <p class="lead">A mesma equipa cabo-verdiana acompanha o equipamento desde a escolha até à manutenção, em todas as ilhas.</p>
      </div>
      <ol class="incluido">
        <li><span class="passo">01 · ESCOLHA</span><h3>Escolher o modelo certo</h3></li>
        <li><span class="passo">02 · INSTALAÇÃO</span><h3>Instalar e configurar</h3></li>
        <li><span class="passo">03 · FORMAÇÃO</span><h3>Formar a equipa</h3></li>
        <li><span class="passo">04 · MANUTENÇÃO</span><h3>Manter a funcionar</h3></li>
        <li><span class="passo">05 · ASSISTÊNCIA</span><h3>Resolver avarias</h3></li>
      </ol>
    </div>
  </section>

  <section class="section" aria-labelledby="chamada-t">
    <div class="wrap">
      <div class="chamada">
        <div>
          <h2 id="chamada-t">Não sabem que equipamento escolher?</h2>
          <p>Digam-nos que testes fazem hoje e quais gostariam de passar a fazer no vosso laboratório. Ajudamos a escolher o modelo adequado ao vosso volume de trabalho e preparamos uma proposta à medida.</p>
        </div>
        <div class="acoes">
          <a class="btn btn-primary" href="cvmed-index.html?interesse=Ajuda%20para%20escolher%20o%20equipamento#contacto">Pedir uma proposta</a>
          <a class="btn btn-ghost" href="https://wa.me/2389574394" target="_blank" rel="noopener">Falar por WhatsApp</a>
        </div>
      </div>
    </div>
  </section>

</main>

<footer>
  <div class="wrap rodape">
    <div class="stack" style="gap:10px;max-width:440px">
      <a class="logo" href="cvmed-index.html"><span class="logo-mark" aria-hidden="true"></span>CVMED</a>
      <p>Equipamento, instalação, formação e assistência técnica para laboratórios clínicos e hospitalares em Cabo Verde.</p>
    </div>
    <div class="stack" style="gap:6px">
      <span>cvmed.cv</span>
      <span>© <span id="ano">2026</span> CVMED</span>
    </div>
  </div>
</footer>

<a class="wa" href="https://wa.me/2389574394" target="_blank" rel="noopener" aria-label="Falar com a CVMED por WhatsApp">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 11.5a8 8 0 0 1-11.7 7.1L4 20l1.4-4.1A8 8 0 1 1 20 11.5z"/></svg>
  WhatsApp
</a>

<script>
  (function(){
    var ano=document.getElementById('ano'); if(ano) ano.textContent=new Date().getFullYear();
    var raiz=document.documentElement, btn=document.getElementById('tema'), txt=document.getElementById('tema-txt');
    function aplicar(escuro){
      raiz.classList.toggle('tema-escuro',escuro);
      btn.setAttribute('aria-pressed',escuro?'true':'false');
      txt.textContent=escuro?'Modo claro':'Modo escuro';
    }
    var guardado=null; try{guardado=localStorage.getItem('cvmed-tema');}catch(e){}
    aplicar(guardado==='escuro');
    btn.addEventListener('click',function(){
      var escuro=!raiz.classList.contains('tema-escuro');
      aplicar(escuro);
      try{localStorage.setItem('cvmed-tema',escuro?'escuro':'claro');}catch(e){}
    });
    /* Filtros: os produtos já vêm no HTML; sem JavaScript a barra fica escondida e todos aparecem. */
    var filtros=document.getElementById('filtros'), contagem=document.getElementById('contagem');
    var itens=[].slice.call(document.querySelectorAll('#produtos>li')), botoes=[].slice.call(filtros.querySelectorAll('.filtro'));
    function filtrar(cat){
      var n=0;
      itens.forEach(function(li){var mostra=cat==='todos'||li.getAttribute('data-categoria')===cat;li.hidden=!mostra;if(mostra)n++;});
      botoes.forEach(function(b){b.setAttribute('aria-pressed',b.getAttribute('data-filtro')===cat?'true':'false');});
      contagem.textContent=n===1?'1 produto':n+' produtos';
    }
    botoes.forEach(function(b){b.addEventListener('click',function(){filtrar(b.getAttribute('data-filtro'));});});
    filtros.hidden=botoes.length<3;
    /* Janelas dos parâmetros: o <dialog> já trata do Esc, do foco e de o devolver ao botão ao fechar. */
    [].forEach.call(document.querySelectorAll('[data-abre]'),function(b){
      var janela=document.getElementById(b.getAttribute('data-abre'));
      if(!janela) return;
      b.addEventListener('click',function(){
        if(typeof janela.showModal==='function') janela.showModal(); else janela.setAttribute('open','');
      });
      janela.addEventListener('click',function(e){
        // Fecha no botão X ou num clique no fundo escurecido (fora da caixa)
        if(e.target===janela||e.target.closest('[data-fecha]')){
          if(typeof janela.close==='function') janela.close(); else janela.removeAttribute('open');
        }
      });
    });
  })();
</script>
</body>
</html>
