CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE مشاريع (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE مواقع بناء (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  address VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE مواد بناء (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE مشاريع_مواقع بناء (
  id INT AUTO_INCREMENT,
  مشروع_id INT NOT NULL,
  مواقع بناء_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (مشروع_id) REFERENCES مشاريع(id),
  FOREIGN KEY (مواقع بناء_id) REFERENCES مواقع بناء(id)
);

CREATE TABLE مشاريع_مواد بناء (
  id INT AUTO_INCREMENT,
  مشروع_id INT NOT NULL,
  مواد بناء_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (مشروع_id) REFERENCES مشاريع(id),
  FOREIGN KEY (مواد بناء_id) REFERENCES مواد بناء(id)
);

CREATE TABLE مواقع بناء_مواد بناء (
  id INT AUTO_INCREMENT,
  مواقع بناء_id INT NOT NULL,
  مواد بناء_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (مواقع بناء_id) REFERENCES مواقع بناء(id),
  FOREIGN KEY (مواد بناء_id) REFERENCES مواد بناء(id)
);

INSERT INTO users (username, email, password, role)
VALUES ('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO مشاريع (name, description)
VALUES ('مشروع 1', 'وصف مشروع 1'),
       ('مشروع 2', 'وصف مشروع 2');

INSERT INTO مواقع بناء (name, address)
VALUES ('مواقع بناء 1', 'عنوان مواقع بناء 1'),
       ('مواقع بناء 2', 'عنوان مواقع بناء 2');

INSERT INTO مواد بناء (name, description)
VALUES ('مادة بناء 1', 'وصف مادة بناء 1'),
       ('مادة بناء 2', 'وصف مادة بناء 2');

INSERT INTO مشاريع_مواقع بناء (مشروع_id, مواقع بناء_id)
VALUES (1, 1),
       (1, 2),
       (2, 1);

INSERT INTO مشاريع_مواد بناء (مشروع_id, مواد بناء_id)
VALUES (1, 1),
       (1, 2),
       (2, 1);

INSERT INTO مواقع بناء_مواد بناء (مواقع بناء_id, مواد بناء_id)
VALUES (1, 1),
       (1, 2),
       (2, 1);