---
name: goognet-ui
description: "Construir e revisar páginas, seções e componentes Blade em projetos Laravel com goognet/ui. Use para escolher e combinar componentes existentes, personalizar por tokens, classes e slots, integrar configurações do site e consultar props, variantes e exemplos."
license: MIT
metadata:
  author: goognet
---

# goognet/ui

Reaproveite os componentes adequados a cada necessidade da página. Preserve a identidade
visual e a estrutura semântica do projeto; a quantidade de tags não é uma meta.

## Navbar e footer do guest exigem permissão

Nos sites com layout `guest`, a navbar e o footer existentes só podem ser alterados
com permissão explícita do usuário para a mudança. No boilerplate, ficam em
`resources/views/components/layouts/guest.blade.php`. Isso inclui substituir, remover
ou ocultar esses blocos e alterar estrutura, conteúdo, props, classes ou slots,
inclusive por mudanças direcionadas via CSS ou configuração. Um pedido genérico
para criar, ajustar ou redesenhar uma página não autoriza essas alterações.

Se o usuário já pediu ou autorizou explicitamente a mudança na conversa, execute
dentro do escopo concedido sem solicitar confirmação novamente. Caso contrário,
apresente a alteração proposta e aguarde permissão antes de alterar esses blocos;
continue o restante do trabalho autorizado.

## Antes de escrever Blade

1. Leia as regras do projeto e as views vizinhas. Confirme a versão com
   `composer show goognet/ui` e confira o prefixo e os dados em `config/goognet-ui.php`.
2. Para cada seção solicitada, relacione necessidade, componentes e origem dos dados.
   Use o guia abaixo e abra somente as referências dos componentes escolhidos.
3. Confira props, variantes, tamanhos, slots, componentes filhos e comportamento já
   incluído. Se a documentação divergir da versão instalada, confira o código dessa
   versão. Não invente tags ou props para preencher uma lacuna.
4. Use o componente existente; componha com slots e outros componentes; personalize
   por tokens ou classes. Escreva implementação própria apenas para o que essa
   composição não atende, seguindo a organização do site.

`section`, `header`, `article`, `form`, listas e wrappers de layout continuam sendo
HTML semântico. Títulos, textos, imagens, ações e controles usam os componentes
correspondentes. Preserve `level` dos títulos e os cabeçalhos das seções.

Os componentes da biblioteca vivem no pacote: não copie arquivos do `vendor` nem
crie substitutos locais para eles. Blocos próprios de uma página compõem os componentes
do pacote na estrutura de seções adotada pelo projeto.

A tag é `<x-ui.nome>` por padrão. O separador faz parte do prefixo, configurável em
`goognet-ui.prefix` — `'gn-'` rende `<x-gn-button>`. O nome interno (`<x-goognet-ui::button>`)
é fixo e é como os componentes se referenciam entre si.

## Escolha pela necessidade

As combinações abaixo são opções conforme o conteúdo pedido. Leia as páginas ligadas
para conferir a API; os nomes dos componentes filhos estão nas referências do pai.

| Necessidade | Componentes e decisão |
| --- | --- |
| Base de uma seção ou hero | [container](components/container.md), [heading](components/heading.md), [text](components/text.md), [image](components/image.md) e a ação apropriada. O layout pertence à seção. |
| Cabeçalho e navegação | [navbar](components/navbar.md), [brand](components/brand.md), [menu](components/menu.md); [megamenu](components/megamenu.md) para grupos. Reuse a navegação móvel do menu. |
| Caminho e índice da página | [breadcrumb](components/breadcrumb.md) para a hierarquia; [sidebar](components/sidebar.md) para acompanhar seções longas. |
| Ações e conversão | [button](components/button.md) para ação ou CTA com `href`; [link](components/link.md) para link de texto; [whatsapp](components/whatsapp.md) para conversa. |
| Serviços, produtos e notícias | [card](components/card.md), imagem, título, texto e ação. Use os slots de mídia, cabeçalho e rodapé. |
| Indicadores e depoimentos | [counter](components/counter.md), [badge](components/badge.md), [rating](components/rating.md), conforme os dados reais disponíveis. |
| Perguntas e conteúdo organizado | [accordion](components/accordion.md) para expandir respostas; [tabs](components/tabs.md) para alternar painéis. |
| Fotos e itens em sequência | [gallery](components/gallery.md) para grade; [carousel](components/carousel.md) quando houver navegação entre slides. Ambos já oferecem lightbox. |
| Vídeo | [video](components/video.md) para abrir o player; [video-background](components/video-background.md) quando o projeto pedir vídeo de fundo. |
| Campos de formulário | [input](components/input.md), [select](components/select.md), [textarea](components/textarea.md), [checkbox](components/checkbox.md), [radio](components/radio.md). Já incluem label, erro e hint; [field](components/field.md) atende controles próprios. |
| Dados tabulares e listagens | [table](components/table.md) e [pagination](components/pagination.md), conforme os dados recebidos. |
| Mensagens e ajuda | [alert](components/alert.md) na página, [toast](components/toast.md) para mensagens da sessão, [tooltip](components/tooltip.md) para ajuda breve. |
| Sobreposições e ações locais | [modal](components/modal.md) para diálogo; [dropdown](components/dropdown.md) para menu de ações. Reuse os gatilhos e scripts documentados. |
| Localização | [map](components/map.md), sempre alimentado pela configuração; texto e link para o endereço. |
| Rodapé | [footer](components/footer.md), com os dados configurados; [cookie-consent](components/cookie-consent.md) quando solicitado pelo projeto. |

