CREATE DATABASE IF NOT EXISTS tws_editora;
USE tws_editora;

CREATE TABLE Usuarios (
  IdUsuarios INT AUTO_INCREMENT PRIMARY KEY,
  Nome_Usu VARCHAR(50) NOT NULL,
  Senha_Usu VARCHAR(255) NOT NULL,
  Tipo_Usu ENUM('cliente','funcionario','socia','admin') DEFAULT 'cliente',
  Email_Usu VARCHAR(100) UNIQUE,
  DescontoPrimeiraCompra TINYINT(1) DEFAULT 0
);

CREATE TABLE Clientes (
  IdCliente INT AUTO_INCREMENT PRIMARY KEY,
  IdUsuarios INT,
  Nome_Cli VARCHAR(100) NOT NULL,
  Telefone_Cli VARCHAR(20),
  Email_Cli VARCHAR(100),
  Endereco_Cli VARCHAR(200),
  FOREIGN KEY (IdUsuarios) REFERENCES Usuarios(IdUsuarios)
);

CREATE TABLE Funcionarios (
  IdFuncionarios INT AUTO_INCREMENT PRIMARY KEY,
  IdUsuarios INT,
  Nome_Func VARCHAR(100) NOT NULL,
  Email_Func VARCHAR(100),
  CPF_Func VARCHAR(20),
  Funcao_Func VARCHAR(50),
  FOREIGN KEY (IdUsuarios) REFERENCES Usuarios(IdUsuarios)
);

CREATE TABLE Equipe_Socias (
  IdEquipe_Socias INT AUTO_INCREMENT PRIMARY KEY,
  IdUsuarios INT,
  Nome_Eqs VARCHAR(100),
  Email_Eqs VARCHAR(100),
  Funcao_Eqs VARCHAR(50),
  FOREIGN KEY (IdUsuarios) REFERENCES Usuarios(IdUsuarios)
);

CREATE TABLE Autores (
  IdAutores INT AUTO_INCREMENT PRIMARY KEY,
  Nome_Aut VARCHAR(100) NOT NULL,
  Nacionalidade_Aut VARCHAR(50),
  Email_Aut VARCHAR(100)
);

CREATE TABLE Livros (
  IdLivros INT AUTO_INCREMENT PRIMARY KEY,
  Titulo_Liv VARCHAR(150) NOT NULL,
  Preco_Liv DECIMAL(10,2),
  Categoria_Liv VARCHAR(50),
  Formato ENUM('fisico','ebook','ambos') DEFAULT 'ambos',
  Estoque_Liv INT DEFAULT 0,
  ImagemPrincipal VARCHAR(255) DEFAULT 'placeholder.jpg',
  Imagem2 VARCHAR(255) DEFAULT NULL,
  Imagem3 VARCHAR(255) DEFAULT NULL
);

CREATE TABLE Servicos (
  IdServicos INT AUTO_INCREMENT PRIMARY KEY,
  Nome_Serv VARCHAR(100),
  Valor_Serv DECIMAL(10,2)
);

CREATE TABLE EditorasParceiras (
  IdEditoraParceiras INT AUTO_INCREMENT PRIMARY KEY,
  IdEquipe_Socias INT,
  Nome_Edp VARCHAR(100),
  CNPJ_Edp VARCHAR(20),
  Email_Edp VARCHAR(100),
  FOREIGN KEY (IdEquipe_Socias) REFERENCES Equipe_Socias(IdEquipe_Socias)
);

CREATE TABLE Publicacoes (
  IdPublicacoes INT AUTO_INCREMENT PRIMARY KEY,
  IdLivros INT,
  IdAutores INT,
  IdEditoraParceiras INT,
  Titulo VARCHAR(100),
  Data_Pub DATE,
  FOREIGN KEY (IdLivros) REFERENCES Livros(IdLivros),
  FOREIGN KEY (IdAutores) REFERENCES Autores(IdAutores),
  FOREIGN KEY (IdEditoraParceiras) REFERENCES EditorasParceiras(IdEditoraParceiras)
);

CREATE TABLE Fretes (
  IdFretes INT AUTO_INCREMENT PRIMARY KEY,
  Regiao VARCHAR(50),
  Valor DECIMAL(10,2),
  PrazoEstimado VARCHAR(50)
);

