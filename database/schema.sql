CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE زبون (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  email VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE خدمات (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE فنيون (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  email VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE طلبات_خدمة (
  id INT AUTO_INCREMENT,
  زبون_id INT NOT NULL,
  خدمات_id INT NOT NULL,
  فنيون_id INT NOT NULL,
  status ENUM('pending', 'in_progress', 'completed') NOT NULL DEFAULT 'pending',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (زبون_id) REFERENCES زبون(id),
  FOREIGN KEY (خدمات_id) REFERENCES خدمات(id),
  FOREIGN KEY (فنيون_id) REFERENCES فنيون(id)
);

CREATE TABLE user_roles (
  user_id INT NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL,
  PRIMARY KEY (user_id, role),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO زبون (name, phone, email) VALUES
('زبون 1', '0123456789', 'زبون1@example.com'),
('زبون 2', '0123456789', 'زبون2@example.com');

INSERT INTO خدمات (name, description) VALUES
('خدمة 1', 'وصف الخدمة 1'),
('خدمة 2', 'وصف الخدمة 2');

INSERT INTO فنيون (name, phone, email) VALUES
('فني 1', '0123456789', 'فني1@example.com'),
('فني 2', '0123456789', 'فني2@example.com');

INSERT INTO طلبات_خدمة (زبون_id, خدمات_id, فنيون_id) VALUES
(1, 1, 1),
(2, 2, 2);