# Formulário de contato

Consulte para compor campos com envio e mensagens. Leia as APIs de
[input](../components/input.md), [select](../components/select.md),
[textarea](../components/textarea.md), [button](../components/button.md) e
[alert](../components/alert.md).

A seção recebe `action`, gerado por `route()` para uma rota POST existente, e
`subjects`, um mapa de valor para rótulo. Alinhe os nomes dos campos ao contrato do
backend. Este exemplo demonstra a view; processamento, validação e envio da mensagem
precisam existir na aplicação para o formulário funcionar.

```blade
@props(['action', 'subjects'])

<section id="contact-form" aria-labelledby="contact-form-title" class="py-16">
    <header>
        <x-ui.container>
            <x-ui.heading id="contact-form-title" level="2" size="xl">Envie sua mensagem</x-ui.heading>
        </x-ui.container>
    </header>

    <x-ui.container class="mt-8">
        <form method="POST" action="{{ $action }}" class="grid gap-6">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">

            @if (session('status'))
                <x-ui.alert live>{{ session('status') }}</x-ui.alert>
            @endif

            <div class="grid gap-6 md:grid-cols-2">
                <x-ui.input name="name" label="Nome" autocomplete="name" required />
                <x-ui.input name="email" type="email" label="E-mail" autocomplete="email" required />
            </div>

            <x-ui.select name="subject" label="Assunto" :options="$subjects" placeholder="Selecione um assunto" required />
            <x-ui.textarea name="message" label="Mensagem" rows="5" required />

            <x-ui.button type="submit" variant="primary" class="justify-self-start">Enviar mensagem</x-ui.button>
        </form>
    </x-ui.container>
</section>
```

- Os controles já compõem `field`, leem os erros e recuperam os dados anteriores.
  Use `label`, `hint` e `error` do controle; não acrescente um segundo label ou field.
- `form` e o campo oculto de CSRF fazem parte da estrutura nativa. Não existe
  `x-ui.form` no catálogo. O `button` precisa de `type="submit"` para enviar.
- Na versão de Laravel verificada, `@csrf` acrescenta `autocomplete="off"` ao campo
  oculto, o que reprova no W3C. O exemplo mantém o mesmo token com `csrf_token()` e
  escreve o campo nativo sem esse atributo; a proteção CSRF continua ativa.
- Inclua `checkbox`, `radio`, máscaras e outros recursos quando o formulário pedir.
  Máscaras dependem dos imports e pacotes indicados na documentação do componente.
- Confira o formulário vazio, o retorno com erros e o sucesso. Dados digitados pelo
  visitante vêm da requisição; o e-mail destinatário da empresa vem de `config(...)`.
