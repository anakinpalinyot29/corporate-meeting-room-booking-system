DROP DATABASE IF EXISTS meetroom;
CREATE DATABASE meetroom;
use meetroom;

-- Create a table for meeting rooms
CREATE TABLE Room (
    roomID INT PRIMARY KEY AUTO_INCREMENT,
    roomName VARCHAR(50) NOT NULL,
    capacity INT NOT NULL,
    description VARCHAR(255),
    image_name  VARCHAR(255)
);

CREATE TABLE Schedule (
    roomID      INT NOT NULL,
    day         BIT(7) NOT NULL,
    open_time   char(5) not NULL,
    close_time  char(5) not null,
    CONSTRAINT unique_schedule UNIQUE (roomID, day, open_time, close_time),
    CONSTRAINT FK_Schedule_room FOREIGN KEY (roomID)
        REFERENCES Room(roomID) ON DELETE CASCADE
);

-- Create User table
CREATE TABLE User (
    username    VARCHAR(50) PRIMARY KEY,
    pass        VARBINARY(255) NOT NULL,
    fname       VARCHAR(50) NOT NULL,
    lname       VARCHAR(50) NOT NULL,
    contact     CHAR(10) NOT NULL
);

-- Create Admin table
CREATE TABLE Admin (
    username    VARCHAR(50) PRIMARY KEY,
    pass        VARBINARY(255) NOT NULL,
    fname       VARCHAR(50) NOT NULL,
    lname       VARCHAR(50) NOT NULL
);

-- Create a table for bookings
CREATE TABLE Booking (
    bookID INT PRIMARY KEY AUTO_INCREMENT,
    roomID INT NOT NULL,
    u_username  VARCHAR(50) NOT NULL,
    bookedDate  DATE NOT NULL,
    startTime CHAR(5) NOT NULL,
    endTime CHAR(5) NOT NULL,
    ad_username VARCHAR(50),
    CONSTRAINT FK_Booking_user FOREIGN KEY (u_username) REFERENCES User(username)
        ON DELETE CASCADE,
    CONSTRAINT FK_Booking_admin FOREIGN KEY (ad_username) REFERENCES Admin(username)
        ON DELETE CASCADE,
    CONSTRAINT FK_Booking_room FOREIGN KEY (roomID)
        REFERENCES Room (roomID) ON DELETE CASCADE
);

CREATE TABLE Cancellation (
    bookID      INT NOT NULL PRIMARY KEY,
    detail      VARCHAR(255) NOT NULL,
    CONSTRAINT FK_cancellation FOREIGN KEY (bookID)
        REFERENCES Booking (bookID)
        ON DELETE CASCADE
);

USE meetroom;

INSERT INTO Admin (username, pass, fname, lname)
    VALUES ('admin', AES_ENCRYPT('admin', 'pass'), 'John', 'Dee');

-- Create User and Grant Permission
CREATE USER IF NOT EXISTS 'roomAdmin'@'localhost' IDENTIFIED BY 'admin';
CREATE USER IF NOT EXISTS  'roomUser'@'localhost' IDENTIFIED BY 'user';
GRANT ALL PRIVILEGES ON meetroom.* TO 'roomAdmin'@'localhost';
GRANT SELECT, INSERT ON meetroom.* TO 'roomUser'@'localhost';
FLUSH PRIVILEGES;

DELIMITER //
CREATE TRIGGER bookingLimit
BEFORE INSERT ON Booking
FOR EACH ROW
BEGIN
DECLARE num INT;
SELECT COUNT(bookID) INTO num FROM Booking b WHERE b.u_username = NEW.u_username AND NEW.bookedDate = CURRENT_DATE() AND b.bookedDate = CURRENT_DATE() AND
b.bookID NOT IN 
	(SELECT bookID FROM Cancellation);
IF num >= 2 THEN
SIGNAL SQLSTATE '45000'
SET MESSAGE_TEXT = 'Reach maximum Limit of Booking in One Day';
END IF;
END //

DELIMITER ;
