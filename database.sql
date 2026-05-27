CREATE TABLE users (
                       id INT AUTO_INCREMENT PRIMARY KEY,
                       nickname VARCHAR(100)
);

CREATE TABLE articles (
                          id INT AUTO_INCREMENT PRIMARY KEY,
                          title VARCHAR(255),
                          text TEXT,
                          author_id INT,
                          FOREIGN KEY (author_id) REFERENCES users(id)
);