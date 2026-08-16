USE loja_livros;

-- Listar usuários
SELECT * FROM USUARIO;


-- Listar livros
SELECT * FROM LIVRO;


-- Listar pedidos
SELECT * FROM PEDIDO;


-- Listar itens dos pedidos
SELECT * FROM ITEM_PEDIDO;


-- Mostrar pedidos junto com o nome do usuário
SELECT
    PEDIDO.id_pedido,
    USUARIO.nome_usuario,
    PEDIDO.data_pedido,
    PEDIDO.status_pedido
FROM PEDIDO
INNER JOIN USUARIO
    ON PEDIDO.id_usuario = USUARIO.id_usuario;


-- Mostrar os livros existentes em cada pedido
SELECT
    PEDIDO.id_pedido,
    LIVRO.titulo_livro,
    ITEM_PEDIDO.quantidade_item,
    ITEM_PEDIDO.preco_unitario
FROM ITEM_PEDIDO
INNER JOIN PEDIDO
    ON ITEM_PEDIDO.id_pedido = PEDIDO.id_pedido
INNER JOIN LIVRO
    ON ITEM_PEDIDO.id_livro = LIVRO.id_livro;