<?php
$gerou = false;
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $campanha   = trim($_POST['campanha'] ?? '');
    $premio     = trim($_POST['premio'] ?? '');
    $valor      = trim($_POST['valor'] ?? '');
    $quantidade = intval($_POST['quantidade'] ?? 0);

    if (empty($campanha)) $erros[] = 'Informe o nome da campanha.';
    if (empty($premio))   $erros[] = 'Informe o(s) prêmio(s).';
    if (empty($valor))    $erros[] = 'Informe o valor do bilhete.';
    if ($quantidade < 1 || $quantidade > 999) $erros[] = 'Quantidade deve ser entre 1 e 999.';

    if (empty($erros)) $gerou = true;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gerador de Rifa</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
  :root {
    --gold:   #c9a84c;
    --gold2:  #f0d080;
    --dark:   #1a1209;
    --card:   #241a08;
    --border: #4a3510;
    --text:   #f5e8c8;
    --muted:  #8a7050;
    --red:    #c0392b;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    background: var(--dark);
    background-image:
      radial-gradient(ellipse at 20% 10%, #3a2800 0%, transparent 50%),
      radial-gradient(ellipse at 80% 90%, #2a1a00 0%, transparent 50%);
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
    min-height: 100vh;
    padding: 2rem 1rem 4rem;
  }

  h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2rem, 5vw, 3.2rem);
    color: var(--gold);
    text-align: center;
    letter-spacing: 0.04em;
    margin-bottom: 0.3rem;
  }

  .subtitle {
    text-align: center;
    color: var(--muted);
    font-size: 0.95rem;
    margin-bottom: 2.5rem;
  }

  /* ── Formulário ── */
  .form-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 2rem 2.5rem;
    max-width: 560px;
    margin: 0 auto 3rem;
    box-shadow: 0 8px 40px rgba(0,0,0,.6);
  }

  label {
    display: block;
    font-size: 0.8rem;
    font-weight: 600;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 0.4rem;
    margin-top: 1.2rem;
  }
  label:first-of-type { margin-top: 0; }

  input[type="text"],
  input[type="number"] {
    width: 100%;
    background: rgba(255,255,255,.04);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 0.75rem 1rem;
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
    font-size: 1rem;
    transition: border-color .2s, box-shadow .2s;
  }
  input:focus {
    outline: none;
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(201,168,76,.15);
  }
  input::placeholder { color: var(--muted); }

  .btn-gerar {
    display: block;
    width: 100%;
    margin-top: 1.8rem;
    padding: 0.9rem;
    background: linear-gradient(135deg, var(--gold) 0%, #e8b84b 100%);
    color: #1a1209;
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    transition: transform .15s, box-shadow .15s;
    box-shadow: 0 4px 20px rgba(201,168,76,.35);
  }
  .btn-gerar:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(201,168,76,.5);
  }
  .btn-gerar:active { transform: translateY(0); }

  .erros {
    background: rgba(192,57,43,.15);
    border: 1px solid var(--red);
    border-radius: 8px;
    padding: 0.8rem 1rem;
    margin-top: 1rem;
    font-size: 0.88rem;
    color: #e07060;
  }
  .erros li { margin-left: 1.2rem; margin-top: 0.3rem; }

  /* ── Cabeçalho dos bilhetes ── */
  .bilhetes-header {
    text-align: center;
    margin-bottom: 2rem;
  }
  .bilhetes-header h2 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.6rem, 4vw, 2.4rem);
    color: var(--gold2);
  }
  .bilhetes-header p { color: var(--muted); font-size: 0.92rem; margin-top: 0.3rem; }
  .bilhetes-header .premio-tag {
    display: inline-block;
    background: rgba(201,168,76,.15);
    border: 1px solid var(--gold);
    border-radius: 20px;
    padding: 0.35rem 1rem;
    color: var(--gold2);
    font-size: 0.9rem;
    margin-top: 0.6rem;
  }

  /* ── Grade de bilhetes ── */
  .grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: 1rem;
    max-width: 960px;
    margin: 0 auto;
  }

  .bilhete {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 0.9rem 1rem;
    position: relative;
    overflow: hidden;
    animation: fadeIn .3s ease both;
  }
  .bilhete::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--gold), var(--gold2), var(--gold));
  }
  .bilhete .num {
    font-family: 'Playfair Display', serif;
    font-size: 1.9rem;
    font-weight: 900;
    color: var(--gold);
    letter-spacing: 0.05em;
  }
  .bilhete .camp {
    font-size: 0.65rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--muted);
    margin-top: 0.2rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .bilhete .valor-tag {
    position: absolute;
    bottom: 0.6rem; right: 0.8rem;
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--gold2);
  }
  .bilhete .linha-pontilhada {
    border-top: 1px dashed var(--border);
    margin: 0.5rem 0;
  }
  .bilhete .assinatura {
    font-size: 0.6rem;
    color: var(--muted);
    height: 12px;
    border-bottom: 1px solid var(--border);
    margin-bottom: 0.3rem;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(6px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  /* ── Botão Imprimir ── */
  .btn-imprimir-wrap {
    text-align: center;
    margin: 2.5rem 0 1rem;
  }
  .btn-imprimir {
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    padding: 0.85rem 2.2rem;
    background: linear-gradient(135deg, #2e7d32, #43a047);
    color: #fff;
    font-family: 'DM Sans', sans-serif;
    font-size: 1rem;
    font-weight: 600;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    box-shadow: 0 4px 18px rgba(46,125,50,.4);
    transition: transform .15s, box-shadow .15s;
    text-decoration: none;
  }
  .btn-imprimir:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 26px rgba(46,125,50,.55);
  }
  .btn-imprimir svg { width: 20px; height: 20px; }

  /* ── Impressão ── */
  @media print {
    body { background: #fff; color: #000; padding: 0; }
    .form-card, .btn-imprimir-wrap, .subtitle, h1 { display: none; }
    .bilhetes-header h2 { color: #222; }
    .bilhetes-header p, .bilhetes-header .premio-tag { color: #555; }
    .bilhete { background: #fff; border: 1px solid #ccc; break-inside: avoid; }
    .bilhete .num { color: #b8860b; }
    .bilhete .camp, .bilhete .valor-tag { color: #888; }
    .bilhete::before { background: #b8860b; }
    .grid { gap: 0.6rem; }
  }
</style>
</head>
<body>

<h1>🎟️ Gerador de Rifas</h1>
<p class="subtitle">Crie bilhetes numerados prontos para impressão</p>

<div class="form-card">
  <form method="POST" action="">
    <label for="campanha">Nome da Campanha / Título da Rifa</label>
    <input type="text" id="campanha" name="campanha"
           placeholder="Ex: Rifa Solidária 2025"
           value="<?= htmlspecialchars($_POST['campanha'] ?? '') ?>">

    <label for="premio">Prêmio(s)</label>
    <input type="text" id="premio" name="premio"
           placeholder="Ex: Smart TV 55'' + Notebook"
           value="<?= htmlspecialchars($_POST['premio'] ?? '') ?>">

    <label for="valor">Valor por Bilhete (R$)</label>
    <input type="text" id="valor" name="valor"
           placeholder="Ex: 10,00"
           value="<?= htmlspecialchars($_POST['valor'] ?? '') ?>">

    <label for="quantidade">Quantidade de Bilhetes (1–999)</label>
    <input type="number" id="quantidade" name="quantidade"
           min="1" max="999" placeholder="Ex: 100"
           value="<?= htmlspecialchars($_POST['quantidade'] ?? '') ?>">

    <button type="submit" class="btn-gerar">✨ Gerar Bilhetes</button>

    <?php if (!empty($erros)): ?>
      <div class="erros">
        <strong>Atenção:</strong>
        <ul><?php foreach ($erros as $e) echo "<li>$e</li>"; ?></ul>
      </div>
    <?php endif; ?>
  </form>
</div>

<?php if ($gerou): ?>
  <div class="bilhetes-header">
    <h2><?= htmlspecialchars($campanha) ?></h2>
    <p><?= $quantidade ?> bilhetes · R$ <?= htmlspecialchars($valor) ?> cada</p>
    <span class="premio-tag">🏆 <?= htmlspecialchars($premio) ?></span>
  </div>

  <div class="btn-imprimir-wrap">
    <button class="btn-imprimir" onclick="window.print()">
      <svg fill="none" stroke="currentColor" stroke-width="2"
           viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0
                 1 2 2v5a2 2 0 0 1-2 2h-2"/>
        <rect x="6" y="14" width="12" height="8" rx="1"/>
      </svg>
      Imprimir Bilhetes
    </button>
  </div>

  <div class="grid">
    <?php for ($i = 1; $i <= $quantidade; $i++):
      $num = str_pad($i, 3, '0', STR_PAD_LEFT);
    ?>
      <div class="bilhete" style="animation-delay: <?= min($i * 0.015, 1) ?>s">
        <div class="num"><?= $num ?></div>
        <div class="camp"><?= htmlspecialchars($campanha) ?></div>
        <div class="linha-pontilhada"></div>
        <div class="assinatura"></div>
        <div class="valor-tag">R$ <?= htmlspecialchars($valor) ?></div>
      </div>
    <?php endfor; ?>
  </div>

  <div class="btn-imprimir-wrap" style="margin-top:2rem">
    <button class="btn-imprimir" onclick="window.print()">
      <svg fill="none" stroke="currentColor" stroke-width="2"
           viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0
                 1 2 2v5a2 2 0 0 1-2 2h-2"/>
        <rect x="6" y="14" width="12" height="8" rx="1"/>
      </svg>
      Imprimir Bilhetes
    </button>
  </div>
<?php endif; ?>

</body>
</html>