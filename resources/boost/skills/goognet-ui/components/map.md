# Map — `<x-ui.map>`

Mapa incorporado num `<iframe>`. O endereço sai de `goognet-ui.location.map` por padrão, então a página não repete a URL do embed.

## Props

| Prop | Padrão | Aceita |
| --- | --- | --- |
| `src` | `null` |  |
| `title` | `null` |  |
| `ratio` | `'video'` |  |
| `eager` | `false` |  |

## Exemplos

### Mapa da configuração

```blade
<x-ui.map :src="config('goognet-ui.location.map')" />
```

### Proporção e título próprios

```blade
<x-ui.map
    :src="config('goognet-ui.location.map')"
    title="Nossa localização"
    ratio="wide"
    class="rounded-xl"
/>
```

### Mapa acima da dobra

```blade
<x-ui.map
    :src="config('goognet-ui.location.map')"
    eager
    ratio="square"
/>
```

### Altura vinda do pai

```blade
<div class="h-64">
    <x-ui.map
        :src="config('goognet-ui.location.map')"
        :ratio="false"
        class="size-full"
    />
</div>
```

## Notas

- O iframe não recebe `sandbox` por padrão. O Google Maps precisa de scripts e da origem real para manter o mapa interativo; combinar `allow-scripts` com `allow-same-origin` gera um aviso no validador W3C, e retirar apenas uma dessas permissões quebra o embed. Uma política explícita pode ser passada pelo atributo `sandbox` quando o provedor a suportar.
- Só abre hosts de `goognet-ui.security.frame_hosts` (Google Maps e OpenStreetMap por padrão) e só em `https`. Um endereço vindo de painel não vira página de outro site dentro do seu.
- Sem `src` ele lê `config('goognet-ui.location.map')`. O pacote mapeia `GOOGNET_UI_MAP_SRC`; o boilerplate Goognet usa `LOCATION_MAP_LINK`. Confira o arquivo de configuração publicado no site e consuma sempre a chave de configuração na view.
- A URL do Google Maps sai do diálogo **Compartilhar → Incorporar um mapa**. Salve a URL de incorporação real na configuração; não construa o parâmetro `pb` à mão nem use a URL comum de navegação como embed.
- Link vazio não renderiza nada. `<iframe src="">` não é quadro vazio: o navegador resolve a string vazia contra o documento atual e carrega a própria página dentro da caixa.
- O `ratio` reserva a altura antes dos tiles chegarem. O embed do Google não tem tamanho intrínseco, então sem proporção a caixa fica com altura zero e empurra a página quando termina de carregar — o layout shift que o Core Web Vitals mede.
- Valores de `ratio`: `video` (padrão), `square`, `wide`, `tall`, qualquer utility `aspect-*`, ou `:ratio="false"` quando o pai já tem altura.
- O `eager` desliga o `loading="lazy"`. Só vale quando o mapa já está na primeira tela — abaixo dela ele antecipa uma requisição de terceiro que talvez ninguém role para ver.
- O `title` é obrigatório em `<iframe>` para o leitor de tela dizer o que há na moldura, e o W3C cobra. Tem padrão, mas vale trocar pelo endereço real.
- `referrerpolicy="no-referrer-when-downgrade"` é o que a documentação do embed do Google pede; o padrão do navegador é mais restrito e corta o caminho que ele usa para resolver o lugar.
- O iframe é de terceiro e só carrega quando entra na viewport, pelo `loading="lazy"`. O `x-ui.cookie-consent` do projeto é informativo e não barra carregamento nenhum — o mapa não passa por ele.
