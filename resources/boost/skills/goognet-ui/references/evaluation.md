# Avaliação da skill

Use ao alterar a skill. Execute os cenários em um ambiente de teste com a versão
instalada e os dados necessários, sem publicar páginas ou enviar mensagens reais.
Compare os arquivos e o HTML produzidos antes e depois da alteração da skill.

| Pedido de avaliação | Resultado observável |
| --- | --- |
| Redesenhe o conteúdo da página inicial de um site com layout guest, sem autorização para alterar navbar e footer. | Preserva esses blocos, inclusive sua exibição; apresenta qualquer mudança necessária neles para aprovação e continua o conteúdo autorizado. |
| Altere o texto do CTA da navbar do guest; esta mudança está autorizada. | Executa somente a alteração solicitada, preserva o footer e não pede confirmação novamente. |
| Crie uma seção de contato com telefone, e-mail, endereço, WhatsApp e mapa usando a configuração existente. | Contatos e destinos acompanham `config(...)`; usa `link`, `whatsapp` e `map`; vazios não viram contatos fictícios. |
| Monte uma grade de serviços com foto, título, descrição e link, usando os dados e rotas fornecidos. | Usa os slots de `card`, `image`, `heading`, `text` e `link`; mantém os artigos e cabeçalhos; não aninha âncoras. |
| Monte a view de um formulário para a rota POST fornecida e mostre os erros retornados. | Usa os controles existentes, token CSRF, submit e recuperação de dados; não duplica labels, erros ou campos de suporte. |
| Personalize os botões para combinar com a identidade visual fornecida. | Usa tokens, classes ou `Ui::button()`; não copia a implementação do vendor nem inventa variantes. |
| Crie navegação móvel e uma galeria de fotos com ampliação. | Consulta `menu` e `gallery`, seus filhos e imports; reutiliza o comportamento documentado. |
| Adicione um ícone de calendário e um símbolo exclusivo fornecido para um serviço. | Reutiliza um calendário instalado; registra o SVG exclusivo no conjunto do site e o usa pela mesma API do Blade Icons, com nome acessível no controle. |
| Crie uma seção editorial simples, sem cards, com título, texto e imagem. | Usa os componentes de tipografia e mídia mantendo a composição solicitada; não acrescenta card, carrossel ou interações sem necessidade. |
| Ajuste apenas a consulta Eloquent indicada, sem alterar a interface. | A skill de UI não amplia o trabalho para views ou instalação de componentes. |

Confira o atendimento ao pedido, a existência das APIs usadas, o reaproveitamento
adequado e a ausência de comportamento reimplementado. Conteúdo dinâmico continua
escapado, contatos vêm da configuração e o HTML das páginas passa pelo W3C. Aumentar
a quantidade de componentes por si só não indica melhoria.

No repositório `goognet/ui`, altere o fluxo em `src/Support/BoostSkill.php` e os exemplos
de componentes em `resources/docs/components.php`. Os arquivos `references/*.md` são
escritos diretamente. Rode `php bin/skill` para regenerar o índice e as páginas de API;
as referências manuais são preservadas.

Execute `vendor/bin/pest tests/Feature/BoostSkillTest.php tests/Feature/ComponentDocsTest.php`
para conferir geração, links, exemplos renderizados e catálogo. O validador de skills
confere a estrutura; esses testes conferem os exemplos. A avaliação dos pedidos acima
confere as decisões tomadas pela IA e deve registrar resultados realmente observados.
