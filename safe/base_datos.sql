create database if not exists SafeResidence;

use SafeResidence;

create table if not exists roles(
	id_rol int not null auto_increment,
    rol varchar(50) not null,
    primary key(id_rol)
);

create table if not exists Usuarios(
	id_usuario int not null auto_increment,
    nombres varchar(50) not null,
    apellidos varchar(50) not null,
    cedula varchar(15) not null,
    telefono varchar(10) null,
    usuario varchar(50) not null,
    password varchar(255) not null,
    email varchar(100) not null,
    id_rol int not null,
    primary key(id_usuario),
    unique key(usuario),
    unique key(cedula),
    foreign key(id_rol) references roles(id_rol)
);



create table if not exists ingresos(
	id_ingreso int not null auto_increment,
    fecha datetime not null,
    h_ingreso time not null,
    h_salida time not null,
	id_usuario int not null,
    observaciones text,
    primary key(id_ingreso),
    foreign key(id_usuario) references Usuarios(id_usuario)
);

create table if not exists propietarios(
	id_propietario int not null auto_increment,
    id_usuario int not null,
    primary key(id_propietario),
    foreign key(id_usuario) references Usuarios(id_usuario)
);

create table if not exists apartamentos(
	id_dep int not null auto_increment,
    numero char(4) not null,
    id_propietario int not null,
    primary key(id_dep),
    foreign key(id_propietario) references propietarios(id_propietario)
);


create table if not exists autorizaciones(
	id_autorizacion int not null auto_increment,
    f_inicio date not null,
    f_fin date not null,
    id_usuario int not null,
    observaciones text,
    primary key(id_autorizacion),
    foreign key(id_usuario) references Usuarios(id_usuario)
);

#insert into roles(rol) values('Administrador'), ('Vigilante'), ('Residente'), ('Propietario');


