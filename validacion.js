document.addEventListener('DOMContentLoaded', function () {
    var form = document.querySelector('form');
    if (!form) return;

    form.addEventListener('submit', function (e) {
        // Validar radios
        var grupos = {};
        form.querySelectorAll('input[type="radio"]').forEach(function (input) {
            if (!grupos[input.name]) grupos[input.name] = false;
            if (input.checked) grupos[input.name] = true;
        });

        for (var nombre in grupos) {
            if (!grupos[nombre]) {
                e.preventDefault();
                alert('Tienes que responder a todas las preguntas');
                return;
            }
        }

        // Validar selects
        var selects = form.querySelectorAll('select');
        for (var i = 0; i < selects.length; i++) {
            if (!selects[i].value) {
                e.preventDefault();
                alert('Tienes que responder a todas las preguntas');
                return;
            }
        }

        // Validar inputs de texto
        var textos = form.querySelectorAll('input[type="text"]');
        for (var j = 0; j < textos.length; j++) {
            if (!textos[j].value.trim()) {
                e.preventDefault();
                alert('Tienes que responder a todas las preguntas');
                return;
            }
        }
    });
});
