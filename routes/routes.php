<?php

// Divide la URL solicitada en partes separadas por "/"
// Ejemplo: "/api/usuarios/23" -> ["", "api", "usuarios", "23"]
$routesArray = explode("/", $_SERVER['REQUEST_URI']);

// Elimina los elementos vacíos del array (por ejemplo el primero que suele ser "")
// Resultado: ["api", "usuarios", "23"]
$routesArray = array_filter($routesArray);

// Muestra el contenido del array de rutas en pantalla, formateado
echo '<pre>';
print_r($routesArray);
echo '</pre>';

// Detiene la ejecución del script aquí.
// Todo lo que viene después NO se ejecuta mientras este return exista.
return;

// Crea un arreglo con datos de ejemplo para devolver como JSON
$json = array(
    'status' => 200,
    'result' => 'success'
);

// Convierte el arreglo a JSON y lo imprime como respuesta
echo json_encode($json);

// Detiene nuevamente la ejecución del script (este return nunca se llega a ejecutar)
return;
