<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Link Shortener</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .shortener-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 1.25rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        }

        .brand-title {
            font-weight: 700;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-shorten {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.75rem;
            border-radius: 0.75rem;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn-shorten:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            color: #fff;
        }

        .result-box {
            background: #f0f4ff;
            border: 1px solid #d4deff;
            border-radius: 0.75rem;
            padding: 1rem 1.25rem;
        }

        .result-box a {
            color: #667eea;
            font-weight: 600;
            text-decoration: none;
            word-break: break-all;
        }

        .result-box a:hover {
            text-decoration: underline;
        }

        .btn-copy {
            border-color: #667eea;
            color: #667eea;
            font-weight: 500;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }

        .btn-copy:hover {
            background: #667eea;
            color: #fff;
        }

        .alert-error {
            background: #fff0f0;
            border: 1px solid #ffd4d4;
            color: #c0392b;
            border-radius: 0.75rem;
        }

        .subtitle {
            color: #6c757d;
            font-size: 0.95rem;
        }

        .display-url {
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-11 col-sm-8 col-md-6 col-lg-5">

            <div class="card shortener-card">
                <div class="card-body p-4 p-md-5">

                    <!-- Cabeçalho -->
                    <div class="text-center mb-4">
                        <div class="mb-3">
                            <i class="bi bi-link-45deg" style="font-size: 2.5rem; color: #667eea;"></i>
                        </div>
                        <h1 class="brand-title h3 mb-2">Link Shortener</h1>
                        <p class="subtitle mb-0">Cole sua URL longa e receba um link curto instantaneamente.</p>
                    </div>

                    <!-- Erro de validação -->
                    <?php if (! empty($errors)) : ?>
                        <div class="alert alert-error d-flex align-items-center gap-2 mb-3" role="alert">
                            <i class="bi bi-exclamation-circle flex-shrink-0"></i>
                            <span><?= esc($errors['original_url'] ?? 'URL inválida.') ?></span>
                        </div>
                    <?php endif ?>

                    <!-- Resultado: domínio original + código curto -->
                    <?php if (! empty($shortUrl)) : ?>
                        <div class="result-box d-flex align-items-center justify-content-between gap-2 mb-4">
                            <a href="<?= esc($shortUrl) ?>" target="_blank" class="display-url text-truncate">
                                <i class="bi bi-check-circle me-1 text-success"></i><?= esc($displayDomain ?? '') ?>/<?= esc($shortCode ?? '') ?>
                            </a>
                            <button
                                type="button"
                                class="btn btn-sm btn-copy flex-shrink-0"
                                onclick="copyLink(this)"
                                data-url="<?= esc($shortUrl) ?>"
                            >
                                <i class="bi bi-clipboard me-1"></i>Copiar
                            </button>
                        </div>
                    <?php endif ?>

                    <!-- Formulário -->
                    <form action="/" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="bi bi-globe2 text-muted"></i>
                                </span>
                                <input
                                    type="url"
                                    id="original_url"
                                    name="original_url"
                                    class="form-control border-start-0"
                                    placeholder="https://exemplo.com/link-longo..."
                                    aria-label="URL para encurtar"
                                    required
                                >
                            </div>
                        </div>
                        <button type="submit" class="btn btn-shorten w-100 btn-lg">
                            <i class="bi bi-lightning-charge me-1"></i>Encurtar
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <small class="text-muted">
                            <i class="bi bi-shield-check me-1"></i>Rápido, seguro e sem cadastro.
                        </small>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function copyLink(btn) {
        const url = btn.getAttribute('data-url');
        navigator.clipboard.writeText(url).then(() => {
            btn.innerHTML = '<i class="bi bi-check2 me-1"></i>Copiado!';
            btn.classList.add('btn-success');
            btn.classList.remove('btn-copy');
            setTimeout(() => {
                btn.innerHTML = '<i class="bi bi-clipboard me-1"></i>Copiar';
                btn.classList.remove('btn-success');
                btn.classList.add('btn-copy');
            }, 2000);
        });
    }
</script>

</body>
</html>
