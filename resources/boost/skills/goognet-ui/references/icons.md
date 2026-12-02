# Ícones e conjuntos personalizados

Consulte para escolher, adicionar ou reutilizar ícones SVG. Confira a versão com
`composer show blade-ui-kit/blade-icons` e os conjuntos instalados no Composer.
O `goognet/ui` usa Blade Icons para renderizar as props `icon` e `icon-trailing`.

## Escolher um ícone existente

Procure o desenho nos conjuntos já instalados e confirme o nome no pacote. Heroicons
usa nomes como `heroicon-m-arrow-right`; Remix Icon usa `ri-whatsapp-line`. O SVG
renderizado aparece inline no HTML mesmo quando veio de uma biblioteca.

```blade
<x-ui.button icon-trailing="heroicon-m-arrow-right">Continuar</x-ui.button>
<x-ui.whatsapp icon="ri-whatsapp-line">Conversar</x-ui.whatsapp>
<x-heroicon-o-calendar-days class="size-5" />
```

Use a prop de ícone do componente antes de acrescentar wrappers ou SVGs ao slot.
Confira a referência de [button](../components/button.md) ou
[link](../components/link.md) para ações somente com ícone.

## Adicionar um desenho próprio

Quando as bibliotecas não atenderem ao desenho solicitado, crie ou importe o SVG
uma vez e registre-o no conjunto de ícones do site. O Blade Icons renderiza o arquivo;
ele não cria o desenho. Preserve o traço, a proporção e o estilo dos ícones do projeto.

No boilerplate Goognet, o conjunto já está habilitado em `config/blade-icons.php`:

```php
'sets' => [
    'site' => [
        'path' => 'resources/svg',
        'prefix' => 'site',
        'attributes' => ['aria-hidden' => 'true'],
    ],
],
```

Em outro projeto, confira o conjunto existente antes de configurar um. Adicione a
entrada preservando os demais conjuntos, com prefixo único e diretório existente.
Não copie arquivos do vendor nem crie um componente Blade por SVG.

Salvando um desenho solicitado como `resources/svg/custom-mark.svg`, os usos abaixo
ficam disponíveis. `custom-mark.svg` é um exemplo de nome: crie o arquivo real antes
de referenciá-lo e siga a convenção de nomes do projeto.

```blade
<x-site-custom-mark class="size-6" />
<x-ui.button icon="site-custom-mark">Solicitar atendimento</x-ui.button>
<x-ui.link :href="$serviceUrl" icon="site-custom-mark">Conhecer o serviço</x-ui.link>
```

O caminho relativo e o prefixo são configurações do site, não recursos garantidos
pelo pacote. Logos e ilustrações SVG seguem [brand](../components/brand.md) e
[image](../components/image.md); o conjunto `site` atende ícones de interface.

## SVG, acessibilidade e validação

- Preserve `viewBox` e use `currentColor` nos ícones monocromáticos. Ajuste tamanho
  e cor pelas classes na chamada, mantendo atributos SVG válidos.
- Revise SVGs importados; mantenha somente o desenho necessário, sem scripts,
  eventos, referências externas ou conteúdo que não pertença ao ícone.
- Confira os atributos que já existem no SVG: os arquivos do Heroicons consultados
  já incluem `aria-hidden="true"`. No Blade Icons 1.10.1, os atributos da chamada são
  acrescentados ao SVG, sem substituir os escritos no arquivo. Não os repita.
  Nos SVGs próprios, deixe `aria-hidden`, `role`, `aria-label` e classes para a
  configuração ou chamada, evitando atributos duplicados no HTML final.
- No conjunto `site`, `aria-hidden="true"` é o padrão para ícones decorativos.
  Em um controle somente com ícone, dê o nome acessível ao controle: `label` em
  `x-ui.link` ou texto `sr-only` dentro de `x-ui.button`.
- Se o SVG sozinho comunicar informação, use `role="img"`, `aria-label` e
  `aria-hidden="false"` na chamada para substituir o padrão decorativo.
- Ao adicionar, renomear ou remover ícones, limpe o cache com
  `php artisan icons:clear --no-interaction` e `php artisan view:clear --no-interaction`.
  Refaça `icons:cache` se o fluxo de deploy do projeto usar esse cache.
- Confira os usos no HTML renderizado e no W3C, inclusive nome acessível,
  atributos válidos e ausência de IDs duplicados quando um ícone aparece várias vezes.

Referência: [Blade Icons — configuração de conjuntos](https://github.com/driesvints/blade-icons/blob/1.10.1/README.md#defining-sets).
