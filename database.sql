create database pis_db;
use pis_db;

create table inventory (
	id int auto_increment primary key,
    product_name varchar(20) not null,
    category varchar(10) not null,
    price int not null,
    quantity int not null,
    supplier varchar(20) not null
);

select * from inventory;

drop database pis_db;