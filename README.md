# PHP - UF1. Examen 1: Subir Apuntes

## Instrucciones de la aplicación (index.php i upload.php)
 
La siguiente aplicación sirve para subir archivos de apuntes (Solo acepta PDF). La aplicación te preguntará de cuantas asignaturas quieres subir apuntes y posteriormente te permitirá subir varios archivos de apuntes de cada una de las asignaturas.

Por ejemplo:

Si selecciono 2 asignaturas, la aplicación me preguntará el nombre de las dos asignaturas (select) y me dará la opcion de subir varios archivos de cada una de ellas.


### Comprobaciones a la hora de subir el archivo (list.php):

- Que existe la carpeta /uploads
- Que se tiene permiso de escritura
- Que se ha seleccinoado al menos un archivo de cada asignatura
- Que no existe ya el documento subido, sino no lo sube
- Que es del tipo (MIME) aceptado: document/pdf
- Que tiene la extensión permitida: .pdf
- Que no ocupe mas de 2MB

Si alguna de estos parametros no se cumple, la aplicación redirije a index.php, informando el motivo del error. Si se ha subido correctamente ha de mostrar "Uploaded success"

**PISTA: La gestión de los mensajes de error/success están definidos en el header.php (no editable)**


### Funcionalidad LISTAR DOCUMENTOS (list.php)

Si se sube correctamente los archivos de todas las asignaturas, se mostrará en list.php la lista de las asignaturas con la lista de archivos.

De cada uno de los archivos, se creará un enlace <a> que permitirá abrir el documento en una nueva pagina. El enlace ha de mostrar el nombre del archivo.

## Puntuacion

- 4p Subir varios archivos de apuntes
- 3p Comprobaciones de subir ficheros
- 2p Listar ficheros
- 1p Mensaje de error/succes

## Ejecución

- Lanzar `docker compose up -d` para arrancar los servicios necesarios
- Podeis cambiar el puerto en .env si teneis el 80 ocupado
- Acceder a http://localhost:80

**_footer.php i _header.php no deben ser modificados**

## Chuleta


```php
// Verificar si el formulario ha sido enviado y si existe el archivo
if (isset($_FILES['archivo'])) {
    // Datos del archivo
    $nombreArchivo = $_FILES['archivo']['name'];
    $tipoArchivo = $_FILES['archivo']['type'];
    $tamanoArchivo = $_FILES['archivo']['size'];
    $archivoTemporal = $_FILES['archivo']['tmp_name'];

    $directorioSubida = '';
    $rutaDestino = '';

    // Mover el archivo desde la ubicación temporal a la ubicación definitiva
    if (move_uploaded_file($archivoTemporal, $rutaDestino)) {
        echo "El archivo ha sido subido exitosamente a: " . $rutaDestino;
    } else {
        echo "Hubo un error al subir el archivo.";
    }
} else {
    echo "No se ha enviado ningún archivo o ha ocurrido un error.";
}
?>
```