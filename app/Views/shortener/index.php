<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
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
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-error d-flex align-items-center gap-2 mb-3" role="alert">
                            <i class="bi bi-exclamation-circle flex-shrink-0"></i>
                            <span><?= esc($errors['original_url'] ?? 'URL inválida.') ?></span>
                        </div>
                    <?php endif ?>

                    <!-- Resultado: domínio original + código curto -->
                    <?php if (!empty($shortUrl)): ?>
                        <div class="result-box d-flex align-items-center justify-content-between gap-2 mb-4">
                            <a href="<?= esc($shortUrl) ?>" target="_blank" class="display-url text-truncate">
                                <i class="bi bi-check-circle me-1 text-success"></i>
                                <?= esc($displayDomain ?? '') ?>/<?= esc($shortCode ?? '') ?>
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
<?= $this->endSection() ?>


