<?php include_once('_header.php') ?>
<div class="card">
    <div class="card-body">
        <div class="bd-example">
            <form  action="upload.php" method="post">
                <?php for ($i = 1; $i <= $_POST['num']; $i++) {?>
                <legend>Nombre asignatura <?= $i?></legend>
                <input type="text" name="name[]" class="form-control">
                <?php } ?>
                <input type="hidden" name="number" value="<?=$_POST['num']?>">
                <div class="col-auto mt-3">
                    <button type="submit" class="btn btn-primary">Subir Apuntes</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include_once('_footer.php') ?>