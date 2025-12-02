<?php 
    require_once '../DAO/contaDAO.php';
    if(isset($_POST['btnGravar'])){
        $banco = trim($_POST['banco']);
        $agencia = trim($_POST['agencia']);
        $conta = trim($_POST['conta']);
        $saldo = trim($_POST['saldo']);

        $objDAO = new contaDAO();
        $ret = $objDAO->AlterarConta($banco, $agencia, $conta, $saldo);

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

                    </div>
                </div>
                <hr />
                <div class="form-group">
                        <?php include_once '_msg.php';?>
                        <h2>Nova conta</h2>
                        <h5>Aqui você pode cadastrar todas as suas contas.</h5>
                    </div>
                </div>
                <hr />
                <form method="POST">
                    <div class="form-group">
                        <label>Nome do banco*</label>
                        <input name="banco" value="<?= isset($banco) ? $banco : ''?>" class="form-control" placeholder="Digite o nome do banco." />
                    </div>
                    <div class="form-group">
                        <label>Agência*</label>
                        <input name="agencia" value="<?= isset($agencia) ? $agencia : ''?>" class="form-control" placeholder="Digite a Agência." />
                    </div>
                    <div class="form-group">
                        <label>Numero da conta*</label>
                        <input name="conta" value="<?= isset($conta) ? $conta : ''?>" type="number" class="form-control" placeholder="Digite o número da conta." />
                    </div>
                    <div class="form-group">
                        <label>Saldo*</label>
                        <input name="saldo" value="<?= isset($saldo) ? $saldo : ''?>" type="number" class="form-control" placeholder="Digite o saldo da conta." />
                    </div>
                    <button name="btnGravar" type="submit" class="btn btn-success">Gravar</button>
                    
                </form>
                <button type="submit" class="btn btn-danger">Deletar</button>

            </div>
        </div>
    </div>
</body>

</html>
                        <h2>Alterar conta</h2>
                        <h5>Aqui você pode <strong>alterar</strong> todas as suas contas.</h5>