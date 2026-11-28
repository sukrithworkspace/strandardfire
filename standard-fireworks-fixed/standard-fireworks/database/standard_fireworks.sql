-- ============================================================================
--  STANDARD FIREWORKS — Database schema & seed data
--  Import this file in phpMyAdmin (XAMPP) or run:
--    mysql -u root < database/standard_fireworks.sql
--
--  Default admin login:
--    Username: admin
--    Password: Admin@2026      <-- change immediately after first login
-- ============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';

CREATE DATABASE IF NOT EXISTS `standard_fireworks`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `standard_fireworks`;

DROP TABLE IF EXISTS `contact_messages`;
DROP TABLE IF EXISTS `gallery`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `site_settings`;
DROP TABLE IF EXISTS `admins`;

-- ----------------------------------------------------------------------------
--  Admins
-- ----------------------------------------------------------------------------
CREATE TABLE `admins` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(60) NOT NULL,
    `email` VARCHAR(120) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(120) NOT NULL DEFAULT 'Administrator',
    `last_login` DATETIME DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_admin_username` (`username`),
    UNIQUE KEY `uq_admin_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `admins` (`username`, `email`, `password_hash`, `full_name`) VALUES
('admin', 'admin@standardfireworks.example', '$2y$12$tLuCfMV9t3c.d0eacSgtb.xLIgM8/txhHbGid8MKx5QAzlijNTr4S', 'Store Administrator');

-- ----------------------------------------------------------------------------
--  Categories
-- ----------------------------------------------------------------------------
CREATE TABLE `categories` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(120) NOT NULL,
    `slug` VARCHAR(140) NOT NULL,
    `short_description` VARCHAR(255) DEFAULT NULL,
    `long_description` TEXT,
    `image` VARCHAR(255) DEFAULT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_category_slug` (`slug`),
    KEY `idx_category_active` (`is_active`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categories`
(`id`, `name`, `slug`, `short_description`, `long_description`, `image`, `sort_order`, `is_active`) VALUES
(1, 'Sparklers', 'sparklers',
 'Hand-held classics that paint the dark with golden and crackling light.',
 'From small 7 cm favourites for children to 75 cm electric colour tubes, sparklers are the gentle beginning of every celebration. Hold at arm''s length, light with a taper and watch steady golden sparks write light in the air. Always supervise children and keep a bucket of water nearby.',
 'categories/sparklers.svg', 1, 1),
(2, 'Flower Pots', 'flower-pots',
 'Ground fountains that bloom into tall golden showers — the traditional festive start.',
 'Flower pots, also called ground fountains, sit on the ground and throw a graceful column of sparks upward. They are the traditional opening act for Diwali and temple festivals: low noise, long duration and a beautiful golden bloom that gathers the whole family around.',
 'categories/flower-pots.svg', 2, 1),
(3, 'Ground Chakkars', 'ground-chakkars',
 'Spinning wheels that trace bright rings of colour across the ground.',
 'Ground chakkars spin on a flat surface and draw glowing rings of colour around themselves. Best used on smooth, non-slip ground away from feet and furniture. Choose from compact 10-piece packs to large 25-piece boxes for a full evening of movement.',
 'categories/ground-chakkars.svg', 3, 1),
(4, 'Fountains', 'fountains',
 'Colour-rich cones and pots that build elegant, long-lasting showers of light.',
 'Fountains are the quiet showstoppers of a fireworks evening. Colour World, Crackling King and our tricolour range build gradually into tall, shimmering showers — perfect for courtyard celebrations, weddings and anyone who prefers colour over noise.',
 'categories/fountains.svg', 4, 1),
(5, 'Rockets', 'rockets',
 'High-flying whistlers and jets that climb into the night sky before bursting.',
 'Rockets add height and drama. Launch them from a stable tube on open ground, angled away from people, trees and buildings, and watch them whistle skyward before breaking into colour. Keep spectators at least 15 metres back.',
 'categories/rockets.svg', 5, 1),
(6, 'Aerial Shots', 'aerial-shots',
 'Multi-shot cakes from 7 to 250 shots — the centrepiece of any celebration.',
 'Aerial shots are the grand finale: a single box lifts a choreographed sequence of colours, crackles and shapes high into the sky. Choose 12-shot cakes for intimate gatherings or go all the way to a 250-shot display for a street-filling finale.',
 'categories/aerial-shots.svg', 6, 1),
(7, 'Gift Boxes', 'gift-boxes',
 'Curated assortment boxes packed with a complete evening of fun.',
 'Our gift boxes bring together sparklers, fountains, chakkars, novelties and aerial items in one beautifully packed assortment. They make an effortless gift and a perfect starting point for families who want a little of everything.',
 'categories/gift-boxes.svg', 7, 1),
(8, 'Fancy Novelties', 'fancy-novelties',
 'Whistles, comets, butterflies, magic crackers and surprises for all ages.',
 'This is where the fun lives: twinkling stars, magic whips, colour-changing butterflies, one-sound crackers, comets and classic novelty items. Ideal for adding variety and a few laughs between the bigger displays.',
 'categories/fancy-novelties.svg', 8, 1);

-- ----------------------------------------------------------------------------
--  Products — 187 unique items from the printed 2026 price list
-- ----------------------------------------------------------------------------
CREATE TABLE `products` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `category_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(180) NOT NULL,
    `tamil_name` VARCHAR(220) DEFAULT NULL,
    `slug` VARCHAR(200) NOT NULL,
    `pack_size` VARCHAR(80) DEFAULT NULL,
    `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `description` TEXT,
    `image` VARCHAR(255) DEFAULT NULL,
    `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `sort_order` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_product_slug` (`slug`),
    KEY `idx_product_category` (`category_id`),
    KEY `idx_product_active` (`is_active`, `is_featured`),
    CONSTRAINT `fk_product_category` FOREIGN KEY (`category_id`)
        REFERENCES `categories` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sparklers (13)
