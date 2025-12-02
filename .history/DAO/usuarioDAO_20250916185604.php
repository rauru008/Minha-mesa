<?php
require_once 'UtillDAO.php'; 
class UsuarioDAO{
    public function ValidarLogin($email, $senha){
        if(trim($email) == '' || trim($senha) == ''){
            return 0;
        }else if(strlen($senha) < 6 || strlen($senha) > 8){
            return -2;
        }else{
            return 1;
        }
        
    }
    public function CadastrarUsuario($nome, $email, $senha, $repSenha){
        if(empty($nome) || empty($senha) || empty($email || empty($repSenha))){
            return 0;
        }else if(strlen($senha) < 6 || strlen($senha) > 8){
            return -2;
        }else if($senha != $repSenha){
            return -3;
        }else{
            return 1;
        }
    }

    public function CarregarMeusDados(){

    }

    public function GravarMeusDados($nome,$email,$senha){
        if(empty($nome) || empty($senha) || empty($email)){
            return 0;
        }else if(strlen($senha) < 6 || strlen($senha) > 8){
            return -2;
        }else{
            return 1;
        }
    }
}

?>