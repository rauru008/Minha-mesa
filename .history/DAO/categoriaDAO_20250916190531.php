<?php
require_once 'UtillDAO.php';
class CategoriaDAO{
    public function CadastrarCategoria($nome){
        if(emptrim($nome) == ''){
            return 0;
        }else{
            return 1
        }
    }
}
?>
