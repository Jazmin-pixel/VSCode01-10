# 1. ¿Qué hace el atajo ! + Tab?
Al presionar la tecla de exclamación ! seguida de Tab (o Enter), el editor genera automáticamente la estructura básica o plantilla inicial de un documento HTML5. 
Incluye las etiquetas esenciales como `<!DOCTYPE html>`, `<html>`, `<head>`, `<meta charset="UTF-8">`, `<viewport>` y `<body>`, ahorrando tiempo al no tener que escribirlas desde cero.


# 2. ¿Por qué Live Server recarga automáticamente?
Live Server funciona creando un servidor local de desarrollo. Su recarga automática se debe a dos razones principales:

1.Inyección de código (WebSockets): Live Server introduce un pequeño fragmento de código JavaScript (un script) en tu archivo HTML antes de mostrarlo en el navegador.
2.Monitoreo en tiempo real: Este script mantiene una conexión activa con el editor. Cuando guardas un cambio en tus archivos (HTML, CSS o JS), el servidor detecta la modificación y le avisa inmediatamente al navegador mediante *WebSockets* para que refresque la página de forma automática, permitiéndote ver los cambios al instante sin pulsar F5.