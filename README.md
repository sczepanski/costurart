# Costurart

Site institucional da **Costurart**, loja de cortinas, persianas e acessórios. O cliente navega pelo catálogo e converte o interesse em contato/orçamento via **WhatsApp** — sem carrinho ou checkout. Inclui **painel administrativo** para gerenciar catálogo, orçamentos e mensagens de contato.

## Stack

- **Backend:** Laravel 13 (PHP 8.5)
- **Frontend:** Inertia.js + Vue 3 (`<script setup>`) + Tailwind CSS 4
- **SSR:** Inertia SSR via `resources/js/ssr.js` (Node, para SEO por página)
- **Ícones:** lucide-vue-next
- **Banco de dados:** MySQL 8.4 via Laravel Sail (`compose.yaml`)
- **Anti-spam:** honeypot + Cloudflare Turnstile + rate limit
- **Testes:** PHPUnit 12

## Estrutura do frontend

```
resources/js/
├── app.js                  # bootstrap do Inertia (client)
├── ssr.js                  # entry SSR (vite build --ssr)
├── composables/
│   └── useContact.js       # dados de contato/WhatsApp compartilhados
├── Layouts/
│   ├── SiteLayout.vue      # site: header + footer
│   ├── SiteFooter.vue
│   └── AdminLayout.vue     # admin: sidebar (drawer no mobile) + toasts
├── Components/             # seções e componentes reutilizáveis
└── Pages/
    ├── Home.vue, Produtos/Index.vue, Galeria.vue, Contato.vue,
    │   PoliticaPrivacidade.vue, Errors/NotFound.vue
    └── Admin/              # Login, dashboard, Produtos, Cadastros,
                            # Orcamentos, Mensagens
```

## Catálogo dinâmico

Produtos, categorias, tecidos, cores e ambientes vêm do **banco de dados** (`app/Services/Catalogo.php` + props Inertia), não mais de arrays estáticos. O seeder `CatalogoSeeder` popula o catálogo real da loja — incluindo o mapa tecido→cores em `vincularTecidoCores()`.

Imagens de produto ficam em `produto_imagens`; caminhos quebrados são filtrados e produtos sem foto usam `public/images/placeholder.png`.

## Rotas públicas

| Rota                      | Página                  | Nome          |
| ------------------------- | ----------------------- | ------------- |
| `/`                       | `Home`                  | `home`        |
| `/produtos`               | `Produtos/Index`        | `produtos`    |
| `/galeria`                | `Galeria`               | `galeria`     |
| `/contato`                | `Contato`               | `contato`     |
| `/politica-de-privacidade`| `PoliticaPrivacidade`   | `privacidade` |

Também existem `POST /contato` e `POST /orcamento` (formulários com honeypot + Turnstile + `throttle:5,1`), `robots.txt`, `sitemap.xml` e um fallback 404 (`Errors/NotFound`).

## Painel admin (`/admin`)

Login em `/admin/login`. Funcionalidades:

- **Dashboard** — resumo (produtos, orçamentos por status, mensagens), alerta de pendências, últimos registros
- **Produtos** — CRUD completo com upload de imagens, tecidos, destaques, ambientes e detalhes
- **Cadastros** — CRUD de categorias, tecidos, cores e ambientes
- **Orçamentos** — listagem com filtro/busca, detalhe com itens, troca de status, exportação CSV
- **Mensagens** — listagem expansível, marcação de lida, exclusão
- Layout responsivo (sidebar vira drawer no mobile) e com resumo rápido de pendências no header

## Contato, WhatsApp e formulários

Dados de contato **nunca hardcoded** — `.env` → `config/services.php` → prop `contact` do Inertia:

