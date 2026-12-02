# Navbar — `<x-ui.navbar>`

Cabeçalho do site: barra fixa opcional, faixa de contato acima e esconder-ao-rolar.

## Props

| Prop | Padrão | Aceita |
| --- | --- | --- |
| `position` | `null` |  |
| `auto-hide` | `false` |  |
| `border` | `true` |  |

## Exemplos

### Com faixa de informação e auto-hide

```blade
<x-ui.navbar class="bg-white" auto-hide>
    <x-slot:info class="bg-primary text-primary-contrast">
        <div class="flex items-center gap-6">
            @if (filled(config('goognet-ui.company.phone')))
                <x-ui.link :href="'tel:' . \Goognet\Ui\Support\Phone::digits(config('goognet-ui.company.phone'))" icon="heroicon-m-phone" variant="neutral">
                    {{ config('goognet-ui.company.phone') }}
                </x-ui.link>
            @endif
        </div>

        <div class="flex items-center gap-4">
            @if (filled(config('goognet-ui.social.instagram')))
                <x-ui.link :href="config('goognet-ui.social.instagram')" icon="ri-instagram-line" label="Instagram" variant="neutral" external />
            @endif
        </div>
    </x-slot>

    <x-ui.brand :href="url('/')" class="h-8 w-auto" />

    <x-ui.menu :items="[
        ['label' => 'Início', 'url' => '/'],
        ['label' => 'Contato', 'url' => '/contato'],
    ]" />
</x-ui.navbar>
```

### Estática e sem régua

```blade
<x-ui.navbar position="static" :border="false" class="bg-neutral-50">
    <x-ui.brand class="h-7 w-auto" />

    <x-ui.menu :items="[['label' => 'Início', 'url' => '/']]" />
</x-ui.navbar>
```

## Notas

- A cor vem por classe Tailwind no ponto de uso (`class="bg-neutral-900"`), nunca por token. O `bg-white` padrão sai quando você passa a sua.
- A faixa `info` é `hidden md:block` — não existe no mobile, igual à referência que o componente copia. A altura mínima é de 48px e cresce com o conteúdo; use `flex-wrap` no conteúdo do slot para acomodar vários telefones.
- O esconder usa `-top-full`, então funciona com ou sem faixa. O script ressincroniza quando a barra de URL do mobile redimensiona a viewport.
