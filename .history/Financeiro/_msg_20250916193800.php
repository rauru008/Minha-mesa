<?php

// If there is a key named ret in the URL and a numeric value is assigned, this validation,

// will identify and display the message according to the number, on the screen for the user!

if (isset($_GET['ret'])) {
}

$right = $_GET['right'];

if (isset($ret)) {

    switch ($ret) {

        case 1:

            echo '<div class="alert alert-success">Ação realizada com SUCESSO!!</div>';

            break;

        case 0:

            echo '<div class="alert alert-warning">Preencher todos os campos OBRIGATÓRIOS!</div>';

            break;

        case -1:

            echo '<div class="alert alert-danger">There was a FAILURE! Please try again later...</div>';

            break;

        case -2:

            echo '<div class="alert alert-warning">The PASSWORD must contain between 6 and 8 characters!</div>';

            break;

        case -3:

            echo '<div class="alert alert-warning">PASSWORDS must be the SAME!</div>';

            break;

        case -4:

            echo '<div class="alert alert-danger">This item cannot be deleted because it is in use!</div>';

            break;

        case -5:

            echo '<div class="alert alert-danger">A registration with this email already exists!</div>';

            break;

        case -6:

            echo '<div class="alert alert-danger">Non-existent registration. No user found!</div>';

            break;
    }
}
