document.addEventListener("DOMContentLoaded", function() {

    // Mapeamento de nós do DOM (Document Object Model)
    const selectForma = document.getElementById("forma");
    const divMedida1 = document.getElementById("div-medida1");
    const labelMedida1 = document.getElementById("label-medida1");

    const divMedida2 = document.getElementById("div-medida2");
    const labelMedida2 = document.getElementById("label-medida2");
    const inputMedida2 = document.getElementById("medida2");

    // Definição do estado inicial da UI (User Interface)
    divMedida1.style.display = "none";
    divMedida2.style.display = "none";

    // Escuta de eventos acionada na alteração do <select>
    selectForma.addEventListener("change", function() {
        const formaSelecionada = selectForma.value;

        // RECUPERAÇÃO DINÂMICA DE DOMÍNIO
        // Lemos o atributo personalizado "data-medidas" que injetamos via PHP/MySQL.
        // Assim, o JS não precisa saber "quê" é a forma, apenas "quantos" campos ela exige.
        const optionSelecionada = selectForma.options[selectForma.selectedIndex];
        const qtdeMedidas = parseInt(optionSelecionada.getAttribute("data-medidas") || "0", 10);

        // Lógica de Renderização Baseada na Quantidade de Medidas
        if (qtdeMedidas >= 1) {
            divMedida1.style.display = "block";
        } else {
            divMedida1.style.display = "none";
        }

        if (qtdeMedidas === 2) {
            divMedida2.style.display = "block";
            inputMedida2.setAttribute("required", "required");
        } else {
            divMedida2.style.display = "none";
            inputMedida2.removeAttribute("required");
        }

        // Semântica de Interface:
        // Apenas a alteração de rótulos (textos) depende do ID para proporcionar UX.
        switch(formaSelecionada) {
            case "1": // Quadrado
                labelMedida1.textContent = "Dimensão do Lado:";
                break;
            case "2": // Retângulo
            case "3": // Triângulo
                labelMedida1.textContent = "Extensão da Base:";
                labelMedida2.textContent = "Extensão da Altura:";
                break;
            case "4": // Círculo
                labelMedida1.textContent = "Comprimento do Raio:";
                break;
            default:
                labelMedida1.textContent = "Parâmetro 1:";
                labelMedida2.textContent = "Parâmetro 2:";
        }
    });
});
