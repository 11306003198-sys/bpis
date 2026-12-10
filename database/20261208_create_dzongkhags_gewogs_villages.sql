CREATE TABLE dzongkhags (
  dzongkhag_id INT AUTO_INCREMENT PRIMARY KEY,
  dzongkhag_name VARCHAR(60) NOT NULL UNIQUE
);

CREATE TABLE gewogs (
  gewog_id INT AUTO_INCREMENT PRIMARY KEY,
  dzongkhag_id INT NOT NULL,
  gewog_name VARCHAR(60) NOT NULL,
  UNIQUE (dzongkhag_id, gewog_name),
  FOREIGN KEY (dzongkhag_id) REFERENCES dzongkhags(dzongkhag_id)
);

CREATE TABLE villages (
  village_id INT AUTO_INCREMENT PRIMARY KEY,
  gewog_id INT NOT NULL,
  village_name VARCHAR(60) NOT NULL,
  UNIQUE (gewog_id, village_name),
  FOREIGN KEY (gewog_id) REFERENCES gewogs(gewog_id)
);

INSERT INTO dzongkhags (dzongkhag_name)
VALUES ('Dzongkhag A'), ('Dzongkhag B'), ('Dzongkhag C');
 
INSERT INTO gewogs (dzongkhag_id, gewog_name)
VALUES (1, 'Gewog A1'), (1, 'Gewog A2'), (1, 'Gewog A3'),
       (2, 'Gewog B1'), (2, 'Gewog B2'),
       (3, 'Gewog C1'), (3, 'Gewog C2');
 
INSERT INTO villages (gewog_id, village_name)
VALUES (1, 'Village A1-1'), (1, 'Village A1-2'),
       (2, 'Village A2-1'), (2, 'Village A2-2'),
       (3, 'Village A3-1'),
       (4, 'Village B1-1'), (4, 'Village B1-2'), (4, 'Village B1-3'),
       (5, 'Village B2-1'),
       (6, 'Village C1-1'), (6, 'Village C1-2'),
       (7, 'Village C2-1');

