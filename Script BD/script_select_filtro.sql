select nome_usuario, data_cadastro
	from tb_usuario
    where nome_usuario like 'a%';
    
select nome_usuario, data_cadastro
	from tb_usuario
    where data_cadastro between '2020-1-01' and '2024-1-1';
    
select banco_conta, agencia_conta, saldo_contacol
	from tb_conta;
    
select tipo_movimento,
		date_format(data_movimento,"%d/%m/%Y") as data_movimento,
        valor_movimento,
        obs_movimento,
        nome_categoriacol,
        nome_empresa,
        banco_conta,
        nome_usuario
        from tb_movimento
        inner join tb_categoria
        on tb_categoria.id_categoria = tb_movimento.id_categoria
        inner join tb_empresa
        on tb_empresa.id_empresa = tb_movimento.id_empresa
        inner join tb_conta
        on tb_conta.id_conta = tb_movimento.id_conta
        inner join tb_usuario
        on tb_usuario.id_usuario = tb_movimento.id_usuario;
        
        
select sum(valor_movimento) as total
from tb_movimento
where tipo_movimento = 2
and id_usuario = 1;

select id_usuario, nome_usuario
from tb_usuario
where tb_usuario.id_usuario > 2;

select nome_usuario,
		email_usuario,
		nome_categoriacol,
        endereco_empresa,
        nome_empresa
		from tb_usuario
        inner join tb_categoria
        on tb_categoria.id_usuario = tb_usuario.id_usuario
        inner join tb_empresa
        on tb_empresa.id_usuario = tb_usuario.id_usuario
        
-- atividade

select tipo_movimento, nome_usuario
	from tb_movimento
    inner join tb_usuario
    on tb_usuario.id_usuario = tb_movimento.id_usuario
    where tb_movimento.tipo_movimento = 1;
    
    
	select tipo_movimento, nome_usuario
		from tb_movimento
		inner join tb_usuario
		on tb_usuario.id_usuario = tb_movimento.id_usuario
		where tb_movimento.tipo_movimento = 2;

select nome_usuario,
		nome_empresa,
		nome_categoriacol
        from tb_usuario
        inner join tb_empresa
        on tb_empresa.id_usuario = tb_usuario.id_usuario
        inner join tb_categoria
        on tb_categoria.id_usuario = tb_usuario.id_usuario
        where nome_usuario like 'a%'
        and nome_empresa like '%a%'
        and nome_categoriacol like '%a%';

select nome_usuario,
		nome_empresa,
		nome_categoriacol
        from tb_usuario
        inner join tb_empresa
        on tb_empresa.id_usuario = tb_usuario.id_usuario
        inner join tb_categoria
        on tb_categoria.id_usuario = tb_usuario.id_usuario
        where nome_usuario like '%d%'
        and nome_empresa like '%d%'
        and nome_categoriacol like '%d%';

select nome_usuario,
		nome_empresa,
		nome_categoriacol
        from tb_usuario
        inner join tb_empresa
        on tb_empresa.id_usuario = tb_usuario.id_usuario
        inner join tb_categoria
        on tb_categoria.id_usuario = tb_usuario.id_usuario
        where nome_usuario like '%b%'
        and nome_empresa like '%b%'
        and nome_categoriacol like '%b%';
        
select data_cadastro,
		data_movimento
	from tb_usuario
    inner join tb_movimento
    on tb_movimento.id_usuario = tb_usuario.id_usuario
    where data_cadastro between '2024-09-28' and '2025-12-02'
    and data_movimento between '2024-09-28' and '2025-12-02';
    
select nome_usuario,
		nome_categoriacol
	from tb_usuario
    inner join tb_categoria
    on tb_categoria.id_usuario = tb_usuario.id_usuario