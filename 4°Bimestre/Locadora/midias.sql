CREATE TABLE midias ( 
    id int AUTO_INCREMENT not null, 
    tipo varchar(10) not null, 
    titulo varchar(50) not null, 
    autor varchar(50) not null, 
    anoLancamento year not null, 
    genero varchar(50) not null, 
    disponivel bool not null, 
    duracaoMinutos int, 
    plataforma varchar(30), 
    nroPaginas int, 
    CONSTRAINT pk_id PRIMARY KEY (id) 
);