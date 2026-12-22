# Costurart

Site institucional da **Costurart**, loja de cortinas, persianas e acessórios. O cliente navega pelos modelos e categorias e converte o interesse em contato via **WhatsApp**.

## Stack

- **Backend:** Laravel 13 (PHP 8.5)
- **Frontend:** Inertia.js + Vue 3 + Tailwind CSS 4
- **Ícones:** lucide-vue-next
- **Banco de dados:** MySQL via Laravel Sail (`compose.yaml`)
- **Testes:** PHPUnit 12

## Estrutura do frontend

```
resources/js/
├── app.js                  # bootstrap do Inertia
├── composables/
│   └── useContact.js       # acesso aos dados de contato/WhatsApp compartilhados
├── Layouts/
│   ├── SiteLayout.vue      # header (menu desktop/mobile) + footer
│   └── SiteFooter.vue
├── Components/             # seções e componentes reutilizáveis
│   ├── HeroBanner.vue
│   ├── ProductCategorySection.vue
│   ├── ModelsGallery.vue
│   ├── ModelsDescription.vue      # vitrine interativa de modelos (abas + carrossel)
│   ├── CortinasDescription.vue    # dados dos modelos de cortinas
│   ├── PersianasDescription.vue   # dados dos modelos de persianas
│   ├── AcessoriosDescription.vue  # grade de acessórios + modal → WhatsApp
│   └── BaseButton.vue, ImageCarousel.vue, IconCard.vue, ...
└── Pages/
    ├── Home.vue            # landing page
    ├── Produtos/Index.vue  # visão geral das 3 categorias
    ├── Cortinas.vue        # página dedicada
    ├── Persianas.vue       # página dedicada
    └── Acessorios.vue      # página dedicada
```

## Rotas

| Rota          | Página                | Nome        |
| ------------- | --------------------- | ----------- |
| `/`           | `Home`                | `home`      |
| `/produtos`   | `Produtos/Index`      | `produtos`  |
| `/cortinas`   | `Cortinas`            | `cortinas`  |
| `/persianas`  | `Persianas`           | `persianas` |
| `/acessorios` | `Acessorios`          | `acessorios`|

## Contato e WhatsApp

Os dados de contato **não ficam hardcoded** no frontend. Eles são configurados via `.env`:

```env
WHATSAPP_NUMBER=5511999999999   # só números, com DDI+DDD
CONTACT_PHONE="(11) 99999-9999"
CONTACT_EMAIL="contato@costurart.com.br"
CONTACT_ADDRESS="Endereço da loja"
```

O backend (`config/services.php`) expõe esses valores e o middleware `HandleInertiaRequests` compartilha a prop `contact` com todas as páginas:

```php
'contact' => [
    'whatsapp' => 'https://wa.me/5511999999999', // null se não configurado
    'phone'    => '(11) 99999-9999',
    'email'    => 'contato@costurart.com.br',
    'address'  => 'Endereço da loja',
]
```

No frontend, use o composable `useContact()`:

```js
import { useContact } from '../composables/useContact.js';

const { contact, whatsappUrl } = useContact();
// whatsappUrl()           -> 'https://wa.me/...' (ou null)
// whatsappUrl('Olá!')     -> URL já com ?text= codificado
```

## Como rodar

O projeto roda com **Laravel Sail** (Docker): PHP 8.5 + MySQL 8.4, com as portas `80` (app) e `5173` (Vite) expostas.

```bash
# Subir os containers (app + mysql)
./vendor/bin/sail up -d

# Preparar o banco (primeira vez)
./vendor/bin/sail artisan migrate

# Frontend em modo dev (rode no host, fora do container)
npm run dev
```

Acesse `http://localhost` — o Vite faz hot reload via `http://localhost:5173`.

### Comandos úteis

Todo comando artisan/composer/pint/teste roda **dentro do container** via `sail`:

```bash
./vendor/bin/sail artisan route:list
./vendor/bin/sail artisan test
./vendor/bin/sail pint            # formatar PHP
./vendor/bin/sail composer require pacote
./vendor/bin/sail down            # parar os containers
./vendor/bin/sail logs            # logs
```

Comandos de frontend (`npm`/`vite`) rodam **no host**, pois o Node não está na imagem do Sail:

```bash
npm run dev      # servidor Vite com HMR
npm run build    # build de produção em public/build
```

### Variáveis relevantes do `.env`

```env
APP_PORT=80            # porta HTTP do app
VITE_PORT=5173         # porta do Vite
FORWARD_DB_PORT=3306   # porta do MySQL exposta no host
WHATSAPP_NUMBER=...    # ver seção "Contato e WhatsApp"
```

## Convenções

- Componentes Vue em `<script setup>`, estilo Tailwind utilitário
- Cores do tema definidas em `resources/css/app.css` (`primary`, `success`, `danger`, etc.)
- Navegação entre páginas sempre via `<Link>` do Inertia; links externos abrem com `target="_blank" rel="noopener noreferrer"`
- Âncoras da home (`#cortinas`, `#persianas`, `#modelos`, `#sobre`) são referenciadas como `/#ancora`

## Pendências conhecidas

- Conteúdo (modelos, imagens, textos) ainda estático nos componentes — candidato a migrar para banco de dados
- Algumas imagens de persianas referenciadas em `PersianasDescription.vue` ainda não existem em `public/images/modelos/`
- Sem formulário de orçamento — conversão hoje é 100% via WhatsApp
- Sem SEO por página (title/meta) e sem painel administrativo
