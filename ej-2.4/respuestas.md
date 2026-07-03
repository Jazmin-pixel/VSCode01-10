¿Por qué separar modelo y vista? Da un escenario donde esta separación te salva trabajo?
Separar el Modelo (datos) de la Vista (diseño) evita el "código espagueti", permitiendo modificar la interfaz o la base de datos de forma independiente sin que una rompa la otra.

El escenario:

Imagina que tienes una aplicación web y tu jefe te pide crear urgentemente una versión para celulares (App móvil).

Si los separaste, ahorras semanas de trabajo: reutilizas el 100% del Modelo (la lógica y los datos que ya programaste) y solo tienes que diseñar la nueva Vista para la pantalla del móvil.