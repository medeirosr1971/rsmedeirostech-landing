# Site Institucional rsmedeirostech — CLAUDE.md

Landing page + blog institucional de `rsmedeirostech.com.br`. PHP puro, sem framework.
Repositório git próprio (`rsmedeirostech-landing`, remoto
`https://github.com/medeirosr1971/rsmedeirostech-landing.git`) — **separado** do repositório
do WorkErp, não confundir os dois.

**Sempre dar `git push` logo depois de commitar neste repo.** Diferente do WorkErp (que tem
rotina de backup manual regular — ver `projeto_backup_estrategia` na memória), este repo não
tem outro backup; já perdeu a pasta `.git` uma vez por acidente (01/12/2026) e só não houve
perda real porque o push anterior já tinha sido feito antes do apagão.

**Estrutura real do repositório (não é intuitiva, ler antes de editar):** o conteúdo de
verdade da página (`index.php`, `config.example.php`, `.htaccess`, `favicon.svg`, `robots.txt`,
`sitemap.xml`) fica dentro da pasta `blog/` — mas em **produção** ele é publicado direto na
**raiz** do `public_html` do domínio principal, junto com os arquivos/pastas que já ficam na
raiz do repositório local (`css/`, `libs/`, `mensagens.php`, `processa.php`, `enviar_email.php`).
Não existe subpasta `/blog` em produção — o nome é só organização local. Por isso
`blog/index.php` referencia `css/style.css` e `require_once 'config.php'` como caminhos
relativos ao mesmo nível onde ele é servido (a pasta raiz, não `blog/`).

`config.php` nunca é versionado (está no `.gitignore`) — copiar de `blog/config.example.php`
e preencher com dados reais só em produção/teste local, nunca commitar com valores reais.

## Rodar local

Para a página carregar igual à produção (css/config no mesmo nível do `index.php`):
1. Copie `blog/index.php` → raiz do projeto.
2. Copie `blog/config.example.php` → raiz, como `config.php`, preenchido com um banco MySQL
   local (pode ser até um schema vazio — a consulta de `servicos` já tem fallback para lista
   vazia se a tabela não existir; só a conexão em si precisa funcionar). Reaproveite o mesmo
   usuário/senha de MySQL local já usado no `.env` do WorkErp.
3. `php -S localhost:8004 -t .` na raiz do projeto.

**Atenção:** esses passos ainda não foram validados ponta a ponta nesta sessão (só confirmei
que a extensão `pdo_mysql` existe e que o guard de `config.php` funciona) — se a página mostrar
"Sistema temporariamente indisponível", o problema é a credencial/host do banco em `config.php`,
não o código da página.

Essas cópias (`index.php`/`config.php` na raiz) são só para pré-visualização local — não
commitar, já ficam fora do padrão de pastas do repositório (adicionar ao `.gitignore` local se
for deixar essas cópias na pasta por um tempo).

## Conferência visual de telas (obrigatório)

**Toda alteração de tela: rodar o sistema, conferir com print e só então dizer que está pronto.**

1. **Rodar:** siga "Rodar local" acima (`http://localhost:8004/`). Se já estiver rodando, use o que está no ar.
2. **Abrir e fotografar:** use o navegador do MCP `playwright` (instalado no Claude Code com escopo de usuário; abre o Edge).
   Se as ferramentas `browser_*` não aparecerem, avise o Roberto em vez de pular a conferência.
   `browser_navigate` na tela alterada (ex.: `http://localhost:8004/`) → `browser_take_screenshot` com `fullPage: true`.
   Repita em celular: `browser_resize` 390x844 → print → volte para 1280x800.
3. **Conferir o print** (olhar a imagem, não só o HTML): layout, alinhamento, acentos, textos cortados,
   dados aparecendo. Veja também `browser_console_messages` (sem erros de JS).
   Achou problema → corrige e tira print de novo.
4. **Só então dizer "pronto"**, informando a URL conferida e o que foi visto no print.
   Se não deu para rodar ou abrir a tela (servidor, banco), diga isso claramente —
   nunca declarar pronto sem print.

Os prints ficam em `.playwright-mcp/` (fora do git).

## Padrão visual

O padrão de todos os sistemas do Roberto é o **kit visual extraído da barbearia**:
`C:\php\dev\barbearia-sistema\docs\kit-visual\` (`kit.css`, `kit.js`, `exemplo.html`, `README.md`).

- Em tela nova ou alterada, use as classes e variáveis do kit (leia o `README.md` do kit antes).
- Não invente cores, fontes ou componentes fora do kit; para a identidade deste site troque só
  `--cor-destaque`, `--cor-destaque-clara` e `--sombra-foco`.
- Não refaça telas existentes só para aplicar o kit sem o Roberto pedir.
