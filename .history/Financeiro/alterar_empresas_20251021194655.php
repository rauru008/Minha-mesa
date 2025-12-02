<?php
require_once '../DAO/empresaDAO.php';
if(isset($_POST['btnGravar'])){
    $empresa = trim($_POST['empresa']);
    $telefone = trim($_POST['telefone']);
    $endereco = trim($_POST['endereco']);
    $objDAO = new empresaDAO();
    $ret = $objDAO->AlterarEmpresa($empresa, $telefone, $endereco);
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<?php include_once '_head.php' ?>

<body>
    <div id="wrapper">
        <?php
        include_once '_topo.php';
        include_once '_menu.php';
        ?>
        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <?php include_once '_msg.php'; ?>
                        <h2>Alterar ou excluir uma empresa</h2>
                        <h5>Aqui você pode <strong>alterar</strong> e deletar suas empresas.</h5>
                    </div>
                </div>
                <hr />
                <form method="post" action="alterar_empresas.php">
                    <div class="form-group">
                        <label>Nome da Empresa*</label>
                        <input name="empresa" id="nomeEmp" value="<?= isset($empresa) ? $empresa : '' ?>" class="form-control" placeholder="Digite o nome da Empresa. Exemplo: Casas Bahia." />
                    </div>
                    <div class="form-group">
                        <label>Telefone*</label>
                        <input name="telefone" id="telefone" value="<?= isset($telefone) ? $telefone : '' ?>" class="form-control" placeholder="Digite o numero de telefone da empresa(Opcional)." />
                    </div>
                    <div class="form-group">
                        <label>Endereço*</label>
                        <input name="endereco" id="endereco" value="<?= isset($endereco) ? $endereco : '' ?>" class="form-control" placeholder="Digite o endereço da empresa(Opcional)." />
                    </div>
                    <button name="btnGravar" onclick="return ValidarEmpresa()" type="submit" class="btn btn-success">Gravar</button>
                    <button type="submit" class="btn btn-danger">Deletar</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>