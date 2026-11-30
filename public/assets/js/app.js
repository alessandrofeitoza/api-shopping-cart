// Scripts globais da aplicação (o Bootstrap JS já é carregado via CDN no layout).
document.addEventListener('DOMContentLoaded', () => {
    // Inicializa tooltips do Bootstrap, se houver algum na página.
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => new bootstrap.Tooltip(el));
});
