

CREATE DATABASE IF NOT EXISTS utulok CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE utulok;


CREATE TABLE IF NOT EXISTS users (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50)  NOT NULL UNIQUE,
    email       VARCHAR(255) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL COMMENT 'bcrypt hash',
    role        ENUM('admin', 'staff') NOT NULL DEFAULT 'staff',
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS species (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL UNIQUE,
    icon        VARCHAR(50)  NOT NULL DEFAULT '🐾',
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS animals (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(100)  NOT NULL,
    species_id      INT UNSIGNED  NOT NULL,
    breed           VARCHAR(100)  NULL,
    age_years       TINYINT UNSIGNED NOT NULL DEFAULT 0,
    age_months      TINYINT UNSIGNED NOT NULL DEFAULT 0,
    gender          ENUM('male', 'female', 'unknown') NOT NULL DEFAULT 'unknown',
    size            ENUM('small', 'medium', 'large', 'xlarge') NOT NULL DEFAULT 'medium',
    color           VARCHAR(100)  NULL,
    description     TEXT          NULL,
    health_status   ENUM('healthy', 'sick', 'recovering', 'special_needs') NOT NULL DEFAULT 'healthy',
    vaccinated      TINYINT(1) NOT NULL DEFAULT 0,
    neutered        TINYINT(1) NOT NULL DEFAULT 0,
    microchipped    TINYINT(1) NOT NULL DEFAULT 0,
    status          ENUM('available', 'adopted', 'reserved', 'quarantine') NOT NULL DEFAULT 'available',
    intake_date     DATE NOT NULL,
    adopted_date    DATE NULL,
    photo           VARCHAR(500)  NULL COMMENT 'URL or file path',
    created_by      INT UNSIGNED NULL,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY fk_animal_species (species_id) REFERENCES species(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY fk_animal_user (created_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE,
    INDEX idx_status (status),
    INDEX idx_species (species_id),
    INDEX idx_intake_date (intake_date),
    FULLTEXT idx_search (name, breed, description)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS adoptions (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    animal_id       INT UNSIGNED NOT NULL,
    first_name      VARCHAR(100) NOT NULL,
    last_name       VARCHAR(100) NOT NULL,
    email           VARCHAR(255) NOT NULL,
    phone           VARCHAR(20)  NULL,
    address         VARCHAR(500) NULL,
    message         TEXT         NULL,
    status          ENUM('pending', 'approved', 'rejected', 'completed') NOT NULL DEFAULT 'pending',
    processed_by    INT UNSIGNED NULL,
    processed_at    TIMESTAMP NULL,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY fk_adoption_animal (animal_id) REFERENCES animals(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY fk_adoption_user (processed_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE,
    INDEX idx_animal (animal_id),
    INDEX idx_status (status),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS posts (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(255) NOT NULL,
    slug        VARCHAR(255) NOT NULL UNIQUE,
    excerpt     VARCHAR(500) NULL,
    content     LONGTEXT NOT NULL,
    author_id   INT UNSIGNED NULL,
    published   TINYINT(1) NOT NULL DEFAULT 0,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY fk_post_author (author_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE,
    INDEX idx_published (published),
    INDEX idx_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO species (name, icon) VALUES
    ('Pes', '🐕'),
    ('Mačka', '🐈'),
    ('Králik', '🐇'),
    ('Morča', '🐹'),
    ('Vták', '🦜'),
    ('Iné', '🐾');

INSERT INTO users (username, email, password, role) VALUES
    ('admin', 'admin@utulok.sk', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

INSERT INTO animals (name, species_id, breed, age_years, age_months, gender, size, color, description, health_status, vaccinated, neutered, microchipped, status, intake_date, photo) VALUES
    ('Rex', 1, 'Nemecký ovčiak', 3, 0, 'male', 'large', 'Čierno-hnedá', 'Rex je priateľský a aktívny pes, ktorý miluje dlhé prechádzky a hry. Bol nájdený na ulici a po veterinárnom vyšetrení je úplne zdravý. Vychádza dobre s deťmi aj inými psami.', 'healthy', 1, 1, 1, 'available', '2024-01-15', 'https://images.unsplash.com/photo-1589941013453-ec89f33b5e95?w=600'),
    ('Luna', 2, 'Perzská mačka', 2, 6, 'female', 'medium', 'Biela', 'Luna je pokojná a láskyplná mačička. Rada sa maznuje a trávi čas na kolenách svojho majiteľa. Ideálna pre bytové bývanie.', 'healthy', 1, 1, 1, 'available', '2024-02-10', 'https://images.unsplash.com/photo-1574158622682-e40e69881006?w=600'),
    ('Bobík', 1, 'Labrador retriever', 1, 3, 'male', 'large', 'Zlatá', 'Bobík je mladý a energický labrador plný hravosti. Potrebuje aktívneho majiteľa s veľkým záhradom alebo prístupom k parku.', 'healthy', 1, 0, 1, 'available', '2024-03-05', 'https://images.unsplash.com/photo-1537151608828-ea2b11777ee8?w=600'),
    ('Mišo', 2, 'Domáca mačka', 5, 0, 'male', 'medium', 'Sivá s bielymi pruhmi', 'Mišo je starší mačúrik, ktorý hľadá pokojný domov. Je veľmi oddaný svojmu majiteľovi a rád sleduje televíziu.', 'healthy', 1, 1, 1, 'available', '2024-01-20', 'https://images.unsplash.com/photo-1543466835-00a7907e9de1?w=600'),
    ('Snehulienka', 3, 'Zakrslý králik', 0, 8, 'female', 'small', 'Biela', 'Roztomilá biela králičica, veľmi krotká a ľahko sa s ňou zaobchádza. Vhodná aj pre deti.', 'healthy', 1, 0, 0, 'available', '2024-04-01', 'https://images.unsplash.com/photo-1585110396000-c9ffd4e4b308?w=600'),
    ('Athos', 1, 'Beagle', 4, 0, 'male', 'medium', 'Trojfarebný', 'Athos je inteligentný beagle s jemnou povahou. Rád sleduje pachy a potrebuje pravidelnú aktivitu. Dobre vychádza s inými psami.', 'healthy', 1, 1, 1, 'available', '2024-02-28', 'https://images.unsplash.com/photo-1505628346881-b72b27e84530?w=600');

INSERT INTO posts (title, slug, excerpt, content, author_id, published) VALUES
    ('Vitajte v útulku Labky', 'vitajte-v-utulku-labky', 'Sme tu pre zvieratá, ktoré potrebujú nový domov.', '<p>Vitajte na stránkach útulku <strong>Labky</strong>! Naším poslaním je pomáhať opusteným a týraným zvieratám nájsť milujúci domov.</p><p>Každý rok zachraňujeme stovky zvierat a hľadáme pre nich tých najlepších majiteľov. Veríme, že každé zviera si zaslúži druhú šancu.</p>', 1, 1),
    ('Ako prebieha adopcia?', 'ako-prebieha-adopcia', 'Všetko čo potrebujete vedieť o procese adopcie.', '<p>Proces adopcie v našom útulku je jednoduchý a transparentný. Skladá sa z niekoľkých krokov:</p><ol><li>Vyplňte žiadosť online alebo osobne</li><li>Navštívte útulok a stretnite sa so zvieraťom</li><li>Pohovor s našim tímom</li><li>Schválenie žiadosti</li><li>Odovzdanie zvieraťa</li></ol>', 1, 1),
    ('Jar prináša nové prírastky', 'jar-prinasa-nove-prirastky', 'Tento rok sme zachránili rekordný počet zvierat.', '<p>Jarné mesiace sú vždy rušné v každom útulku. Tento rok sa nám podarilo zachrániť rekordný počet zvierat a mnohé z nich už našli nový domov.</p><p>Ďakujeme všetkým adopčným rodinám za ich lásku a trpezlivosť!</p>', 1, 1);