INSERT INTO `products` (`category_id`, `name`, `tamil_name`, `slug`, `pack_size`, `price`, `is_featured`, `sort_order`) VALUES
(1, '7 CM Bobby Gold Sparklers', '7 செமீ பாபி கோல்ட் ஸ்பார்க்லர்ஸ்', '7-cm-bobby-gold-sparklers', '10 Pcs / Box', 25.00, 1, 1),
(1, '7 CM Bobby Gold Crackling Sparklers', '7 செமீ பாபி கோல்ட் கிராக்லிங் ஸ்பார்க்லர்ஸ்', '7-cm-bobby-gold-crackling-sparklers', '10 Pcs / Box', 29.00, 0, 2),
(1, '12 CM Jimmy Gold Sparklers', '12 செமீ ஜிம்மி கோல்ட் ஸ்பார்க்லர்ஸ்', '12-cm-jimmy-gold-sparklers', '10 Pcs / Box', 62.00, 0, 3),
(1, '15 CM Gold Sparklers', '15 செமீ கோல்ட் ஸ்பார்க்லர்ஸ்', '15-cm-gold-sparklers', '10 Pcs / Box', 101.00, 0, 4),
(1, '15 CM Crackling Sparklers', '15 செமீ கிராக்லிங் ஸ்பார்க்லர்ஸ்', '15-cm-crackling-sparklers', '10 Pcs / Box', 110.00, 0, 5),
(1, '15 CM 5 Colours Magnificent Sparklers', '15 செமீ 5 கலர் மேக்னிஃபிசண்ட் ஸ்பார்க்லர்ஸ்', '15-cm-5-colours-magnificent-sparklers', '10 Pcs / Box', 120.00, 0, 6),
(1, '15 CM Red Colour Sparklers', '15 செமீ ரெட் கலர் ஸ்பார்க்லர்ஸ்', '15-cm-red-colour-sparklers', '10 Pcs / Box', 102.00, 0, 7),
(1, '20 CM Export Gold Sparklers', '20 செமீ எக்ஸ்போர்ட் கோல்ட் ஸ்பார்க்லர்ஸ்', '20-cm-export-gold-sparklers', '10 Pcs / Box', 84.00, 0, 8),
(1, '20 CM Export Crackling Gold Sparklers', '20 செமீ எக்ஸ்போர்ட் கிராக்லிங் கோல்ட் ஸ்பார்க்லர்ஸ்', '20-cm-export-crackling-gold-sparklers', '10 Pcs / Box', 106.00, 0, 9),
(1, '30 CM Gold Sparklers', '30 செமீ கோல்ட் ஸ்பார்க்லர்ஸ்', '30-cm-gold-sparklers', '5 Pcs / Box', 101.00, 0, 10),
(1, '30 CM Crackling Sparklers', '30 செமீ கிராக்லிங் ஸ்பார்க்லர்ஸ்', '30-cm-crackling-sparklers', '5 Pcs / Box', 117.00, 0, 11),
(1, '60 CM Colour Electric Tube', '60 செமீ கலர் எலக்ட்ரிக் ட்யூப்', '60-cm-colour-electric-tube', '5 Pcs / Box', 275.00, 0, 12),
(1, '75 CM Colour Electric Tube', '75 செமீ கலர் எலக்ட்ரிக் ட்யூப்', '75-cm-colour-electric-tube', '5 Pcs / Box', 395.00, 0, 13);

-- Flower Pots (7)
INSERT INTO `products` (`category_id`, `name`, `tamil_name`, `slug`, `pack_size`, `price`, `is_featured`, `sort_order`) VALUES
(2, 'Flower Pots Small', 'புல்வாணம் சிறியது', 'flower-pots-small', '10 Pcs / Box', 108.00, 0, 1),
(2, 'Flower Pots Big', 'புல்வாணம் பெரியது', 'flower-pots-big', '10 Pcs / Box', 195.00, 1, 2),
(2, 'Flower Pots Special', 'புல்வாணம் ஸ்பெஷல்', 'flower-pots-special', '10 Pcs / Box', 260.00, 0, 3),
(2, 'Flower Pots Deluxe', 'புல்வாணம் டீலக்ஸ்', 'flower-pots-deluxe', '5 Pcs / Box', 350.00, 0, 4),
(2, 'Flower Pots Giant', 'புல்வாணம் ஜெயின்ட்', 'flower-pots-giant', '10 Pcs / Box', 510.00, 0, 5),
(2, 'Tricolour Fountains', 'மூவர்ண நீரூற்று', 'tricolour-fountains', '5 Pcs / Box', 533.00, 0, 6),
(2, 'Tricolour Fountain Millennium', 'மூவர்ண நீரூற்று மில்லினியம்', 'tricolour-fountain-millennium', '5 Pcs / Box', 607.00, 0, 7);

