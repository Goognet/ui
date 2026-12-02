<?php

declare(strict_types = 1);

namespace Goognet\Ui\Support;

use Illuminate\Support\Str;

/**
 * Builds the Laravel Boost skill from the catalogue, so a site that installs the package gets
 * the component documentation without the package spending every prompt on it.
 *
 * The guideline beside it is written by hand and stays short: it is inlined into the project's
 * CLAUDE.md, so everything in it is paid for on every message, whatever the conversation is
 * about. The pages below are a skill, loaded only when the components come up.
 *
 * Component API documentation comes from `resources/docs/components.php`, the same source the
 * published catalogue renders. Composition references are handwritten beside the generated
 * files. `BoostSkillTest` checks generation, reference links and executable recipes.
 */
final class BoostSkill
{
    public const string DIRECTORY = 'resources/boost/skills/goognet-ui';

    /**
     * Generated files only; handwritten references remain in the skill directory.
     *
     * @return array<string, string>
     */
    public static function files(): array
    {
        $entries = Catalogue::entries();

        $files = ['SKILL.md' => self::index($entries)];

        foreach ($entries as $entry) {
            $files['components/' . $entry['name'] . '.md'] = self::page($entry);
        }

        return $files;
    }

    /**
     * @param  list<array<string, mixed>>  $entries
     */
    private static function index(array $entries): string
    {
        $rows = array_map(
            fn (array $entry): string => '| [' . $entry['title'] . '](components/' . $entry['name'] . '.md) | `<x-ui.' . $entry['name'] . '>` | ' . self::plain((string) $entry['description']) . ' |',
            $entries,
        );

        return <<<MARKDOWN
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
            MARKDOWN . "\n" . implode("\n", $rows) . "\n";
    }

    /**
     * @param  array<string, mixed>  $entry
     */
    private static function page(array $entry): string
    {
        $sections = [
            '# ' . $entry['title'] . ' — `<x-ui.' . $entry['name'] . '>`',
            self::plain((string) $entry['description']),
            self::props($entry),
            self::examples($entry),
            self::notes($entry),
        ];

        return implode("\n\n", array_filter($sections, fn (string $section): bool => $section !== '')) . "\n";
    }

    /**
     * @param  array<string, mixed>  $entry
     */
    private static function props(array $entry): string
    {
        /** @var list<string> $sources */
        $sources = $entry['sources'];

        $blocks = [];

        foreach ($sources as $source) {
            $props = ComponentProps::of($source);

            if ($props === []) {
                continue;
            }

            $options = ComponentProps::options($source);

            $rows = array_map(
                fn (array $prop): string => '| `' . $prop['name'] . ($prop['aware'] ? '` *(herdada do pai)*' : '`')
                    . ' | ' . ($prop['default'] === null ? '—' : '`' . $prop['default'] . '`')
                    . ' | ' . self::accepts($prop['name'], $options) . ' |',
                $props,
            );

            $heading = count($sources) > 1 ? '### Props de `<x-ui.' . $source . '>`' : '## Props';

            $blocks[] = $heading . "\n\n| Prop | Padrão | Aceita |\n| --- | --- | --- |\n" . implode("\n", $rows);
        }

        return implode("\n\n", $blocks);
    }

    /**
     * The names a prop accepts, when the component enumerates them. Anything else is left blank
     * rather than guessed — the examples below the table show the shape.
     *
     * @param  array{variants: list<string>, sizes: list<string>}  $options
     */
    private static function accepts(string $prop, array $options): string
    {
        $names = match ($prop) {
            'variant' => $options['variants'],
            'size'    => $options['sizes'],
            default   => [],
        };

        return $names === [] ? '' : '`' . implode('`, `', $names) . '`';
    }

    /**
     * @param  array<string, mixed>  $entry
     */
    private static function examples(array $entry): string
    {
        /** @var list<array<string, mixed>> $examples */
        $examples = $entry['examples'];

        /**
         * The code is written with the default `x-ui.` prefix and stays that way. `Catalogue::code()`
         * rewrites it to whatever the site configured, which is right for a page rendered inside a
         * site and wrong here: this is generated once, in the package, for every site at once.
         */
        $blocks = array_map(
            fn (array $example): string => '### ' . $example['title'] . "\n\n```blade\n" . trim((string) $example['code']) . "\n```",
            $examples,
        );

        return $blocks === [] ? '' : "## Exemplos\n\n" . implode("\n\n", $blocks);
    }

    /**
     * @param  array<string, mixed>  $entry
     */
    private static function notes(array $entry): string
    {
        /** @var list<string> $notes */
        $notes = $entry['notes'] ?? [];

        if ($notes === []) {
            return '';
        }

        $items = array_map(fn (string $note): string => '- ' . self::plain($note), $notes);

        return "## Notas\n\n" . implode("\n", $items);
    }

    /**
     * The catalogue prose is HTML, because it is rendered into a web page. A skill is read as
     * markdown, so the tags that carry meaning are translated and the rest is dropped.
     */
    private static function plain(string $html): string
    {
        $markdown = preg_replace(
            ['~</?code>~', '~<strong>(.*?)</strong>~s', '~<em>(.*?)</em>~s'],
            ['`', '**$1**', '*$1*'],
            $html,
        ) ?? $html;

        return Str::squish(html_entity_decode(strip_tags($markdown), ENT_QUOTES | ENT_HTML5));
    }
}
