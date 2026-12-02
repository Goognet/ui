# Contato e localização

Consulte ao montar uma seção com contatos da empresa e mapa. Leia as APIs de
[link](../components/link.md), [whatsapp](../components/whatsapp.md) e
[map](../components/map.md) antes de adaptar a composição.

Este exemplo usa as chaves do boilerplate Goognet para endereço:
`global.location.address` e `global.location.address_link`. Confirme essas chaves no
site; elas não são fornecidas pelo pacote. Os demais dados vêm de `goognet-ui`.

```blade
<section id="contact" aria-labelledby="contact-title" class="py-16">
    <header>
        <x-ui.container>
            <x-ui.heading id="contact-title" level="2" size="xl">Fale com a equipe</x-ui.heading>
            <x-ui.text class="mt-3">Escolha o canal de atendimento de sua preferência.</x-ui.text>
        </x-ui.container>
    </header>

    <x-ui.container class="mt-8 grid gap-8 lg:grid-cols-2">
        <address class="flex flex-col items-start gap-4 not-italic">
            @if (filled(config('goognet-ui.company.phone')))
                <x-ui.link :href="'tel:' . \Goognet\Ui\Support\Phone::digits(config('goognet-ui.company.phone'))">
                    {{ config('goognet-ui.company.phone') }}
                </x-ui.link>
            @endif

            @if (filled(config('goognet-ui.company.mail')))
                <x-ui.link :href="\Goognet\Ui\Support\Email::url(config('goognet-ui.company.mail'))">
                    {{ config('goognet-ui.company.mail') }}
                </x-ui.link>
            @endif

            @if (filled(config('global.location.address')))
                @if (filled(config('global.location.address_link')))
                    <x-ui.link :href="config('global.location.address_link')" external>
                        {{ config('global.location.address') }}
                    </x-ui.link>
                @else
                    <x-ui.text>{{ config('global.location.address') }}</x-ui.text>
                @endif
            @endif

            @if (filled(config('goognet-ui.whatsapp.number')))
                <x-ui.whatsapp as="button" variant="primary">Conversar pelo WhatsApp</x-ui.whatsapp>
            @endif
        </address>

        <x-ui.map :src="config('goognet-ui.location.map')" />
    </x-ui.container>
</section>
```

- O texto mostrado e o destino do contato usam a mesma configuração. `Phone::digits()`
  prepara o `tel:` e `Email::url()` codifica o `mailto:` sem reimplementar os helpers.
- Para múltiplos contatos, `Phone::companyNumbers()` e `Email::companyAddresses()`
  leem as configurações principal e adicionais, filtram vazios e removem duplicatas.
- O mapa recebe a URL de incorporação configurada. Sem URL, o componente não renderiza
  iframe. Complete a configuração com o dado real, sem inventar localização.
- Ajuste o texto e a disposição ao projeto. Se esta for a abertura da página, confira
  qual seção é responsável pelo único `h1` antes de escolher o `level`.
