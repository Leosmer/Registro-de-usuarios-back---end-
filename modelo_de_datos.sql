
create  database bd20240217_Leosmer;
use bd20240217_Leosmer;
create table personas(
  id integer auto_increment,
  nombres varchar(80),
  apellidos varchar(80),
  cedula varchar(10),
  sexo char(1),
  fechanac date,
  direccion text,
  telefono varchar(30),
  correo varchar(60),
  primary key(id),
  unique (cedula),
  unique (correo)
);

