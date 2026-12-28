document.addEventListener("DOMContentLoaded", function () {
    if (document.getElementById("filter-form")) {
        document.getElementById("filter-form").addEventListener("submit", function (event) {
            event.preventDefault();
    
            let formData = new FormData(this);
            formData.append("action", "filter_posts"); // Adiciona a ação do WordPress
            formData.append("nonce", ajaxConfig.nonce);
    
            fetch(ajaxConfig.ajaxUrl, {
                method: "POST",
                body: formData,
            })
            .then(response => response.text())
            .then(data => {
                document.getElementById("posts-container").innerHTML = data;
            })
            .catch(error => console.error("Error:", error));
        });
    }
});
