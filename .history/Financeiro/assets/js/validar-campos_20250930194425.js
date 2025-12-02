function ValidarLogin(){
    if($("#emailUsuario").val().trim() == ''){
        alert("Preencher o campo obrigatório E-MAIL!")
        $("#emailUsuario").focus();
        return false;
    }
    if ($("#senha").val().trim() == ''){
        alert("Preencher o campo obrigatório E-MAIL!")
        $("#senha").focus();
        return false;
    }
    if ($("#senha").val().trim().length < 6 || $("#senha").val().trim().length > 8){
        $("#senha").focus();
        return false;
    }
}