-- Ground Chakkars (10)
INSERT INTO `products` (`category_id`, `name`, `tamil_name`, `slug`, `pack_size`, `price`, `is_featured`, `sort_order`) VALUES
(3, 'Zamin Chakkars Big', 'ஜமீன் சக்கரம் பெரியது', 'zamin-chakkars-big-25', '25 Pcs / Box', 170.00, 1, 1),
(3, 'Zamin Chakkars Big (10 Pcs)', 'ஜமீன் சக்கரம் பெரியது', 'zamin-chakkars-big-10', '10 Pcs / Box', 75.00, 0, 2),
(3, 'Red & Green Chakkars', 'ரெட் & க்ரீன் சக்கரம்', 'red-green-chakkars', '10 Pcs / Box', 90.00, 0, 3),
(3, 'Zamin Chakkars Ashoka', 'ஜமீன் சக்கரம் அசோகா', 'zamin-chakkars-ashoka', '10 Pcs / Box', 125.00, 0, 4),
(3, 'Zamin Chakkars Deluxe', 'ஜமீன் சக்கரம் டீலக்ஸ்', 'zamin-chakkars-deluxe', '10 Pcs / Box', 269.00, 0, 5),
(3, 'Zamin Chakkars Special', 'ஜமீன் சக்கரம் ஸ்பெஷல்', 'zamin-chakkars-special', '10 Pcs / Box', 212.00, 0, 6),
(3, 'Whiz Wheel Chakkars', 'விசில் வீல் சக்கரம்', 'whiz-wheel-chakkars', '5 Pcs / Box', 191.00, 0, 7),
(3, 'Zamin Chakkars Super Deluxe', 'ஜமீன் சக்கரம் சூப்பர் டீலக்ஸ்', 'zamin-chakkars-super-deluxe', '10 Pcs / Box', 297.00, 0, 8),
(3, 'Scarlet Saucer', 'ஸ்கார்லெட் சாசர்', 'scarlet-saucer', '5 Pcs / Box', 131.00, 0, 9),
(3, 'Twin Spin', 'ட்வின் ஸ்பின்', 'twin-spin', '5 Pcs / Box', 131.00, 0, 10);

-- Fountains (7)
INSERT INTO `products` (`category_id`, `name`, `tamil_name`, `slug`, `pack_size`, `price`, `is_featured`, `sort_order`) VALUES
(4, 'Colour World', 'கலர் வேர்ல்ட்', 'colour-world', '10 Pcs / Box', 615.00, 1, 1),
(4, 'Crackling King', 'கிராக்லிங் கிங்', 'crackling-king', '5 Pcs / Box', 550.00, 0, 2),
(4, 'Colour Fountains', 'கலர் ஃபவுன்டைன்', 'colour-fountains', '4 Pcs / Box', 553.00, 0, 3),
(4, 'Sun Cheers', 'சன் சீர்ஸ்', 'sun-cheers', '5 Pcs / Box', 264.00, 0, 4),
(4, 'Jade Flowers', 'ஜேட் ஃபிளவர்ஸ்', 'jade-flowers', '5 Pcs / Box', 366.00, 0, 5),
(4, 'Jewel Pots', 'ஜுவல் பாட்ஸ்', 'jewel-pots', '5 Pcs / Box', 366.00, 0, 6),
(4, 'Money Penny', 'மணி பென்னி', 'money-penny', '5 Pcs / Box', 382.00, 0, 7);

-- Rockets (4)
INSERT INTO `products` (`category_id`, `name`, `tamil_name`, `slug`, `pack_size`, `price`, `is_featured`, `sort_order`) VALUES
(5, 'Rainbow Rocket', 'ரெயின்போ ராக்கெட்', 'rainbow-rocket', '10 Pcs / Box', 199.00, 1, 1),
(5, 'Bomb Rocket', 'பாம் ராக்கெட்', 'bomb-rocket', '10 Pcs / Box', 197.00, 0, 2),
(5, 'Rohini Rocket', 'ரோஹினி ராக்கெட்', 'rohini-rocket', '10 Pcs / Box', 312.00, 0, 3),
(5, 'Silver Jet Rocket', 'சில்வர் ஜெட் ராக்கெட்', 'silver-jet-rocket', '5 Pcs / Box', 311.00, 0, 4);

