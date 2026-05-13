const form = document.getElementById('formMensajero');
const email = document.getElementById('email');
const result = document.getElementById('result');


form.addEventListener('submit', function(e) {
    e.preventDefault(); // Detener el envío automático

    let validatedEmail = false;
    result.innerText = "Ejecutando lógica antes de enviar...";
    runFunctionPhp(email.value);
});


async function runFunctionPhp(dato) {

    try {
        // Unimos la acción con cualquier otro parámetro necesario
        const cuerpoPeticion = { 'email': dato };

        const respuesta = await fetch('validateEmail.php', {
        //const respuesta = await fetch('validateForm.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(cuerpoPeticion)
        });

        if (!respuesta.ok) {
            throw new Error(' Error en la comunicación con el servidor');
        }

        const resultado = await respuesta.json();
        
        if (resultado.status === 'success') {
            if (resultado.data.substring(0, 6) == "ERROR:") {
                console.log('Resultado de PHP:', resultado.data);
                result.innerText = resultado.data;
                email.focus();
            } else {
                console.log('Resultado de PHP:', resultado.data);
                result.innerText = "";
                email.value = resultado.data;
                form.submit(); // Enviar el formulario manualmente
            }
            //return resultado.data;
        } else {
            console.error('Error en PHP:', resultado.message);
            result.innerText = 'Error en PHP:', resultado.message;
        }

    } catch (error) {
        console.error('Hubo un problema:', error);
        result.innerText = 'Hubo un problema:', error;
    }
}
