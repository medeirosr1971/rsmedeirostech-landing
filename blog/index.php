<?php
define('ENTRY_POINT', true);
require_once 'config.php';

$meus_servicos = [];

try {
    $sql = $pdo->query("SELECT titulo, descricao FROM servicos ORDER BY id DESC");
    $meus_servicos = $sql->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $meus_servicos = [];
}

/**
 * ==========================================================
 * 🔥 NOVO: PORTFÓLIO BASEADO NO WORKERP (SEU SISTEMA REAL)
 * ==========================================================
 */
$stack_tecnico = [
    "Arquitetura própria, sem depender de plataforma SaaS de terceiros",
    "Arquitetura MVC, pensada para crescer sem virar bagunça",
    "Camada de persistência sólida (PDO)",
    "Regras fiscais reais aplicadas (CFOP, CST/CSOSN por regime)",
    "Preparado para virar produto (SaaS) no futuro",
];

$modulos_sistema = [
    ["icone" => "users",   "texto" => "Dados Mestres — entidades, produtos, categorias e colaboradores"],
    ["icone" => "box",     "texto" => "Estoque — posição, ajuste e transferência entre depósitos"],
    ["icone" => "cart",    "texto" => "Compras — notas de entrada e pedidos de compra"],
    ["icone" => "file",    "texto" => "Comercial — pedidos de venda, ordens de serviço, notas de saída e contas a receber"],
    ["icone" => "wallet",  "texto" => "Financeiro — contas a pagar e contas a receber"],
    ["icone" => "receipt", "texto" => "Fiscal — emissão de NF-e/NFC-e, com CFOP, CST/CSOSN e regras da Reforma Tributária"],
];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roberto Medeiros | Dev & Blog</title>
    <meta name="description" content="WorkErp: ERP próprio em PHP e MySQL, em produção — estoque, compras, vendas, financeiro e NF-e numa única plataforma.">
    <link rel="canonical" href="https://www.rsmedeirostech.com.br/">
    <link rel="icon" type="image/svg+xml" href="favicon.svg">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Roberto Medeiros | Dev">
    <meta property="og:title" content="WorkErp — um ERP de verdade, rodando em produção">
    <meta property="og:description" content="Sistema de gestão próprio em PHP e MySQL — estoque, compras, comercial, financeiro e fiscal (NF-e), já em uso real.">
    <meta property="og:url" content="https://www.rsmedeirostech.com.br/">
    <meta property="og:locale" content="pt_BR">
    <meta property="og:image" content="https://www.rsmedeirostech.com.br/img/og-cover.png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="WorkErp — um ERP de verdade, rodando em produção">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="https://www.rsmedeirostech.com.br/img/og-cover.png">

    <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/css/style.css') ?>">
</head>

<body>

<svg style="display:none" aria-hidden="true">
<defs>
<symbol id="i-external" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><path d="M15 3h6v6"/><path d="M10 14 21 3"/></symbol>
<symbol id="i-cogs" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M12 1v4M12 19v4M4.2 4.2l2.9 2.9M16.9 16.9l2.9 2.9M1 12h4M19 12h4M4.2 19.8l2.9-2.9M16.9 7.1l2.9-2.9"/></symbol>
<symbol id="i-door" viewBox="0 0 24 24"><path d="M3 21h18"/><path d="M6 21V5a2 2 0 0 1 2-2h5l5 2v16"/><path d="M13 21V5"/><circle cx="10.5" cy="12" r="1"/></symbol>
<symbol id="i-layers" viewBox="0 0 24 24"><path d="M12 2 2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></symbol>
<symbol id="i-code" viewBox="0 0 24 24"><path d="M8 4 2 12l6 8"/><path d="M16 4l6 8-6 8"/></symbol>
<symbol id="i-history" viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 2.6-6.3"/><path d="M3 5v5h5"/><path d="M12 7v5l3 3"/></symbol>
<symbol id="i-mail" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 6 12 13 2 6"/></symbol>
<symbol id="i-whatsapp" viewBox="0 0 24 24"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></symbol>
<symbol id="i-users" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></symbol>
<symbol id="i-box" viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><path d="M3.27 6.96 12 12l8.73-5.04"/><path d="M12 22.08V12"/></symbol>
<symbol id="i-cart" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></symbol>
<symbol id="i-file" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M8 13h8M8 17h8M8 9h2"/></symbol>
<symbol id="i-wallet" viewBox="0 0 24 24"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4z"/></symbol>
<symbol id="i-receipt" viewBox="0 0 24 24"><path d="M4 2h16v20l-3-2-2 2-2-2-2 2-2-2-2 2-3-2z"/><path d="M8 7h8M8 11h8M8 15h5"/></symbol>
<symbol id="i-check" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="m8 12 3 3 5-6"/></symbol>
<symbol id="i-arrow-right" viewBox="0 0 24 24"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></symbol>
</defs>
</svg>

