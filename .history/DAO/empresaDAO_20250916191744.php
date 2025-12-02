<?php
require_once 'UtillDAO.php';

class empresaDAO
{
    public function CadastrarEmpresa($nome, $telefone, $endereco)
    {
        if (empty($nome) || empty($telefone) || empty($endereco)) {
            return 0;
        } else {
            return 1;
        }
    }

    public function ConsultarEmpresa(){

    }

    public function AlterarEmpresa($nome, $telefone, $endereco){
        if(empty($nome) || empty($telefone) || empty($endereco)){
            return 0;
        }else{
            return 1;
        }
    }

    public function DetalharEmpresa(){

    }

    public function DeletarEmpresa(){
        
    }

    
}