-- Aerial Shots (42)
INSERT INTO `products` (`category_id`, `name`, `tamil_name`, `slug`, `pack_size`, `price`, `is_featured`, `sort_order`) VALUES
(6, '7 Shots Green', '7 ஷாட்ஸ் க்ரீன்', '7-shots-green', '1 Pc / Box', 260.00, 0, 1),
(6, 'Music Party', 'மியூசிக் பார்ட்டி', 'music-party-12-shots', '1 Pc / Box', 389.00, 0, 2),
(6, 'Blue Stars', 'புளூ ஸ்டார்ஸ்', 'blue-stars', '1 Pc / Box', 369.00, 0, 3),
(6, 'Platinum Rain', 'பிளாட்டினம் ரெயின்', 'platinum-rain', '1 Pc / Box', 369.00, 0, 4),
(6, 'Grape Garden', 'கிரேப் கார்டன்', 'grape-garden', '1 Pc / Box', 369.00, 0, 5),
(6, 'Sun Flower (12 Shots)', 'சன் ஃபிளவர்', 'sun-flower-12-shots', '1 Pc / Box', 369.00, 0, 6),
(6, 'Fire Balls', 'பயர் பால்ஸ்', 'fire-balls', '1 Pc / Box', 369.00, 0, 7),
(6, 'Flipper', 'ஃப்ளிப்பர்', 'flipper', '1 Pc / Box', 236.00, 0, 8),
(6, 'Baleen', 'பாலீன்', 'baleen', '1 Pc / Box', 236.00, 0, 9),
(6, 'Electro', 'எலக்ட்ரோ', 'electro', '1 Pc / Box', 236.00, 0, 10),
(6, 'Wobot-12', 'வோபோட்-12', 'wobot-12', '1 Pc / Box', 236.00, 0, 11),
(6, 'Sky Wash', 'ஸ்கை வாஷ்', 'sky-wash', '1 Pc / Box', 236.00, 0, 12),
(6, 'Rover', 'ரோவர்', 'rover-25-shots', '1 Pc / Box', 935.00, 0, 13),
(6, 'ROV 25', 'ரோவ் 25', 'rov-25', '1 Pc / Box', 935.00, 0, 14),
(6, 'RMJ - 25', 'ஆர்.எம்.ஜே - 25', 'rmj-25', '1 Pc / Box', 935.00, 0, 15),
(6, 'Howizit', 'ஹவுசிட்', 'howizit-30-shots', '1 Pc / Box', 995.00, 0, 16),
(6, 'DTH', 'டி.டி.எச்', 'dth-30-shots', '1 Pc / Box', 995.00, 0, 17),
(6, 'Twist & Turn', 'ட்விஸ்ட் & டர்ன்', 'twist-turn-56-shots', '1 Pc / Box', 1465.00, 0, 18),
(6, '7 Wonders', '7 வொண்டர்ஸ்', '7-wonders', '1 Pc / Box', 1465.00, 0, 19),
(6, 'Blue Thunder', 'புளூ தண்டர்', 'blue-thunder', '1 Pc / Box', 1780.00, 0, 20),
(6, 'Electronic Bombs', 'எலக்ட்ரானிக் பாம்ஸ்', 'electronic-bombs', '1 Pc / Box', 1780.00, 0, 21),
(6, 'Parrots Partle', 'பேரட்ஸ் பார்ட்டில்', 'parrots-partle', '1 Pc / Box', 1805.00, 0, 22),
(6, 'Clipper 60', 'க்ளிப்பர் 60', 'clipper-60', '1 Pc / Box', 1655.00, 0, 23),
(6, 'Packabot', 'பேக்பாட்', 'packabot', '1 Pc / Box', 1655.00, 0, 24),
(6, 'Furby', 'ஃபர்பி', 'furby', '1 Pc / Box', 1655.00, 0, 25),
(6, 'Trilo', 'ட்ரைலோ', 'trilo', '1 Pc / Box', 1655.00, 0, 26),
(6, 'Eat R 100', 'ஈட் ஆர் 100', 'eat-r-100', '1 Pc / Box', 2425.00, 0, 27),
(6, 'Matrix (100 Shots)', 'மேட்ரிக்ஸ் 100', 'matrix-100-shots', '1 Pc / Box', 2425.00, 0, 28),
(6, 'Robobee', 'ரோபோபீ', 'robobee', '1 Pc / Box', 2425.00, 0, 29),
(6, 'Speed Metro', 'ஸ்பீட் மெட்ரோ', 'speed-metro', '1 Pc / Box', 2425.00, 0, 30),
(6, 'Singing Birds', 'சிங்கிங் பேர்ட்ஸ்', 'singing-birds-100-shots', '1 Pc / Box', 3070.00, 0, 31),
(6, 'Sun Flower (100 Shots)', 'சன் ஃபிளவர் 100', 'sun-flower-100-shots', '1 Pc / Box', 3325.00, 0, 32),
(6, 'Sensation', 'சென்சேஷன்', 'sensation-100-shots', '1 Pc / Box', 3495.00, 0, 33),
(6, 'Express 100', 'எக்ஸ்பிரஸ் 100', 'express-100', '1 Pc / Box', 4210.00, 0, 34),
(6, 'Saffire - 120', 'சஃபையர் - 120', 'saffire-120', '1 Pc / Box', 2810.00, 0, 35),
(6, 'Meet Spot', 'மீட் ஸ்பாட்', 'meet-spot', '1 Pc / Box', 2810.00, 0, 36),
(6, 'Robear', 'ரோபியர்', 'robear', '1 Pc / Box', 2810.00, 0, 37),
(6, 'Rix', 'ரிக்ஸ்', 'rix-120-shots', '1 Pc / Box', 2810.00, 0, 38),
(6, 'Speed 200', 'ஸ்பீட் 200', 'speed-200', '1 Pc / Box', 5765.00, 1, 39),
(6, 'Kaleidoscope 100', 'கலிடோஸ்கோப் 100', 'kaleidoscope-100', '1 Pc / Box', 7600.00, 0, 40),
(6, 'Rainbow Dance 240', 'ரெயின்போ டான்ஸ் 240', 'rainbow-dance-240', '1 Pc / Box', 6100.00, 0, 41),
(6, 'Paradise 250', 'பாரடைஸ் 250', 'paradise-250', '1 Pc / Box', 6750.00, 0, 42);

