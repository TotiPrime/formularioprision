const form = document.getElementById('personalForm');
const message = document.getElementById('message');
const tablaPersonal = document.getElementById('tablaPersonal');
const btnActualizar = document.getElementById('btnActualizar');

function mostrarMensaje(texto, tipo) {
    message.textContent = texto;
    message.className = `message ${tipo}`;
    setTimeout(() => {
        message.className = 'message hidden';
    }, 4500);
}

function formToJson(formElement) {
    const formData = new FormData(formElement);
    const data = {};
    formData.forEach((value, key) => {
        data[key] = value.trim();
    });
    return data;
}

async function guardarPersonal(event) {
    event.preventDefault();

    const data = formToJson(form);

    try {
        const response = await fetch('api/guardar_personal.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (result.success) {
            mostrarMensaje(result.message, 'success');
            form.reset();
            listarPersonal();
        } else {
            mostrarMensaje(result.message || 'No se pudo guardar el registro', 'error');
        }
    } catch (error) {
        mostrarMensaje('Error de conexión. Verifica que Apache y MySQL estén encendidos en XAMPP.', 'error');
        console.error(error);
    }
}

async function listarPersonal() {
    tablaPersonal.innerHTML = '<tr><td colspan="6">Cargando datos...</td></tr>';

    try {
        const response = await fetch('api/listar_personal.php');
        const result = await response.json();

        if (!result.success) {
            tablaPersonal.innerHTML = `<tr><td colspan="6">${result.message}</td></tr>`;
            return;
        }

        if (result.data.length === 0) {
            tablaPersonal.innerHTML = '<tr><td colspan="6">No hay personal registrado.</td></tr>';
            return;
        }

        tablaPersonal.innerHTML = result.data.map(persona => `
            <tr>
                <td>${persona.id_personal}</td>
                <td>${persona.nombre_completo}</td>
                <td>${persona.ci}</td>
                <td>${persona.cargo}</td>
                <td>${persona.turno}</td>
                <td>${persona.estado}</td>
            </tr>
        `).join('');
    } catch (error) {
        tablaPersonal.innerHTML = '<tr><td colspan="6">No se pudo conectar con el servidor PHP.</td></tr>';
        console.error(error);
    }
}

form.addEventListener('submit', guardarPersonal);
btnActualizar.addEventListener('click', listarPersonal);
document.addEventListener('DOMContentLoaded', listarPersonal);
