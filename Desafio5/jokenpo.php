<?php
session_start();

// Inicializa placar
if (!isset($_SESSION['vitorias'])) {
    $_SESSION['vitorias'] = $_SESSION['derrotas'] = $_SESSION['empates'] = 0;
}

// Reseta placar
if (isset($_POST['resetar'])) {
    $_SESSION['vitorias'] = $_SESSION['derrotas'] = $_SESSION['empates'] = 0;
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

function comparar($jogador, $computador) {
    if ($jogador === $computador) return 'empate';
    $vence = [
        'pedra'   => 'tesoura',
        'papel'   => 'pedra',
        'tesoura' => 'papel',
    ];
    return ($vence[$jogador] === $computador) ? 'vitoria' : 'derrota';
}

$opcoes = ['pedra', 'papel', 'tesoura'];
$resultado = null;
$jogador_escolha = '';
$computador_escolha = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['escolha'])) {
    $jogador_escolha    = $_POST['escolha'];
    $idx                = rand(0, 2);
    $computador_escolha = $opcoes[$idx];
    $resultado          = comparar($jogador_escolha, $computador_escolha);

    if ($resultado === 'vitoria')  $_SESSION['vitorias']++;
    if ($resultado === 'derrota')  $_SESSION['derrotas']++;
    if ($resultado === 'empate')   $_SESSION['empates']++;
}

$gifs = [
    'pedra'   => 'https://media.tenor.com/Xj-cLiAvMPsAAAAi/rock-emoji.gif',
    'papel'   => 'https://media.tenor.com/r4HMFxnPiesAAAAi/paper-emoji.gif',
    'tesoura' => 'https://media.tenor.com/Y6z_mKi5v2UAAAAi/scissors-emoji.gif',
];