## Composições para consultar conforme a tarefa

- Contato, telefone, e-mail e mapa: [contato e localização](references/contact.md).
- Cards com mídia, título e ação: [grade de serviços](references/service-grid.md).
- Campos, envio, dados anteriores e erros: [formulário de contato](references/contact-form.md).
- Ícones das bibliotecas instaladas ou SVGs próprios: [ícones e conjuntos personalizados](references/icons.md).

Adapte os exemplos aos dados, rotas, prefixo e regras do site. Eles demonstram
composição; não determinam as seções que uma página precisa ter.

## Ícones usam Blade Icons

Procure primeiro nos conjuntos instalados, como Heroicons e Remix Icon, e confirme
que o nome existe. Passe-o pela prop `icon` ou `icon-trailing` quando o componente
oferecer essa API; para ícones soltos, use o componente Blade do conjunto.

Quando o desenho precisar ser exclusivo, crie ou importe um SVG confiável e
reutilize-o por um conjunto próprio do Blade Icons. No boilerplate Goognet,
`resources/svg` usa o prefixo `site-`; confira `config/blade-icons.php` em cada site.
Não repita o SVG nas views nem redesenhe ícones comuns disponíveis nas bibliotecas.
Logos e ilustrações continuam seguindo os componentes de marca e mídia.

## Dados vêm da configuração

Telefone, WhatsApp, e-mail, endereço, redes sociais e demais dados institucionais
sempre vêm de `config(...)`, também nos links e metadados. `env(...)` fica nos
arquivos de configuração. Componentes que leem esses valores podem usar seus padrões.

Use `goognet-ui.company.phone`, `goognet-ui.company.phones`, `goognet-ui.company.mail`,
`goognet-ui.company.mails`, `goognet-ui.whatsapp.number`, `goognet-ui.whatsapp.message`
e as chaves de `goognet-ui.social`. Confirme no site onde ficam endereço e horários;
`global.location.*` é uma convenção do boilerplate, não uma configuração do pacote.

Toda seção com mapa usa `<x-ui.map />`, que já lê `config('goognet-ui.location.map')`,
ou `<x-ui.map :src="config('goognet-ui.location.map')" />`. Preencha o dado na
configuração; não escreva URL fixa na view nem um iframe próprio. Dados ausentes
não autorizam inventar contatos ou preencher links com `#`.

## Personalização, em três camadas

Nenhuma delas copia arquivo do pacote, então atualizar não apaga nada.

**Token**, no `@theme` do site, depois do import do `ui.css`. Muda a identidade inteira:
`--color-primary-*`, `--radius-control`, `--spacing-control`, `--font-weight-control`,
`--shadow-control`, `--radius-surface`, `--container-page`.

**Classe na chamada**, que substitui a do componente para a mesma propriedade em vez de
somar: `class="rounded-full h-14"` tira o `rounded-control` e o `h-control`.

**`Goognet\Ui\Ui`**, no `AppServiceProvider`, quando o mesmo desvio se repete no site:

```php
Ui::button()
    ->defaults(['variant' => 'primary'])
    ->variant('inverted', 'bg-white text-neutral-900 hover:bg-neutral-100')
    ->size('xl', 'h-14 px-8 text-lg')
    ->part('base', 'uppercase tracking-wide');
```

## Duas regras que atravessam a biblioteca

**`variant` pinta só o hover ou o preenchimento, nunca a cor semântica.** Não existe
variante `success`, `warning` ou `danger` em lugar nenhum: cor com significado sai por
classe Tailwind no ponto de uso, onde o significado está.

**Cor de marca é token, não tom numerado.** `bg-primary`, `text-primary-ink`,
`text-primary-contrast` — nunca `bg-primary-600` num componente. `-ink` é a marca numa
luminosidade legível como texto sobre fundo claro; `-contrast` é o texto que cobre um
preenchimento da marca, preto ou branco conforme a luminosidade dela.