CREATE TABLE Vendas (
  IdVendas INT AUTO_INCREMENT PRIMARY KEY,
  IdCliente INT,
  IdFuncionarios INT,
  IdFretes INT,
  Data_Ven DATE,
  Quantidade_Ven INT,
  Valor_Total_Ven DECIMAL(10,2),
  Status_Ven ENUM('Pendente','Pago','Cancelado') DEFAULT 'Pendente',
  FOREIGN KEY (IdCliente) REFERENCES Clientes(IdCliente),
  FOREIGN KEY (IdFuncionarios) REFERENCES Funcionarios(IdFuncionarios),
  FOREIGN KEY (IdFretes) REFERENCES Fretes(IdFretes)
);

CREATE TABLE Livros_Has_Vendas (
  IdLivros INT,
  IdVendas INT,
  Quantidade INT,
  Subtotal DECIMAL(10,2),
  PRIMARY KEY (IdLivros, IdVendas),
  FOREIGN KEY (IdLivros) REFERENCES Livros(IdLivros) ON DELETE CASCADE,
  FOREIGN KEY (IdVendas) REFERENCES Vendas(IdVendas) ON DELETE CASCADE
);

CREATE TABLE Autores_Has_Livros (
  IdAutores INT,
  IdLivros INT,
  PRIMARY KEY (IdAutores, IdLivros),
  FOREIGN KEY (IdAutores) REFERENCES Autores(IdAutores) ON DELETE CASCADE,
  FOREIGN KEY (IdLivros) REFERENCES Livros(IdLivros) ON DELETE CASCADE
);

CREATE TABLE Cupons (
  IdCupons INT AUTO_INCREMENT PRIMARY KEY,
  Codigo VARCHAR(50) NOT NULL,
  DescontoPercentual DECIMAL(5,2),
  DataValidade DATE,
  UsoMaximo INT
);

CREATE TABLE Cupons_Usados (
  IdCupons_Usados INT AUTO_INCREMENT PRIMARY KEY,
  IdUsuarios INT,
  IdCupons INT,
  DataUso DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (IdUsuarios) REFERENCES Usuarios(IdUsuarios),
  FOREIGN KEY (IdCupons) REFERENCES Cupons(IdCupons)
);

INSERT INTO Usuarios (Nome_Usu, Senha_Usu, Email_Usu, Tipo_Usu) VALUES
('admin', 'adminPIDS', 'twsdomingos@gmail.com', 'admin'),
('samara.regina', '123456', 'samara.regina@tws.com', 'socia'),
('taina.oliveira', '123456', 'taina.oliveira@tws.com', 'socia');

INSERT INTO Equipe_Socias (Nome_Eqs, Email_Eqs, Funcao_Eqs, IdUsuarios) VALUES
('Samara Regina', 'samara.regina@tws.com', 'Sócia', 2),
('Tainá Oliveira', 'taina.oliveira@tws.com', 'Sócia', 3),
('Samara Vitória', 'samara.vitoria@tws.com', 'Sócia', NULL),
('Wydlla Rayane', 'wydlla.rayane@tws.com', 'Sócia', NULL),
('Breno Corvelino', 'breno.corvelino@tws.com', 'Gerente', NULL),
('Janice Porcel', 'janice.porcel@tws.com', 'Editor-Chef', NULL),
('Bruna Martins', 'bruna.martins@tws.com', 'Revisadora', NULL),
('Clara Limeira', 'clara.limeira@tws.com', 'Diagramadora', NULL),
('Cátia Lamenha', 'catia.lamenha@tws.com', 'Designer Gráfico', NULL),
('Josué Seleno', 'josue.seleno@tws.com', 'Ilustrador', NULL),
('Carlos Milão', 'carlos.milao@tws.com', 'Marketing Digital', NULL),
('Sandra Jaciel', 'sandra.jaciel@tws.com', 'Assessoria de Imprensa', NULL),
('Clara Roma', 'clara.roma@tws.com', 'Equipe Comercial', NULL),
('Miguel Horácio', 'miguel.horacio@tws.com', 'Recursos Humanos', NULL),
('Graça Cordeiro', 'graca.cordeiro@tws.com', 'Contabilidade', NULL),
('Mariana Dalila', 'mariana.dalila@tws.com', 'Jurídico', NULL);

INSERT INTO Autores (Nome_Aut, Nacionalidade_Aut, Email_Aut) VALUES
('Machado de Assis', 'Brasileiro', 'machado@literatura.com'),
('Clarice Lispector', 'Brasileira', 'clarice@literatura.com'),
('J. K. Rowling', 'Britânica', 'jk.rowling@literatura.com'),
('Stephen King', 'Americano', 'stephen.king@horror.com'),
('George Orwell', 'Britânico', 'orwell@classicos.com'),
('Paulo Coelho', 'Brasileiro', 'paulo.coelho@literatura.com'),
('Cecilia Meireles', 'Brasileira', 'cecilia@poesia.com'),
('Jane Austen', 'Britânica', 'austen@classicos.com'),
('João Guimarães Rosa', 'Brasileiro', 'rosa@literatura.com'),
('Agatha Christie', 'Britânica', 'agatha@mistério.com');