<header>
    <div class="header-content">

        <div class="brand">
            <h1>Roberto Medeiros</h1>
            <p>Soluções em Desenvolvimento Web</p>
            <p style="font-size: 0.85rem; opacity: 0.8; margin-top: 4px;">Mais de 35 anos de carreira profissional — em TI (redes, suporte a sistemas) desde 1997.</p>
        </div>

        <nav id="menu" class="menu">
            <ul>
                <li><a href="#servicos">Serviços</a></li>
                <li><a href="#sistema">Sistema</a></li>
                <li><a href="#experiencia">Experiência</a></li>
                <li><a href="#contato">Contato</a></li>
            </ul>
        </nav>

        <button class="menu-toggle" onclick="toggleMenu()" aria-label="Abrir menu">☰</button>
    </div>
</header>

<main>

<!-- HERO -->
<section class="hero">
    <div class="hero-grade">
        <div>
            <span class="hero-badge"><span class="ponto"></span> Em produção</span>
            <h2>Um ERP de verdade, rodando em produção</h2>
            <p>
                Não é no-code nem template pronto — é código próprio, pensado pra crescer junto com o negócio:
                estoque, compras, vendas, financeiro e nota fiscal eletrônica num só lugar.
            </p>
            <div style="display:flex; flex-wrap:wrap; gap:14px; margin-top:22px;">
                <a href="#sistema" class="btn-primary">
                    <svg class="ico-svg"><use href="#i-door"/></svg> Quer ver por dentro?
                </a>
                <a href="https://workerp.rsmedeirostech.com.br/" target="_blank" class="btn-secundario">
                    Acessar o WorkErp <svg class="ico-svg"><use href="#i-external"/></svg>
                </a>
            </div>
        </div>
        <div class="hero-print">
            <div class="hero-print-barra"><span></span><span></span><span></span></div>
            <img src="img/hero-workerp-login.png" alt="Tela de login do WorkErp, o sistema de gestão em produção" loading="lazy">
        </div>
    </div>
</section>

<!-- Sistema em produção: convite ao WorkErp -->
<section id="sistema">

    <h2><svg class="ico-svg"><use href="#i-cogs"/></svg> Conheça o WorkErp</h2>

    <p style="color: var(--texto-secundario); margin-bottom: 20px; line-height: 1.7;">
        Nenhum módulo aqui é enfeite — é o que roda o dia a dia de negócio de verdade, construído
        por quem viveu administração, faturamento, estoque, fiscal, financeiro e custos na prática,
        não só em teoria de curso:
    </p>

    <div class="cards">

        <?php foreach ($modulos_sistema as $modulo): ?>
            <article class="card">
                <div class="icone-card"><svg class="ico-svg"><use href="#i-<?= htmlspecialchars($modulo['icone']) ?>"/></svg></div>
                <h3><?= htmlspecialchars($modulo['texto']) ?></h3>
            </article>
        <?php endforeach; ?>

        <article class="card">
            <div class="icone-card"><svg class="ico-svg"><use href="#i-door"/></svg></div>
            <h3>Quer ver por dentro?</h3>
            <p>Posso liberar um acesso de teste para você acompanhar o sistema em uso real.</p>
            <a href="#contato" class="card-link">Pedir acesso de teste <svg class="ico-svg"><use href="#i-arrow-right"/></svg></a>
        </article>

    </div>

    <h2 style="margin-top:30px;"><svg class="ico-svg"><use href="#i-layers"/></svg> Como foi construído</h2>

    <div class="cards">

        <?php foreach ($stack_tecnico as $stack): ?>
            <article class="card">
                <p><?= htmlspecialchars($stack) ?></p>
            </article>
        <?php endforeach; ?>

    </div>

    <p style="color: var(--texto-secundario); margin-top: 20px; line-height: 1.7;">
        Fora do WorkErp, também entreguei outros sistemas em <strong>Laravel</strong> — arquitetura
        e regras de negócio definidas por mim, aprendendo o framework no processo: um sistema de
        gestão para igrejas, hoje em uso real por uma comunidade; e um sistema de agenda e
        atendimento para barbearia, também em uso real no dia a dia. Tem ainda um e-commerce
        (Mazepa) em desenvolvimento.
    </p>

