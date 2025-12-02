<?php
require_once 'UtillDAO.php';

class contaDAO{
    public function CadastrarConta($banco, $agencia, $numero, $saldo){
        if(empty($banco) || empty($agencia) || empty($numero) || empty($saldo)){
            return 0;
        }else{
            return 1;
        }
    }

    public function ConsultarConta(){

    }
    public function DetalharConta(){

    }
    public function AlterarConta($banco, $agencia, $numero, $saldo){
        if(empty($banco) || empty($agencia) || empty($numero) || empty($saldo)){
            return 0;
        }else{
            return 1;
        }
    }
    public function ExcluirConta(){
        
    }
}
?>