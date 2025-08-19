CREATE DATABASE DiveCompetition;
CREATE USER 'diverTestUser'@'%' IDENTIFIED BY 'diverTest0!a';
GRANT select, insert, update on DiveCompetition.* to 'diverTestUser'@'%';

CREATE TABLE `DiveCompetition`.`Diver` (
  `DiverID` INT NOT NULL AUTO_INCREMENT,
  `FullName` VARCHAR(80) NULL,
  PRIMARY KEY (`DiverID`));

INSERT INTO `DiveCompetition`.`Diver` (`FullName`) VALUES ('Jocelyn Richardt');
INSERT INTO `DiveCompetition`.`Diver` (`FullName`) VALUES ('Marissa Richardt');

