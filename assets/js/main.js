// ============================================================
// main.js — JavaScript del Blog de Tecnología
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

    // Auto-ocultar alertas flash después de 4 segundos
    const alertas = document.querySelectorAll('.alert-flash');
    alertas.forEach(function (alerta) {
        setTimeout(function () {
            const bsAlert = new bootstrap.Alert(alerta);
            bsAlert.close();
        }, 4000);
    });

    // Tooltip Bootstrap
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltipTriggerList.forEach(function (el) {
        new bootstrap.Tooltip(el);
    });

    // Confirmar eliminación
    const btnEliminar = document.querySelectorAll('.btn-eliminar');
    btnEliminar.forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            if (!confirm('¿Estás seguro de que deseas eliminar este elemento? Esta acción no se puede deshacer.')) {
                e.preventDefault();
            }
        });
    });

    // Previsualización de imagen al seleccionar archivo
    const inputImagen = document.getElementById('imagen');
    if (inputImagen) {
        inputImagen.addEventListener('change', function () {
            const preview = document.getElementById('img-preview');
            if (preview && this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.classList.remove('d-none');
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    }

    // Contador de caracteres para textarea
    const textareas = document.querySelectorAll('[data-counter]');
    textareas.forEach(function (ta) {
        const maxLen = parseInt(ta.getAttribute('maxlength') || 500);
        const counter = document.createElement('small');
        counter.className = 'text-muted';
        counter.textContent = '0 / ' + maxLen;
        ta.parentNode.insertBefore(counter, ta.nextSibling);
        ta.addEventListener('input', function () {
            counter.textContent = this.value.length + ' / ' + maxLen;
        });
    });

});
