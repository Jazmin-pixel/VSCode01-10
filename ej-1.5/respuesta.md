# ¿Qué es una API REST?
Una API REST (Representational State Transfer) es un canal de comunicación o interfaz que permite que dos aplicaciones independientes intercambien datos e información a través de internet de forma estructurada. Utiliza el protocolo HTTP, que es el mismo lenguaje estándar de la web, para que tu código (el cliente) pueda solicitar recursos específicos —como datos de usuarios, el clima o información de un Pokémon— a un servidor remoto, el cual procesa la petición y responde generalmente con un archivo de texto en formato JSON.

#  ¿Qué significa el código de estado 200, 404 y 500?
# El código de estado 200 OK 
significa que la petición que hizo tu aplicación web fue completamente exitosa y el servidor procesó la orden sin inconvenientes. Es la señal verde que indica que el servidor encontró exactamente la información o el recurso que solicitaste (como los datos de un Pokémon existente) y te los ha enviado de vuelta de manera correcta para que los puedas mostrar en la pantalla.

# El código de estado 404 Not Found
significa que la petición llegó al servidor, pero este no pudo encontrar el recurso específico que estabas buscando en su base de datos. Es un error que ocurre del lado del cliente y es muy común cuando se escribe mal una dirección URL o, en el caso de tu buscador, cuando ingresas el nombre de un Pokémon que simplemente no existe en el catálogo de la API.

# El código de estado 500 Internal Server Error
es un mensaje genérico que indica que ocurrió un fallo o un problema inesperado directamente en el código o la configuración del servidor remoto. A diferencia del 404, aquí la culpa no es del usuario ni de tu aplicación, sino de un error interno en la computadora central del servicio (la API), la cual colapsó o se saturó y no pudo completar la respuesta de forma adecuada.