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
- Copiar link com um clique
- Proteção CSRF
- Interface responsiva com Bootstrap 5

## Tecnologias

- **PHP 8.2** com CodeIgniter 4.7
- **Nginx** (Alpine)
- **Docker** e Docker Compose
- **Bootstrap 5.3.3**

## Estrutura do Projeto

```
app/
├── Controllers/
│   └── Shortener.php          # Encode/decode de URLs com códigos de 6 chars
├── Views/shortener/
│   └── index.php              # Formulário e exibição do link curto
└── Config/
    └── Routes.php             # Definição das rotas

docker/
├── php/Dockerfile             # PHP 8.2-FPM
└── nginx/conf.d/default.conf  # Configuração do Nginx
```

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
docker-compose up -d --build
```

3. Acesse no navegador:

```
http://localhost:8088
```

### Parar os containers

```bash
docker-compose down
```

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

## Testes

```bash
docker exec ci4_app vendor/bin/phpunit
```

## Licença

MIT