-- Gift Boxes (12)
INSERT INTO `products` (`category_id`, `name`, `tamil_name`, `slug`, `pack_size`, `price`, `is_featured`, `sort_order`) VALUES
(7, 'Gods Gift 18 Items', 'காட்ஸ் கிஃப்ட் 18 ஐட்டம்ஸ்', 'gods-gift-18-items', '18 Items Box', 800.00, 0, 1),
(7, 'Super 23 Items', 'சூப்பர் 23 ஐட்டம்ஸ்', 'super-23-items', '23 Items Box', 865.00, 0, 2),
(7, 'Great 28 Items', 'கிரேட் 28 ஐட்டம்ஸ்', 'great-28-items', '28 Items Box', 1000.00, 0, 3),
(7, 'Wonderful 31 Items', 'வொண்டர்ஃபுல் 31 ஐட்டம்ஸ்', 'wonderful-31-items', '31 Items Box', 1200.00, 0, 4),
(7, 'Khushi 36 Items', 'குஷி 36 ஐட்டம்ஸ்', 'khushi-36-items', '36 Items Box', 1650.00, 0, 5),
(7, 'Diamond 43 Items', 'டைமண்ட் 43 ஐட்டம்ஸ்', 'diamond-43-items', '43 Items Box', 2200.00, 0, 6),
(7, 'Titan 46 Items', 'டைட்டன் 46 ஐட்டம்ஸ்', 'titan-46-items', '46 Items Box', 2600.00, 1, 7),
(7, 'Dora Ben 10 21 Items', 'டோரா பென் 10 21 ஐட்டம்ஸ்', 'dora-ben-10-21-items', '21 Items Box', 680.00, 0, 8),
(7, 'Silver 27 Items', 'சில்வர் 27 ஐட்டம்ஸ்', 'silver-27-items', '27 Items Box', 850.00, 0, 9),
(7, 'Disney 33 Items', 'டிஸ்னி 33 ஐட்டம்ஸ்', 'disney-33-items', '33 Items Box', 1180.00, 0, 10),
(7, 'Golden 36 Items', 'கோல்டன் 36 ஐட்டம்ஸ்', 'golden-36-items', '36 Items Box', 1420.00, 0, 11),
(7, 'Diamond 45 Items', 'டைமண்ட் 45 ஐட்டம்ஸ்', 'diamond-45-items', '45 Items Box', 1730.00, 0, 12);

