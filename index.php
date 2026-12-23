<?php
// Alteração de teste feita pelo Destino em 22/12/2026 — se você está vendo esta linha no VS Code, funcionou!
$nome = "José Amintas Santos Neto";
$cidade = "Aracaju/SE";
$area = "Atendimento ao cliente e Desenvolvimento Web (Front-end e Back-end)";
$sobre = "Formação técnica em Informática pelo IFS e experiência em atendimento ao cliente na Almaviva (Claro) e em pizzaria. Disponibilidade para início imediato.";
$experiencias = [
  ["empresa" => "Almaviva (Claro)", "cargo" => "Atendimento ao cliente"],
  ["empresa" => "Pizzaria", "cargo" => "Atendimento ao cliente"],
];
$formacao = ["Técnico em Informática — IFS", "Cursando Eletrotécnica"];
$habilidades = ["PHP", "HTML", "CSS", "Next.js"];
$habilidadesPessoais = ["Comunicação", "Atendimento ao cliente", "Resolução de problemas", "Gestão de conflitos", "Organização"];
$github = "https://github.com/Amintas10";
$projetos = [
 ["nome"=>"Restaurante José", "linguagem"=>"HTML e CSS", "url"=>"https://amintas10.github.io/AvIIRestaurante/", "descricao"=>"Site de restaurante com cardápio, página de contato e reservas."],
 ["nome"=>"Atividades de JavaScript", "linguagem"=>"HTML e JavaScript", "url"=>"https://amintas10.github.io/javascript.01/", "descricao"=>"Coleção de atividades e exercícios de JavaScript, do básico ao formulário."],
 ["nome"=>"Página PlayStation", "linguagem"=>"HTML e CSS", "url"=>"https://amintas10.github.io/avaliacaoI/", "descricao"=>"Página sobre consoles PlayStation e os jogos essenciais de cada um."],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($nome) ?> — Portfólio</title>
<link rel="stylesheet" href="css/style.css?v=3">
</head>
<body><main>
<nav><button class="menu-btn" type="button" aria-label="Abrir menu" aria-expanded="false">☰ Menu</button><div class="menu-links"><a href="#sobre">Sobre</a><a href="#experiencia">Experiência</a><a href="#formacao">Formação</a><a href="#habilidades">Habilidades</a><a href="#projetos">Projetos</a><a href="#contato">Contato</a></div></nav>
<script>var menuBtn=document.querySelector('.menu-btn');var menuLinks=document.querySelector('.menu-links');menuBtn.addEventListener('click',function(){var aberto=menuLinks.classList.toggle('aberto');menuBtn.setAttribute('aria-expanded',aberto);menuBtn.textContent=aberto?'✕ Fechar':'☰ Menu';});menuLinks.addEventListener('click',function(){menuLinks.classList.remove('aberto');menuBtn.setAttribute('aria-expanded','false');menuBtn.textContent='☰ Menu';});</script>
<div style="text-align:center"><img src="fotos/foto.jpg" alt="Foto de José Amintas" style="width:min(160px,40vw);aspect-ratio:1;object-fit:cover;border-radius:50%;border:3px solid #22c55e"></div>
<h1><?= htmlspecialchars($nome) ?></h1>
<p style="text-align:center"><strong><?= htmlspecialchars($area) ?></strong> · <?= htmlspecialchars($cidade) ?></p>
<p style="text-align:center"><a href="curriculo.pdf" target="_blank" style="display:inline-block;background:#22c55e;color:#052e16;font-weight:bold;padding:12px 24px;border-radius:999px;text-decoration:none">Ver meu currículo (PDF)</a> <button id="copiarLink" type="button" style="display:inline-block;background:transparent;color:#4ade80;font-weight:bold;padding:12px 24px;border:2px solid #22c55e;border-radius:999px;cursor:pointer;font-size:16px">Copiar link do portfólio</button></p>
<script>document.getElementById('copiarLink').addEventListener('click',async function(){var link='https://amintas10.github.io/portfolio/';try{await navigator.clipboard.writeText(link);this.textContent='Link copiado!';}catch(e){prompt('Copie o link do portfólio:',link);}setTimeout(()=>{this.textContent='Copiar link do portfólio';},2500);});</script>
<section class="card" id="sobre"><h2>Sobre</h2><p><?= htmlspecialchars($sobre) ?></p></section>
<section class="card" id="experiencia"><h2>Experiência</h2><ul>
<?php foreach($experiencias as $e): ?><li><strong><?= htmlspecialchars($e["empresa"]) ?></strong> — <?= htmlspecialchars($e["cargo"]) ?></li><?php endforeach; ?>
</ul></section>
<section class="card" id="formacao"><h2>Formação</h2><ul>
<?php foreach($formacao as $f): ?><li><?= htmlspecialchars($f) ?></li><?php endforeach; ?>
</ul></section>
<section class="card" id="habilidades"><h2>Habilidades</h2><p><strong>Técnicas</strong></p><ul class="habilidades">
<?php foreach($habilidades as $h): ?><li><?= htmlspecialchars($h) ?></li><?php endforeach; ?>
</ul><p><strong>Pessoais</strong></p><ul class="habilidades">
<?php foreach($habilidadesPessoais as $h): ?><li><?= htmlspecialchars($h) ?></li><?php endforeach; ?>
</ul></section>
<section class="card" id="projetos"><h2>Projetos no GitHub</h2><div class="projetos">
<?php foreach($projetos as $p): ?><div class="projeto"><a href="<?= htmlspecialchars($p['url']) ?>" target="_blank"><?= htmlspecialchars($p['nome']) ?></a><p><?= htmlspecialchars($p['descricao']) ?></p><span><?= htmlspecialchars($p['linguagem']) ?></span></div><?php endforeach; ?>
</div><p>GitHub: <a href="<?= htmlspecialchars($github) ?>" target="_blank" style="color:#22c55e">Amintas10</a></p></section>
<section class="card" id="contato"><h2>Contato</h2><ul>
<li>E-mail: <a href="mailto:jose14amintas@gmail.com" style="color:#22c55e">jose14amintas@gmail.com</a></li>
<li>Celular/WhatsApp: <a href="https://wa.me/5579981125431" target="_blank" style="color:#22c55e">(79) 98112-5431</a></li>
<li>LinkedIn: <a href="https://www.linkedin.com/in/josé-amintas-a47b1a174/" target="_blank" style="color:#22c55e">José Amintas</a></li>
<li>Aracaju/SE</li>
</ul></section>
<footer>© <?= date('Y') ?> José Amintas Santos Neto · Aracaju/SE</footer>
</main></body></html>
