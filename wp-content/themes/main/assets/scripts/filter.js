document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("filter-form");
    const container = document.getElementById("posts-container");
    if (!form || !container) return;

    form.addEventListener("submit", function (event) {
        event.preventDefault();

        const formData = new FormData(form);
        const params = new URLSearchParams([...formData].filter(([, value]) => value));
        const pageUrl = form.action + (params.toString() ? "?" + params : "");

        formData.append("action", "filter_posts"); // Adiciona a ação do WordPress
        formData.append("nonce", ajaxConfig.nonce);

        fetch(ajaxConfig.ajaxUrl, { method: "POST", body: formData })
            .then(response => {
                if (!response.ok) throw new Error("HTTP " + response.status);
                return response.text();
            })
            .then(html => {
                container.innerHTML = html;
                history.replaceState(null, "", pageUrl); // Permite compartilhar ou recarregar o resultado
            })
            // Se o AJAX falhar (ex.: nonce expirado), carrega a página com os mesmos filtros
            .catch(() => { window.location.href = pageUrl; });
    });
});