INSERT INTO Livros 
(Titulo_Liv, Preco_Liv, Categoria_Liv, Formato, Estoque_Liv, ImagemPrincipal, Imagem2, Imagem3)
VALUES
('Dom Casmurro', 42.90, 'Romance', 'fisico', 30,
 'domcasmurro1.jpg', 'domcasmurro2.jpg', 'domcasmurro3.jpg'),
('A Hora da Estrela', 34.90, 'Ficção', 'ambos', 25,
 'ahoradaestrela1.jpg', 'ahoradaestrela2.jpg', 'ahoradaestrela3.jpg'),
('Harry Potter e a Pedra Filosofal', 59.90, 'Fantasia', 'ambos', 50,
 'hp1.jpg', 'hp2.jpg', 'hp3.jpg'),
('O Iluminado', 69.90, 'Terror', 'fisico', 20,
 'oiluminado1.jpg', 'oiluminado2.jpg', 'oiluminado3.jpg'),
('1984', 49.90, 'Distopia', 'ambos', 40,
 '1984_1.jpg', '1984_2.jpg', '1984_3.jpg'),
('O Alquimista', 39.90, 'Autoajuda', 'ebook', 35,
 'oalquimista1.jpg', 'oalquimista2.jpg', 'oalquimista3.jpg'),
('Romanceiro da Inconfidência', 29.90, 'Poesia', 'ebook', 15,
 'romanceiro1.jpg', 'romanceiro2.jpg', 'romanceiro3.jpg'),
('Orgulho e Preconceito', 45.90, 'Romance', 'fisico', 28,
 'orgulhoepreconceito1.jpg', 'orgulhoepreconceito2.jpg', 'orgulhoepreconceito3.jpg'),
('Grande Sertão: Veredas', 54.90, 'Regionalismo', 'fisico', 18,
 'grandesertao1.jpg', 'grandesertao2.jpg', 'grandesertao3.jpg'),
('Assassinato no Expresso do Oriente', 47.90, 'Mistério', 'ambos', 22,
 'expresso1.jpg', 'expresso2.jpg', 'expresso3.jpg');

INSERT INTO Autores_Has_Livros (IdAutores, IdLivros) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 4),
(5, 5),
(6, 6),
(7, 7),
(8, 8),
(9, 9),
(10, 10);

INSERT INTO EditorasParceiras (Nome_Edp, CNPJ_Edp, Email_Edp) VALUES
('Editora Nova Geração', '12.345.678/0001-90', 'contato@novageracao.com.br'),
('Editora Horizonte', '98.765.432/0001-55', 'contato@horizonteeditora.com.br'),
('Editora Lumina', '11.222.333/0001-44', 'contato@luminapub.com.br'),
('Editora Ponto & Vírgula', '55.666.777/0001-22', 'contato@pontoevirgula.com.br');

INSERT INTO Publicacoes (Titulo, Data_Pub, IdAutores, IdEditoraParceiras) VALUES
('Dom Casmurro', '2020-01-10', 1, 1),
('A Hora da Estrela', '2021-03-25', 2, 1),
('Harry Potter e a Pedra Filosofal', '2023-07-15', 3, 3),
('O Iluminado', '2022-10-31', 4, 2),
('1984', '2020-05-12', 5, 4),
('O Alquimista', '2021-09-22', 6, 1),
('Romanceiro da Inconfidência', '2020-08-14', 7, 3),
('Orgulho e Preconceito', '2021-04-08', 8, 4),
('Grande Sertão: Veredas', '2022-02-20', 9, 2),
('Assassinato no Expresso do Oriente', '2023-06-11', 10, 3);

INSERT INTO Servicos (Nome_Serv, Valor_Serv) VALUES
('Publicação de Livro Físico', 350.00),
('Publicação de E-book', 200.00),
('Revisão e Diagramação', 150.00),
('Criação de Capa Profissional', 180.00),
('Marketing Literário', 250.00),
('Consultoria Editorial', 220.00);

INSERT INTO Cupons (Codigo, DescontoPercentual, DataValidade, UsoMaximo) VALUES
('BEMVINDO5', 5.00, '2026-01-01', 1000),
('DESCONTO10', 10.00, '2025-12-31', 500),
('BLACKFRIDAY25', 25.00, '2025-11-30', 200),
('FRETEGRATIS', 100.00, '2025-12-15', 150),
('VIP20', 20.00, '2026-06-01', 50);