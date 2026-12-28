document.addEventListener("DOMContentLoaded", function () {
    const body = document.getElementById("article-body");
    const increase = document.getElementById("font-increase");
    const decrease = document.getElementById("font-decrease");
    const share = document.getElementById("share-post");
    const status = document.getElementById("share-status");
    if (!body || !increase || !decrease || !share) return;

    const MIN = 80, MAX = 180, STEP = 10, KEY = "pnsl-font-size";
    let size = 100;
    // O armazenamento pode estar bloqueado pelo navegador; nesse caso, só não lembra a preferência
    try { size = Number(localStorage.getItem(KEY)) || 100; } catch (e) {}

    function applySize(value) {
        size = Math.min(MAX, Math.max(MIN, value));
        body.style.fontSize = size + "%";
        increase.disabled = size === MAX;
        decrease.disabled = size === MIN;
        try { localStorage.setItem(KEY, size); } catch (e) {}
    }

    applySize(size);
    increase.addEventListener("click", () => applySize(size + STEP));
    decrease.addEventListener("click", () => applySize(size - STEP));

    share.addEventListener("click", async function () {
        const url = location.origin + location.pathname;
        if (navigator.share) {
            // Rejeita também quando a pessoa cancela; não há nada a fazer
            navigator.share({ title: document.title, url }).catch(() => {});
            return;
        }
        try {
            await navigator.clipboard.writeText(url);
            status.textContent = "Link copiado!";
            setTimeout(() => { status.textContent = ""; }, 3000);
        } catch (e) {
            window.prompt("Copie o link:", url);
        }
    });
});
