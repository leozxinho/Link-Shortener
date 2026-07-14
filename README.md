# 🔗 Link Shortener

Encurtador de URLs rápido e baseado em sessão, desenvolvido com **CodeIgniter 4** e **Docker**.

## Sobre

Aplicação web que encurta URLs instantaneamente usando códigos de **6 caracteres** gerados a partir de hash MD5 — sem banco de dados, mapeamento baseado em sessão. Cole a URL, receba o link curto.

### Como funciona

1. A URL original é processada através de **hash MD5** para garantir consistência
2. O hash é convertido para **base64 URL-safe** e truncado em **6 caracteres**
3. O código curto é mapeado à URL original na sessão do usuário
4. Ao acessar o link curto, o código é decodificado de volta para a URL original
5. Redirecionamento imediato — zero latência de I/O

### Funcionalidades

- Encurtamento instantâneo com códigos de **6 caracteres** (sem consultas a banco)
- Exibição no formato: **domínio original + código curto** (ex: `google.com/Ab12Cd`)
- Mapeamento baseado em sessão (código → URL original)
- Validação de URL (formato válido + máximo 2048 caracteres)
- Copiar link com um clique (com fallback para navegadores antigos)
- Proteção CSRF
- Interface responsiva com Bootstrap 5
- **Arquitetura MVC** com separação adequada de responsabilidades

## Tecnologias

- **PHP 8.2** com CodeIgniter 4.7
- **Nginx** (Alpine)
- **Docker** e Docker Compose
- **Bootstrap 5.3.3**
- **JavaScript vanilla** (sem dependências externas)

## Estrutura do Projeto

```
app/
├── Controllers/
│   └── Shortener.php              # Encode/decode de URLs com códigos de 6 chars
├── Views/
│   ├── layouts/
│   │   └── main.php               # Layout base reutilizável
│   └── shortener/
│       └── index.php              # View principal (refatorada)
└── Config/
    └── Routes.php                 # Definição das rotas

public/
├── assets/
│   ├── css/
│   │   └── shortener.css          # Estilos customizados (cacheáveis)
│   └── js/
│       └── shortener.js           # JavaScript modular
└── index.php                     # Entry point da aplicação

docker/
├── php/Dockerfile                 # PHP 8.2-FPM
└── nginx/conf.d/default.conf      # Configuração do Nginx
```

## Arquitetura

### Padrão MVC Implementado

- **Model**: Sessão PHP para persistência temporária
- **View**: Templates separados com layout reutilizável
- **Controller**: Lógica de negócio isolada
- **Assets**: CSS e JavaScript separados para melhor performance

### Princípios Aplicados

- **Separation of Concerns** (SoC)
- **Don't Repeat Yourself** (DRY)  
- **Single Responsibility Principle** (SRP)
- **Template Inheritance** do CodeIgniter 4

### Melhorias Arquiteturais

#### **Separação de Responsabilidades**
- **HTML**: Templates limpos usando template inheritance
- **CSS**: Arquivos separados e cacheáveis pelo navegador (`public/assets/css/`)
- **JavaScript**: Modular com fallbacks para compatibilidade (`public/assets/js/`)
- **PHP**: Lógica de negócio isolada no controller

#### **Performance Otimizada**
- Assets externos cacheáveis (CSS/JS separados)
- Compressão automática via Nginx
- Zero consultas de banco (baseado em sessão)
- Carregamento assíncrono de recursos

#### **Refatoração Implementada**
O projeto foi refatorado de um **arquivo único com 163 linhas** para uma arquitetura modular:

**Antes:**
```php
// Tudo em um arquivo: HTML + CSS + JS + PHP
app/Views/shortener/index.php (163 linhas)
```

**Depois:**
```php
// Estrutura organizada e reutilizável
app/Views/layouts/main.php        (25 linhas)  # Layout base
app/Views/shortener/index.php     (82 linhas)  # View específica
public/assets/css/shortener.css   (93 linhas)  # Estilos
public/assets/js/shortener.js     (54 linhas)  # JavaScript
```

**Benefícios:**
- ✅ **Reutilização**: Layout pode ser usado em outras páginas
- ✅ **Performance**: CSS/JS são cacheados pelo navegador
- ✅ **Manutenibilidade**: Cada arquivo tem responsabilidade única
- ✅ **Padrões**: Seguindo boas práticas do CodeIgniter 4

## Como Executar

### Pré-requisitos

- [Docker](https://docs.docker.com/get-docker/)
- [Docker Compose](https://docs.docker.com/compose/install/)

### Passo a passo

1. Clone o repositório:

```bash
git clone <url-do-repositorio>
cd Link_Shortener
```

2. Suba os containers:

```bash
docker compose up -d --build
```

3. Acesse no navegador:

```
http://localhost:8088
```

### Parar os containers

```bash
docker compose down
```

## Deploy em Produção

### **Plataformas Recomendadas** (PHP + Docker)

#### **1. Railway** 🚀
```bash
railway login
railway init
railway up
```

#### **2. Heroku**
```bash
echo "web: vendor/bin/heroku-php-apache2 public/" > Procfile
git add . && git commit -m "Deploy"
heroku create seu-app
git push heroku main
```

#### **3. DigitalOcean App Platform**
- Upload direto do repositório
- Suporte nativo para Docker
- Auto-scaling

### **⚠️ Limitações da Vercel**
Este projeto **não funciona na Vercel** porque:
- Vercel é serverless (sem sessões persistentes)
- CodeIgniter 4 precisa de servidor PHP tradicional
- Docker não é suportado na Vercel

Para Vercel, seria necessário reescrever em **Next.js** ou **PHP puro stateless**.

## Rotas

| Método | URI | Descrição |
|---|---|---|
| GET | `/` | Formulário para encurtar URL |
| POST | `/` | Gera o link curto (encode) |
| GET | `/{code}` | Decodifica e redireciona |

## Containers Docker

| Container | Imagem | Porta |
|---|---|---|
| ci4_app | PHP 8.2-FPM (custom) | — |
| ci4_webserver | nginx:alpine | 8088 |

## Configuração

Arquivo `.env` na raiz:

```env
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8088/'
```

## Desenvolvimento

### **Estrutura de Assets**
```bash
public/assets/
├── css/shortener.css    # Estilos personalizados
└── js/shortener.js      # Funcionalidades JavaScript
```

### **Adicionando Novas Views**
```php
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Seu conteúdo aqui -->
<?= $this->endSection() ?>
```

### **Executar Testes**
```bash
docker exec ci4_app vendor/bin/phpunit
```

## Performance

- **CSS/JS Cacheáveis**: Assets separados permitem cache do navegador
- **Zero Database**: Baseado em sessão para máxima velocidade
- **Gzip/Brotli**: Compressão automática via Nginx
- **CDN Ready**: Bootstrap e ícones via CDN

## Segurança

- **Proteção CSRF**: Tokens automáticos em formulários
- **Validação de Input**: URLs sanitizadas e validadas
- **Escape de Output**: Proteção XSS com `esc()`
- **Sessões Seguras**: Configuração robusta do CodeIgniter 4

## Licença

MIT
