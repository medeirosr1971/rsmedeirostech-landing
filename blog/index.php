<?php
/**
 * ==========================================================
 * rsmedeirostech.com.br — página inicial
 * ----------------------------------------------------------
 * Conteúdo da página em arrays PHP: para atualizar um projeto,
 * um módulo ou um serviço, edite só o array correspondente.
 * A página não depende mais do banco (os serviços saíram da
 * tabela `servicos`); o banco segue em uso pelo formulário
 * de contato (processa.php) e pelo painel (mensagens.php).
 * ==========================================================
 */

$whatsapp = 'https://wa.me/5542991656130';

// Status: 'uso' (verde), 'implantacao' (âmbar), 'dev' (cinza)
$projetos = [
    [
        'titulo'  => 'Barbearia Henrique',
        'status'  => 'uso',
        'rotulo'  => 'Em uso',
        'texto'   => 'Página institucional e sistema de agenda. O cliente escolhe o dia e reserva o horário sozinho, na mesma agenda usada pela recepção. Planos de assinatura mensal.',
        'stack'   => 'Laravel · MySQL',
        'imagem'  => 'img/projeto-barbearia.jpg',
        'alt'     => 'Página inicial da Barbearia Henrique',
        'link'    => 'https://barbhenrique.rsmedeirostech.com.br/',
        'chamada' => 'Visitar o site',
    ],
    [
        'titulo'  => 'IPB Uvaranas',
        'status'  => 'implantacao',
        'rotulo'  => 'Em implantação · jan/2027',
        'texto'   => 'Site institucional e gestão da igreja: membros, famílias, oficiais, contribuições, despesas, eventos e balancete em PDF, com registros históricos desde 1915.',
        'stack'   => 'Laravel · MySQL · PDF',
        'imagem'  => 'img/projeto-igreja.jpg',
        'alt'     => 'Página inicial do site da IPB Uvaranas',
        'link'    => 'https://ipbuvaranas.rsmedeirostech.com.br/',
        'chamada' => 'Visitar o site',
    ],
    [
        'titulo'  => 'WorkErp',
        'status'  => 'implantacao',
        'rotulo'  => 'Em implantação',
        'texto'   => 'ERP próprio, em produção: estoque, compras, comercial, financeiro e fiscal com NF-e/NFC-e. Tem demonstração aberta, com dados fictícios. Implantação na mercearia da família em andamento.',
        'stack'   => 'PHP puro (MVC) · MySQL · PDO',
        'imagem'  => 'img/projeto-workerp.jpg',
        'alt'     => 'Tela de acesso da demonstração do WorkErp',
        'link'    => 'https://workerp.rsmedeirostech.com.br/',
        'chamada' => 'Testar a demonstração',
    ],
    [
        'titulo'  => 'Mazepa',
        'status'  => 'dev',
        'rotulo'  => 'Em desenvolvimento',
        'texto'   => 'Loja online com catálogo, carrinho e pedidos, mais cadastro de revendedoras com produtos em consignação.',
        'stack'   => 'PHP · MySQL',
        'imagem'  => 'img/projeto-mazepa.jpg',
        'alt'     => 'Página inicial da loja Mazepa',
        'ajuste'  => 'contain',
        'link'    => 'https://mazepa.rsmedeirostech.com.br/',
        'chamada' => 'Visitar a loja',
    ],
];

$numeros = [
    ['valor' => '4',    'texto' => 'sistemas no ar, em domínio próprio'],
    ['valor' => '6',    'texto' => 'módulos no WorkErp, do cadastro ao fiscal'],
    ['valor' => '35+',  'texto' => 'anos de carreira em gestão e TI'],
    ['valor' => '1997', 'texto' => 'em TI: redes, suporte e ERPs corporativos'],
];

$modulos_sistema = [
    ['titulo' => 'Dados mestres', 'texto' => 'Entidades, produtos, categorias e colaboradores.'],
    ['titulo' => 'Estoque',       'texto' => 'Posição, ajuste e transferência entre depósitos, com custo médio.'],
    ['titulo' => 'Compras',       'texto' => 'Notas de entrada com importação do XML, solicitações, cotação, pedidos de compra e frete CIF/FOB.'],
    ['titulo' => 'Comercial',     'texto' => 'Pedidos de venda com aviso de chegada, venda de balcão, ordens de serviço e notas de saída.'],
    ['titulo' => 'Financeiro',    'texto' => 'Contas a pagar e a receber com parcelas e baixas parciais, fluxo de caixa e painel de BI.'],
    ['titulo' => 'Fiscal',        'texto' => 'NF-e/NFC-e com CFOP, CST/CSOSN, frete e transporte, e Reforma Tributária (CBS/IBS).'],
];

