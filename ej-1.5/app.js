const btn       = document.getElementById('btn-buscar');
const input     = document.getElementById('input-nombre');
const resultado = document.getElementById('resultado');

// Escucha el clic del botón
btn.addEventListener('click', () => buscarPokemon(input.value.trim().toLowerCase()));

// Permite también buscar presionando la tecla "Enter"
input.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') {
        buscarPokemon(input.value.trim().toLowerCase());
    }
});

async function buscarPokemon(nombre) {
  if (!nombre) return;

  resultado.innerHTML = '<p class="loading">Cargando...</p>';

  try {
    const resp = await fetch(`https://pokeapi.co/api/v2/pokemon/${nombre}`);

    if (!resp.ok) {
      throw new Error('Pokémon no encontrado');
    }

    const data = await resp.json();
    mostrar(data);
  } catch (err) {
    resultado.innerHTML = `<p class="error">❌ ${err.message}</p>`;
  }
}

function mostrar(p) {
  const img = p.sprites.other['official-artwork'].front_default;
  
  // Convertimos los tipos en badges HTML usando su propio nombre como clase CSS de color
  const tiposHTML = p.types.map(t => `
    <span class="type-badge ${t.type.name}">${t.type.name}</span>
  `).join('');

  // Transformamos el array de estadísticas en un objeto plano para acceder de forma sencilla
  const stats = p.stats.reduce((acc, s) => ({ ...acc, [s.stat.name]: s.base_stat }), {});

  resultado.innerHTML = `
    <article class="poke-card">
      <div class="img-container">
         <img src="${img}" alt="${p.name}">
      </div>
      
      <div class="info-container">
         <h2>${p.name}</h2>
         
         <div class="types-container">
            ${tiposHTML}
         </div>
         
         <div class="stats-grid">
            <div><strong>HP:</strong> ${stats.hp || 0}</div>
            <div><strong>ATK:</strong> ${stats.attack || 0}</div>
            <div><strong>DEF:</strong> ${stats.defense || 0}</div>
            <div><strong>SPD:</strong> ${stats.speed || 0}</div>
            <div><strong>Peso:</strong> ${p.weight / 10} kg</div>
            <div><strong>Altura:</strong> ${p.height / 10} m</div>
         </div>
      </div>
    </article>`;
}