function ValidarLogin(){
    if($("#emailUsuario").val().trim() == ''){
        alert("Preencher o campo obrigatório E-MAIL!")
        $("#emailUsuario").focus();
    }
    if ($("#senha").val().trim().length < 6 || $("#senha").val().trim().length > 8){
        $("#senha").focus();
    }
}