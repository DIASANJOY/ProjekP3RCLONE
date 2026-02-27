-- Characters Table
CREATE TABLE IF NOT EXISTS characters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    role VARCHAR(100),
    description TEXT,
    persona VARCHAR(100),
    image_url VARCHAR(255),
    is_sees BOOLEAN DEFAULT TRUE
);

-- Bosses Table (Arcana Shadows)
CREATE TABLE IF NOT EXISTS bosses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    arcana VARCHAR(50),
    description TEXT,
    image_url VARCHAR(255)
);

-- Story Table
CREATE TABLE IF NOT EXISTS story (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    content TEXT
);

-- Characters Data (S.E.E.S. & Strega)
TRUNCATE TABLE characters;
INSERT INTO characters (name, role, persona, description, image_url, is_sees) VALUES 
-- S.E.E.S.
('Makoto Yuki', 'S.E.E.S. Leader', 'Orpheus', 'A second-year student who awakens to the power of Persona after moving to Tatsumi Port Island.', 'assets/images/chars/makoto.jpg', TRUE),
('Yukari Takeba', 'S.E.E.S. Member', 'Io', 'A popular girl with a strong will. She uses a bow and specializes in wind magic.', 'assets/images/chars/yukari.jpg', TRUE),
('Junpei Iori', 'S.E.E.S. Member', 'Hermes', 'The class clown and the protagonist\'s best friend. He uses a two-handed sword.', 'assets/images/chars/junpei.jpg', TRUE),
('Akihiko Sanada', 'S.E.E.S. Member', 'Polydeuces', 'A third-year student and captain of the boxing team. He fights with his fists.', 'assets/images/chars/akihiko.jpg', TRUE),
('Mitsuru Kirijo', 'S.E.E.S. Founder', 'Penthesilea', 'The heiress of the Kirijo Group and the student council president.', 'assets/images/chars/mitsuru.jpg', TRUE),
('Fuuka Yamagishi', 'S.E.E.S. Navigator', 'Lucia', 'A timid girl who provides navigation and support for the team in battle.', 'assets/images/chars/fuuka.jpg', TRUE),
('Aigis', 'S.E.E.S. Member', 'Palladion', 'An anti-shadow suppression weapon with a human heart.', 'assets/images/chars/aigis.jpg', TRUE),
('Ken Amada', 'S.E.E.S. Member', 'Nemesis', 'An elementary school student who joins S.E.E.S. to seek revenge.', 'assets/images/chars/ken.jpg', TRUE),
('Koromaru', 'S.E.E.S. Member', 'Cerberus', 'A loyal Shiba Inu who can summon a Persona.', 'assets/images/chars/koromaru.jpg', TRUE),
('Shinjiro Aragaki', 'S.E.E.S. Member', 'Castor', 'A dependable former member of S.E.E.S. who rejoins the team.', 'assets/images/chars/shinjiro.jpg', TRUE),
-- Strega
('Takaya Sakaki', 'Strega Leader', 'Hypnos', 'The charismatic leader of Strega who views the Dark Hour as a gift.', 'assets/images/chars/takaya.jpg', FALSE),
('Jin Shirato', 'Strega Strategist', 'Moros', 'The tactical mind of Strega and a master of technology and explosives.', 'assets/images/chars/jin.jpg', FALSE),
('Chidori Yoshino', 'Strega Member', 'Medea', 'A mysterious artist who can use her Persona to heal and manipulate objects.', 'assets/images/chars/chidori.jpg', FALSE);

-- Bosses Data (Arcana Shadows)
TRUNCATE TABLE bosses;
INSERT INTO bosses (name, arcana, description, image_url) VALUES 
('The Priestess', 'II. Priestess', 'The first major Arcana Shadow encountered on the monorail. It attempts to speed the train up to a crash, forcing S.E.E.S. to stop it before time runs out.', 'assets/images/bosses/P3_Priestess_Shadow_Model.png'),
('The Empress', 'III. Empress', 'One of the two Shadows encountered at the club. She embodies the reversed Empress, displaying selfishness and vanity. She uses Paradigm Shift to change her weaknesses.', 'assets/images/bosses/P3R_Empress_Shadow_Model.png'),
('The Emperor', 'IV. Emperor', 'The partner of the Empress. He represents the reversed Emperor, showing tyranny and control. Like the Empress, he uses Paradigm Shift to adapt his defenses.', 'assets/images/bosses/P3R_Emperor_Shadow_Model.png'),
('The Hierophant', 'V. Hierophant', 'A Shadow resembling a papal figure on a chair. It repels almost all attacks and was encountered in a love hotel.', 'assets/images/bosses/P3R_Hierophant_Shadow_Model.png'),
('The Lovers', 'VI. Lovers', 'A large, heart-shaped Shadow surrounded by angelic wings. It has the power to charm its victims and was fought alongside the Hierophant.', 'assets/images/bosses/P3R_Lovers_Shadow_Model.png'),
('The Chariot', 'VII. Chariot', 'A tank-like Shadow that physically merged with the Justice Shadow. It possesses high defense and physical power.', 'assets/images/bosses/P3R_Chariot_Shadow_Model.png'),
('The Justice', 'VIII. Justice', 'A tank-like Shadow that merged with the Chariot. It complements the Chariot\'s power with its own.', 'assets/images/bosses/P3R_Justice_Shadow_Model.png'),
('The Hermit', 'IX. Hermit', 'A Shadow that hid underground and charged electricity to attack. It caused a massive blackout across Tatsumi Port Island.', 'assets/images/bosses/P3R_Hermit_Shadow_Model.png'),
('The Fortune', 'X. Fortune', 'A wheel-shaped Shadow that fought alongside Strength. It uses the "Wheel of Fortune" to dictate the flow of battle.', 'assets/images/bosses/P3R_Fortune_Shadow_Model.png'),
('The Strength', 'XI. Strength', 'A muscular Shadow that fought alongside Fortune. It uses physical attacks and protects the Fortune Shadow.', 'assets/images/bosses/P3R_Strength_Shadow_Model.png'),
('The Hanged Man', 'XII. Hanged Man', 'A Shadow that hangs from the sky, controlling statues to fight for it. It represents sacrifice and was the cause of the Dark Hour\'s persistence.', 'assets/images/bosses/P3R_Hanged_Man_Shadow_Model.png'),
('Nyx Avatar', 'Death', 'The harbinger of the Fall. It possesses 13 phases, each representing an Arcana, and tests humanity\'s will to live.', 'assets/images/bosses/nyx final bos.jpg');

-- Story Data
TRUNCATE TABLE story;
INSERT INTO story (title, content) VALUES 
('The Dark Hour', 'A hidden 25th hour that exists between one day and the next. Only those with the potential can perceive it.'),
('Tartarus', 'A massive tower that appears during the Dark Hour, serving as the nest for Shadows.');
