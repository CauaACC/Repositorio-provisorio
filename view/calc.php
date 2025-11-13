<!DOCTYPE html>
<html>
<?php include("view/head.php"); ?>

<body>
    <div class="container m-8 p-4">
        <div class="row">
            <div class="col-8">
                <label>Valor 1</label>
                <input class="form-control" type="text" id="v1" name="v1" value="0">
            </div>
        </div>
        <div class="row">
            <div class="col-8">
                <label>Operador</label>
                <select class="form-control" id="op" name="op">
                    <option value="+">Adição</option>
                    <option value="-">Subtração</option>
                    <option value="*">Multiplicação</option>
                    <option value="/">Divisão</option>
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-8">
                <label>Valor 2</label>
                <input class="form-control" type="text" id="v2" name="v2" value="0">
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-8">
                <button type="button" onclick="calcular()" class="btn btn-success">Calcular</button>
            </div>
        </div>
        <div id="resultado" class="mt-5"></div>
    </div>
    <?php include("view/scripts.php"); ?>
    <script src="../view/js/jquery.js"></script>
    <script src="../view/js/popper.min.js"></script>
    <script src="../view/js/calc.js"></script>
    <?php include("view/footer.php"); ?>
</body>

</html>