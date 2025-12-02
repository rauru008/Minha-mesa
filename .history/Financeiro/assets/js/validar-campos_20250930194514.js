function ValidarLogin(){
    if($("#emailUsuario").val().trim() == ''){
        alert("Preencher o campo obrigatório E-MAIL!")
        $("#emailUsuario").focus();
        return false;
    }
    if ($("#senha").val().trim() == ''){
        alert("Preencher o campo obrigatório SENHA!")
        $("#senha").focus();
        return false;
    }
    if ($("#senha").val().trim().length < 6 || $("#senha").val().trim().length > 8){
        alert("A SENHA deve conter 6 ")
        $("#senha").focus();
        return false;
    }
}