```env
WHATSAPP_NUMBER=5547999258495        # só números, com DDI+DDD
CONTACT_PHONE="(47) 99925-8495"
CONTACT_EMAIL="contato@loja.com"
CONTACT_ADDRESS="Rua ..., Cidade - UF"
CONTACT_HOURS="Seg–Sex: 08:30–20:00|Sáb: 09:00–17:00"   # separado por |
CONTACT_INSTAGRAM="https://..."
CONTACT_FACEBOOK="https://..."
CONTACT_MAPS="https://..."
TURNSTILE_SITE_KEY=...               # Cloudflare Turnstile
TURNSTILE_SECRET_KEY=...
```

No frontend: `useContact()` → `{ contact, whatsappUrl(message?) }`.

Formulários salvam em `mensagens_contato`/`orcamentos` (+`orcamento_itens`) antes de abrir o WhatsApp, disparam notificação por e-mail (`LEAD_NOTIFICATION_EMAIL`, fallback pro e-mail do admin) e o orçamento tem **rascunho em localStorage** (limpo após envio).

## SEO e SSR

- `SeoHead.vue` por página (title/description/OG/canonical) renderizado via **Inertia SSR** — previews de link funcionam no WhatsApp/Facebook
- JSON-LD da loja no `app.blade.php` (só na home); `robots.txt` e `sitemap.xml` dinâmicos; admin com `noindex`
- Favicon PNG + apple-touch-icon gerados com a fonte Pacifico

## Como rodar

Laravel Sail (Docker): PHP 8.5 + MySQL 8.4, portas `80` (app) e `5173` (Vite).

```bash
# Subir containers (app + mysql)
./vendor/bin/sail up -d

# Preparar o banco (primeira vez)
./vendor/bin/sail artisan migrate --seed

# Frontend dev no host (Node não está no container)
npm run dev

# SSR (opcional localmente; obrigatório pra SEO em produção)
npm run ssr
```

Acesse `http://localhost`. **Atenção:** o bundle SSR não tem hot reload — após mexer em `Pages/`, rode `npm run build` e reinicie `npm run ssr`.

### Comandos úteis

PHP/artisan/composer/pint/testes **dentro do container**:

```bash
./vendor/bin/sail artisan route:list
./vendor/bin/sail artisan test
./vendor/bin/sail pint
./vendor/bin/sail composer require pacote
./vendor/bin/sail down
```

Node **no host**:

```bash
npm run dev       # Vite com HMR
npm run build     # build client + SSR (bootstrap/ssr/ssr.js)
npm run ssr       # servidor SSR na porta 13714
```

Factories existem para todos os models (`database/factories/`) — ex.: `Produto::factory()->has(ProdutoImagem::factory())`.

## Variáveis relevantes do `.env`

```env
APP_PORT=80
VITE_PORT=5173
FORWARD_DB_PORT=3306
INERTIA_SSR_ENABLED=true
INERTIA_SSR_URL=http://host.docker.internal:13714   # container → host
# contato/WhatsApp/Turnstile: ver seções acima
```

## Convenções

- Vue `<script setup>` + Tailwind; cores do tema em `resources/css/app.css` (`primary`, `success`, etc.) — reutilize as classes de UI (`card`, `input`, `btn-primario`, `chip`, `badge`, `nav-link`...) antes de criar novas
- Navegação interna sempre via `<Link>` do Inertia; externos com `target="_blank" rel="noopener noreferrer"`
- Contato/WhatsApp via `useContact()` — nunca hardcoded
- Uploads de admin no disco `public` (`/storage/...`); imagens estáticas em `public/images/`
- Âncoras da home (`#cortinas`, `#persianas`, `#modelos`, `#sobre`) referenciadas como `/#ancora`
- Commits em pt-BR, mensagem curta focada no "porquê"

## Pendências conhecidas

- **Produção**: SMTP real + `queue:work` (e-mail de leads hoje vai pro `log`), chaves reais do Turnstile, `npm run ssr` como serviço permanente, HTTPS
- **Congelado**: notificação por WhatsApp; fotos reais das persianas (placeholder cobre)
- Ideia futura: página individual de produto (`/produtos/{slug}`) para SEO