$labels = ['pedra' => '🪨 Pedra', 'papel' => '📄 Papel', 'tesoura' => '✂️ Tesoura'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Jo-Ken-Pô</title>
<link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
  :root {
    --bg:       #0f1923;
    --surface:  #162030;
    --border:   #1e3048;
    --accent:   #00d4ff;
    --green:    #00e676;
    --red:      #ff5252;
    --yellow:   #ffd740;
    --text:     #e8f4fd;
    --muted:    #5a8aaa;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    background: var(--bg);
    background-image:
      radial-gradient(ellipse at 15% 15%, #001a2e 0%, transparent 60%),
      radial-gradient(ellipse at 85% 85%, #001020 0%, transparent 60%);
    color: var(--text);
    font-family: 'Nunito', sans-serif;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 2rem 1rem 4rem;
  }

  h1 {
    font-family: 'Fredoka One', cursive;
    font-size: clamp(2.4rem, 7vw, 4rem);
    letter-spacing: 0.05em;
    background: linear-gradient(90deg, var(--accent), var(--yellow));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 0.3rem;
  }

  .tagline {
    color: var(--muted);
    font-size: 0.95rem;
    margin-bottom: 2.5rem;
    letter-spacing: 0.05em;
  }

  .escolhas {
    display: flex;
    gap: 1.2rem;
    flex-wrap: wrap;
    justify-content: center;
    margin-bottom: 2.5rem;
  }

  .btn-escolha {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
    background: var(--surface);
    border: 2px solid var(--border);
    border-radius: 20px;
    padding: 1.2rem 1.6rem;
    color: var(--text);
    font-family: 'Fredoka One', cursive;
    font-size: 1.1rem;
    letter-spacing: 0.04em;
    cursor: pointer;
    transition: transform .18s, border-color .18s, box-shadow .18s;
    width: 130px;
  }
  .btn-escolha img {
    width: 64px;
    height: 64px;
    object-fit: contain;
    pointer-events: none;
  }
  .btn-escolha:hover { transform: translateY(-6px) scale(1.04); }
  .btn-escolha.pedra:hover   { border-color: #ff9800; box-shadow: 0 10px 30px rgba(255,152,0,.25); }
  .btn-escolha.papel:hover   { border-color: var(--green); box-shadow: 0 10px 30px rgba(0,230,118,.25); }
  .btn-escolha.tesoura:hover { border-color: #e040fb; box-shadow: 0 10px 30px rgba(224,64,251,.25); }

  .arena {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 24px;
    padding: 2rem 2.5rem;
    max-width: 560px;
    width: 100%;
    text-align: center;
    animation: slideUp .4s ease;
  }

  @keyframes slideUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  .versus {
    display: flex;
    justify-content: space-around;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.5rem;
  }

  .lado { flex: 1; }
  .lado .rotulo {
    font-size: 0.7rem;
    font-weight: 800;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 0.6rem;
  }
  .lado img {
    width: 90px;
    height: 90px;
    object-fit: contain;
    border-radius: 16px;
    background: rgba(255,255,255,.03);
    padding: 8px;
    border: 1px solid var(--border);
  }
  .lado .nome-opcao {
    font-family: 'Fredoka One', cursive;
    font-size: 1rem;
    margin-top: 0.5rem;
    letter-spacing: 0.04em;
  }

  .vs-badge {
    font-family: 'Fredoka One', cursive;
    font-size: 1.6rem;
    color: var(--muted);
    flex-shrink: 0;
  }

  .resultado-banner {
    font-family: 'Fredoka One', cursive;
    font-size: 2rem;
    letter-spacing: 0.06em;
    margin: 0.5rem 0;
    padding: 0.6rem 1.5rem;
    border-radius: 12px;
    display: inline-block;
  }
  .resultado-banner.vitoria  { background: rgba(0,230,118,.12); color: var(--green); }
  .resultado-banner.derrota  { background: rgba(255,82,82,.12);  color: var(--red);   }
  .resultado-banner.empate   { background: rgba(255,215,64,.12); color: var(--yellow);}

  .btn-novo {
    margin-top: 1rem;
    padding: 0.7rem 2rem;
    background: linear-gradient(135deg, var(--accent), #0090bb);
    color: #0f1923;
    font-family: 'Fredoka One', cursive;
    font-size: 1rem;
    letter-spacing: 0.05em;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    transition: transform .15s, box-shadow .15s;
    box-shadow: 0 4px 16px rgba(0,212,255,.3);
  }
  .btn-novo:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0,212,255,.45);
  }

  .placar-topo {
    display: flex;
    gap: 1rem;
    margin-bottom: 2rem;
    font-size: 0.82rem;
    font-weight: 700;
  }
  .placar-topo .chip {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 0.35rem 1rem;
    letter-spacing: 0.08em;
  }
  .placar-topo .chip.v { border-color: var(--green); color: var(--green); }
  .placar-topo .chip.d { border-color: var(--red);   color: var(--red);   }
  .placar-topo .chip.e { border-color: var(--yellow);color: var(--yellow);}
</style>
</head>
<body>

<h1>Jo-Ken-Pô!</h1>
<p class="tagline">Você vs. Computador — Boa sorte! 🎮</p>

<div class="placar-topo">
  <span class="chip v">✅ <?= $_SESSION['vitorias'] ?> Vitórias</span>
  <span class="chip d">❌ <?= $_SESSION['derrotas'] ?> Derrotas</span>
  <span class="chip e">🤝 <?= $_SESSION['empates'] ?> Empates</span>
</div>

<form method="POST">
  <div class="escolhas">
    <?php foreach ($opcoes as $op): ?>
      <button type="submit" name="escolha" value="<?= $op ?>" class="btn-escolha <?= $op ?>">
        <img src="<?= $gifs[$op] ?>" alt="<?= $op ?>">
        <?= $labels[$op] ?>
      </button>
    <?php endforeach; ?>
  </div>
</form>

<?php if ($resultado !== null): ?>
  <div class="arena">
    <div class="versus">
      <div class="lado">
        <div class="rotulo">Você</div>
        <img src="<?= $gifs[$jogador_escolha] ?>" alt="<?= $jogador_escolha ?>">
        <div class="nome-opcao"><?= $labels[$jogador_escolha] ?></div>
      </div>
      <div class="vs-badge">VS</div>
      <div class="lado">
        <div class="rotulo">Computador</div>
        <img src="<?= $gifs[$computador_escolha] ?>" alt="<?= $computador_escolha ?>">
        <div class="nome-opcao"><?= $labels[$computador_escolha] ?></div>
      </div>
    </div>

    <?php
      $banner = [
        'vitoria' => '🎉 Você venceu!',
        'derrota' => '😔 Você perdeu...',
        'empate'  => '🤝 Empate!',
      ];
    ?>
    <div class="resultado-banner <?= $resultado ?>">
      <?= $banner[$resultado] ?>
    </div>

    <form method="POST" style="margin-top:1.2rem">
      <button type="submit" class="btn-novo">🔄 Jogar Novamente</button>
      &nbsp;
      <button type="submit" name="resetar" value="1"
              style="background:rgba(255,82,82,.15);color:var(--red);border:1px solid var(--red);
                     border-radius:10px;padding:.55rem 1.2rem;cursor:pointer;font-family:'Nunito',sans-serif;
                     font-size:.85rem;font-weight:700;">
        🗑️ Resetar Placar
      </button>
    </form>
  </div>
<?php else: ?>
  <p style="color:var(--muted);font-size:.9rem;margin-top:-1rem">
    ☝️ Escolha uma opção acima para começar!
  </p>
<?php endif; ?>

</body>
</html>