$stack_tecnico = [
    'Arquitetura própria, sem SaaS de terceiros',
    'MVC em PHP puro, sem framework',
    'Persistência com PDO',
    'Regras fiscais por regime tributário',
    'Preparado para virar produto (SaaS)',
];

$servicos = [
    ['icone' => 'database', 'titulo' => 'Sistemas sob medida',  'texto' => 'Pequenos sistemas de cadastro e controle, feitos para a rotina do seu negócio.'],
    ['icone' => 'send',     'titulo' => 'Landing pages',        'texto' => 'Páginas objetivas para divulgar um produto, serviço ou campanha.'],
    ['icone' => 'home',     'titulo' => 'Sites institucionais', 'texto' => 'Sites para apresentar a empresa ou a igreja, com contato, horários e área restrita.'],
];

$trajetoria = [
    ['ano' => '1990', 'texto' => 'Carreira em administração, faturamento, estoque, fiscal e custos'],
    ['ano' => '1997', 'texto' => 'Entrada em TI: redes, estações e ERPs corporativos'],
    ['ano' => '2014', 'texto' => 'Tecnólogo em Sistemas para Internet (União/Unopar)'],
    ['ano' => '2020', 'texto' => 'Começa o WorkErp, estudando PHP orientado a objetos'],
    ['ano' => '2025', 'texto' => 'Infraestrutura Linux: servidores e redes locais'],
    ['ano' => '2026', 'texto' => 'WorkErp v1.2.0 em produção, com demonstração aberta; barbearia, igreja e Mazepa no ar'],
];

