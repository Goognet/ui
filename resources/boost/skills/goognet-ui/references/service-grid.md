# Grade de serviços

Consulte para compor cards de serviços, produtos ou notícias. Leia as APIs de
[card](../components/card.md), [image](../components/image.md),
[heading](../components/heading.md) e [link](../components/link.md).

A seção recebe `services`, uma lista com `title`, `description`, `image`, `image_alt`,
`route` e `route_parameters`. O nome de rota e seus parâmetros são definidos pela
aplicação; confirme que as rotas e imagens existem. Use os dados reais do projeto.

```blade
@props(['services'])

<section id="services" aria-labelledby="services-title" class="py-16">
    <header>
        <x-ui.container>
            <x-ui.heading id="services-title" level="2" size="xl">Nossos serviços</x-ui.heading>
        </x-ui.container>
    </header>

    <x-ui.container class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($services as $service)
            <article>
                <x-ui.card class="h-full">
                    <x-slot:media>
                        <x-ui.image
                            :src="$service['image']"
                            :alt="$service['image_alt']"
                            sizes="(min-width: 1024px) 33vw, (min-width: 768px) 50vw, 100vw"
                            class="aspect-video w-full object-cover"
                        />
                    </x-slot:media>

                    <x-slot:header>
                        <header>
                            <x-ui.heading level="3" size="lg">{{ $service['title'] }}</x-ui.heading>
                        </header>
                    </x-slot:header>

                    <x-ui.text>{{ $service['description'] }}</x-ui.text>

                    <x-slot:footer>
                        <x-ui.link :href="route($service['route'], $service['route_parameters'])">
                            Conhecer {{ $service['title'] }}
                        </x-ui.link>
                    </x-slot:footer>
                </x-ui.card>
            </article>
        @empty
            <x-ui.text>Nenhum serviço disponível no momento.</x-ui.text>
        @endforelse
    </x-ui.container>
</section>
```

- O card usa seus slots para posicionar mídia, cabeçalho e ação. O `article` organiza
  a unidade de conteúdo e seu `h3`; não substitua essa semântica por um wrapper visual.
- Aqui o card contém um link, por isso não recebe `href`. Para tornar o card inteiro
  clicável, mova o destino para o card e mantenha dentro dele somente conteúdo não interativo.
- Se o projeto pedir navegação entre itens, componha o conteúdo com `carousel` e
  `carousel-slide`. Uma grade solicitada pode continuar sendo grade.
- Confira o pipeline de imagens do site antes de usar arquivos locais. `eager` cabe
  na imagem prioritária da primeira tela, não em todos os itens da lista.