</section>

<!-- SERVIÇOS EXISTENTES -->
<section id="servicos">

    <h2><svg class="ico-svg"><use href="#i-code"/></svg> Serviços</h2>

    <div class="cards">

        <?php if (!empty($meus_servicos)): ?>

            <?php foreach ($meus_servicos as $item): ?>
                <article class="card">
                    <div class="icone-card"><svg class="ico-svg"><use href="#i-check"/></svg></div>
                    <h3><?= htmlspecialchars($item['titulo']) ?></h3>
                    <p><?= htmlspecialchars($item['descricao']) ?></p>
                    <a href="https://wa.me/5542991656130" target="_blank" class="card-link">Conversar sobre isso <svg class="ico-svg"><use href="#i-whatsapp"/></svg></a>
                </article>
            <?php endforeach; ?>

        <?php else: ?>
            <p>Nenhum serviço cadastrado.</p>
        <?php endif; ?>

    </div>

</section>

<!-- EXPERIÊNCIA -->
<section id="experiencia">

    <h2><svg class="ico-svg"><use href="#i-history"/></svg> Experiência</h2>

    <div class="timeline">

        <article class="timeline-item">
            <time class="date">2026</time>
            <h3>WorkErp em produção</h3>
            <p>Sistema completo (MVC, estoque, compras, vendas, serviços e fiscal) rodando e em uso real.</p>
        </article>

        <article class="timeline-item">
            <time class="date">2025</time>
            <h3>Infraestrutura Linux</h3>
            <p>Administração de servidores e redes locais.</p>
        </article>

        <article class="timeline-item">
            <time class="date">2020</time>
            <h3>Início do desenvolvimento do WorkErp</h3>
            <p>Estudo de PHP orientado a objetos por conta própria, evoluindo o código ao longo
            dos anos até amadurecer o sistema com apoio de IA.</p>
        </article>

        <article class="timeline-item">
            <time class="date">2014</time>
            <h3>Tecnólogo em Sistemas para Internet</h3>
            <p>Faculdade Educacional de Ponta Grossa (União/Unopar).</p>
        </article>

        <article class="timeline-item">
            <time class="date">1997</time>
            <h3>Entrada em TI</h3>
            <p>Suporte a redes, estações de trabalho (Windows desde o 95) e sistemas ERP corporativos.</p>
        </article>

        <article class="timeline-item">
            <time class="date">1990</time>
            <h3>Início de carreira profissional</h3>
            <p>Base prática em administração, faturamento, estoque, fiscal, financeiro e custos.</p>
        </article>

    </div>

</section>

<!-- CONTATO -->
<section id="contato" class="contact">

    <h2><svg class="ico-svg"><use href="#i-mail"/></svg> Vamos Conversar?</h2>

    <p style="color: var(--texto-secundario); margin-bottom: 20px;">
        Quer testar o WorkErp, sugerir uma funcionalidade ou conversar sobre um sistema para o seu negócio? Me chama.
    </p>

    <?php if (isset($_GET['envio'])): ?>
        <p class="msg <?= $_GET['envio'] === 'sucesso' ? 'sucesso' : 'erro' ?>">
            <?= $_GET['envio'] === 'sucesso'
                ? 'Mensagem enviada com sucesso!'
                : 'Erro ao enviar mensagem.'; ?>
        </p>
    <?php endif; ?>

    <form class="contact-form" action="processa.php" method="POST">

        <input type="text" name="url_check" style="display:none">

        <label>Nome:</label>
        <input type="text" name="nome" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Mensagem:</label>
        <textarea name="mensagem" rows="4" required></textarea>

        <button type="submit">Enviar</button>

    </form>

</section>

</main>

<a href="https://wa.me/5542991656130" class="whatsapp-btn" target="_blank" aria-label="Falar no WhatsApp">
    <svg class="ico-svg"><use href="#i-whatsapp"/></svg>
</a>

<footer>
    <p>&copy; <?= date('Y') ?> - Roberto Medeiros</p>
</footer>

<script>
function toggleMenu() {
    document.getElementById('menu').classList.toggle('open');
}
document.querySelectorAll('#menu a').forEach(function (link) {
    link.addEventListener('click', function () {
        document.getElementById('menu').classList.remove('open');
    });
});
</script>

</body>
</html>
