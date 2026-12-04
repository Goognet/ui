<?php

declare(strict_types = 1);

use Goognet\Ui\Ui;

beforeEach(function (): void {
    config()->set('goognet-ui.company.name', 'Empresa Exemplo');
    config()->set('goognet-ui.company.mail', 'contato@exemplo.com.br');
    config()->set('goognet-ui.company.mails', []);
    config()->set('goognet-ui.company.phone', '(11) 91234-5678');
    config()->set('goognet-ui.company.phones', []);
    config()->set('goognet-ui.agency.name', 'Goognet');
    config()->set('goognet-ui.agency.url', 'https://www.goognet.com.br');
    config()->set('goognet-ui.menu', [['label' => 'Início', 'url' => '/']]);
    config()->set('goognet-ui.social', ['instagram' => '', 'facebook' => '', 'youtube' => '', 'linkedin' => '', 'twitter' => '', 'tiktok' => '']);
});

it('shows the conversion band and hides it on request', function (): void {
    expect((string) $this->blade('<x-ui.footer />'))->toContain('Precisa de um orçamento?')
        ->and((string) $this->blade('<x-ui.footer :callout="false" />'))->not->toContain('Precisa de um orçamento?');
});

it('uses the footer logo without changing the shared company logo', function (?string $configured, ?string $default, ?string $explicit, string $expected): void {
    config([
        'goognet-ui.company.logo'        => 'https://example.com/logo.svg',
        'goognet-ui.company.footer_logo' => $configured,
    ]);

    if ($default !== null) {
        Ui::footer()->defaults(['logo' => $default]);
    }

    $this->blade('<x-ui.footer :logo="$logo" :callout="false" />', ['logo' => $explicit])
        ->assertSee('src="' . $expected . '"', false)
        ->assertDontSee(' logo=', false);

    $this->blade('<x-ui.brand />')
        ->assertSee('src="https://example.com/logo.svg"', false);
})->with([
    'shared logo fallback'             => [null, null, null, 'https://example.com/logo.svg'],
    'empty footer setting'             => ['', null, null, 'https://example.com/logo.svg'],
    'configured footer logo'           => ['https://example.com/logo-rodape.svg', null, null, 'https://example.com/logo-rodape.svg'],
    'customized footer default'        => ['https://example.com/config.svg', 'https://example.com/default.svg', null, 'https://example.com/default.svg'],
    'explicit logo overrides defaults' => ['https://example.com/config.svg', 'https://example.com/default.svg', 'https://example.com/explicit.svg', 'https://example.com/explicit.svg'],
]);

it('keeps unsafe footer logos out of image sources', function (): void {
    config()->set('goognet-ui.company.footer_logo', 'javascript:alert(1)');

    $this->blade('<x-ui.footer :callout="false" />')
        ->assertSee('Empresa Exemplo')
        ->assertDontSee('javascript:', false);
});

it('renders the band action as one anchor, styled by the button component', function (): void {
    /**
     * Interactive content inside `<a>` is invalid HTML, so this cannot be a `<button>` in a
     * link. It used to be an anchor wearing 27 hand-copied button classes; now `x-ui.button`
     * renders the anchor itself and the styling has one owner.
     */
    $rendered = (string) $this->blade('<x-ui.footer />');

    expect($rendered)->toMatch('/<a(?=[^>]*wa\.me)(?=[^>]*class="[^"]*bg-primary)[^>]*>/')
        ->and($rendered)->not->toMatch('/<a\b[^>]*>(?:(?!<\/a>).)*<button/s');
});

it('lists only the networks that are configured', function (): void {
    expect((string) $this->blade('<x-ui.footer />'))->not->toContain('instagram.com');

    config()->set('goognet-ui.social.instagram', 'https://instagram.com/exemplo');

    $rendered = (string) $this->blade('<x-ui.footer />');

    expect($rendered)->toContain('https://instagram.com/exemplo')
        ->and($rendered)->not->toContain('facebook.com');
});