-- Fancy Novelties (92)
INSERT INTO `products` (`category_id`, `name`, `tamil_name`, `slug`, `pack_size`, `price`, `is_featured`, `sort_order`) VALUES
(8, 'Royal Gems 7 in 1 Colour / Flash', 'ராயல் ஜெம்ஸ் 7 இன் 1 கலர்', 'royal-gems-7-in-1-colour', '1 Box', 110.00, 0, 1),
(8, 'Rainbow Deluxe 7 in 1 Colour', 'ரெயின்போ டீலக்ஸ் 7 இன் 1 கலர்', 'rainbow-deluxe-7-in-1-colour', '1 Box', 155.00, 0, 2),
(8, 'Rainbow Super Deluxe Unicorn 10 in One', 'ரெயின்போ சூப்பர் டீலக்ஸ் யூனிகார்ன் 10 இன் 1', 'rainbow-super-deluxe-unicorn-10-in-one', '1 Box', 165.00, 0, 3),
(8, 'Lamba Classic 7 in 1 Colour', 'லம்பா கிளாசிக் 7 இன் 1 கலர்', 'lamba-classic-7-in-1-colour', '1 Box', 215.00, 0, 4),
(8, 'Multicolour Candle', 'மல்டிகலர் கேண்டில்', 'multicolour-candle', '10 Pcs / Box', 139.00, 0, 5),
(8, '4 Colour Torches 1', '4 கலர் டார்சஸ் 1', '4-colour-torches-1', '10 Pcs / Box', 275.00, 0, 6),
(8, '45 CM Twinkling Stars', '45 செமீ ட்விங்கிள் ஸ்டார்ஸ்', '45-cm-twinkling-stars', '10 Pcs / Box', 65.00, 0, 7),
(8, '60 CM Twinkling Stars', '60 செமீ ட்விங்கிள் ஸ்டார்ஸ்', '60-cm-twinkling-stars', '10 Pcs / Box', 104.00, 0, 8),
(8, '120 CM Twinkling Stars Deluxe', '120 செமீ ட்விங்கிள் ஸ்டார்ஸ் டீலக்ஸ்', '120-cm-twinkling-stars-deluxe', '10 Pcs / Box', 211.00, 0, 9),
(8, 'Sparrow', 'ஸ்பாரோ', 'sparrow', '5 Pcs / Pkt', 19.00, 0, 10),
(8, '10 CM Laxmi', '10 செமீ லக்ஷ்மி', '10-cm-laxmi', '5 Pcs / Pkt', 46.00, 0, 11),
(8, '10 CM Krishna', '10 செமீ கிருஷ்ணா', '10-cm-krishna', '5 Pcs / Pkt', 46.00, 0, 12),
(8, '10 CM Hercules Deluxe', '10 செமீ ஹெர்குலஸ் டீலக்ஸ்', '10-cm-hercules-deluxe', '5 Pcs / Pkt', 60.00, 0, 13),
(8, '9 CM Two Sound', '9 செமீ 2 சவுண்ட்', '9-cm-two-sound', '5 Pcs / Pkt', 50.00, 0, 14),
(8, '2 Sound Giant', '2 சவுண்ட் ஜயின்ட்', '2-sound-giant', '5 Pcs / Pkt', 67.00, 0, 15),
(8, 'Hydrogen Bomb Green', 'ஹைட்ரஜன் பாம் க்ரீன்', 'hydrogen-bomb-green', '10 Pcs / Box', 128.00, 0, 16),
(8, 'Atom Bomb', 'ஆட்டம் பாம்', 'atom-bomb', '10 Pcs / Box', 139.00, 0, 17),
(8, 'Thunder Bomb Green', 'தண்டர் பாம் க்ரீன்', 'thunder-bomb-green', '10 Pcs / Box', 180.00, 0, 18),
(8, 'Boom', 'பூம்', 'boom', '10 Pcs / Box', 246.00, 0, 19),
(8, 'Colour Burst Bomb', 'கலர் பர்ஸ்ட் பாம்', 'colour-burst-bomb', '10 Pcs / Box', 201.00, 0, 20),
(8, '28 Magic Crackers', '28 மேஜிக் கிராக்கர்ஸ்', '28-magic-crackers', '1 Pkt', 32.00, 0, 21),
(8, '56 Magic Crackers', '56 மேஜிக் கிராக்கர்ஸ்', '56-magic-crackers', '1 Pkt', 55.00, 0, 22),
(8, '100 Magic Crackers', '100 மேஜிக் கிராக்கர்ஸ்', '100-magic-crackers', '1 Box', 110.00, 0, 23),
(8, '1000 Magic Crackers', '1000 மேஜிக் கிராக்கர்ஸ்', '1000-magic-crackers', '1 Box', 650.00, 0, 24),
(8, '2000 Magic Crackers', '2000 மேஜிக் கிராக்கர்ஸ்', '2000-magic-crackers', '1 Box', 1240.00, 0, 25),
(8, '5000 Magic Crackers', '5000 மேஜிக் கிராக்கர்ஸ்', '5000-magic-crackers', '1 Box', 2750.00, 0, 26),
(8, '10000 Magic Crackers', '10000 மேஜிக் கிராக்கர்ஸ்', '10000-magic-crackers', '1 Box', 5450.00, 0, 27),
(8, 'Bijili Crackers', 'பிஜிலி கிராக்கர்ஸ்', 'bijili-crackers', '10 Pcs / Box', 75.00, 0, 28),
(8, 'Shooting Stars', 'ஷூட்டிங் ஸ்டார்ஸ்', 'shooting-stars', '5 Pcs / Box', 350.00, 0, 29),
(8, 'Signal Lights', 'சிக்னல் லைட்ஸ்', 'signal-lights', '10 Pcs / Box', 153.00, 0, 30),
(8, 'Mine of Stars', 'மைன் ஆஃப் ஸ்டார்ஸ்', 'mine-of-stars', '10 Pcs / Box', 259.00, 0, 31),
(8, 'Colour Changing Butterfly', 'கலர் சேஞ்சிங் பட்டர்ஃபிளை', 'colour-changing-butterfly', '10 Pcs / Box', 187.00, 0, 32),
(8, 'Treasure Box', 'ட்ரெஷர் பாக்ஸ்', 'treasure-box', '5 Pcs / Box', 413.00, 0, 33),
(8, 'Gold Rush', 'கோல்ட் ரஷ்', 'gold-rush', '3 Pcs / Box', 403.00, 0, 34),
(8, 'Magic Whip', 'மேஜிக் விப்', 'magic-whip', '5 Pcs / Box', 120.00, 0, 35),
(8, 'Disco Flash', 'டிஸ்கோ ஃபிளாஷ்', 'disco-flash', '5 Pcs / Box', 117.00, 0, 36),
(8, 'Money Spinner', 'மணி ஸ்பின்னர்', 'money-spinner', '10 Pcs / Box', 130.00, 0, 37),
(8, 'Swastik Wheels', 'ஸ்வஸ்திக் வீல்ஸ்', 'swastik-wheels', '5 Pcs / Box', 391.00, 0, 38),
(8, 'Fat Boy', 'ஃபேட் பாய்', 'fat-boy', '5 Pcs / Box', 66.00, 0, 39),
(8, 'Assorted Cartons', 'அசார்டெட் கார்ட்டன்ஸ்', 'assorted-cartons', '10 Pcs / Box', 115.00, 0, 40),
(8, 'Wise Siren', 'வைஸ் சைரன்', 'wise-siren', '1 Pc / Box', 41.00, 0, 41),
(8, 'Golden Drops', 'கோல்டன் டிராப்ஸ்', 'golden-drops', '5 Pcs / Box', 510.00, 0, 42),
(8, 'Golden Whistle Small', 'கோல்டன் விஸில் ஸ்மால்', 'golden-whistle-small', '5 Pcs / Box', 241.00, 0, 43),
(8, 'Rainbow Fog', 'ரெயின்போ ஃபாக்', 'rainbow-fog', '2 Pcs / Box', 260.00, 0, 44),
(8, 'Matrix (Festive)', 'மேட்ரிக்ஸ்', 'matrix-festive', '2 Pcs / Box', 360.00, 0, 45),
(8, 'Olympic Torch', 'ஒலிம்பிக் டார்ச்', 'olympic-torch', '1 Pc / Box', 413.00, 0, 46),
(8, 'Colour Thunder Bolt', 'கலர் தண்டர் போல்ட்', 'colour-thunder-bolt', '1 Pc / Box', 650.00, 0, 47),
(8, 'Magic Tree', 'மேஜிக் ட்ரீ', 'magic-tree', '2 Pcs / Box', 720.00, 0, 48),
(8, 'Golden Spider', 'கோல்டன் ஸ்பைடர்', 'golden-spider', '1 Pc / Box', 650.00, 0, 49),
(8, 'Jasmine Drops', 'ஜாஸ்மின் டிராப்ஸ்', 'jasmine-drops', '1 Pc / Box', 650.00, 0, 50),
(8, 'Magic Spray', 'மேஜிக் ஸ்ப்ரே', 'magic-spray', '5 Pcs / Box', 248.00, 0, 51),
(8, 'Confetti', 'கான்ஃபெட்டி', 'confetti', '2 Pcs / Box', 368.00, 0, 52),
(8, 'Colour Magic 16 Shots 3/4"', 'கலர் மேஜிக் 16 ஷாட்ஸ்', 'colour-magic-16-shots', '1 Pc / Box', 443.00, 0, 53),
(8, 'Super Star - Red 2 Shots', 'சூப்பர் ஸ்டார் - ரெட் 2 ஷாட்ஸ்', 'super-star-red-2-shots', '1 Box', 60.00, 0, 54),
(8, 'Super Blue & White 2 Shot', 'சூப்பர் ப்ளூ & ஒயிட் 2 ஷாட்', 'super-blue-white-2-shot', '1 Box', 60.00, 0, 55),
(8, 'Super Purple & Gold 2 Shot', 'சூப்பர் பர்பிள் & கோல்ட் 2 ஷாட்', 'super-purple-gold-2-shot', '1 Box', 60.00, 0, 56),
(8, 'Starfire - Purple', 'ஸ்டார்ஃபயர் - பர்பிள்', 'starfire-purple', '1 Pc', 107.00, 1, 57),
(8, 'Starfire - Red & White', 'ஸ்டார்ஃபயர் - ரெட் & ஒயிட்', 'starfire-red-white', '1 Pc', 107.00, 0, 58),
(8, 'Starfire - Gold Rain', 'ஸ்டார்ஃபயர் - கோல்ட் ரெயின்', 'starfire-gold-rain', '1 Pc', 107.00, 0, 59),
(8, 'Starfire - Titanium Salute', 'ஸ்டார்ஃபயர் - டைட்டானியம் சல்யூட்', 'starfire-titanium-salute', '1 Pc', 107.00, 0, 60),
(8, 'Starfire - Silver', 'ஸ்டார்ஃபயர் - சில்வர்', 'starfire-silver', '1 Pc', 105.00, 0, 61),
(8, 'Starfire - Gold Rain (105)', 'ஸ்டார்ஃபயர் - கோல்ட் ரெயின்', 'starfire-gold-rain-105', '1 Pc', 105.00, 0, 62),
(8, 'Golden Paddy', 'கோல்டன் பேடி', 'golden-paddy', '1 Pc', 265.00, 0, 63),
(8, 'Silver Dragon', 'சில்வர் ட்ராகன்', 'silver-dragon', '1 Pc', 265.00, 0, 64),
(8, 'Snow Balls', 'ஸ்னோ பால்ஸ்', 'snow-balls', '1 Pc', 265.00, 0, 65),
(8, 'Happy Spring', 'ஹேப்பி ஸ்பிரிங்', 'happy-spring', '1 Pc', 265.00, 0, 66),
(8, 'Royal Gems', 'ராயல் ஜெம்ஸ்', 'royal-gems-comet', '1 Pc', 265.00, 0, 67),
(8, 'Red Coral', 'ரெட் கோரல்', 'red-coral', '1 Pc', 265.00, 0, 68),
(8, 'Razzle Dazzle', 'ராஸில் டாஸில்', 'razzle-dazzle', '1 Pc', 265.00, 0, 69),
(8, 'Sun Flower (Comet)', 'சன் ஃபிளவர்', 'sun-flower-comet', '1 Pc', 265.00, 0, 70),
(8, 'Lavender Lights', 'லாவெண்டர் லைட்ஸ்', 'lavender-lights', '1 Pc', 265.00, 0, 71),
(8, 'Peanuts 2 Shots', 'பீனட்ஸ் 2 ஷாட்ஸ்', 'peanuts-2-shots', '1 Box', 510.00, 0, 72),
(8, 'Silver Coconut', 'சில்வர் கோகோனட்', 'silver-coconut', '1 Pc', 495.00, 0, 73),
(8, 'Peacock Beauty', 'பீகாக் பியூட்டி', 'peacock-beauty', '1 Pc', 495.00, 0, 74),
(8, 'Red in the Sky', 'ரெட் இன் தி ஸ்கை', 'red-in-the-sky', '1 Pc', 495.00, 0, 75),
(8, 'Violet Falls', 'வயலட் ஃபால்ஸ்', 'violet-falls', '1 Pc', 495.00, 0, 76),
(8, 'King of Kings', 'கிங் ஆஃப் கிங்ஸ்', 'king-of-kings', '1 Pc', 495.00, 0, 77),
(8, 'Blue Diamond', 'புளூ டைமண்ட்', 'blue-diamond', '1 Pc', 495.00, 0, 78),
(8, 'Octopus', 'ஆக்டோபஸ்', 'octopus', '1 Pc', 495.00, 0, 79),
(8, 'Dancing Fountains', 'டான்சிங் ஃபவுன்டைன்ஸ்', 'dancing-fountains', '1 Pc', 495.00, 0, 80),
(8, '1000 Gems in the Sky', '1000 ஜெம்ஸ் இன் தி ஸ்கை', '1000-gems-in-the-sky', '1 Pc', 495.00, 0, 81),
(8, 'Colour Changing Balls', 'கலர் சேஞ்சிங் பால்ஸ்', 'colour-changing-balls', '1 Pc', 495.00, 0, 82),
(8, 'Crackling Diamonds', 'கிராக்லிங் டைமண்ட்ஸ்', 'crackling-diamonds', '1 Pc', 495.00, 0, 83),
(8, 'Arjun / Cenzo / Nano', 'அர்ஜுன் / சென்சோ / நானோ', 'arjun-cenzo-nano', '1 Pc', 50.00, 0, 84),
(8, 'Cruses Colour', 'க்ரூஸஸ் கலர்', 'cruses-colour', '1 Pc', 50.00, 0, 85),
(8, 'Indian / Giraffe / Bhoot / Herry', 'இந்தியன் / ஜிராஃப் / பூத் / ஹெர்ரி', 'indian-giraffe-bhoot-herry', '1 Pc', 80.00, 0, 86),
(8, 'Challengers', 'சேலஞ்சர்ஸ்', 'challengers', '1 Pc', 90.00, 0, 87),
(8, 'Ranger / Long Boy', 'ரேஞ்சர் / லாங் பாய்', 'ranger-long-boy', '1 Pc', 190.00, 0, 88),
(8, 'Mouzer T.C', 'மௌஸர் டி.சி', 'mouzer-tc', '1 Pc', 210.00, 0, 89),
(8, 'KG-9', 'கே.ஜி-9', 'kg-9', '1 Pc', 250.00, 0, 90),
(8, 'Metal Fighter / Secret Agent', 'மெட்டல் ஃபைட்டர் / சீக்ரெட் ஏஜென்ட்', 'metal-fighter-secret-agent', '1 Pc', 350.00, 0, 91),
(8, 'Peacock Roll Cap', 'பீகாக் ரோல் கேப்', 'peacock-roll-cap', '1 Box', 100.00, 0, 92);

