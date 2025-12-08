/**
 * Configuração dinâmica de URLs para AJAX
 * Detecta automaticamente o caminho base da aplicação
 */

function getBaseUrl() {
    // Obter a URL base do documento
    const baseElement = document.querySelector('base');
    if (baseElement && baseElement.href) {
        return baseElement.href.replace(/\/$/, ''); // Remove trailing slash
    }

    // Alternativa: detectar pelo pathname
    const pathname = window.location.pathname;
    const host = window.location.host;
    
    // Se a aplicação está em /aryloja/, retorna /aryloja
    if (pathname.includes('/aryloja/')) {
        return pathname.substring(0, pathname.indexOf('/aryloja/') + '/aryloja'.length);
    }
    
    // Se está hospedada em domínio como aryloja.com ou www.aryloja.com, retorna '/'
    if (host.includes('aryloja')) {
        return '';
    }
    
    // Por padrão, retorna vazio (raiz)
    return '';
}

// Exportar função para uso global
window.API_BASE_URL = getBaseUrl();

// Função auxiliar para construir URLs de API
window.getApiUrl = function(endpoint) {
    const base = window.API_BASE_URL || '';
    // Remove leading slash se houver
    const cleanEndpoint = endpoint.startsWith('/') ? endpoint.substring(1) : endpoint;
    
    if (base === '') {
        return '/' + cleanEndpoint;
    }
    return base + '/' + cleanEndpoint;
};
