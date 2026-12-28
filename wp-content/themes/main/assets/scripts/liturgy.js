document.addEventListener("DOMContentLoaded", function() {
    if (typeof liturgiaData !== 'undefined') {
        switch (liturgiaData.cor) {
            case 'Verde':
                document.documentElement.style.setProperty('--liturgical-color', 'green');
                break;
            case 'Vermelho':
                document.documentElement.style.setProperty('--liturgical-color', 'red');
                break;
            case 'Branco':
                document.documentElement.style.setProperty('--liturgical-color', 'grey');
                break;
            case 'Roxo':
                document.documentElement.style.setProperty('--liturgical-color', '#7a5a9b');
                break;
            case 'Preto':
                document.documentElement.style.setProperty('--liturgical-color', 'black');
                break;
            case 'Rosa':
                document.documentElement.style.setProperty('--liturgical-color', 'pink');
                break;
        }
    }
});