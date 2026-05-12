<?php
/**
 * upload.php
 * Lógica de servidor: subida y eliminación de imágenes.
 */

$directorio = "uploads/";

// ─── Asegurar que la carpeta de destino existe ────────────────────────────────
if (!is_dir($directorio)) {
    mkdir($directorio, 0777, true);
}

// ─── Acción: SUBIR IMAGEN ─────────────────────────────────────────────────────
if (isset($_POST['subir']) && isset($_FILES['imagen'])) {

    $archivo    = $_FILES['imagen'];
    $nombreOrig = $archivo['name'];
    $tmpPath    = $archivo['tmp_name'];
    $error      = $archivo['error'];
    $tamano     = $archivo['size'];

    // 1. Verificar errores del servidor
    if ($error !== UPLOAD_ERR_OK) {
        redirigir('Error al recibir el archivo (código ' . $error . ').');
    }

    // 2. Validar tamaño (máximo 5 MB)
    $maxBytes = 5 * 1024 * 1024;
    if ($tamano > $maxBytes) {
        redirigir('Error: el archivo supera el límite de 5 MB.');
    }

    // 3. Validar que sea una imagen real usando getimagesize()
    $infoImagen = @getimagesize($tmpPath);
    if ($infoImagen === false) {
        redirigir('Error: el archivo no es una imagen válida.');
    }

    // 4. Validar extensión permitida
    $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $extension = strtolower(pathinfo($nombreOrig, PATHINFO_EXTENSION));
    if (!in_array($extension, $extensionesPermitidas)) {
        redirigir('Error: extensión no permitida (' . $extension . ').');
    }

    // 5. Generar nombre único para evitar sobrescrituras
    $nombreUnico  = uniqid('img_', true) . '_' . time() . '.' . $extension;
    $destino      = $directorio . $nombreUnico;

    // 6. Mover el archivo al directorio destino
    if (move_uploaded_file($tmpPath, $destino)) {
        redirigir('Imagen subida con éxito.');
    } else {
        redirigir('Error: no se pudo guardar el archivo en el servidor.');
    }
}

// ─── Acción: ELIMINAR IMAGEN ──────────────────────────────────────────────────
if (isset($_POST['eliminar']) && isset($_POST['archivo'])) {

    $rutaArchivo = $_POST['archivo'];

    // 1. Sanitizar la ruta: asegurarse de que pertenezca a la carpeta uploads/
    $rutaReal    = realpath($rutaArchivo);
    $dirReal     = realpath($directorio);

    if ($rutaReal === false || strpos($rutaReal, $dirReal) !== 0) {
        redirigir('Error: ruta de archivo no permitida.');
    }

    // 2. Verificar que el archivo exista
    if (!file_exists($rutaReal)) {
        redirigir('Error: el archivo no existe.');
    }

    // 3. Eliminar físicamente con unlink()
    if (unlink($rutaReal)) {
        redirigir('Imagen eliminada correctamente.');
    } else {
        redirigir('Error: no se pudo eliminar el archivo.');
    }
}

// ─── Si se llega aquí sin acción válida, redirigir al inicio ─────────────────
redirigir('Acción no reconocida.');

// ─── Función auxiliar de redirección ─────────────────────────────────────────
/**
 * Redirige a index.php pasando un mensaje como parámetro GET.
 *
 * @param string $mensaje  Mensaje a mostrar al usuario.
 */
function redirigir(string $mensaje): void {
    $encoded = urlencode($mensaje);
    header("Location: index.php?msg={$encoded}");
    exit;
}