-- Tabela de garçons
CREATE TABLE garcons (
    id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nome VARCHAR(100) NOT NULL
);

-- Tabela de mesas
CREATE TABLE mesas (
    id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    numero INT NOT NULL UNIQUE,
    quantidade_lugares INT NOT NULL
);

-- Tabela de produtos
CREATE TABLE produtos (
    id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    categoria VARCHAR(30) NOT NULL,
    preco NUMERIC(10,2) NOT NULL,
    ativo BOOLEAN DEFAULT TRUE,

    CHECK (categoria IN ('pizza', 'bebida', 'adicional')),
    CHECK (preco >= 0)
);

-- Tabela de pedidos
CREATE TABLE pedidos (
    id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    mesa_id INT NOT NULL,
    garcom_id INT NOT NULL,
    data_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(30) DEFAULT 'aberto',

    FOREIGN KEY (mesa_id) REFERENCES mesas(id),
    FOREIGN KEY (garcom_id) REFERENCES garcons(id),

    CHECK (status IN ('aberto', 'em_preparo', 'pronto', 'entregue', 'cancelado'))
);

-- Tabela de itens dos pedidos
CREATE TABLE itens_pedido (
    id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    pedido_id INT NOT NULL,
    produto_id INT NOT NULL,
    quantidade INT NOT NULL,
    preco_unitario NUMERIC(10,2) NOT NULL,
    observacao TEXT,

    FOREIGN KEY (pedido_id) REFERENCES pedidos(id),
    FOREIGN KEY (produto_id) REFERENCES produtos(id),

    CHECK (quantidade > 0),
    CHECK (preco_unitario >= 0)
);