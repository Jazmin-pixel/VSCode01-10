const materias = [];

// Referencias al DOM
const form = document.getElementById('form-materia');
const tbody = document.getElementById('tbody-materias');
const promedioValor = document.getElementById('promedio-valor');
const estadoTexto = document.getElementById('estado-texto');
const contenedorResultado = document.getElementById('contenedor-resultado');
const errorMensaje = document.getElementById('error-mensaje');
const btnAgregar = document.getElementById('btn-agregar');

form.addEventListener('submit', (e) => {
  e.preventDefault();
  
  const data = new FormData(form);
  const nuevoPeso = parseFloat(data.get('peso'));
  
  // Validar si al sumar este peso superamos el 100%
  const pesoActualTotal = materias.reduce((sum, m) => sum + m.peso, 0);
  
  if (pesoActualTotal + nuevoPeso > 100) {
    mostrarError(true);
    return; // Detiene la ejecución para no agregar la materia
  }

  // Si pasa la validación, agregamos al array
  materias.push({
    nombre: data.get('nombre'),
    nota:   parseFloat(data.get('nota')),
    peso:   nuevoPeso
  });

  //console
  console.log("Estado actual de materias:", materias);
  
  form.reset();
  mostrarError(false);
  renderizar();
});


function renderizar() {
  // Si no hay materias, vaciamos la tabla y reseteamos el panel inferior
  if (materias.length === 0) {
    tbody.innerHTML = '';
    promedioValor.textContent = "0.00";
    estadoTexto.textContent = "--";
    contenedorResultado.className = "resultado-box"; // Quita colores verde/rojo
    return;
  }

  //Generar las filas de la tabla
  tbody.innerHTML = materias.map((m, i) => `
    <tr>
      <td>${m.nombre}</td>
      <td>${m.nota.toFixed(1)}</td>
      <td>${m.peso}%</td>
      <td><button onclick="eliminar(${i})">✕</button></td>
    </tr>`).join('');
    
  actualizarPromedio();
}

//Calcular promedio ponderado y actualizar interfaz
function actualizarPromedio() {
  const sumaPeso = materias.reduce((a, m) => a + m.peso, 0);
  const ponderada = materias.reduce((a, m) => a + m.nota * m.peso, 0);
  
  //Fórmula del promedio ponderado: Σ(nota × peso) / Σ(peso)
  const prom = ponderada / sumaPeso;
  promedioValor.textContent = prom.toFixed(2);

  //Manejo de estados (Aprobado >= 6.0)
  if (prom >= 6.0) {
    estadoTexto.textContent = "✓ APROBADO";
    contenedorResultado.className = "resultado-box aprobado";
  } else {
    estadoTexto.textContent = "✕ REPROBADO";
    contenedorResultado.className = "resultado-box reprobado";
  }
}

//Eliminar materia
window.eliminar = (i) => {
  materias.splice(i, 1);
  mostrarError(false); //si eliminamos elementos, liberamos espacio de porcentaje
  renderizar();
};

//para controlar la alerta del 100%
function mostrarError(activar) {
    if (activar) {
        errorMensaje.className = "error-show";
        btnAgregar.disabled = true;
    } else {
        errorMensaje.className = "error-hide";
        btnAgregar.disabled = false;
    }
}