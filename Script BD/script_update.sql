-- comando de update

update tb_usuario
set email_usuario = 'AmmandaDedoMelado@hotmail.com', 
	senha_usuario = 'AmmandaDedoLimpo'
    where id_usuario = 2;
    
update tb_conta
set saldo_contacol = '500.5'
where id_usuario = 1;

update tb_conta
set saldo_contacol = '1235.25'
where id_usuario = 2;