it('takes the navigation from the shared menu', function (): void {
    config()->set('goognet-ui.menu', [
        ['label' => 'Serviços', 'url' => '/servicos'],
        ['label' => 'Sem link', 'children' => [['label' => 'Filho', 'url' => '/filho']]],
    ]);

    $rendered = (string) $this->blade('<x-ui.footer />');

    /** A dropdown parent has no url of its own, so it is not a footer link. */
    expect($rendered)->toContain('/servicos')
        ->and($rendered)->not->toContain('Sem link');
});

it('brings the links nested under a dropdown up into the list', function (): void {
    /**
     * The bar can hide a page behind a dropdown, the footer cannot: a site whose services sat
     * under a `Serviços` parent had them in the bar and nowhere in the footer.
     */
    config()->set('goognet-ui.menu', [
        ['label' => 'Serviços', 'children' => [
            ['label' => 'Manutenção', 'url' => '/manutencao'],
            ['label' => 'Automação', 'url' => '/automacao'],
        ]],
        ['label' => 'Institucional', 'groups' => [
            ['label' => 'A empresa', 'children' => [
                ['label' => 'Sobre nós', 'url' => '/sobre-nos'],
            ]],
        ]],
    ]);

    expect((string) $this->blade('<x-ui.footer />'))
        ->toContain('/manutencao')
        ->toContain('/automacao')
        ->toContain('/sobre-nos');
});

it('uses a dedicated footer menu without changing the main navigation', function (): void {
    config([
        'goognet-ui.menu' => [
            ['label' => 'Serviços', 'url' => '/servicos', 'children' => [
                ['label' => 'Manutenção', 'url' => '/manutencao'],
            ]],
        ],
        'goognet-ui.footer.menu' => [
            ['label' => 'Serviços', 'url' => '/servicos'],
        ],
    ]);

    $this->blade('<x-ui.footer />')
        ->assertSee('href="/servicos"', false)
        ->assertDontSee('href="/manutencao"', false);

    $this->blade('<x-ui.menu />')
        ->assertSee('href="/manutencao"', false);
});

it('omits footer navigation when its dedicated menu is empty', function (): void {
    config(['goognet-ui.footer.menu' => []]);

    $this->blade('<x-ui.footer />')
        ->assertDontSee('<nav', false)
        ->assertSee('href="' . route('privacy') . '"', false);
});

it('lists a url reached twice only once', function (): void {
    /** Flattening puts a parent and its "see all" child on the same address. */
    config()->set('goognet-ui.menu', [
        ['label' => 'Serviços', 'url' => '/servicos', 'children' => [
            ['label' => 'Todos os serviços', 'url' => '/servicos'],
        ]],
    ]);

    expect(substr_count((string) $this->blade('<x-ui.footer />'), '"/servicos"'))->toBe(1);
});

it('links the policy only when the route exists', function (): void {
    expect((string) $this->blade('<x-ui.footer />'))->toContain(route('privacy'));
});

it('signs off with the company and the agency', function (): void {
    $rendered = (string) $this->blade('<x-ui.footer />');

    expect($rendered)->toContain('Empresa Exemplo')
        ->toContain((string) now()->year)
        ->toContain('Goognet');
});

it('drops the contact column when nothing is configured', function (): void {
    config()->set('goognet-ui.company.mail', '');
    config()->set('goognet-ui.company.phone', '');

    expect((string) $this->blade('<x-ui.footer />'))->not->toContain('mailto:');
});

it('renders each company phone as a separate contact link without duplicates', function (): void {
    config()->set('goognet-ui.company.phones', ['11912345678', '(11) 3456-7890', '(21) 98765-4321', '', null]);

    $rendered = (string) $this->blade('<x-ui.footer />');

    expect($rendered)->toContain('href="tel:11912345678"', 'href="tel:1134567890"', 'href="tel:21987654321"')
        ->toContain('(11) 91234-5678', '(11) 3456-7890', '(21) 98765-4321')
        ->and(substr_count($rendered, 'href="tel:'))->toBe(3);
});

it('renders each company email as a separate contact link without duplicates', function (): void {
    config()->set('goognet-ui.company.mails', ['CONTATO@exemplo.com.br', ' vendas@exemplo.com.br ', 'financeiro@exemplo.com.br', '', null]);

    $rendered = (string) $this->blade('<x-ui.footer />');

    expect($rendered)->toContain('href="mailto:contato@exemplo.com.br"', 'href="mailto:vendas@exemplo.com.br"', 'href="mailto:financeiro@exemplo.com.br"')
        ->and(substr_count($rendered, 'href="mailto:'))->toBe(3);
});

