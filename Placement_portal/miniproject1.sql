
-- SQL Dump for miniproject with web input readiness



-- Drop tables if they exist to avoid duplication


CREATE TABLE company (
  companyname VARCHAR(20) PRIMARY KEY
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO company (companyname) VALUES
('amazon'), ('apple'), ('capgemini'), ('google'), ('infosys'),
('microsoft'), ('TCS'), ('IBM'), ('wipro'), ('oracle');

CREATE TABLE student (
  regdno VARCHAR(11) PRIMARY KEY,
  name VARCHAR(40) NOT NULL,
  email VARCHAR(40) NOT NULL,
  contact BIGINT(11) NOT NULL,
  dob DATE NOT NULL,
  password VARCHAR(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE marks (
  regdno VARCHAR(11) PRIMARY KEY,
  cgpa FLOAT(10,2) DEFAULT 0.00,
  backlogs INT(11) DEFAULT 0,
  FOREIGN KEY (regdno) REFERENCES student(regdno) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE package (
  id INT AUTO_INCREMENT PRIMARY KEY,
  regdno VARCHAR(11),
  companyname VARCHAR(30) NOT NULL,
  package FLOAT NOT NULL,
  file VARCHAR(100) NOT NULL,
  FOREIGN KEY (regdno) REFERENCES student(regdno)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE staff (
  role VARCHAR(20) PRIMARY KEY,
  staff_name VARCHAR(40) NOT NULL,
  password VARCHAR(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO staff (role, staff_name, password) VALUES
('admin', 'admin', 'admin'),
('hod', 'hod', 'hod');
