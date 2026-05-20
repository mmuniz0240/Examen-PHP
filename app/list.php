<?php
include_once('_header.php');
$todosDif = false;
if (sizeof($_POST['subject']) > 1) {
    $as1 = $_POST['subject'][0];
    for ($i = 1; $i <= sizeof($_POST['subject']); $i++) {
        if ($as1 != $_POST['subject'][$i]) {
            if ($i != 1) {
                if ($_POST['subject'][$i] != $_POST['subject'][$i - 1]) {
                    $todosDif = true;
                } else {
                    $todosDif = false;
                    header('Location: index.php?upload=error&msg=No se ha seleccinoado al menos un archivo de cada asignatura');
                }
            } else {
                $todosDif = true;
            }
        } else {
            $todosDif = false;
            header('Location: index.php?upload=error&msg=No se ha seleccinoado al menos un archivo de cada asignatura');
        }
    }
} else {
    $todosDif = true;
}

if ($todosDif) {
    $maxSize = 2 * 1024 * 1024;
    $arrayRutaArchivos = [];
    $arrayNombreArchivos = [];
    for ($i = 1; $i <= $_POST['numAs']; $i++) {
        for ($j = 0; $j < sizeof($_FILES['archivo' . $i]['name']); $j++) {
            $nombreArchivo = $_FILES['archivo'. $i]['name'][$j];
            $tipoArchivo = $_FILES['archivo'. $i]['type'][$j];
            $tamanoArchivo = $_FILES['archivo'. $i]['size'][$j];
            $archivoTemporal = $_FILES['archivo'. $i]['tmp_name'][$j];

            if ($tamanoArchivo > $maxSize) {
                header('Location: index.php?upload=error&msg=Ocupa mas de 2MB');
            } elseif ($tipoArchivo != "application/pdf") {
                header('Location: index.php?upload=error&msg=No tiene la extensión permitida');
            }

            $directorioSubida = $_SERVER['DOCUMENT_ROOT'] . '/uploads/';
            if (!is_dir($directorioSubida)) {
                mkdir($directorioSubida, 0777, true);
            }

            $x = 1;

            $rutaDestino = $directorioSubida . $nombreArchivo;
            $nombreArchivo2 = "";
            while (file_exists($rutaDestino)) {
                $rutaDestino = $directorioSubida . $x . "_" . $nombreArchivo;
                $nombreArchivo2 = $x . "_" . $nombreArchivo;
                $x++;
            }

            
            if (move_uploaded_file($archivoTemporal, $rutaDestino)) {
                array_push($arrayRutaArchivos, "/uploads/" . $nombreArchivo2);
                array_push($arrayNombreArchivos, $nombreArchivo2);
            } else {
                header('Location: index.php?upload=error&msg=Error al subir el archivo');
            }
            
        }
    }
} 

?>
<div class="row">
    <div class="col-md-3">
    <?php $y = 0;
        for ($i = 0; $i < sizeof($_POST['subject']); $i++) {
            $b = $i + 1 ?>
            <div class="card mb-3">
                <h5 class="card-title"><?= $_POST['subject'][$i] ?></h5>
                <?php for ($j = 0; $j < sizeof($_FILES['archivo' . $b]['name']); $j++) { ?>
                    <p class="card-text"><a href="<?= $arrayRutaArchivos[$y] ?>"
                            target="_blank"><?= $arrayNombreArchivos[$y] ?></a></p>
                    <?php $y++;
                } ?>
            </div>
        <?php } ?>
    </div>
</div>
<?php include_once('_footer.php') ?>