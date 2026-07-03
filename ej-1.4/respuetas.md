# ¿Por qué usamos event.preventDefault()? 
Usamos event.preventDefault() porque, por defecto, los navegadores web están programados para recargar la página completa cada vez que un usuario envía (submit) un formulario. Al invocar este método dentro de nuestro código de JavaScript, le ordenamos al navegador que detenga esa acción automática, lo que nos permite procesar los datos ingresados, realizar cálculos y actualizar la interfaz de manera interna sin interrumpir la experiencia del usuario.


# ¿Qué pasaría si lo eliminas?
Si eliminas event.preventDefault(), la página web se reiniciará por completo inmediatamente después de que hagas clic en el botón de agregar. Como consecuencia de esta recarga, todo el estado de la aplicación se borrará, provocando que el array materias vuelva a quedar vacío, la tabla se limpie y pierdas por completo cualquier dato o progreso que hayas introducido hasta ese momento.