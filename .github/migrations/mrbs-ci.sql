CREATE TABLE mrbs_users (
    id INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    password CHAR(32) NOT NULL,
    level INT NOT NULL,
    email VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE mrbs_digicode (
    id INT PRIMARY KEY,
    numDigicode VARCHAR(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Empreinte du mot de passe fictif 'migration-ci', calculée comme dans l'application PHP.
INSERT INTO mrbs_users VALUES (1, 'migration-ci', '04190966e034f14d1919c28d3caec1e2', 2, 'migration@example.invalid');
INSERT INTO mrbs_digicode VALUES (42, '12AB34');
