<?php
require_once 'UtillDAO.p'; 
class UsuarioDAO{
    public function CarregarMeusDados(){

    }

    public function GravarMeusDados($nome, $email){
        if(trim($nome) == '' || trim($email) == ''){
            return 0;
        }
        
    }
}
?>