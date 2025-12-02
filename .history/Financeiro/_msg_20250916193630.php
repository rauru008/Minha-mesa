<?php

// Caso exista na URL uma chave com nome ret e um valor numérico esteja atribuido, essa validação,

// vai identificar e apresentar a mensagem de acordo com o número, na tela para o usuário!

if(isset($_GET['ret'])){

}

$direita = $_GET['direita'];

if(isset($ret)){

switch($ret){

caso 1;

    echo '<div class="alert alert-success">Ação realizada com SUCESSO!</div>';

pausa;

caso 0;

echo '<div class="alert alert-warning">Preencher todos os campos OBRIGATÓRIOS!</div>';

pausa;

caso -1;

echo '<div class="alert alert-danger">Houve uma FALHA! Tente novamente mais tarde...</div>';

pausa;

caso -2;

echo '<div class="alert alert-warning">A SENHA deve conter entre 6 e 8 caracteres!</div>';

pausa;

caso -3;

echo '<div class="alert alert-warning">As SENHAS devem ser IGUAIS!</div>';

pausa;

caso -4;

echo '<div class="alert alert-danger">Esse item não pode ser excluído, pois está em uso!</div>';

pausa;

caso -5;

echo '<div class="alert alert-danger">Já existe um cadastro com este E-mail!</div>';

pausa;

caso -6;

echo '<div class="alert alert-danger">Cadastro inexistente. Nenhum Usuário foi encontrado!</div>';

pausa;
