/**
 * Link Shortener JavaScript Functions
 */

/**
 * Copia o link encurtado para a área de transferência
 * @param {HTMLElement} btn - Botão que foi clicado
 */
function copyLink(btn) {
    const url = btn.getAttribute('data-url');
    
    navigator.clipboard.writeText(url).then(() => {
        // Visual feedback - mostra que foi copiado
        const originalContent = btn.innerHTML;
        btn.innerHTML = '<i class="bi bi-check2 me-1"></i>Copiado!';
        btn.classList.add('btn-success');
        btn.classList.remove('btn-copy');
        
        // Volta ao estado original após 2 segundos
        setTimeout(() => {
            btn.innerHTML = originalContent;
            btn.classList.remove('btn-success');
            btn.classList.add('btn-copy');
        }, 2000);
    }).catch(err => {
        console.error('Erro ao copiar:', err);
        // Fallback para navegadores antigos
        fallbackCopyToClipboard(url);
    });
}

/**
 * Fallback para navegadores que não suportam navigator.clipboard
 * @param {string} text - Texto a ser copiado
 */
function fallbackCopyToClipboard(text) {
    const textArea = document.createElement('textarea');
    textArea.value = text;
    textArea.style.position = 'fixed';
    textArea.style.left = '-999999px';
    textArea.style.top = '-999999px';
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    
    try {
        document.execCommand('copy');
        console.log('URL copiada via fallback');
    } catch (err) {
        console.error('Erro no fallback de cópia:', err);
    }
    
    document.body.removeChild(textArea);
}