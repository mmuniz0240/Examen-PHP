<?php include_once('_header.php') ?>
<div class="card">
    <div class="card-body">
        <div class="bd-example">
            <form action="list.php" method="POST" enctype="multipart/form-data">
            <?php for ($i = 1; $i <= $_POST['number']; $i++) { ?>
                <select name="subject[]" class="form-control">
                    <?php for ($j = 0; $j < $_POST['number']; $j++) { ?>
                    <option value="<?= $_POST['name'][$j]?>"><?= $_POST['name'][$j]?></option>
                    <?php } ?>
                </select>
                <input type="file" name="archivo<?= $i ?>[]" multiple>
                <?php } ?>
                <input type="hidden" name="numAs" value="<?=$_POST['number']?>">
                <div class="col-auto mt-3">
                    <button type="submit" class="btn btn-primary">Ver Apuntes</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include_once('_footer.php') ?>