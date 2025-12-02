<?php
require_once 'UtillDAO.php';
class CategoriaDAO{
    public function CadastrarCategoria($nome){
        if(empttrim($nome) == ''){
            return 0;
        }else{
            return 1
        }
    }
}
?>
