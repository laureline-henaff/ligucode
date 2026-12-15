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

CREATE TABLE mrbs_area (
    id INT PRIMARY KEY,
    area_name VARCHAR(100) NOT NULL,
    disabled TINYINT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE mrbs_room (
    id INT PRIMARY KEY,
    area_id INT NOT NULL,
    room_name VARCHAR(100) NOT NULL,
    disabled TINYINT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE mrbs_entry (
    id INT PRIMARY KEY,
    room_id INT NOT NULL,
    start_time INT NOT NULL,
    end_time INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO mrbs_area VALUES (1, 'Maison des Ligues', 0), (2, 'Zone fermeture CI', 1);
INSERT INTO mrbs_room VALUES (11, 1, 'Salle Horizon CI', 0), (12, 1, 'Salle Atlas CI', 0),
    (13, 1, 'Salle fermeture CI', 1), (21, 2, 'Salle de la zone fermeture CI', 0);

-- Le 29/03/2026 dure 23 heures en Europe/Paris. Les entrées 3 et 4 touchent les bornes sans les franchir.
INSERT INTO mrbs_entry VALUES
    (1, 11, 1774737000, 1774739700),
    (2, 12, 1774767600, 1774771200),
    (3, 11, 1774737000, 1774738800),
    (4, 12, 1774821600, 1774825200),
    (5, 13, 1774767600, 1774771200),
    (6, 21, 1774767600, 1774771200);
