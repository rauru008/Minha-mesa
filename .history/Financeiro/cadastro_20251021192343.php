<?php
require_once "../DAO/usuarioDAO.php";
if (isset($_POST['btn'])){
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);
    $repSenha = trim($_POST['repSenha']);

    $objDAO = new UsuarioDAO();

    $ret = $objDAO->CadastrarUsuario($nome, $email, $senha, $repSenha);
}
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<?php include_once '_head.php' ?>

<body>
    <div class="container">
        <div class="row text-center  ">
            <div class="col-md-12">
                <?php include_once '_msg.php';?>
                <br /><br />
                <h2> Controle Finnceir: Cadastro</h2>
                <h5>( Faça seu cadastro )</h5>
                <br />
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 col-md-offset-4 col-sm-6 col-sm-offset-3 col-xs-10 col-xs-offset-1">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <strong> Preencher todos os campos </strong>
                    </div>
                    <div class="panel-body">
                        <form role="form">
                            <div class="form-group input-group">
                                <span class="input-group-addon"><i class="fa fa-circle-o-notch"></i></span>
                                <input type="text" name="nome" id="nomeUsuario" value="<?= isset($nome) ? $nome : ''?>" class="form-control" placeholder="Seu nome" />
                            </div>
                            <div class="form-group input-group">
                                <span class="input-group-addon">@</span>
                                <input type="email" name="email" id="emailUsuario" value="<?= isset($email) ? $email : ''?>" class="form-control" placeholder="Seu e-mail" />
                            </div>
                            <div class="form-group input-group">
                                <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                                <input type="password" name="senha" id="senha" value="<?= isset($senha) ? $senha : ''?>" class="form-control" placeholder="Crie uma senha (Mínimo de 6 caracteres)" />
                            </div>
                            <div class="form-group input-group">
                                <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                                <input type="password" name="repSenha" id="repSenha" value="<?= isset($repSenha) ? $repSenha : ''?>" class="form-control" placeholder="Repita a senha criada" />
                            </div>
                            <button onclick="return ValidarCadastro()" type="submit" class="btn btn-success ">Finalizar Cadastro</button>
                            <hr />
                            <span>Já possui cadastro?</span> <a href="index.php">Clique aqui!</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>