## Antes de entregar

- Revise o markup próprio: existe componente que já atende esse trecho? Confira
  também funcionalidades repetidas, como menu móvel, lightbox, erros de campo e modal.
- Confira a composição renderizada: um card com `href` vira âncora e não pode conter
  outra ação interativa; `text` vira parágrafo e recebe somente conteúdo compatível.
- Confira os dados de configuração, as rotas existentes, os rótulos e os títulos.
  Verifique as dependências dos componentes usados em `package.json` e os imports
  existentes; siga a autorização do projeto antes de adicionar dependências.
- Confira a página no navegador em telas estreitas e largas, incluindo teclado e
  estados relevantes. Use os testes existentes para mudanças de comportamento.
- Sempre valide o HTML final das páginas afetadas no W3C (Nu HTML Checker), corrija
  os erros e examine os avisos. Valide novamente depois das correções. Informe quais
  páginas foram verificadas e o resultado; uma verificação não executada fica pendente.

Ao alterar esta skill, consulte os [cenários de avaliação](references/evaluation.md).
Esse roteiro é para manutenção da skill, não uma etapa extra de toda página.

## Componentes

| Página | Tag | O que é |
| --- | --- | --- |
| [Button](components/button.md) | `<x-ui.button>` | Botão de ação. Vira `<a>` sozinho quando recebe `href`, então serve também para call-to-action que navega. |
| [Badge](components/badge.md) | `<x-ui.badge>` | Etiqueta curta para estado, categoria ou contagem. Mesmos nomes de variante do `x-ui.button`; cor semântica sai por classe Tailwind no ponto de uso. |
| [Table](components/table.md) | `<x-ui.table>` | Tabela de dados. Rola sozinha quando não cabe, em vez de empurrar a página para o lado. |
| [Tooltip](components/tooltip.md) | `<x-ui.tooltip>` | Explicação curta presa a um gatilho. Sem JavaScript: abre no hover e no foco do teclado. |
| [Counter](components/counter.md) | `<x-ui.counter>` | Número que conta até o valor quando entra na tela. O valor final é escrito pelo servidor, então a página sem JavaScript mostra o número certo. |
| [Card](components/card.md) | `<x-ui.card>` | Bloco de conteúdo sobre uma superfície. Vira `<a>` sozinho quando recebe `href`, e só então ganha o movimento de hover. |
| [Toast](components/toast.md) | `<x-ui.toast>` | Aviso curto que aparece depois de uma ação e some sozinho. Lê o que a requisição anterior deixou na sessão, então um formulário que deu certo não precisa de mais nada. |
| [Alert](components/alert.md) | `<x-ui.alert>` | Recado na página: confirmação, erro de formulário, aviso de manutenção. Neutro por padrão, colorido no ponto de uso. |
| [Checkbox](components/checkbox.md) | `<x-ui.checkbox>` | Caixa de marcação com rótulo, dica e erro, no mesmo desenho dos demais campos. |
| [Radio](components/radio.md) | `<x-ui.radio>` | Escolha única. Mesmo desenho do checkbox, com o `value` obrigatório — é ele que diz o que a opção envia. |
| [Dropdown](components/dropdown.md) | `<x-ui.dropdown>` | Menu de ações preso a um gatilho. Usa o mesmo script do `menu`, então não traz JavaScript próprio. |
| [Input](components/input.md) | `<x-ui.input>` | Campo de texto com rótulo, dica e erro. Lê sozinho a mensagem que a validação deixou e devolve o que foi digitado no envio anterior. |
| [Textarea](components/textarea.md) | `<x-ui.textarea>` | Campo de texto longo. Mesmo rótulo, dica e erro do input, e cresce com o que é digitado. |
| [Select](components/select.md) | `<x-ui.select>` | Lista de opções. Aceita `options` como mapa, como lista ou como linhas vindas do banco. |
| [Field](components/field.md) | `<x-ui.field>` | O invólucro que o input, o textarea e o select usam por dentro: rótulo, dica e mensagem de erro amarrados ao controle. |
| [Footer](components/footer.md) | `<x-ui.footer>` | Rodapé do site: faixa de chamada, colunas de navegação e contato, e a linha legal. Tudo alimentado pelo `config/goognet-ui.php`. |
| [Image](components/image.md) | `<x-ui.image>` | Imagem responsiva. O plugin `images()` do `vite.config.js` **do site** corta cada jpg/png em 400/800/1200/1600 e em webp; o componente monta o `<picture>` a partir do que existe no disco. |
| [Rating](components/rating.md) | `<x-ui.rating>` | Nota em estrelas. Sem `name` exibe um número; com `name` vira campo de formulário, com hover e seleção só em CSS. |
| [Heading](components/heading.md) | `<x-ui.heading>` | Título. O `level` decide a semântica, o `size` decide o tamanho — os dois são separados de propósito. |
| [Text](components/text.md) | `<x-ui.text>` | Texto de corpo. Rende `<p>`, ou `<span>` com `inline` quando está dentro de uma frase. |
| [Link](components/link.md) | `<x-ui.link>` | Âncora de texto. A cor de repouso é herdada do contexto; a variante pinta só o hover, para o mesmo link servir em fundo claro e escuro. |
| [Brand](components/brand.md) | `<x-ui.brand>` | Logo do site, com nome opcional ao lado. O `logo` é o arquivo que você quer — sem convenção de nome — ou markup pelo slot de mesmo nome. |
| [Cookie consent](components/cookie-consent.md) | `<x-ui.cookie-consent>` | Aviso de cookies. Não bloqueia nada: registra que o visitante foi informado e some. Renderizado no servidor, então quem já aceitou nunca recebe o markup. |
| [Container](components/container.md) | `<x-ui.container>` | Faixa central de conteúdo, com a mesma largura máxima e o mesmo respiro lateral do resto do site. |
| [Breadcrumb](components/breadcrumb.md) | `<x-ui.breadcrumb>` | Trilha de navegação. Emite o JSON-LD de BreadcrumbList junto, para o Google entender a hierarquia. |
| [Pagination](components/pagination.md) | `<x-ui.pagination>` | Navegação entre páginas de um paginador do Laravel. Recebe o próprio `$paginator` e desenha o resumo, as páginas e as setas. |
| [Menu](components/menu.md) | `<x-ui.menu>` | Navegação principal. No desktop abre dropdown ou megamenu; abaixo de lg vira hambúrguer com gaveta e acordeão. |
| [Megamenu](components/megamenu.md) | `<x-ui.megamenu>` | Painel largo de navegação, com grupos em colunas. Vive dentro do `x-ui.menu` quando um item traz `groups`, e existe solto para quem monta o header à mão. |
| [Navbar](components/navbar.md) | `<x-ui.navbar>` | Cabeçalho do site: barra fixa opcional, faixa de contato acima e esconder-ao-rolar. |
| [Tabs](components/tabs.md) | `<x-ui.tabs>` | Abas em CSS puro, sem JavaScript: radios escondidos guardam o estado e o painel aparece pelo seletor de irmão adjacente. |
| [Accordion](components/accordion.md) | `<x-ui.accordion>` | Sanfona sobre `<details>`/`<summary>`: o navegador já dá semântica de disclosure, Esc, Enter e busca na página. O atalho `faq` emite o JSON-LD de FAQPage. |
| [Modal](components/modal.md) | `<x-ui.modal>` | Diálogo sobre `<dialog>` nativo: foco preso, Esc, fundo inerte e top layer vêm do navegador. O script só roteia os cliques. |
| [Carousel](components/carousel.md) | `<x-ui.carousel>` | Carrossel sobre o Swiper, com lightbox opcional via fslightbox. A configuração vai inteira num `data-carousel` e o script a lê por instância, então várias galerias convivem na mesma página. |
| [Gallery](components/gallery.md) | `<x-ui.gallery>` | Grade de imagens com lightbox opcional. Mesma gramática do carousel — `lightbox` no pai, `source` no item — mas sem trilho: tudo aparece de uma vez. |
| [Map](components/map.md) | `<x-ui.map>` | Mapa incorporado num `<iframe>`. O endereço sai de `goognet-ui.location.map` por padrão, então a página não repete a URL do embed. |
| [Sidebar](components/sidebar.md) | `<x-ui.sidebar>` | Trilho de índice que acompanha a leitura. Ele gruda abaixo da navbar e marca a seção em que a pessoa está enquanto ela rola. |
| [Video](components/video.md) | `<x-ui.video>` | Pôster clicável de um vídeo do YouTube, que abre no lightbox. Nada do YouTube carrega até o clique: a página só busca a imagem de capa. |
| [Video background](components/video-background.md) | `<x-ui.video-background>` | Seção com vídeo de fundo, véu e conteúdo por cima. O plugin `videos()` do `vite.config.js` **do site** corta o master em webm e h264, e o componente aponta para as duas saídas — quem cobra a existência do arquivo é o próprio Vite. |
| [Whatsapp](components/whatsapp.md) | `<x-ui.whatsapp>` | Link para a conversa no WhatsApp. Número e mensagem vêm da configuração global quando não são passados. |
