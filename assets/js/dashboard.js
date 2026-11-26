// BookManager · comportamiento del dashboard
document.addEventListener('DOMContentLoaded', () => {
    // Mostrar / ocultar el sidebar en pantallas pequeñas
    const sidebar = document.getElementById('sidebar');
    const toggle  = document.getElementById('toggleSidebar');
    if (toggle && sidebar) {
        toggle.addEventListener('click', () => sidebar.classList.toggle('show'));
        document.addEventListener('click', (ev) => {
            if (sidebar.classList.contains('show') && !sidebar.contains(ev.target) && !toggle.contains(ev.target)) {
                sidebar.classList.remove('show');
            }
        });
    }

    // Filtro rápido de tablas: <input data-filter="#idTabla">
    document.querySelectorAll('[data-filter]').forEach((input) => {
        const tabla = document.querySelector(input.dataset.filter);
        if (!tabla) return;
        input.addEventListener('input', () => {
            const q = input.value.toLowerCase().trim();
            tabla.querySelectorAll('tbody tr').forEach((fila) => {
                fila.style.display = fila.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        });
    });

    // Ocultar alertas automáticamente
    document.querySelectorAll('.alert-dismissible').forEach((al) => {
        setTimeout(() => bootstrap.Alert.getOrCreateInstance(al).close(), 5000);
    });
});
