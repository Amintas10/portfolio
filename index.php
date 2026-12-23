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
<link rel="icon" type="image/png" href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEAAAABACAIAAAAlC+aJAAAPwElEQVR42uWaWZNdV3XH19p7n/mcO3TfHtSTpO6WrAkh2RhZwsTGmCE4QFmFK4QQeEhRqcoLJJWPkSqSh6QqCUmFvISkEkMIFC6nMMg2GA/YSGiWutXTvd195+Gce6a998pDi1Sl8iRBt+zK/gD77N/6r/Vf6+59Ad7ji+/i1lzMHJgrV0aifqi13qWv4C7tO7u4+MwfnD90bNazjfpG+1//9l8uv3PxPaNAeXzyc3/yNctStZvXDYQTpw+de+qpt15+s9ftvjcAnjj/nOEY3/rzv7j42qXXL/z85uWbjz3xmBuU3nj5p7/xb7Hf+I6uHxx83/E3v/ftuf2Hv/LHX/vLr3/d0M43//ofTn7wRGV8/D0AMHv4COksGw4ffexD46PlhYUDX/nDL2/cWTdMOH3m4fdACp175tNJ2Fq7cr2+vYWG1Ws3XnrxhepmY+HYganZ2ZdffBmA3r0KlEbH5o49dOPnb0yMT5x78uOj04uPP/7EF37/ixOjlQsv/PjY6WNHThx7V6fQIx//RNTbvn3x2kZ1Y2VtJerWO62tS1euVjdrr/3w9WZ96/f+6EtciHdpCpXHJj72pS/+5Pl/3lzZEpZt2ZYBqt1qJnF8e2mlUW8Oh/3zX/789npj+eatd6MC5YnJfmP19uVrAJAliWXbJ0+d+shHniwVfJ2lAPD2z35x48oblX0j7zoFXL8wNT/vlMpcZL6fxbnM43TcNQ2ddDdXC9S/ubWOgTN1oKJ05BWDE6ff5zmezFU4CB8wgDCMUx8+d+7ZT3pj5dZgsHRjKfDM2ZkRO3BbSZxuVhUMOgHkjAWBVSyZIxPlyamRsenS8Q8snnniEZ3j6tLag5yFFk4edUe8sckJx4eom4wLbifbr1yqZo69eHhqYnyUGdRt99pbvVOj9icePxx5Yz9Z2aKMJx156/qyW+L1jfCX71y7/wj+muFPsvDsyfODxI7aVz56et6Ntp569PjDV7dfuFEHAhCGYfHDx8aHQeOjC6Of/O1zzCt3v/XGwtGPHXvo8J3V2t/909/Ew4uMsfseV3+tFCKGz37+uc9+4avRIK54XoF1KG5kWfaza1sGwPiIbwtmkzYyWa21bdKTI24/oeUNfvzko0ePHi24YmJ64Z2LP62t1fNMPggFTHHqA08u3bghVL/RqF24+Or0qKDltj096zs2MJXFMTMcb3Ls2Nz8L96+tPGdt6xyMez6mv8oSwauxRrN5vj0vOtficL4AQA4rtfpDFauvmVQ0qquNKX0iwemJgLHMYLAKZbc4TBNUslNXih4j3/8w3kuZZ6++PwFC4VM+pOV0ko9isKhFziNrQfSBxBuXbtku/Zmbe3a0mXbNokgT1PQimSeRkOVZYyUknmexTLPSMp2q91otV567eVOp2vYbqvbvX7ll4VS4cE0MmGIt19/xfYLYHiW6+fDNBomzWY3CqN4GMdRkoRJnuYqk2kUD7qDTqfd7fZyme+bnZo7MD8xNT2I00aj7hfcBwOAghumeej46Ymp/Y5n52mMpKM47/ejMIzTNCctEXSWpmmWKi21VCQl51wYaBjW4sH5Rx89w7lpOuYDsFHGGKAulse2VpezsE4k02FMAAx5lubtzsA0uBDoWAZorZXWBGmSZlkW9qJe0L989fJoKciTSAjLMMV9O+n9K8A454bheeWo04zjXpZl2XAokyHnnHPM0jyO0yzNsiyzXYuUztIsk3kUDjvNXr/fX60tL9+6IYf9pz/6jO3ahmHseR9g7FOfe67gjVY3bnd61X5/0Kw1nWLRLfiOJVSWAWKp6NZrzSBwVZYrrYHR1kb9+jsrwhRaaMExHoTP/M6zTsm98F8XZC73NIVsxz77oaef/8dvbG2uEmWtZkdlCgDSNI4ZFyDr281yUZg2Lt1aLZc8r+BxgYZhkIZOva+z3Efz8OKR65cvFafGXc+Jo3hPFfDKBacQFMv7jx4/MEw6q8s1QzhKpY5th82eJTAAUt3u/vGRXi9SqU6aYb22ff3SSrcdOp5XmR3/7LOf+7Ov/um3/+N73bh159adbru7pzVg2TaRPvb+Dy7uP3zo+PzovtEsHYaNHh9o6MbUTa2cNapxWA2n0Buu9aid5Ovh9kqDgKTKpvbP6cyO+oNTJ463m9t+IdhrGz04uxAwZ+2Xr0ademB4DEgpxTkDBADKpJQyJ604Upwlqcw1KavoWJ4JCIyhQ15zc+OF73/X0MNJb9R2nL22Ucv3g5GxXqOpFYrUxgwBwZkoawHcEThZVpA7ltt3sDA9OTpqT06NeyNu6LFXvv9zz7VJ5twuFir7Ws0m+nZQ9vcaoBt1FCgujNFycPvWzVanCwaWpsZt37eFzT3voffN9fsxItq+GWhVnqgIky0e3f+zH17s9PqdbsswzX0TY6trtdWNZb/k73UKJemw027t239w4eD+5ZU7wygybdMNPK9SOnj0QBQOB/3YtS1TMABSGrM8A0I3cFzfzuO83uwGxeLc3Mx6tbp8e6lQ2tsaYIyjwcNBzzCtsN9rdpoAYNi2aVoy16ZhBr7TrHeTYayVJOIETGstpTQso1QpAEI46MthR+Zyo1qN4tD1bUS2dwDCEMww243tTrf/9tUVLjgwsDxPCAFapamqjARZKpM4Q0CtFGNARIDAGS+PFSzXfvK3PvKhxx69cvV6tVbVmizXMk1zDwFMU6Eqj00cPHxcWmOf/czveoFrOrZgaAoIB0PbNk2DEWkAzHPFEQGQtAaCQsl/5lPnz3/6MwcOHBybmhWWrfLcti3bsfcOwLQsxlmxWPRtFjeuZ1n6/pPvJ9II2nWtOMm0Vo5rIJCUMlcSOWO5IqniJEF0JsbG/uobf1/davT7A9txCdC0Tcd39xDAdZExJeX26o04Dl/64Q8KfoFzbgg0GCqpkjQ3DEGIWSa1ItI6kGhqpodZo9a6eumtbr//+k8vbG9tKplxzoBpr+DvnY1ajmsYxo9+8PygeufMmbMqp8u3rhYDxzOYmWWOZZIGRMYZGIybQnCGYWcw4431FYZhX6X8kVOP3Lhy8aWXXrxy+eLMwjgiBffVjMX9KmAjw82t2puk68267VpXr1/bt2+yWx80pbQdw/UdC2zDMPMsi7v9JEruDPO+0lmSolRh0r5y5Q3BxfLGej8cMJxUWhZG9hDA9l2tlDCNzfpWo9sCjiqXpleyg7Fhv91qtGsrGzJN+p1hlsnx6dHy2Njph48uLM4Oo7j4i+UrV693h12ldJZJxgURkJbFkdLe1QC3LSklY8iQcy5Mw2KcMcFt2xgfK02MVyzH1cjCYRxnKTPsQrnMGUuTxHHMhcVpIbghOOecMYYIBKS1Lo4U9wgAkZmuDaQQGUNkjCEAIsZRqGQmBNs3WR4t+wy5RpCglSIgzNI8SzLOoTISABAyRATGkAAAUSntFRxx708H9wNgmKZp24IDMgRE2Dk+Y91WY5gMAaQwsDIaMCSlFSBEUSiljKJhGIatVjuKIg3EGCIiICIiMtRSWa5lO+5eAJi2jRxtW3DBkDNEBEAA1BpMHsiUlFTACFATAOM8SZJ4OKzVWpYoThSnk6EMPI8AkbEdckQkIMM27sNJ76eILc9Frk3BEADw7hkI9Oj43NnHPjHjZcNh79U3XgmcEmcN4iAVy0I5f/KDcwcff+rMkepa2DuRvnX5HUSGQECEwEhpbmNpdGS7Wtt1BZxCAAwE35F/Jw0AAQM/SHrNNEkdyyu5YyeOnBCcE0Hg+bbhM6XWVm4v3b6ltRacc8b+J/akiQiIVHmsvBcKeMUiQ2I7xye4m0KIrdpqY/Va3LAMQ7Rbja1GS2sNQGkaJXEP03ZYz1/58Ua1trV8ZwUZIgFjDAAkaSJSKitVSntRA07ga60AEYgACREZMsZYq9Nc29re2NoehOFoudTu9DSQMIxUpp0w7PTD1Y1au9+fmpy0bJsIEZBxZMi0JgDQWhYrxV0HQETTs0FrAAQEZMg54o4cTBAajmk6tnPs2ImZmRnTtDhHIrJtv1goCyGmJicPze+fPzD/q+chJCAEJEApZbEUCC52F8AwTWGboBUSERH7VQYxxoQhXNseq1S4EMj5yMiIwQVpYox7ru+5hVKhaHsFbpie4xlc3K0eIlKaNGml3cB1A393ASzXFSZHAM5QIDLGNNGOHRGpLE04F6Sp0+4mccwYIueMgWBkMOmaJknZbnc63TYiAeykESMAINJKGxa/16v2ewZw/AAZI9KpVIIxQGKMISJDTNO43W0jkcFwvbqxXl1PZcYYMgbNdq3VqgPoNEk63V6j1VCkAAEIEAE1IBEqLVUalHcZwA58RQpAMyDkjCEygB0zJaJOr62VVpp6/X6r21akGAIC9uP+2uZWmsssy4dx0gt7Ow0MgCEwQtJaayKt8lKlvLsAXrGgVc6QgwYmGBccGdvxIuQYRqHUJAyRZtkgjhgyRM6QK9LtsBvGqdaU53mcxjsTCCAgAikNUgORzvPyPRrRPQOYngM6B0KGhJxxxjkg0t3jSK0STaZh5FJKpXaijAgMMM6GgzgjbnDBiYhgpwYQEQGAECSR0jIoB7vYyBDRcmytcuCoAZAjF8zgLJUakADBMJ2JfTMliwwhADTbMVjGiLRSuQJRmVkoDWqIDEgDwE75EIIGAtJSSce3hTCkzHdFAcM0hQkqS5E0amWZRmBZFjIgAg1IMDc9+8XPnz977qzr2HfnfcYAkSMnrY1CxR2ZOXrkaDEo7AAgAWfoM1FCTgCgyXIMx72He9J7u153C8H0Qwcwzw2GlpZJZ+BwIQASKTOlBAjPdAqBC6RNw9ze2u53O4YQjDGG6AfjBreWrr65tnLbsdz2oJNmEgkIaKxcOLI415U5IpU8/8bF5UF/sCsK2I5tMTQZWMgG3WRjtbW23uyHSRzGKs5npvc/fvZMpeh/57v/ORiElXJF5VrlWqYZ01DwgubmasH3Pc/r9/oWs0AqJIJcp6lURAaCT1Cx+fi9TET3VgP9dnfz2p2p2VHfs6s3B53uEACa7bBUHjmyePjQ4vz0vslqdct23Fdee31jfaPbiQAivPurzZyaO6wU2I5/+NDCxX+/FEUxEWlFw1LRE2LGcFqt3qWNG81We7cA0iS5/Pbl7Y2RxYcOdtt3/+pz9PSZcx9++tRD+8fK7vrqneu3bndb9fGRYKN6V14iUkoR8qmD8yAxVeLAwtGnP6m/82/fUkoDgAa6uVTbrDYuX1+t1Rq7Pk436u1GvY2/emw9cvJhi8GRhak47K6vrS7fvrm0tFQs+L3O/wrkoNeLer3DJx/f5/PnPv1bQWnkJ69e2KpuAMD6na1v3q7e51s1/HoLEU3TMgzue47MZZrlwzjeiev/XcWR0VJpxLOMqYnRequ9tLwSRRH8P1//DcqNRJhPWrMmAAAAAElFTkSuQmCC">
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
