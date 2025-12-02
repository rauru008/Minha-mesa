<?php
require_once 'UtillDAO.php';
class CategoriaDAO{
    public function CadastrarCategoria($nome){
        if(empty(trim($nome)) == ''){
            return 0;
        }else{
            return 1;
        }
    }

    public function ConsultarCategoria(){

    }

    public function DetalharCategoria(){

    }

    public function AlteralCategoria($nome){
        if(empty($nome)){
            return 0;
        }else{
            return 1;
        }
    }

    public function ExcluirCategoria(){
        
    }
}
?>
