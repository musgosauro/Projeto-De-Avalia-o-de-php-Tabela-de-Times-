CREATE DATABASE projeto_time;

USE projeto_time;

CREATE TABLE times (
	id INTEGER auto_increment primary key,
    nome VARCHAR(255) NOT NULL,
	titulos INTEGER
);

INSERT INTO times (nome, titulos) VALUES ('Montreal Canadiens',24);
INSERT INTO times (nome, titulos) VALUES ('Boston Bruins',16);
INSERT INTO times (nome, titulos) VALUES ('Toronto Maple Leafs',16);
INSERT INTO times (nome, titulos) VALUES ('Chicago Blackhawks',16);
INSERT INTO times (nome, titulos) VALUES ('Detroit Red Wings',16);