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
                            <!-- olho fechado (estado padrão: escondido) -->
                            <svg class="icon-hidden" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M2.94 12.94C1.86 11.8 1.86 10.2 2.94 9.06C4.76 7.08 8.01 4.5 12 4.5C14.02 4.5 15.81 5.18 17.19 6.23" stroke="#374151" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M21.06 11.06C21.86 11.86 22.5 12.87 22.5 13.5C22.5 14.13 21.86 15.14 21.06 15.94C19.24 17.92 16 20.5 12 20.5C9.98 20.5 8.19 19.82 6.81 18.77" stroke="#374151" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M9.5 14.5a3.5 3.5 0 0 0 5 0" stroke="#111827" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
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