function e($valor) {
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

$envio = $_GET['envio'] ?? null;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roberto Medeiros | Sistemas web sob medida</title>
    <meta name="description" content="Sistemas web feitos por quem viveu o negócio: WorkErp (ERP próprio em PHP e MySQL), Barbearia Henrique, IPB Uvaranas e Mazepa — todos no ar.">
    <link rel="canonical" href="https://www.rsmedeirostech.com.br/">
    <link rel="icon" type="image/svg+xml" href="favicon.svg">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Roberto Medeiros | Dev">
    <meta property="og:title" content="Roberto Medeiros — sistemas web sob medida, rodando de verdade">
    <meta property="og:description" content="WorkErp, Barbearia Henrique, IPB Uvaranas e Mazepa: projetos reais, no ar, em PHP e Laravel.">
    <meta property="og:url" content="https://www.rsmedeirostech.com.br/">
    <meta property="og:locale" content="pt_BR">
    <meta property="og:image" content="https://www.rsmedeirostech.com.br/img/og-capa.png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Sistemas web sob medida: Barbearia Henrique, IPB Uvaranas, WorkErp e Mazepa">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="https://www.rsmedeirostech.com.br/img/og-capa.png">

    <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/css/style.css') ?>">
</head>
<body>

<svg style="display:none" aria-hidden="true">
<defs>
<symbol id="i-external" viewBox="0 0 24 24"><path d="M7 17 17 7"/><path d="M8 7h9v9"/></symbol>
<symbol id="i-check" viewBox="0 0 24 24"><path d="m5 12 5 5 9-10"/></symbol>
<symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></symbol>
<symbol id="i-whatsapp" viewBox="0 0 24 24"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></symbol>
<symbol id="i-database" viewBox="0 0 24 24"><ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v14c0 1.7 3.6 3 8 3s8-1.3 8-3V5"/><path d="M4 12c0 1.7 3.6 3 8 3s8-1.3 8-3"/></symbol>
<symbol id="i-send" viewBox="0 0 24 24"><path d="M3 11 21 3l-8 18-2-8z"/></symbol>
<symbol id="i-home" viewBox="0 0 24 24"><path d="M3 21h18"/><path d="M5 21V9l7-5 7 5v12"/><path d="M10 21v-6h4v6"/></symbol>
<symbol id="i-menu" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></symbol>
</defs>
</svg>

<header class="topo">
    <div class="wrap topo-conteudo">
        <a href="#" class="marca">
            <span class="marca-nome">Roberto Medeiros</span>
            <span class="marca-sub">Sistemas web sob medida</span>
        </a>

        <button class="menu-toggle" type="button" onclick="toggleMenu()" aria-label="Abrir menu" aria-controls="menu" aria-expanded="false">
            <svg class="ico"><use href="#i-menu"/></svg>
        </button>

        <nav id="menu" class="menu" aria-label="Principal">
            <a href="#projetos">Projetos</a>
            <a href="#workerp">WorkErp</a>
            <a href="#servicos">Serviços</a>
            <a href="#trajetoria">Trajetória</a>
            <a href="#contato" class="menu-cta">Fale comigo</a>
        </nav>
    </div>
</header>

<main>

<!-- HERO -->
<section class="hero">
    <div class="wrap">
        <div class="hero-painel">
            <div class="hero-texto">
                <span class="hero-badge"><span class="ponto"></span> WorkErp · Em implantação</span>
                <h1>Um ERP próprio, em produção — do estoque à NF-e</h1>
                <p>
                    Código próprio em PHP e MySQL, sem no-code nem template: estoque, compras, vendas,
                    financeiro e fiscal num só lugar. Implantação na mercearia da família em andamento.
                </p>
                <div class="hero-botoes">
                    <a href="#workerp" class="btn btn-primario">Conheça o WorkErp</a>
                    <a href="https://workerp.rsmedeirostech.com.br/" target="_blank" rel="noopener" class="btn btn-contorno">
                        Testar a demonstração <svg class="ico ico-sm"><use href="#i-external"/></svg>
                    </a>
                </div>
            </div>
            <div class="hero-print">
                <div class="hero-print-barra"><span></span><span></span><span></span></div>
                <img src="img/hero-workerp-v120.jpg" alt="Tela inicial do WorkErp v1.2.0 na demonstração, com dados fictícios" width="1280" height="800">
            </div>
        </div>
    </div>
</section>

<!-- NÚMEROS -->
<section class="numeros">
    <div class="wrap numeros-grade">
        <?php foreach ($numeros as $n): ?>
            <div class="numero">
                <strong><?= e($n['valor']) ?></strong>
                <span><?= e($n['texto']) ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- PROJETOS -->
<section id="projetos" class="secao">
    <div class="wrap">
        <p class="secao-rotulo">Projetos no ar</p>
        <h2>Sistemas reais, para negócios reais</h2>
        <p class="secao-intro">Cada projeto abaixo está publicado e pode ser visitado. O status mostra em que ponto cada um está, sem exagero.</p>

        <div class="projetos-grade">
            <?php foreach ($projetos as $p): ?>
                <?php $externo = strpos($p['link'], 'http') === 0; ?>
                <article class="projeto">
                    <img src="<?= e($p['imagem']) ?>"<?= isset($p['ajuste']) ? ' class="ajuste-' . e($p['ajuste']) . '"' : '' ?> alt="<?= e($p['alt']) ?>" loading="lazy" width="960" height="540">
                    <div class="projeto-corpo">
                        <span class="status status-<?= e($p['status']) ?>"><?= e($p['rotulo']) ?></span>
                        <h3><?= e($p['titulo']) ?></h3>
                        <p><?= e($p['texto']) ?></p>
                        <p class="projeto-stack"><?= e($p['stack']) ?></p>
                        <a href="<?= e($p['link']) ?>" class="link-seta"<?= $externo ? ' target="_blank" rel="noopener"' : '' ?>>
                            <?= e($p['chamada']) ?> <svg class="ico ico-sm"><use href="#i-arrow"/></svg>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- WORKERP EM DETALHE -->
<section id="workerp" class="secao">
    <div class="wrap">
        <p class="secao-rotulo">WorkErp</p>
        <h2>O que o sistema faz</h2>
        <p class="secao-intro">Construído por quem viveu administração, faturamento, estoque, fiscal e financeiro na prática.</p>

        <div class="modulos-grade">
            <?php foreach ($modulos_sistema as $m): ?>
                <div class="cartao">
                    <h3><?= e($m['titulo']) ?></h3>
                    <p><?= e($m['texto']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="workerp-rodape">
            <div class="cartao construido">
                <h3>Como foi construído</h3>
                <ul class="lista-check">
                    <?php foreach ($stack_tecnico as $item): ?>
                        <li><svg class="ico"><use href="#i-check"/></svg><?= e($item) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="teste">
                <h3>Quer ver por dentro?</h3>
                <p>A demonstração já abre com o acesso preenchido. Os dados são fictícios e voltam ao original todo dia; nenhuma nota é enviada à SEFAZ.</p>
                <a href="https://workerp.rsmedeirostech.com.br/" target="_blank" rel="noopener" class="btn btn-branco">Abrir a demonstração</a>
            </div>
        </div>
    </div>
</section>

<!-- SERVIÇOS -->
<section id="servicos" class="secao">
    <div class="wrap">
        <p class="secao-rotulo">Serviços</p>
        <h2>O que posso fazer pelo seu negócio</h2>

        <div class="servicos-grade">
            <?php foreach ($servicos as $s): ?>
                <article class="cartao servico">
                    <span class="servico-icone"><svg class="ico"><use href="#i-<?= e($s['icone']) ?>"/></svg></span>
                    <h3><?= e($s['titulo']) ?></h3>
                    <p><?= e($s['texto']) ?></p>
                    <a href="<?= e($whatsapp) ?>" target="_blank" rel="noopener" class="link-seta">
                        Conversar sobre isso <svg class="ico ico-sm"><use href="#i-arrow"/></svg>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- TRAJETÓRIA -->
<section id="trajetoria" class="secao">
    <div class="wrap">
        <p class="secao-rotulo">Trajetória</p>
        <h2>Do balcão ao código</h2>

        <ol class="trajetoria">
            <?php foreach ($trajetoria as $i => $t): ?>
                <li class="<?= $i === array_key_last($trajetoria) ? 'atual' : '' ?>">
                    <time><?= e($t['ano']) ?></time>
                    <span><?= e($t['texto']) ?></span>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<!-- CONTATO -->
<section id="contato" class="secao secao-final">
    <div class="wrap">
        <div class="contato">
            <div class="contato-info">
                <p class="secao-rotulo">Contato</p>
                <h2>Vamos conversar?</h2>
                <p>Quer testar o WorkErp, sugerir uma funcionalidade ou falar sobre um sistema para o seu negócio? Me chama.</p>
                <a href="<?= e($whatsapp) ?>" target="_blank" rel="noopener" class="btn btn-whatsapp">
                    <svg class="ico"><use href="#i-whatsapp"/></svg> WhatsApp (42) 99165-6130
                </a>
                <p class="contato-local">Ponta Grossa — PR</p>
                <p class="contato-links">
                    <a href="https://github.com/medeirosr1971" target="_blank" rel="noopener">GitHub</a>
                </p>
            </div>

            <form class="contato-form" action="processa.php" method="POST">
                <?php if ($envio !== null): ?>
                    <p class="msg <?= $envio === 'sucesso' ? 'sucesso' : 'erro' ?>" role="status">
                        <?php if ($envio === 'sucesso'): ?>
                            Mensagem enviada! Respondo assim que puder.
                        <?php elseif ($envio === 'invalido'): ?>
                            Confira o nome, o e-mail e a mensagem e tente de novo.
                        <?php else: ?>
                            Não foi possível enviar agora. Tente de novo ou chame no WhatsApp.
                        <?php endif; ?>
                    </p>
                <?php endif; ?>

                <input type="text" name="url_check" class="campo-oculto" tabindex="-1" autocomplete="off" aria-hidden="true">

                <label>Nome
                    <input type="text" name="nome" required autocomplete="name">
                </label>
                <label>E-mail
                    <input type="email" name="email" required autocomplete="email">
                </label>
                <label>Mensagem
                    <textarea name="mensagem" rows="4" required></textarea>
                </label>
                <button type="submit" class="btn btn-primario">Enviar mensagem</button>
            </form>
        </div>
    </div>
</section>

</main>

<a href="<?= e($whatsapp) ?>" class="whatsapp-flutuante" target="_blank" rel="noopener" aria-label="Falar no WhatsApp">
    <svg class="ico"><use href="#i-whatsapp"/></svg>
</a>

<footer class="rodape">
    <div class="wrap rodape-conteudo">
        <span>&copy; <?= date('Y') ?> Roberto Medeiros · Ponta Grossa — PR</span>
        <nav aria-label="Rodapé">
            <a href="#projetos">Projetos</a>
            <a href="https://github.com/medeirosr1971" target="_blank" rel="noopener">GitHub</a>
            <a href="<?= e($whatsapp) ?>" target="_blank" rel="noopener">WhatsApp</a>
        </nav>
    </div>
</footer>

<script>
function toggleMenu() {
    var menu = document.getElementById('menu');
    var aberto = menu.classList.toggle('open');
    document.querySelector('.menu-toggle').setAttribute('aria-expanded', aberto ? 'true' : 'false');
}
document.querySelectorAll('#menu a').forEach(function (link) {
    link.addEventListener('click', function () {
        document.getElementById('menu').classList.remove('open');
        document.querySelector('.menu-toggle').setAttribute('aria-expanded', 'false');
    });
});
</script>

</body>
</html>
