-- create the user table 
create table users (
	
    firstName varchar(76),
    lastName varchar(76),
    email varchar(51) unique,
    password varchar(50),
    username varchar(75),
    Primary Key (username)
    
);

-- The userRoles table each user will have a list of Rolse asscoicated with their username 
create table userRoles (
 username varchar(76),
 userRole varchar(75),
 Foreign Key (username) references users(username)
 );
 
 insert into users(firstname, lastname, email, password, username) Values 
 ('John', 'Doe','genericEmal@web.com', 'Software1!', 'JohnDoe1'),
 ('Jane', 'Doe','genericer@geb.com', 'Math12#', 'JaneDoe1'),
 ('Sue', 'Susan','SueSusan@web.com', 'Password43@', 'SueSue'),
 ('Mary', 'John','maryJohnJhon@web.com', 'OtherPassword1@', 'BigM'),
 ('Joe', 'Schmoe','anEmail@web.com', 'aEncryption1*', 'ThatGuy');
 
 insert into userRoles(username, userRole) Values
 ('JohnDoe1', 'User'),
 ('JaneDoe1', 'User'),
 ('SueSue', 'User'),
 ('BigM', 'User'),
 ('ThatGuy', 'Admin');
 
 select * from users; 
 select * from userRoles;
 