-- ----------------------------------------------------------------------------
--  Gallery
-- ----------------------------------------------------------------------------
CREATE TABLE `gallery` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(160) NOT NULL,
    `image` VARCHAR(255) NOT NULL,
    `tag` VARCHAR(60) DEFAULT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_gallery_active` (`is_active`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `gallery` (`title`, `image`, `tag`, `sort_order`, `is_active`) VALUES
('Golden Chrysanthemum', 'gallery/fireworks-01.svg', 'Aerial', 1, 1),
('The First Sparkler', 'gallery/fireworks-02.svg', 'Sparklers', 2, 1),
('Sky Fountain', 'gallery/fireworks-03.svg', 'Fountains', 3, 1),
('Crimson Bloom', 'gallery/fireworks-04.svg', 'Aerial', 4, 1),
('Colour Wheel', 'gallery/fireworks-05.svg', 'Ground', 5, 1),
('Silver Willow', 'gallery/fireworks-06.svg', 'Aerial', 6, 1),
('Festival Sky', 'gallery/fireworks-07.svg', 'Celebration', 7, 1),
('Finale Gold', 'gallery/fireworks-08.svg', 'Celebration', 8, 1);

-- ----------------------------------------------------------------------------
--  Site settings (editable in Admin → Site Settings)
-- ----------------------------------------------------------------------------
CREATE TABLE `site_settings` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `setting_key` VARCHAR(80) NOT NULL,
    `setting_value` TEXT,
    `setting_group` VARCHAR(40) NOT NULL DEFAULT 'general',
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `site_settings` (`setting_key`, `setting_value`, `setting_group`) VALUES
('site_title', 'Standard Fireworks', 'general'),
('site_tagline', 'Light Up Your Happiness', 'general'),
('hero_title', 'Celebrate Every Moment', 'home'),
('hero_subtitle', 'Discover the World of Colours and Happiness', 'home'),
('hero_eyebrow', 'ISO 9001 Certified Fireworks', 'home'),
('phone', '+91 90000 00000', 'contact'),
('whatsapp_number', '919000000000', 'contact'),
('whatsapp_message', 'Hello Standard Fireworks! I would like to enquire about your 2026 collection.', 'contact'),
('email', 'enquiries@standardfireworks.example', 'contact'),
('address', 'S.S. Trading Company, Mangalam Road, Andipalayam, Tiruppur, Tamil Nadu 641687', 'contact'),
('hours', 'Mon – Sat: 9:30 AM – 8:30 PM<br>Sunday: 10:00 AM – 2:00 PM', 'contact'),
('hours_short', 'Mon–Sat · 9:30 AM – 8:30 PM', 'contact'),
('map_embed', 'https://www.google.com/maps?q=Andipalayam,Tiruppur,Tamil+Nadu&output=embed', 'contact'),
('instagram', '#', 'social'),
('facebook', '#', 'social'),
('catalogue_note', 'Prices are indicative MRP from the printed 2026 price list. This website is an informational catalogue — no online ordering or payment is offered.', 'general'),
('about_short', 'An ISO 9001 certified fireworks house bringing colour, light and happiness to every celebration in and around Tiruppur.', 'general');

-- ----------------------------------------------------------------------------
--  Contact messages
-- ----------------------------------------------------------------------------
CREATE TABLE `contact_messages` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(80) NOT NULL,
    `email` VARCHAR(120) NOT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `subject` VARCHAR(80) DEFAULT NULL,
    `message` TEXT NOT NULL,
    `is_read` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_message_read` (`is_read`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- Done. 187 catalogue items, 8 categories, 8 gallery images, 1 admin user.

-- ----------------------------------------------------------------------------
--  Purchase requests (checkout)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;

CREATE TABLE `orders` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `order_ref` VARCHAR(24) NOT NULL,
    `customer_name` VARCHAR(120) NOT NULL,
    `phone` VARCHAR(24) NOT NULL,
    `email` VARCHAR(160) DEFAULT NULL,
    `address` TEXT NOT NULL,
    `city` VARCHAR(80) NOT NULL,
    `pincode` VARCHAR(12) NOT NULL,
    `delivery_date` DATE DEFAULT NULL,
    `notes` TEXT DEFAULT NULL,
    `admin_notes` TEXT DEFAULT NULL,
    `subtotal` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `total` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `status` ENUM('new','confirmed','packed','delivered','cancelled') NOT NULL DEFAULT 'new',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_order_ref` (`order_ref`),
    KEY `idx_order_status` (`status`, `created_at`),
    KEY `idx_order_phone` (`phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `order_items` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `order_id` INT UNSIGNED NOT NULL,
    `product_id` INT UNSIGNED DEFAULT NULL,
    `product_name` VARCHAR(180) NOT NULL,
    `pack_size` VARCHAR(80) DEFAULT NULL,
    `unit_price` DECIMAL(10,2) NOT NULL,
    `qty` INT UNSIGNED NOT NULL DEFAULT 1,
    `line_total` DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_order_items_order` (`order_id`),
    CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`)
        REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