it('keeps the contact column when only an additional email is configured', function (): void {
    config(['goognet-ui.company' => ['mails' => ['vendas@exemplo.com.br']]]);

    $this->blade('<x-ui.footer :callout="false" />')
        ->assertSee('Contato')
        ->assertSee('href="mailto:vendas@exemplo.com.br"', false);
});

it('escapes email labels and encodes reserved mailbox characters', function (): void {
    config(['goognet-ui.company' => ['mails' => ['sales&support?team@example.com']]]);

    $this->blade('<x-ui.footer :callout="false" />')
        ->assertSee('sales&amp;support?team@example.com', false)
        ->assertSee('href="mailto:sales%26support%3Fteam@example.com"', false);
});

it('omits the contact column when all configured emails are empty or invalid', function (): void {
    config(['goognet-ui.company' => ['mail' => '', 'mails' => [null, ' ', 'invalid', '<script>alert(1)</script>']]]);

    $this->blade('<x-ui.footer :callout="false" />')
        ->assertDontSee('Contato')
        ->assertDontSee('href="mailto:', false)
        ->assertDontSee('<script>alert(1)</script>', false);
});

it('keeps the contact column when only an additional phone is configured', function (): void {
    config(['goognet-ui.company' => ['phones' => ['(11) 3456-7890']]]);

    $this->blade('<x-ui.footer :callout="false" />')
        ->assertSee('Contato')
        ->assertSee('href="tel:1134567890"', false);
});

it('escapes the display text of additional phones', function (): void {
    config()->set('goognet-ui.company.phones', ['<b>(11) 3456-7890</b>']);

    $this->blade('<x-ui.footer />')
        ->assertSee('<b>(11) 3456-7890</b>')
        ->assertDontSee('<b>(11) 3456-7890</b>', false)
        ->assertSee('href="tel:1134567890"', false);
});

it('omits the contact column when all configured phones are empty', function (): void {
    config(['goognet-ui.company' => ['phone' => '', 'phones' => [null, ' ', '( ) -']]]);

    $this->blade('<x-ui.footer :callout="false" />')
        ->assertDontSee('Contato')
        ->assertDontSee('href="tel:', false);
});

it('links the W3C validator at the page it sits on', function (): void {
    $rendered = (string) $this->get(route('privacy'))->getContent();

    expect($rendered)->toContain('https://validator.w3.org/nu/?doc=' . urlencode(route('privacy')))
        ->toContain('W3C Validator');
});

it('keeps the query string out of the validated URL', function (): void {
    /** A tracking parameter is not part of what gets validated, and would fail the fetch. */
    $rendered = (string) $this->get(route('privacy') . '?utm_source=teste')->getContent();

    expect($rendered)->toContain(urlencode(route('privacy')))
        ->and($rendered)->not->toContain('utm_source%3Dteste');
});

it('marks the seal nofollow so it does not pass ranking', function (): void {
    $rendered = (string) $this->blade('<x-ui.footer />');

    expect($rendered)->toMatch('/<a[^>]*validator\.w3\.org[^>]*rel="nofollow noreferrer noopener"/');
});

it('gives the brand a band of its own, above columns of equal width', function (): void {
    /** As a first column it was 473px holding 280px of content — 233px of dead space. */
    config()->set('goognet-ui.social.instagram', 'https://instagram.com/exemplo');

    $rendered = (string) $this->blade('<x-ui.footer />');

    expect($rendered)->toContain('lg:grid-cols-3')
        ->and(strpos($rendered, 'instagram.com'))->toBeLessThan(strpos($rendered, 'Navegação'));
});

it('never repeats the policy link inside the footer', function (): void {
    /** With the policy in the shared menu it appeared under Navegação and Institucional. */
    config()->set('goognet-ui.menu', [['label' => 'Política de privacidade', 'url' => '/politica-de-privacidade']]);

    $rendered = (string) $this->blade('<x-ui.footer />');

    expect(substr_count($rendered, 'Política de privacidade'))->toBe(1);
});

