use PenaconyExchange;

-- Insert Publisher
INSERT INTO Publisher (publisherName, logo, description) VALUES ("Capcom", "/PenaconyExchange/db/assets/logo/capcom_logo.png", "
Capcom began in Japan in 1979 as a manufacturer and distributor of electronic game machines. In 1983 Capcom Co., Ltd was founded and soon built a reputation for introducing cutting-edge technology and software to the video game market. Now an industry leader in the video game industry, Capcom's legacy of historic franchises in home and arcade gaming are testaments to an unparalleled commitment to excellence."), 
("Hoyoverse", "/PenaconyExchange/db/assets/logo/hoyoverse_logo.png", "HoYoverse is committed to providing immersive virtual world experiences to players around the world. We have brought fans popular games including Genshin Impact, Honkai: Star Rail, Honkai Impact 3rd, Tears of Themis, and Zenless Zone Zero, as well as a wide range of entertainment content."), 
("Bandai Namco Entertainment", "/PenaconyExchange/db/assets/logo/bandai_namco_logo.png", "Bandai Namco Entertainment is a leading Japanese video game developer and publisher, best known for iconic franchises such as Tekken, Pac-Man, Dark Souls, and Dragon Ball. The company creates immersive gaming experiences across consoles, PCs, and mobile platforms, combining innovation with a strong legacy in entertainment.");

-- Insert Categories
INSERT INTO Category (categoryName) VALUES ("Action"), ("RPG"), ("Turn Based"), ("Single Player"), ("Multiplayer"), ("Horror"), ("Investigation"), ("Tactic"), ("Open World"), ("Gatcha");

-- Insert Game
INSERT INTO Game (
    gameTitle, gameDesc, mainPicture, price, releaseDate, publisherId
) VALUES (
    'Monster Hunter Rise: Sunbreak',
    'An expansion to Monster Hunter Rise, bringing new monsters, quests, and a master rank difficulty.',
    '/PenaconyExchange/db/assets/mhr/mhr_main.jpg',  
    204.90,
    '2022-06-30',
    1
);

-- Link Game to Categories
INSERT INTO GameCategory (gameId, categoryId) VALUES
(1, 1),  -- Action
(1, 2),  -- RPG
(1, 5);  -- Multiplayer

-- Insert Minimum System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    1, 'minimum', 'Windows 10 (64-bit)',
    'Intel Core i3-4130 / AMD FX-6100',
    '8 GB RAM',
    'NVIDIA GTX 1030 / AMD Radeon RX 550',
    'Version 12',
    '36 GB available space',
    'DirectSound compatible'
);

-- Insert Recommended System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    1, 'recommended', 'Windows 10 (64-bit)',
    'Intel Core i5-4460 / AMD FX-8300',
    '8 GB RAM',
    'NVIDIA GTX 1060 / AMD Radeon RX 570',
    'Version 12',
    '36 GB available space',
    'DirectSound compatible'
);

-- Insert Game Video Trailer
INSERT INTO GamePreview (gameId, type, title, url) VALUES (
    1, 'video', 'Official Trailer', 'https://www.youtube.com/embed/DatM4U30b0M?si=3hh-uW3vDMi5flZi'
);

