<?php
require_once '../DAO/usuarioDAO.php';

if (isset($_POST['btnGravar'])) {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);
    $objDAO = new UsuarioDAO();
    $ret = $objDAO->GravarMeusDados($nome, $email, $senha);
}
?>
<script>
(function(){
const senha = document.getElementById('senha');
const btn = document.getElementById('toggleSenha');


function setState(revealed){
if(revealed){
senha.type = 'text';
btn.classList.add('revealed');
btn.setAttribute('aria-pressed','true');
btn.setAttribute('aria-label','Esconder senha');
} else {
senha.type = 'password';
btn.classList.remove('revealed');
btn.setAttribute('aria-pressed','false');
btn.setAttribute('aria-label','Mostrar senha');
}
}


// Inicial: escondido (password)
setState(false);


btn.addEventListener('click', function(e){
const revealed = btn.getAttribute('aria-pressed') === 'true';
setState(!revealed);
});


// Suporte a tecla Enter/Space quando o botão tiver foco
btn.addEventListener('keydown', function(e){
if(e.key === ' ' || e.key === 'Enter'){
e.preventDefault();
btn.click();
}
});


// Segurança adicional: se o usuário alternar para outro tab, volte a esconder a senha
document.addEventListener('visibilitychange', function(){
if(document.visibilityState === 'hidden') setState(false);
});


})();
</script>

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
                        <h2>Meus Dados</h2>
                        <h5>Nesta página, você poderá alterar seus dados. </h5>
                    </div>
                </div>
                <hr />
                <form method="POST" action="meus_dados.php">
                    <div class="form-group">
                        <label>Nome</label>
                        <input class="form-control" placeholder="Digite seu nome..." name="nome" id="nome" value="<?= isset($nome) ? $nome : '' ?>" />
                    </div>
                    <div class="form-group">
                        <label>E-mail</label>
                        <input class="form-control" placeholder="Digite seu E-mail..." name="email" id="emailUsuario" value="<?= isset($email) ? $email : '' ?>" />
                    </div>
                    <div class="form-group">
                        <label>Senha</label>
                        <input class="form-control" type="password" placeholder="Digite sua senha..." name="senha" id="senha" value="<?= isset($senha) ? $senha : '' ?>" />
                        <button type="button" class="btn-eye" id="toggleSenha" aria-pressed="false" aria-label="Mostrar senha">
                    </div>
                    <button name="btnGravar" onclick="ValidarMeusDados()" type="submit" class="btn btn-success">Gravar</button>
                </form>
            </div>
        </div>
    </div>
<script>
function ValidarMeusDados(){
    var nome = document.getElementById("nome").value;
    var emailUsuario = document.getElementById("emailUsuario").value;
    var senha = document.getElementById("senha").value;
}
</script>
</body>

</html>