it('drops a column instead of leaving it empty', function (): void {
    config()->set('goognet-ui.menu', []);

    expect((string) $this->blade('<x-ui.footer />'))->not->toContain('Navegação');
});

it('clears the floating button with room below, not a reserve at the side', function (): void {
    /** The button is 64px at 12px from the corner and the last row is the end of the page.
     *  Reserving width on the right made the bar stop short of the columns above it; the
     *  room goes underneath instead, and the button lands on it. Measured at 1280px: no
     *  overlap, and the last row ends 22px above the button. */
    expect((string) $this->blade('<x-ui.footer />'))->toContain('pb-24')
        ->not->toContain('sm:pe-20');
});

it('splits the legal block into two ruled rows', function (): void {
    $rendered = (string) $this->blade('<x-ui.footer />');

    /** Copyright alone on the first row, seal and credit on the second, each row opening
     *  with its own hairline so the pair does not read as one loose clump. */
    expect(substr_count($rendered, 'border-t border-neutral-100'))->toBe(2)
        ->and(strpos($rendered, 'Todos os direitos reservados'))->toBeLessThan(strpos($rendered, 'W3C Validator'));
});

it('offers a way back to the top of the page', function (): void {
    $rendered = (string) $this->blade('<x-ui.footer />');

    /** The empty fragment scrolls to the top of the document, and `scroll-smooth` on the
     *  html element animates it. No script involved. */
    expect($rendered)->toContain('Voltar ao topo')
        ->toMatch('/<a\b[^>]*href="#"/');
});

it('renders the credit from the config when no slot is given', function (): void {
    config()->set('goognet-ui.agency', ['name' => 'Goognet', 'url' => 'https://goognet.com.br']);

    expect((string) $this->blade('<x-ui.footer />'))
        ->toContain('Desenvolvido por')
        ->toContain('Goognet');
});

it('lets a credit slot replace what the config renders', function (): void {
    config()->set('goognet-ui.agency', ['name' => 'Goognet', 'url' => 'https://goognet.com.br']);

    $blade = <<<'BLADE'
        <x-ui.footer>
            <x-slot:credit>
                <p>Feito em casa</p>
            </x-slot:credit>
        </x-ui.footer>
        BLADE;

    expect((string) $this->blade($blade))->toContain('Feito em casa')
        ->not->toContain('Desenvolvido por');
});

it('drops the credit line when neither the config nor the slot has one', function (): void {
    config()->set('goognet-ui.agency', ['name' => null, 'url' => null]);

    expect((string) $this->blade('<x-ui.footer :validator="false" />'))->not->toContain('Desenvolvido por');
});

it('keeps the validator line when the credit is empty', function (): void {
    config()->set('goognet-ui.agency', ['name' => null, 'url' => null]);

    expect((string) $this->blade('<x-ui.footer />'))->toContain('W3C Validator');
});

it('takes a column of its own from the default slot', function (): void {
    $blade = <<<'BLADE'
        <x-ui.footer>
            <div class="sm:col-span-2">Selo de segurança</div>
        </x-ui.footer>
        BLADE;

    expect((string) $this->blade($blade))->toContain('Selo de segurança')
        ->toContain('sm:col-span-2');
});

it('uses the public contact email without exposing the server mailbox path', function (?string $email): void {
    $environment = $_ENV;
    $server      = $_SERVER;

    try {
        $_ENV['MAIL']          = $_SERVER['MAIL'] = '/var/spool/mail/site';
        $_ENV['CONTACT_EMAIL'] = $_SERVER['CONTACT_EMAIL'] = $email ?? '(null)';
        $configuration         = require __DIR__ . '/../../config/goognet-ui.php';
        config()->set('goognet-ui.company.mail', $configuration['company']['mail']);

        $response = $this->get(route('privacy'))->assertOk()->assertDontSee('/var/spool/mail/site');

        if (filled($email)) {
            $response->assertSee('href="mailto:contato@example.com"', false);
        } else {
            $response->assertDontSee('mailto:', false);
        }
    } finally {
        $_ENV    = $environment;
        $_SERVER = $server;
    }
})->with([
    'configured email' => ['contato@example.com'],
    'empty email'      => [''],
    'null email'       => [null],
]);