-- Insert Game Screenshot
INSERT INTO GamePreview (gameId, type, title, url) VALUES 
    (1, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/mhr/mhr_banner.jpg'),
    (1, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/mhr/mhr_banner2.jpg'),
    (1, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/mhr/mhr_banner3.jpg'),
    (1, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/mhr/mhr_banner4.jpg'),
    (1, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/mhr/mhr_banner5.jpg');

-- Insert Game
INSERT INTO Game (
    gameTitle, gameDesc, mainPicture, price, releaseDate, publisherId
) VALUES (
    'Monster Hunter: World',
    'Battle gigantic monsters in epic locales. Monster Hunter: World delivers a vast open-world hunting experience.',
    '/PenaconyExchange/db/assets/mhw/mhw_main.jpg',
    169.80,
    '2018-01-26',
    1
);

-- Link Game to Categories (Action, RPG)
INSERT INTO GameCategory (gameId, categoryId) VALUES
(2, 1),  -- Action
(2, 2),  -- RPG
(2, 5);  -- Multiplayer

-- Insert Minimum System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    2, 'minimum', 'Windows 7/8/10 (64-bit)',
    'Intel Core i5-4460 / AMD FX-6300',
    '8 GB RAM',
    'NVIDIA GTX 760 / AMD Radeon R7 260x',
    'Version 11',
    '48 GB available space',
    'DirectSound compatible'
);

-- Insert Recommended System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    2, 'recommended', 'Windows 10 (64-bit)',
    'Intel Core i7 3770 / AMD Ryzen 5 1500X',
    '8 GB RAM',
    'NVIDIA GTX 1060 / AMD Radeon RX 570',
    'Version 11',
    '48 GB available space',
    'DirectSound compatible'
);

-- Insert Game Video Trailer
INSERT INTO GamePreview (gameId, type, title, url) VALUES (
    2, 'video', 'Official Trailer', 'https://www.youtube.com/embed/q4AoVUamhxo?si=bcvU4cmKeyVXGYjn'
);

-- Insert Game Screenshot
INSERT INTO GamePreview (gameId, type, title, url) VALUES 
    (2, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/mhw/mhw_banner.jpg'),
    (2, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/mhw/mhw_banner2.jpg'),
    (2, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/mhw/mhw_banner3.jpg'),
    (2, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/mhw/mhw_banner4.jpg'),
    (2, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/mhw/mhw_banner5.jpg');

-- Insert Game
INSERT INTO Game (
    gameTitle, gameDesc, mainPicture, price, releaseDate, publisherId
) VALUES (
    'Honkai: Star Rail',
    'Honkai: Star Rail is a space fantasy RPG with turn-based combat and a rich sci-fi story.',
    '/PenaconyExchange/db/assets/hsr/hsr_main.jpg',
    0.00,
    '2023-04-26',
    2
);

-- Link Game to Categories (RPG, Turn-Based)
INSERT INTO GameCategory (gameId, categoryId) VALUES
(3, 2), -- RPG
(3, 3), -- Turn Based
(3, 4); -- Single Player

-- Insert Minimum System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    3, 'minimum', 'Windows 10 (64-bit)',
    'Intel Core i5',
    '8 GB RAM',
    'NVIDIA GeForce GTX 650',
    'Version 11',
    '20 GB available space',
    'DirectSound compatible'
);

-- Insert Recommended System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    3, 'recommended', 'Windows 10 (64-bit)',
    'Intel Core i7',
    '16 GB RAM',
    'NVIDIA GeForce GTX 1060 or better',
    'Version 11',
    '20 GB available space',
    'DirectSound compatible'
);

-- Insert Game Video Trailer
INSERT INTO GamePreview (gameId, type, title, url) VALUES (
    3, 'video', 'Official Trailer', 'https://www.youtube.com/embed/_2B_woXdf_E?si=5bO9maEkJjq2Msxz'
);

-- Insert Game Screenshot
INSERT INTO GamePreview (gameId, type, title, url) VALUES 
    (3, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/hsr/hsr_banner.jpg'),
    (3, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/hsr/hsr_banner2.jpg'),
    (3, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/hsr/hsr_banner3.jpg'),
    (3, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/hsr/hsr_banner4.jpg'),
    (3, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/hsr/hsr_banner5.jpg');

-- Insert Game
INSERT INTO Game (
    gameTitle, gameDesc, mainPicture, price, releaseDate, publisherId
) VALUES (
    'Genshin Impact',
    'Genshin Impact is an open-world action RPG where players explore the fantasy land of Teyvat.',
    '/PenaconyExchange/db/assets/gi/gi_main.jpg',
    0.00,
    '2020-09-28',
    2
);

-- Link to Categories: RPG, Adventure
INSERT INTO GameCategory (gameId, categoryId) VALUES
(4, 2), -- RPG
(4, 5); -- Multiplayer

-- Minimum System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    4, 'minimum', 'Windows 7 SP1 64-bit',
    'Intel Core i5 or equivalent',
    '8 GB RAM',
    'NVIDIA GT 1030 or equivalent',
    'Version 11',
    '30 GB available space',
    'DirectSound compatible'
);

-- Recommended System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    4, 'recommended', 'Windows 10 64-bit',
    'Intel Core i7 equivalent',
    '16 GB RAM',
    'NVIDIA GTX 1060 6GB or better',
    'Version 11',
    '30 GB available space',
    'DirectSound compatible'
);

-- Video Trailer
INSERT INTO GamePreview (gameId, type, title, url) VALUES (
    4, 'video', 'Official Trailer', 'https://www.youtube.com/embed/7ggMwb5tXJQ?si=zdCoK5gF7TYV_6Ge'
);

-- Screenshot
INSERT INTO GamePreview (gameId, type, title, url) VALUES 
    (4, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/gi/gi_banner.jpg'),
    (4, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/gi/gi_banner2.jpg'),
    (4, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/gi/gi_banner3.jpg'),
    (4, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/gi/gi_banner4.jpg'),
    (4, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/gi/gi_banner5.jpg');

-- Insert Game
INSERT INTO Game (
    gameTitle, gameDesc, mainPicture, price, releaseDate, publisherId
) VALUES (
    'Resident Evil 2',
    'A remake of the classic survival horror game, bringing terrifying visuals and immersive storytelling.',
    '/PenaconyExchange/db/assets/re2/re2_main.jpg',
    135.90,
    '2019-01-25',
    1
);

-- Link to Categories: Action, RPG (assuming both exist in your Category table)
INSERT INTO GameCategory (gameId, categoryId) VALUES
(5, 1), -- Action
(5, 2), -- RPG
(5, 4), -- Single Player
(5, 6); -- Horror

-- Minimum System Requirements
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    5, 'minimum', 'Windows 7 64-bit',
    'Intel Core i5-4460 / AMD FX-6300',
    '8 GB RAM',
    'NVIDIA GeForce GTX 760 / AMD Radeon R7 260x',
    'Version 11',
    '26 GB available space',
    'DirectSound compatible'
);

-- Recommended System Requirements
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    5, 'recommended', 'Windows 10 64-bit',
    'Intel Core i7-3770 / AMD FX-9590',
    '8 GB RAM',
    'NVIDIA GeForce GTX 1060 / AMD Radeon RX 480',
    'Version 11',
    '26 GB available space',
    'DirectSound compatible'
);

-- Game Trailer
INSERT INTO GamePreview (gameId, type, title, url) VALUES (
    5, 'video', 'Official Trailer', 'https://www.youtube.com/embed/u3wS-Q2KBpk?si=J6AfuThRI0hS9h9F'
);

-- Game Screenshot
INSERT INTO GamePreview (gameId, type, title, url) VALUES 
    (5, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/re2/re2_banner.jpg'),
    (5, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/re2/re2_banner2.jpg'),
    (5, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/re2/re2_banner3.jpg'),
    (5, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/re2/re2_banner4.jpg'),
    (5, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/re2/re2_banner5.jpg');


-- Insert Game
INSERT INTO Game (
    gameTitle, gameDesc, mainPicture, price, releaseDate, publisherId
) VALUES (
    'Phoenix Wright: Ace Attorney Trilogy',
    'Become Phoenix Wright and experience the thrill of battle in the courtroom. Gather evidence, question witnesses, and fight for your client’s innocence.',
    '/PenaconyExchange/db/assets/pwaa/pwaa_main.jpg',
    101.90,
    '2001-10-12',
    1 -- Capcom
);

-- Link to Categories: Investigation, RPG, Single Player
INSERT INTO GameCategory (gameId, categoryId) VALUES
(6, 7), -- Investigation
(6, 2), -- RPG
(6, 4); -- Single Player

-- Minimum System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    6, 'minimum', 'Windows 7 64-bit',
    'Intel Core i3 or equivalent',
    '4 GB RAM',
    'Intel HD Graphics 4000',
    'Version 11',
    '3 GB available space',
    'DirectSound compatible'
);

-- Recommended System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    6, 'recommended', 'Windows 10 64-bit',
    'Intel Core i5 equivalent',
    '8 GB RAM',
    'NVIDIA GTX 660 or better',
    'Version 11',
    '3 GB available space',
    'DirectSound compatible'
);

-- Video Trailer
INSERT INTO GamePreview (gameId, type, title, url) VALUES (
    6, 'video', 'Official Trailer', 'https://www.youtube.com/embed/PnYpTj_aUoA?si=o7DOhdzqLEvDYiUf'
);

-- Screenshots (5 banners, same format)
INSERT INTO GamePreview (gameId, type, title, url) VALUES 
    (6, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/pwaa/pwaa_banner.jpg'),
    (6, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/pwaa/pwaa_banner2.jpg'),
    (6, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/pwaa/pwaa_banner3.jpg'),
    (6, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/pwaa/pwaa_banner4.jpg'),
    (6, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/pwaa/pwaa_banner5.jpg');

-- Insert Game
INSERT INTO Game (
    gameTitle, gameDesc, mainPicture, price, releaseDate, publisherId
) VALUES (
    'Apollo Justice: Ace Attorney Trilogy',
    'Experience Apollo Justice’s legal journey in a remastered trilogy. Join Apollo, Phoenix, and Athena as they defend their clients in dramatic courtroom showdowns.',
    '/PenaconyExchange/db/assets/ajaa/ajaa_main.jpg',
    169.90,
    '2024-01-25',
    1 -- Capcom
);

-- Link to Categories: Investigation, RPG, Single Player
INSERT INTO GameCategory (gameId, categoryId) VALUES
(7, 7), -- Investigation
(7, 2), -- RPG
(7, 4); -- Single Player

-- Minimum System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    7, 'minimum', 'Windows 10 64-bit',
    'Intel Core i3 equivalent',
    '4 GB RAM',
    'Intel HD Graphics 4000',
    'Version 11',
    '6 GB available space',
    'DirectSound compatible'
);

-- Recommended System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    7, 'recommended', 'Windows 10 64-bit',
    'Intel Core i5 equivalent',
    '8 GB RAM',
    'NVIDIA GTX 660 or better',
    'Version 11',
    '6 GB available space',
    'DirectSound compatible'
);

-- Video Trailer
INSERT INTO GamePreview (gameId, type, title, url) VALUES (
    7, 'video', 'Official Trailer', 'https://www.youtube.com/embed/YwULOH1QyAE?si=Du8VYcvBQhfZ3EB0'
);

-- Screenshots (5 banners, same format)
INSERT INTO GamePreview (gameId, type, title, url) VALUES 
    (7, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/ajaa/ajaa_banner.jpg'),
    (7, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/ajaa/ajaa_banner2.jpg'),
    (7, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/ajaa/ajaa_banner3.jpg'),
    (7, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/ajaa/ajaa_banner4.jpg'),
    (7, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/ajaa/ajaa_banner5.jpg');

-- Insert Game
INSERT INTO Game (
    gameTitle, gameDesc, mainPicture, price, releaseDate, publisherId
) VALUES (
    'Ace Attorney Investigations Collection',
    'Step into the shoes of prosecutor Miles Edgeworth in this remastered collection. Solve complex cases by investigating crime scenes and uncovering the truth outside the courtroom.',
    '/PenaconyExchange/db/assets/aaic/aaic_main.jpg',
    149.90,
    '2024-09-06',
    1 -- Capcom
);

-- Link to Categories: Investigation, RPG, Single Player
INSERT INTO GameCategory (gameId, categoryId) VALUES
(8, 7), -- Investigation
(8, 2), -- RPG
(8, 4); -- Single Player

-- Minimum System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    8, 'minimum', 'Windows 10 64-bit',
    'Intel Core i3 equivalent',
    '4 GB RAM',
    'Intel HD Graphics 4000',
    'Version 11',
    '6 GB available space',
    'DirectSound compatible'
);

-- Recommended System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    8, 'recommended', 'Windows 10 64-bit',
    'Intel Core i5 equivalent',
    '8 GB RAM',
    'NVIDIA GTX 660 or better',
    'Version 11',
    '6 GB available space',
    'DirectSound compatible'
);

-- Video Trailer
INSERT INTO GamePreview (gameId, type, title, url) VALUES (
    8, 'video', 'Official Trailer', 'https://www.youtube.com/embed/PLFMaakr_xg?si=KFIh5bANd5ON6Oou'
);

-- Screenshots (5 banners, same format)
INSERT INTO GamePreview (gameId, type, title, url) VALUES 
    (8, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/aaic/aaic_banner.jpg'),
    (8, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/aaic/aaic_banner2.jpg'),
    (8, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/aaic/aaic_banner3.jpg'),
    (8, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/aaic/aaic_banner4.jpg'),
    (8, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/aaic/aaic_banner5.jpg');

-- Insert Game
INSERT INTO Game (
    gameTitle, gameDesc, mainPicture, price, releaseDate, publisherId
) VALUES (
    'The Great Ace Attorney',
    'Set in the late 19th century, follow rookie lawyer Ryunosuke Naruhodo across Japan and Great Britain as he investigates cases and battles in dramatic courtroom showdowns.',
    '/PenaconyExchange/db/assets/tgaa/tgaa_main.jpg',
    135.90,
    '2021-07-27',
    1 -- Capcom
);

-- Link to Categories: Investigation, RPG, Single Player
INSERT INTO GameCategory (gameId, categoryId) VALUES
(9, 7), -- Investigation
(9, 2), -- RPG
(9, 4); -- Single Player

-- Minimum System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    9, 'minimum', 'Windows 10 64-bit',
    'Intel Core i3 or equivalent',
    '4 GB RAM',
    'Intel HD Graphics 4000',
    'Version 11',
    '8 GB available space',
    'DirectSound compatible'
);

-- Recommended System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    9, 'recommended', 'Windows 10 64-bit',
    'Intel Core i5 equivalent',
    '8 GB RAM',
    'NVIDIA GTX 660 or better',
    'Version 11',
    '8 GB available space',
    'DirectSound compatible'
);

-- Video Trailer
INSERT INTO GamePreview (gameId, type, title, url) VALUES (
    9, 'video', 'Official Trailer', 'https://www.youtube.com/embed/seA5Rc4lxzs?si=lZBT68Hx0AImBsZw'
);

-- Screenshots (5 banners, same naming format)
INSERT INTO GamePreview (gameId, type, title, url) VALUES 
    (9, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/tgaa/tgaa_banner.jpg'),
    (9, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/tgaa/tgaa_banner2.jpg'),
    (9, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/tgaa/tgaa_banner3.jpg'),
    (9, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/tgaa/tgaa_banner4.jpg'),
    (9, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/tgaa/tgaa_banner5.jpg');

-- Insert Game
INSERT INTO Game (
    gameTitle, gameDesc, mainPicture, price, releaseDate, publisherId
) VALUES (
    'Monster Hunter Wilds',
    'Embark on a new hunting journey across a living, breathing ecosystem. Track monsters, adapt to extreme environments, and hunt together with allies in the next evolution of Monster Hunter.',
    '/PenaconyExchange/db/assets/mhwild/mhwild_main.jpg',
    249.90,
    '2025-02-28',
    1 -- Capcom
);

-- Link to Categories: Action, Multiplayer, Open World
INSERT INTO GameCategory (gameId, categoryId) VALUES
(10, 1), -- Action
(10, 5), -- Multiplayer
(10, 9); -- Open World

-- Minimum System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    10, 'minimum', 'Windows 10 64-bit',
    'Intel Core i5-7500 or equivalent',
    '8 GB RAM',
    'NVIDIA GTX 1060 / AMD RX 580',
    'Version 11',
    '50 GB available space',
    'DirectSound compatible'
);

-- Recommended System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    10, 'recommended', 'Windows 11 64-bit',
    'Intel Core i7-8700 or equivalent',
    '16 GB RAM',
    'NVIDIA RTX 2070 / AMD RX 6700 XT',
    'Version 12',
    '50 GB available space',
    'DirectSound compatible'
);

-- Video Trailer
INSERT INTO GamePreview (gameId, type, title, url) VALUES (
    10, 'video', 'Official Reveal Trailer', 'https://www.youtube.com/embed/a_wNFT4j6qI?si=BE7wBKOtEDymgwo9'
);

-- Screenshots (5 banners, same naming format)
INSERT INTO GamePreview (gameId, type, title, url) VALUES 
    (10, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/mhwild/mhwild_banner.jpg'),
    (10, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/mhwild/mhwild_banner2.jpg'),
    (10, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/mhwild/mhwild_banner3.jpg'),
    (10, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/mhwild/mhwild_banner4.jpg'),
    (10, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/mhwild/mhwild_banner5.jpg');

-- Insert Game
INSERT INTO Game (
    gameTitle, gameDesc, mainPicture, price, releaseDate, publisherId
) VALUES (
    'Resident Evil 3',
    'A survival horror classic rebuilt with stunning visuals and modern gameplay. Guide Jill Valentine as she escapes Raccoon City while being hunted by the relentless Nemesis.',
    '/PenaconyExchange/db/assets/re3/re3_main.jpg',
    135.90,
    '2020-04-03',
    1 -- Capcom
);

-- Link to Categories: Action, Horror, Single Player
INSERT INTO GameCategory (gameId, categoryId) VALUES
(11, 1), -- Action
(11, 6), -- Horror
(11, 4); -- Single Player

-- Minimum System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    11, 'minimum', 'Windows 7 64-bit',
    'Intel Core i5-4460 or AMD FX-6300',
    '8 GB RAM',
    'NVIDIA GTX 760 or AMD Radeon R7 260x',
    'Version 11',
    '45 GB available space',
    'DirectSound compatible'
);

-- Recommended System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    11, 'recommended', 'Windows 10 64-bit',
    'Intel Core i7-3770 or AMD FX-9590',
    '8 GB RAM',
    'NVIDIA GTX 1060 or AMD Radeon RX 480',
    'Version 11',
    '45 GB available space',
    'DirectSound compatible'
);

-- Video Trailer
INSERT INTO GamePreview (gameId, type, title, url) VALUES (
    11, 'video', 'Official Trailer', 'https://www.youtube.com/embed/32LSdT0dqxc?si=Bt6h24pXutdg-KmF'
);

-- Screenshots (5 banners, same naming format)
INSERT INTO GamePreview (gameId, type, title, url) VALUES 
    (11, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/re3/re3_banner.jpg'),
    (11, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/re3/re3_banner2.jpg'),
    (11, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/re3/re3_banner3.jpg'),
    (11, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/re3/re3_banner4.jpg'),
    (11, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/re3/re3_banner5.jpg');

-- Insert Game
INSERT INTO Game (
    gameTitle, gameDesc, mainPicture, price, releaseDate, publisherId
) VALUES (
    'Resident Evil 4',
    'Survival is just the beginning. Experience the genre-defining masterpiece rebuilt with modern graphics, refined gameplay, and a reimagined storyline.',
    '/PenaconyExchange/db/assets/re4/re4_main.jpg',
    135.90,
    '2023-03-24',
    1 -- Capcom
);

-- Link to Categories: Action, Horror, Single Player
INSERT INTO GameCategory (gameId, categoryId) VALUES
(12, 1), -- Action
(12, 6), -- Horror
(12, 4); -- Single Player

-- Minimum System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    12, 'minimum', 'Windows 10 64-bit',
    'Intel Core i5-7500 or AMD Ryzen 3 1200',
    '8 GB RAM',
    'NVIDIA GTX 1050 Ti or AMD RX 560',
    'Version 12',
    '55 GB available space',
    'DirectSound compatible'
);

-- Recommended System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    12, 'recommended', 'Windows 10 64-bit',
    'Intel Core i7-8700 or AMD Ryzen 5 3600',
    '16 GB RAM',
    'NVIDIA RTX 2070 or AMD RX 6700 XT',
    'Version 12',
    '55 GB available space',
    'DirectSound compatible'
);

-- Video Trailer
INSERT INTO GamePreview (gameId, type, title, url) VALUES (
    12, 'video', 'Official Trailer', 'https://www.youtube.com/embed/Id2EaldBaWw?si=Mu4IfwHSeyzoDl4i'
);

-- Screenshots (5 banners, same naming format)
INSERT INTO GamePreview (gameId, type, title, url) VALUES 
    (12, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/re4/re4_banner.jpg'),
    (12, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/re4/re4_banner2.jpg'),
    (12, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/re4/re4_banner3.jpg'),
    (12, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/re4/re4_banner4.jpg'),
    (12, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/re4/re4_banner5.jpg');

-- Insert Game
INSERT INTO Game (
    gameTitle, gameDesc, mainPicture, price, releaseDate, publisherId
) VALUES (
    'SD Gundam G Generation Cross Rays',
    'Command your squad of Mobile Suits across four iconic Gundam universes. Experience tactical battles, recruit pilots, and develop your favorite units in this strategy RPG.',
    '/PenaconyExchange/db/assets/sdggcr/sdggcr_main.jpg',
    119.00,
    '2019-11-28',
    3 -- Bandai Namco Entertainment
);

-- Link to Categories: Tactic, RPG, Single Player
INSERT INTO GameCategory (gameId, categoryId) VALUES
(13, 8), -- Tactic
(13, 2), -- RPG
(13, 4); -- Single Player

-- Minimum System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    13, 'minimum', 'Windows 7 SP1 64-bit',
    'Intel Core i3-6300 or equivalent',
    '4 GB RAM',
    'NVIDIA GeForce GTX 750 Ti / AMD Radeon HD 7770',
    'Version 11',
    '13 GB available space',
    'DirectSound compatible'
);

-- Recommended System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    13, 'recommended', 'Windows 10 64-bit',
    'Intel Core i5-7500 or equivalent',
    '8 GB RAM',
    'NVIDIA GTX 960 / AMD Radeon R9 280X',
    'Version 11',
    '13 GB available space',
    'DirectSound compatible'
);

-- Video Trailer
INSERT INTO GamePreview (gameId, type, title, url) VALUES (
    13, 'video', 'Official Trailer', 'https://www.youtube.com/embed/lfKJDOPyIFk?si=3o8V6WY79J7Vr52X'
);

-- Screenshots (5 banners, same naming format)
INSERT INTO GamePreview (gameId, type, title, url) VALUES 
    (13, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/sdggcr/sdggcr_banner.jpg'),
    (13, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/sdggcr/sdggcr_banner2.jpg'),
    (13, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/sdggcr/sdggcr_banner3.jpg'),
    (13, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/sdggcr/sdggcr_banner4.jpg'),
    (13, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/sdggcr/sdggcr_banner5.jpg');

-- Insert Game
INSERT INTO Game (
    gameTitle, gameDesc, mainPicture, price, releaseDate, publisherId
) VALUES (
    'SD Gundam Battle Alliance',
    'Form a Battle Alliance to correct a distorted Gundam history. Take control of Mobile Suits from across the series in fast-paced action RPG combat.',
    '/PenaconyExchange/db/assets/sdgba/sdgba_main.jpg',
    199.00,
    '2022-08-25',
    3 -- Bandai Namco Entertainment
);

-- Link to Categories: Action, RPG, Multiplayer
INSERT INTO GameCategory (gameId, categoryId) VALUES
(14, 1), -- Action
(14, 2), -- RPG
(14, 5); -- Multiplayer

-- Minimum System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    14, 'minimum', 'Windows 10 64-bit',
    'Intel Core i3-6300 or equivalent',
    '8 GB RAM',
    'NVIDIA GTX 1050Ti / AMD Radeon R9 380',
    'Version 11',
    '10 GB available space',
    'DirectSound compatible'
);

-- Recommended System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    14, 'recommended', 'Windows 10 64-bit',
    'Intel Core i5-10600 or equivalent',
    '16 GB RAM',
    'NVIDIA GTX 1660Ti / AMD RX 590',
    'Version 11',
    '10 GB available space',
    'DirectSound compatible'
);

-- Video Trailer
INSERT INTO GamePreview (gameId, type, title, url) VALUES (
    14, 'video', 'Official Trailer', 'https://www.youtube.com/embed/Y7SnjwlP3JY?si=CBYNTp-fGJlZpd3f'
);

-- Screenshots (5 banners, same naming format)
INSERT INTO GamePreview (gameId, type, title, url) VALUES 
    (14, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/sdgba/sdgba_banner.jpg'),
    (14, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/sdgba/sdgba_banner2.jpg'),
    (14, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/sdgba/sdgba_banner3.jpg'),
    (14, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/sdgba/sdgba_banner4.jpg'),
    (14, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/sdgba/sdgba_banner5.jpg');

-- Insert Game
INSERT INTO Game (
    gameTitle, gameDesc, mainPicture, price, releaseDate, publisherId
) VALUES (
    'Sword Art Online: Alicization Lycoris',
    'Kirito awakens in the mysterious Underworld, a virtual world with a realistic setting unlike anything before. Relive the Alicization arc with action-packed RPG gameplay and online co-op battles.',
    '/PenaconyExchange/db/assets/saoal/saoal_main.jpg',
    159.00,
    '2020-07-10',
    3 -- Bandai Namco Entertainment
);

-- Link to Categories: Action, RPG, Single Player, Multiplayer
INSERT INTO GameCategory (gameId, categoryId) VALUES
(15, 1), -- Action
(15, 2), -- RPG
(15, 4), -- Single Player
(15, 5); -- Multiplayer

-- Minimum System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    15, 'minimum', 'Windows 10 64-bit',
    'Intel Core i7-3770 or AMD FX-8350',
    '8 GB RAM',
    'NVIDIA GTX 780 / AMD Radeon R9 290X',
    'Version 11',
    '45 GB available space',
    'DirectSound compatible'
);

-- Recommended System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    15, 'recommended', 'Windows 10 64-bit',
    'Intel Core i7-7700K or AMD Ryzen 5 1600',
    '16 GB RAM',
    'NVIDIA GTX 1080 / AMD Radeon RX Vega 56',
    'Version 11',
    '45 GB available space',
    'DirectSound compatible'
);

-- Video Trailer
INSERT INTO GamePreview (gameId, type, title, url) VALUES (
    15, 'video', 'Official Trailer', 'https://www.youtube.com/embed/D6uPOcf_NAE?si=O96O3x7AmDwMPB3u'
);

-- Screenshots (5 banners, same naming format)
INSERT INTO GamePreview (gameId, type, title, url) VALUES 
    (15, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/saoal/saoal_banner.jpg'),
    (15, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/saoal/saoal_banner2.jpg'),
    (15, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/saoal/saoal_banner3.jpg'),
    (15, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/saoal/saoal_banner4.jpg'),
    (15, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/saoal/saoal_banner5.jpg');

-- Insert Game
INSERT INTO Game (
    gameTitle, gameDesc, mainPicture, price, releaseDate, publisherId
) VALUES (
    'Sword Art Online: Fractured Daydream',
    'Dive into a new original SAO story where time and space are fractured. Battle alongside friends and characters from across the SAO universe in large-scale multiplayer RPG combat.',
    '/PenaconyExchange/db/assets/saofd/saofd_main.jpg',
    199.00,
    '2024-10-04',
    3 -- Bandai Namco Entertainment
);

-- Link to Categories: Action, RPG, Multiplayer
INSERT INTO GameCategory (gameId, categoryId) VALUES
(16, 1), -- Action
(16, 2), -- RPG
(16, 5); -- Multiplayer

-- Minimum System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    16, 'minimum', 'Windows 10 64-bit',
    'Intel Core i5-7500 or AMD Ryzen 3 1200',
    '8 GB RAM',
    'NVIDIA GTX 1060 / AMD RX 580',
    'Version 11',
    '30 GB available space',
    'DirectSound compatible'
);

-- Recommended System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    16, 'recommended', 'Windows 11 64-bit',
    'Intel Core i7-9700 or AMD Ryzen 5 3600',
    '16 GB RAM',
    'NVIDIA RTX 2070 / AMD RX 6700 XT',
    'Version 12',
    '30 GB available space',
    'DirectSound compatible'
);

-- Video Trailer
INSERT INTO GamePreview (gameId, type, title, url) VALUES (
    16, 'video', 'Official Trailer', 'https://www.youtube.com/embed/2kRe0iaUDiM?si=rKMfpRbiNHPyQKwf'
);

-- Screenshots (5 banners, same naming format)
INSERT INTO GamePreview (gameId, type, title, url) VALUES 
    (16, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/saofd/saofd_banner.jpg'),
    (16, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/saofd/saofd_banner2.jpg'),
    (16, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/saofd/saofd_banner3.jpg'),
    (16, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/saofd/saofd_banner4.jpg'),
    (16, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/saofd/saofd_banner5.jpg');

-- Insert Game
INSERT INTO Game (
    gameTitle, gameDesc, mainPicture, price, releaseDate, publisherId
) VALUES (
    'Sword Art Online: Integral Factor',
    'An MMORPG where you become the protagonist. Trapped in Aincrad, you must clear 100 floors to survive. Team up with other players, battle bosses, and craft your path to victory.',
    '/PenaconyExchange/db/assets/saoif/saoif_main.jpg',
    0.00, -- Free-to-play
    '2018-03-28',
    3 -- Bandai Namco Entertainment
);

-- Link to Categories: Action, RPG, Multiplayer
INSERT INTO GameCategory (gameId, categoryId) VALUES
(17, 1), -- Action
(17, 2), -- RPG
(17, 5); -- Multiplayer

-- Minimum System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    17, 'minimum', 'Windows 10 64-bit',
    'Intel Core i3 equivalent',
    '4 GB RAM',
    'Intel HD Graphics 4000',
    'Version 11',
    '5 GB available space',
    'DirectSound compatible'
);

-- Recommended System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    17, 'recommended', 'Windows 10 64-bit',
    'Intel Core i5 equivalent',
    '8 GB RAM',
    'NVIDIA GTX 960 or better',
    'Version 11',
    '5 GB available space',
    'DirectSound compatible'
);

-- Video Trailer
INSERT INTO GamePreview (gameId, type, title, url) VALUES (
    17, 'video', 'Official Trailer', 'https://www.youtube.com/embed/PR05WMvw0MQ?si=l1kTofiQsIwlQLzI'
);

-- Screenshots (5 banners, same naming format)
INSERT INTO GamePreview (gameId, type, title, url) VALUES 
    (17, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/saoif/saoif_banner.jpg'),
    (17, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/saoif/saoif_banner2.jpg'),
    (17, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/saoif/saoif_banner3.jpg'),
    (17, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/saoif/saoif_banner4.jpg'),
    (17, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/saoif/saoif_banner5.jpg');

-- Insert Game
INSERT INTO Game (
    gameTitle, gameDesc, mainPicture, price, releaseDate, publisherId
) VALUES (
    'ELDEN RING',
    'Rise, Tarnished, and be guided by grace to brandish the power of the Elden Ring and become an Elden Lord in the Lands Between.',
    '/PenaconyExchange/db/assets/er/er_main.jpg',
    199.00,
    '2022-02-25',
    3 -- Bandai Namco Entertainment
);

-- Link to Categories: Action, RPG, Open World, Single Player, Multiplayer
INSERT INTO GameCategory (gameId, categoryId) VALUES
(18, 1), -- Action
(18, 2), -- RPG
(18, 9), -- Open World
(18, 4), -- Single Player
(18, 5); -- Multiplayer

-- Minimum System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    18, 'minimum', 'Windows 10 64-bit',
    'Intel Core i5-8400 or AMD Ryzen 3 3300X',
    '12 GB RAM',
    'NVIDIA GTX 1060 3GB / AMD Radeon RX 580 4GB',
    'Version 12',
    '60 GB available space',
    'DirectSound compatible'
);

-- Recommended System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    18, 'recommended', 'Windows 10/11 64-bit',
    'Intel Core i7-8700K or AMD Ryzen 5 3600X',
    '16 GB RAM',
    'NVIDIA RTX 3070 / AMD Radeon RX Vega 56',
    'Version 12',
    '60 GB available space',
    'DirectSound compatible'
);

-- Video Trailer
INSERT INTO GamePreview (gameId, type, title, url) VALUES (
    18, 'video', 'Official Launch Trailer', 'https://www.youtube.com/embed/AKXiKBnzpBQ?si=JgE__WDROEI3YaAC'
);

-- Screenshots (5 banners, same naming format)
INSERT INTO GamePreview (gameId, type, title, url) VALUES 
    (18, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/er/er_banner.jpg'),
    (18, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/er/er_banner2.jpg'),
    (18, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/er/er_banner3.jpg'),
    (18, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/er/er_banner4.jpg'),
    (18, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/er/er_banner5.jpg');

-- Insert Game
INSERT INTO Game (
    gameTitle, gameDesc, mainPicture, price, releaseDate, publisherId
) VALUES (
    'Honkai Impact 3rd',
    'Fight for all that is beautiful in this anime-style action RPG. Command Valkyries with unique combat styles against the Honkai in fast-paced battles with stunning visuals.',
    '/PenaconyExchange/db/assets/hi3/hi3_main.jpg',
    0.00, -- Free-to-play
    '2016-10-14',
    2 -- Hoyoverse
);

-- Link to Categories: Action, RPG, Single Player, Multiplayer
INSERT INTO GameCategory (gameId, categoryId) VALUES
(19, 1), -- Action
(19, 2), -- RPG
(19, 4), -- Single Player
(19, 5); -- Multiplayer

-- Minimum System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    19, 'minimum', 'Windows 7 64-bit',
    'Intel Core i3-6100 or equivalent',
    '4 GB RAM',
    'NVIDIA GTX 660 / AMD Radeon HD 7870',
    'Version 11',
    '15 GB available space',
    'DirectSound compatible'
);

-- Recommended System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    19, 'recommended', 'Windows 10 64-bit',
    'Intel Core i5-8400 or AMD Ryzen 5 1600',
    '8 GB RAM',
    'NVIDIA GTX 1060 / AMD RX 580',
    'Version 11',
    '15 GB available space',
    'DirectSound compatible'
);

-- Video Trailer
INSERT INTO GamePreview (gameId, type, title, url) VALUES (
    19, 'video', 'Official Trailer', 'https://www.youtube.com/embed/SodlLk4ZpfQ?si=f89ft57FV9cvAo1P'
);

-- Screenshots (5 banners, same naming format)
INSERT INTO GamePreview (gameId, type, title, url) VALUES 
    (19, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/hi3/hi3_banner.jpg'),
    (19, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/hi3/hi3_banner2.jpg'),
    (19, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/hi3/hi3_banner3.jpg'),
    (19, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/hi3/hi3_banner4.jpg'),
    (19, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/hi3/hi3_banner5.jpg');

-- Insert Game
INSERT INTO Game (
    gameTitle, gameDesc, mainPicture, price, releaseDate, publisherId
) VALUES (
    'Zenless Zone Zero',
    'Enter New Eridu, the last shelter for humanity. Step into the shoes of a Proxy, guiding agents through Hollows to fight mysterious monsters in stylish, fast-paced combat.',
    '/PenaconyExchange/db/assets/zzz/zzz_main.jpg',
    0.00, -- Free-to-play
    '2024-07-04',
    2 -- Hoyoverse
);

-- Link to Categories: Action, RPG, Single Player, Multiplayer
INSERT INTO GameCategory (gameId, categoryId) VALUES
(20, 1), -- Action
(20, 2), -- RPG
(20, 4), -- Single Player
(20, 5); -- Multiplayer

-- Minimum System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    20, 'minimum', 'Windows 10 64-bit',
    'Intel Core i5-7500 or AMD Ryzen 5 2600',
    '8 GB RAM',
    'NVIDIA GTX 970 / AMD RX 580',
    'Version 11',
    '40 GB available space',
    'DirectSound compatible'
);

-- Recommended System Requirement
INSERT INTO SystemRequirement (
    gameId, type, os, processor, memory, graphic, directX, storage, soundCard
) VALUES (
    20, 'recommended', 'Windows 10/11 64-bit',
    'Intel Core i7-9700 or AMD Ryzen 5 5600X',
    '16 GB RAM',
    'NVIDIA RTX 2060 / AMD RX 6600 XT',
    'Version 12',
    '40 GB available space',
    'DirectSound compatible'
);

-- Video Trailer
INSERT INTO GamePreview (gameId, type, title, url) VALUES (
    20, 'video', 'Official Trailer', 'https://www.youtube.com/embed/fewL0nKeG8w?si=e0URx6MtU10Qn_hH'
);

-- Screenshots (5 banners, same naming format)
INSERT INTO GamePreview (gameId, type, title, url) VALUES 
    (20, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/zzz/zzz_banner.jpg'),
    (20, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/zzz/zzz_banner2.jpg'),
    (20, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/zzz/zzz_banner3.jpg'),
    (20, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/zzz/zzz_banner4.jpg'),
    (20, 'image', 'Gameplay Screenshot', '/PenaconyExchange/db/assets/zzz/zzz_banner5.jpg');
