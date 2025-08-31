document.addEventListener("DOMContentLoaded", function() {
    const loginButton = document.getElementById('login-button');
    const logoutForm = document.getElementById('logout-form');
    const adminPanelContainer = document.getElementById('admin-panel-container');

    // Función para obtener el valor de una cookie por su nombre
    function getCookie(name) {
        const value = `; ${document.cookie}`;
        const parts = value.split(`; ${name}=`);
        if (parts.length === 2) return parts.pop().split(';').shift();
    }

    // Verificar si el usuario ha iniciado sesión
    const isLoggedIn = getCookie('user_id') !== undefined;
    const userRole = getCookie('user_role');

    // Mostrar u ocultar elementos según el estado de la sesión
    if (isLoggedIn) {
        loginButton.style.display = 'none'; // Ocultar botón de login
        logoutForm.style.display = 'block'; // Mostrar formulario de logout
        if (userRole === 'admin') {
            adminPanelContainer.style.display = 'block'; // Mostrar acceso al panel de administración
            const adminLink = document.querySelector('#admin-panel-button');
            if (adminLink) {
                adminLink.href = './admin.php'; // Actualizar la extensión a .php
            }
        }
    } else {
        loginButton.style.display = 'block'; // Mostrar botón de login
        logoutForm.style.display = 'none'; // Ocultar formulario de logout
        adminPanelContainer.style.display = 'none'; // Ocultar acceso al panel de administración
    }
});
