-- ══════════════════════════════════════════════════════
--  database_complet.sql — Marketplace Luxora
--  Compatible avec password_hash() PHP
-- ══════════════════════════════════════════════════════

-- ── Création de la base
DROP DATABASE IF EXISTS marketplace_2lig;
CREATE DATABASE marketplace_2lig CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE marketplace_2lig;

-- ══════════════════════════════════════════════════════
--  TABLES
-- ══════════════════════════════════════════════════════

-- ── Table catégories
CREATE TABLE categories (
    id  INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
);

-- ── Table produits
CREATE TABLE produits (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    nom          VARCHAR(200)  NOT NULL,
    description  TEXT,
    prix         DECIMAL(10,2) NOT NULL,
    stock        INT           DEFAULT 10,
    image        VARCHAR(200)  DEFAULT NULL,
    id_categorie INT           NOT NULL,
    FOREIGN KEY (id_categorie) REFERENCES categories(id)
);

-- ── Table clients
--    mot_de_passe VARCHAR(255) pour stocker le hash bcrypt de password_hash()
--    Le hash bcrypt fait toujours 60 caractères, 255 est la taille recommandée
CREATE TABLE clients (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    nom          VARCHAR(150)  NOT NULL,
    email        VARCHAR(150)  NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255)  NOT NULL
);

-- ── Table livraisons
CREATE TABLE livraisons (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    type  VARCHAR(100)  NOT NULL,
    delai VARCHAR(100),
    prix  DECIMAL(10,2) DEFAULT 0
);

-- ── Table commandes
--    Inclut directement les colonnes destinataire
CREATE TABLE commandes (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    id_client           INT            NOT NULL,
    id_livraison        INT,
    total               DECIMAL(10,2)  NOT NULL,
    nom_destinataire    VARCHAR(100)   NULL,
    prenom_destinataire VARCHAR(100)   NULL,
    telephone           VARCHAR(30)    NULL,
    ville               VARCHAR(100)   NULL,
    code_postal         VARCHAR(20)    NULL,
    date_commande       DATETIME       DEFAULT NOW(),
    FOREIGN KEY (id_client)    REFERENCES clients(id),
    FOREIGN KEY (id_livraison) REFERENCES livraisons(id)
);

-- ── Table détails commande
CREATE TABLE details_commande (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    id_commande   INT            NOT NULL,
    id_produit    INT            NOT NULL,
    quantite      INT            NOT NULL,
    prix_unitaire DECIMAL(10,2)  NOT NULL,
    FOREIGN KEY (id_commande) REFERENCES commandes(id),
    FOREIGN KEY (id_produit)  REFERENCES produits(id)
);

-- ══════════════════════════════════════════════════════
--  DONNÉES
-- ══════════════════════════════════════════════════════

-- ── Catégories
INSERT INTO categories (nom) VALUES
('Téléphones'),
('Meubles'),
('Vêtements'),
('Informatique'),
('Sport'),
('Beauté'),
('Cuisine'),
('Livres'),
('Jouets'),
('Jardinage');

-- ── Modes de livraison
INSERT INTO livraisons (type, delai, prix) VALUES
('Livraison Standard', '3 à 5 jours ouvrables', 7.00),
('Livraison Express',  '24 à 48 heures',        15.00),
('Point Relais',       '4 à 6 jours ouvrables',  5.00),
('Livraison Gratuite', '5 à 7 jours ouvrables',  0.00);

-- ── Client de test
--    Email    : admin@luxora.com
--    Password : admin123
--    (hash généré avec password_hash('admin123', PASSWORD_DEFAULT))
INSERT INTO clients (nom, email, mot_de_passe) VALUES
('Admin Luxora', 'admin@luxora.com',
 '$2y$10$h7akcQddBSX1FVRD.yb2L.bIiN2cQKESzfeRVDByLVQjhWNXMVlX2');

-- ══════════════════════════════════════════════════════
--  PRODUITS — 200 articles
-- ══════════════════════════════════════════════════════

-- ── 1. TÉLÉPHONES (20) — id_categorie = 1
INSERT INTO produits (nom, description, prix, stock, image, id_categorie) VALUES
('iPhone 15 Pro Max 256Go', 'Dernier iPhone Apple avec puce A17 Pro, appareil photo 48MP et Dynamic Island.', 1899.00, 8, 'iphone15promax.jpg', 1),
('iPhone 14 128Go', 'iPhone Apple avec puce A15 Bionic, double caméra 12MP et Face ID.', 1299.00, 12, 'iphone14.jpg', 1),
('Samsung Galaxy S24 Ultra', 'Flagship Samsung avec S Pen intégré, écran 6,8" et zoom 100x.', 1749.00, 6, 'galaxy_s24_ultra.jpg', 1),
('Samsung Galaxy A55 5G', 'Samsung milieu de gamme avec écran Super AMOLED 6,6" et triple caméra.', 549.00, 20, 'galaxy_a55.jpg', 1),
('Xiaomi Redmi Note 13 Pro', 'Xiaomi avec écran AMOLED 120Hz, batterie 5000mAh et charge 67W.', 379.00, 25, 'redmi_note13.jpg', 1),
('Xiaomi 14 Ultra', 'Flagship Xiaomi avec objectif Leica, Snapdragon 8 Gen 3.', 1499.00, 5, 'xiaomi14ultra.jpg', 1),
('Google Pixel 8 Pro', 'Google Pixel avec Tensor G3, IA avancée et écran 120Hz.', 1099.00, 10, 'pixel8pro.jpg', 1),
('OnePlus 12 5G', 'OnePlus avec Snapdragon 8 Gen 3, charge 100W et écran 2K.', 899.00, 9, 'oneplus12.jpg', 1),
('Oppo Find X7 Pro', 'Oppo avec double zoom périscope et charge sans fil 50W.', 1199.00, 7, 'oppo_findx7.jpg', 1),
('Huawei Pura 70 Pro', 'Huawei avec satellite SOS et caméra Leica variable aperture.', 1099.00, 5, 'huawei_pura70.jpg', 1),
('Realme 12 Pro+ 5G', 'Realme avec zoom télescopique 6x et charge SUPERVOOC 67W.', 449.00, 18, 'realme12pro.jpg', 1),
('Motorola Edge 50 Ultra', 'Motorola avec Snapdragon 8s Gen 3 et charge 125W.', 799.00, 11, 'moto_edge50.jpg', 1),
('Sony Xperia 1 VI', 'Sony avec écran 4K HDR OLED et zoom optique 24-170mm.', 1399.00, 6, 'xperia1vi.jpg', 1),
('Nokia G42 5G', 'Nokia durable avec certification IP52 et batterie 5000mAh.', 249.00, 30, 'nokia_g42.jpg', 1),
('Samsung Galaxy Z Fold 5', 'Samsung pliable avec grand écran 7,6" déplié et S Pen.', 1999.00, 4, 'galaxy_zfold5.jpg', 1),
('Samsung Galaxy Z Flip 5', 'Samsung clamshell pliable avec écran Flex 6,7" et grand écran extérieur.', 1299.00, 8, 'galaxy_zflip5.jpg', 1),
('iPhone SE 3ème génération', 'iPhone compact abordable avec puce A15 et Touch ID.', 599.00, 20, 'iphone_se3.jpg', 1),
('Poco X6 Pro 5G', 'Poco avec Dimensity 8300-Ultra, écran AMOLED 144Hz et 256Go.', 329.00, 22, 'poco_x6pro.jpg', 1),
('Asus ROG Phone 8 Pro', 'Smartphone gaming avec Snapdragon 8 Gen 3 et système de refroidissement AeroActive.', 1299.00, 5, 'rog_phone8.jpg', 1),
('Nothing Phone (2)', 'Nothing avec interface Glyph unique, Snapdragon 8+ Gen 1.', 749.00, 12, 'nothing_phone2.jpg', 1);

-- ── 2. MEUBLES (20) — id_categorie = 2
INSERT INTO produits (nom, description, prix, stock, image, id_categorie) VALUES
('Canapé 3 Places Velours Rose', 'Canapé confortable en velours rose avec pieds dorés et coussins inclus.', 849.00, 3, 'canape_velours_rose.jpg', 2),
('Table Basse Marbre Blanc', 'Table basse élégante plateau en marbre blanc et pieds métal noir.', 399.00, 5, 'table_basse_marbre.jpg', 2),
('Bibliothèque Scandinave 5 Niveaux', 'Bibliothèque en bois de pin style scandinave, 5 étagères, naturelle et moderne.', 289.00, 7, 'bibliotheque_scandi.jpg', 2),
('Lit King Size 180x200 Tissu', 'Lit double avec tête de lit capitonnée en tissu beige et sommier à lattes inclus.', 699.00, 4, 'lit_kingsize.jpg', 2),
('Armoire 3 Portes Miroir', 'Armoire spacieuse avec 3 portes miroir coulissantes et intérieur modulable.', 549.00, 5, 'armoire_miroir.jpg', 2),
('Bureau Industriel Bois & Métal', 'Bureau style industriel avec plateau chêne massif et pieds en métal noir.', 349.00, 8, 'bureau_industriel.jpg', 2),
('Chaise Rocking Bois Naturel', 'Fauteuil à bascule en bois naturel avec coussin amovible lavable.', 199.00, 10, 'rocking_chair.jpg', 2),
('Étagère Murale Hexagonale Set 3', 'Set de 3 étagères hexagonales en bois à monter soi-même, style géométrique.', 89.00, 15, 'etageres_hexa.jpg', 2),
('Table à Manger 6 Personnes Chêne', 'Table à manger rectangulaire en chêne massif, 160x90cm, style contemporain.', 799.00, 3, 'table_manger_chene.jpg', 2),
('Chaises de Salle à Manger Set 4', 'Lot de 4 chaises design avec pieds métalliques et assise rembourrée velours.', 329.00, 6, 'chaises_salle.jpg', 2),
('Commode 6 Tiroirs Blanc Laqué', 'Commode élégante 6 tiroirs en blanc laqué brillant avec poignées chromées.', 379.00, 5, 'commode_blanche.jpg', 2),
('Canapé Angle Convertible Gris', 'Canapé d\'angle avec méridienne, convertible en lit, coffre de rangement.', 1099.00, 3, 'canape_angle_gris.jpg', 2),
('Miroir Rond Rotin 80cm', 'Grand miroir rond en rotin naturel tressé, idéal pour salon ou chambre boho.', 149.00, 12, 'miroir_rotin.jpg', 2),
('Pouf Géant Velours Bleu', 'Pouf géant XL en velours bleu, 80cm de diamètre, très confortable.', 179.00, 8, 'pouf_velours.jpg', 2),
('Lampadaire Arc Doré', 'Lampadaire arc en métal doré avec abat-jour en lin blanc, hauteur 180cm.', 229.00, 7, 'lampadaire_arc.jpg', 2),
('Table de Chevet Flottante Bois', 'Table de chevet murale en bois naturel avec tiroir et niche ouverte.', 119.00, 14, 'chevet_flottant.jpg', 2),
('Buffet Vintage 3 Portes', 'Buffet style vintage en bois avec pieds compas et finition naturelle.', 499.00, 4, 'buffet_vintage.jpg', 2),
('Fauteuil Club Cuir Marron', 'Fauteuil club en cuir véritable marron, style rétro, très confortable.', 649.00, 4, 'fauteuil_club.jpg', 2),
('Tabouret de Bar Réglable Set 2', 'Lot de 2 tabourets de bar réglables en hauteur, assise rembourrée noir.', 179.00, 9, 'tabourets_bar.jpg', 2),
('Lit Enfant Cabane 90x200', 'Lit enfant en forme de cabane en bois blanc, barrière de sécurité incluse.', 449.00, 6, 'lit_cabane.jpg', 2);

-- ── 3. VÊTEMENTS (20) — id_categorie = 3
INSERT INTO produits (nom, description, prix, stock, image, id_categorie) VALUES
('Robe Midi Fleurie Été', 'Robe légère mi-longue à fleurs, tissu viscose fluide, col V, manches courtes.', 59.00, 20, 'robe_fleurie.jpg', 3),
('Black Baggy Jeans', 'Jeans baggy noirs, coupe classique, confortables.', 79.00, 25, 'black_baggy_jeans.jpg', 3),
('Blazer Oversize Beige', 'Blazer oversize en tissu structuré beige, double boutonnage, 100% polyester.', 99.00, 15, 'blazer_beige.jpg', 3),
('T-Shirt Oversize Biege', 'T-shirt oversize en coton beige, coupe loose, idéal pour un look décontracté.', 29.00, 50, 'tshirt_biege.jpg', 3),
('Trench-Coat Camel Classic', 'Imperméable classique en polyester résistant, ceinture, double boutonnage.', 149.00, 10, 'trench_camel.jpg', 3),
('Robe Soirée Noire Pailletée', 'Robe de soirée fourreau pailletée noire, dos nu, bretelles fines, taille S-XL.', 129.00, 8, 'robe_soiree.jpg', 3),
('Pull Col Roulé Laine Mérinos', 'Pull doux col roulé en laine mérinos, plusieurs coloris, coupe confort.', 89.00, 20, 'pull_merinos.jpg', 3),
('Short Jean Femme Frayed', 'Short en jean avec bords effilochés à la mode, taille haute, cut-off.', 45.00, 30, 'short_jean.jpg', 3),
('Veste en Cuir Noir Moto', 'Veste motard en similicuir noir, fermetures zip, style biker tendance.', 119.00, 12, 'veste_cuir.jpg', 3),
('Combinaison Pantalon Kaki', 'Combinaison-pantalon fluide kaki avec ceinture, bretelles réglables.', 75.00, 15, 'combinaison_kaki.jpg', 3),
('Veste Kaki Velours', 'Veste kaki en velours, coupe classique, idéale pour un look décontracté.', 139.00, 10, 'veste_kaki.jpg', 3),
('Basket New Balance', 'Basket New Balance, modèle classique, couleur neutre.', 69.00, 18, 'basket_new_balance.jpg', 3),
('Legging Sport Taille Haute', 'Legging de sport sculptant à taille haute, tissu compression, poches.', 49.00, 35, 'legging_sport.jpg', 3),
('Manteau Laine Camel Long', 'Manteau long en laine bouclée camel, col châle, doublure intérieure.', 199.00, 7, 'manteau_laine.jpg', 3),
('Basket Plateforme Blanche', 'Sneakers plateforme en cuir blanc, semelle épaisse 5cm, lacets plats.', 89.00, 22, 'basket_plateforme.jpg', 3),
('Jupe Midi Plissée Satin', 'Jupe midi plissée en satin brillant, taille élastique, longueur genou.', 65.00, 18, 'jupe_satin.jpg', 3),
('Hoodie Oversize Gris', 'Sweat à capuche oversize en coton épais, poche kangourou, lavable machine.', 55.00, 30, 'hoodie_gris.jpg', 3),
('Wide Leg Jeans', 'Jeans wide leg, coupe ample, idéale pour un look décontracté.', 79.00, 25, 'wide_leg_jeans.jpg', 3),
('Robe Wrap Imprimé Zèbre', 'Robe portefeuille tendance imprimé zèbre noir et blanc, nœud à la taille.', 79.00, 14, 'robe_zebre.jpg', 3),
('Bomber Satin Vert Kaki', 'Veste bomber en satin kaki, col côtelé, fermeture éclair, style streetwear.', 85.00, 16, 'bomber_kaki.jpg', 3);

-- ── 4. INFORMATIQUE (20) — id_categorie = 4
INSERT INTO produits (nom, description, prix, stock, image, id_categorie) VALUES
('MacBook Air M3 13"', 'MacBook Air avec puce Apple M3, 8Go RAM, 256Go SSD, autonomie 18h.', 1499.00, 6, 'macbook_air_m3.jpg', 4),
('Dell XPS 15 OLED', 'Dell XPS 15" écran OLED 3,5K, Intel i9, 32Go RAM, RTX 4060.', 2199.00, 4, 'dell_xps15.jpg', 4),
('Lenovo ThinkPad X1 Carbon', 'ThinkPad ultraléger 14", Intel Core Ultra 7, 16Go RAM, 512Go SSD.', 1699.00, 5, 'thinkpad_x1.jpg', 4),
('ASUS ROG Strix G16 Gaming', 'PC gaming 16" QHD 240Hz, Intel i9, RTX 4080, 32Go RAM.', 2499.00, 3, 'asus_rog_g16.jpg', 4),
('iPad Pro M4 11"', 'iPad Pro avec puce M4, écran OLED Ultra Retina XDR, WiFi 6E.', 1199.00, 8, 'ipad_pro_m4.jpg', 4),
('Samsung Galaxy Tab S9 Ultra', 'Tablette Samsung 14,6" AMOLED, Snapdragon 8 Gen 2, S Pen inclus.', 1299.00, 6, 'galaxy_tab_s9.jpg', 4),
('Sony WH-1000XM5 Casque ANC', 'Casque sans fil à réduction de bruit active best-in-class, autonomie 30h.', 349.00, 15, 'sony_wh1000xm5.jpg', 4),
('Apple AirPods Pro 2', 'Écouteurs intra-auriculaires avec ANC adaptatif et boîtier MagSafe.', 299.00, 20, 'airpods_pro2.jpg', 4),
('Samsung 27" 4K Monitor', 'Moniteur IPS 4K UHD 144Hz, HDR600, compatible G-Sync et FreeSync.', 549.00, 7, 'samsung_monitor_4k.jpg', 4),
('Clavier Mécanique Keychron Q1', 'Clavier mécanique TKL avec switches Gateron Pro, aluminium anodisé.', 179.00, 12, 'keychron_q1.jpg', 4),
('Souris Logitech MX Master 3S', 'Souris ergonomique sans fil, 8000 DPI, silencieuse, compatible multi-appareils.', 99.00, 18, 'mx_master3s.jpg', 4),
('SSD Samsung 990 Pro 2To', 'SSD NVMe PCIe 4.0, vitesse 7450 Mo/s en lecture, format M.2 2280.', 199.00, 14, 'ssd_990pro.jpg', 4),
('Imprimante HP LaserJet Pro', 'Imprimante laser monochrome WiFi, recto-verso automatique, 30 pages/min.', 249.00, 9, 'hp_laserjet.jpg', 4),
('Webcam Logitech Brio 4K', 'Webcam 4K HDR avec autofocus, réduction de bruit micro intégré.', 149.00, 11, 'logitech_brio.jpg', 4),
('Disque Dur Externe WD 4To', 'Disque dur portable USB 3.0, compatible Windows et Mac, 4 Téraoctets.', 129.00, 16, 'wd_4to.jpg', 4),
('Switch Nintendo Switch OLED', 'Console hybride avec écran OLED 7", dock TV et Joy-Con inclus.', 349.00, 10, 'switch_oled.jpg', 4),
('PlayStation 5 Slim', 'PS5 version slim avec lecteur de disque, manette DualSense incluse.', 449.00, 5, 'ps5_slim.jpg', 4),
('Raspberry Pi 5 8Go', 'Mini-ordinateur Raspberry Pi 5 avec 8Go RAM, Cortex-A76 quad-core.', 89.00, 20, 'raspberry_pi5.jpg', 4),
('Hub USB-C 12 Ports', 'Hub multiport USB-C avec HDMI 4K, USB 3.0, SD, charge Power Delivery 100W.', 79.00, 22, 'hub_usbc.jpg', 4),
('Batterie Externe 30000mAh', 'Power Bank 30000mAh avec charge rapide 65W, 3 sorties USB, affichage LED.', 69.00, 25, 'powerbank_30k.jpg', 4);

-- ── 5. SPORT (20) — id_categorie = 5
INSERT INTO produits (nom, description, prix, stock, image, id_categorie) VALUES
('Vélo de Route Carbone 105', 'Vélo de route en carbone avec groupe Shimano 105, freins à disque, 11 vitesses.', 1499.00, 4, 'velo_route_carbone.jpg', 5),
('Tapis de Course Pliable', 'Tapis de course électrique pliable, vitesse max 16km/h, 12 programmes.', 799.00, 3, 'tapis_course.jpg', 5),
('Haltères Réglables 2x20kg', 'Paire d\'haltères réglables de 2 à 20kg avec système de réglage rapide.', 299.00, 8, 'halteres_reglables.jpg', 5),
('Kayak Gonflable 2 Places', 'Kayak gonflable 2 places avec pagaies, pompe et sac de transport inclus.', 449.00, 5, 'kayak_gonflable.jpg', 5),
('Raquette Tennis Wilson Blade 98', 'Raquette de tennis professionnelle, cadre en carbone, cordée Luxilon.', 249.00, 10, 'raquette_wilson.jpg', 5),
('Tente Camping 4 Places', 'Tente dôme imperméable 4 personnes, montage rapide 3 min, sac inclus.', 179.00, 12, 'tente_camping.jpg', 5),
('Sac à Dos Trail 30L', 'Sac de randonnée 30L avec poche hydratation, dos ventilé, imperméable.', 129.00, 15, 'sac_trail.jpg', 5),
('Corde à Sauter Speed Pro', 'Corde à sauter professionnelle avec roulements à billes, câble acier réglable.', 39.00, 30, 'corde_sauter.jpg', 5),
('Yoga Mat Premium 6mm', 'Tapis de yoga antidérapant 6mm en TPE écologique, 183x61cm, avec sangle.', 59.00, 25, 'yoga_mat.jpg', 5),
('Montre GPS Running Garmin', 'Montre de sport GPS avec cardio poignet, VO2max, plans d\'entraînement.', 399.00, 8, 'garmin_running.jpg', 5),
('Vélo Électrique VTT 250W', 'VTT électrique 250W, batterie 504Wh, autonomie 80km, freins hydrauliques.', 1899.00, 3, 'vtt_electrique.jpg', 5),
('Ballon de Football Nike Strike', 'Ballon de football Nike Strike taille 5, 12 panneaux, technologie Air Loc.', 35.00, 40, 'ballon_nike.jpg', 5),
('Chaussures Running Adidas Ultraboost', 'Chaussures de running avec semelle Boost, tige Primeknit, stabilité.', 189.00, 18, 'ultraboost.jpg', 5),
('Gants de Boxe 12oz', 'Gants de boxe cuir vegan 12oz, rembourrage triple densité, velcro.', 69.00, 20, 'gants_boxe.jpg', 5),
('Barre de Traction Murale', 'Barre de traction fixation murale, charge max 150kg, poignées antidérapantes.', 79.00, 12, 'barre_traction.jpg', 5),
('Skateboard Complet Carver', 'Skateboard complet 8" avec trucks en aluminium et roues 52mm.', 129.00, 10, 'skateboard.jpg', 5),
('Paddle Gonflable 10\'6"', 'Stand up paddle gonflable avec pagaie carbone, pompe et leash inclus.', 399.00, 6, 'paddle_gonflable.jpg', 5),
('Élastiques de Résistance Set 5', 'Ensemble de 5 bandes de résistance latex, de 10 à 45kg, avec poignées.', 35.00, 35, 'elastiques_sport.jpg', 5),
('Casque Vélo MIPS Aero', 'Casque de vélo aérodynamique avec technologie MIPS, 18 prises d\'air.', 149.00, 14, 'casque_velo.jpg', 5),
('Drone DJI Mini 4 Pro', 'Drone caméra 4K/60fps, omnidirectional sensing, autonomie 34min.', 799.00, 5, 'dji_mini4.jpg', 5);

-- ── 6. BEAUTÉ (20) — id_categorie = 6
INSERT INTO produits (nom, description, prix, stock, image, id_categorie) VALUES
('Sérum Vitamine C 30ml', 'Sérum visage antioxydant à 15% vitamine C pure, hydratation intense 24h.', 49.00, 30, 'serum_vitc.jpg', 6),
('Palette Fards à Paupières Urban Decay', 'Palette 16 ombres à paupières mat et shimmer, longue tenue 24h.', 65.00, 20, 'palette_ud.jpg', 6),
('Rouge à Lèvres Liquide Charlotte Tilbury', 'Rouge à lèvres liquide mat velours, formule hydratante, 12h tenue.', 39.00, 25, 'rouge_levres.jpg', 6),
('Fond de Teint Fluide SPF30', 'Fond de teint naturel couvrance modulable SPF30, 40 teintes disponibles.', 45.00, 28, 'fond_teint.jpg', 6),
('Huile Cheveux Argan 100ml', 'Huile pure d\'argan bio cold-pressed, nourrit et sublime les cheveux.', 29.00, 35, 'huile_argan.jpg', 6),
('Masque Tissu Hydratant Pack 5', 'Pack 5 masques tissu hydratants à l\'acide hyaluronique, résultat immédiat.', 19.00, 50, 'masque_tissu.jpg', 6),
('Brosse Lissante Ionique', 'Brosse soufflante ionique 2-en-1, séchage et lissage simultanés, 3 températures.', 89.00, 12, 'brosse_ionique.jpg', 6),
('Parfum Floral Féminin 50ml', 'Eau de parfum floral, notes de rose, pivoine et musc blanc, longue tenue.', 79.00, 15, 'parfum_floral.jpg', 6),
('Crème Solaire SPF50+ 200ml', 'Crème solaire visage et corps invisible SPF50+, résistante à l\'eau.', 25.00, 40, 'creme_solaire.jpg', 6),
('Rouleau Jade Anti-Rides', 'Rouleau de jade naturel pour massage facial, réduit les poches et rides.', 22.00, 45, 'rouleau_jade.jpg', 6),
('Dentifrice Blancheur Charbon', 'Dentifrice blanchissant au charbon actif, protection caries, menthe fraîche.', 15.00, 60, 'dentifrice_charbon.jpg', 6),
('Mascara Volume Extrême', 'Mascara volumisant longues cils, formule résistante à l\'eau, brosse courbe.', 28.00, 35, 'mascara.jpg', 6),
('Dissolvant Acétone-Free 150ml', 'Dissolvant vernis doux sans acétone enrichi en huile d\'amande douce.', 9.00, 55, 'dissolvant.jpg', 6),
('Kit Manucure Complet 12 pièces', 'Kit onglerie professionnel 12 outils en acier inoxydable dans étui cuir.', 35.00, 20, 'kit_manucure.jpg', 6),
('Contour Lèvres Permanent 24h', 'Crayon contour lèvres longue tenue waterproof, 10 teintes nude.', 19.00, 40, 'crayon_levres.jpg', 6),
('Spray Fixateur Maquillage', 'Spray fixateur maquillage longue durée, formule légère, éclat naturel.', 22.00, 35, 'spray_fixateur.jpg', 6),
('Pince à Épiler Inox Biseautée', 'Pince à épiler en acier inoxydable, pointe biseautée précision chirurgicale.', 12.00, 50, 'pince_epiler.jpg', 6),
('Lotion Tonique Eau Florale Rose', 'Eau florale de rose de Damas, tonique hydratante naturelle, 200ml.', 18.00, 42, 'eau_florale.jpg', 6),
('Huile Corps Éclat Monoï', 'Huile sèche corps et cheveux au monoï de Tahiti, peau lumineuse.', 24.00, 32, 'huile_monoi.jpg', 6),
('Brosse à Dents Électrique Oral-B', 'Brosse électrique rechargeable avec minuterie 2 min et capteur pression.', 59.00, 18, 'brosse_electrique.jpg', 6);

-- ── 7. CUISINE (20) — id_categorie = 7
INSERT INTO produits (nom, description, prix, stock, image, id_categorie) VALUES
('Robot Cuiseur Thermomix TM6', 'Robot cuiseur multifonction 22 fonctions, cuisson vapeur, pétrin, hachoir.', 1299.00, 4, 'thermomix_tm6.jpg', 7),
('Poêle Inox Tefal Expertise 28cm', 'Poêle en inox 18/10 avec revêtement antiadhésif, compatible induction.', 49.00, 25, 'poele_tefal.jpg', 7),
('Couteau Chef Japonais Santoku', 'Couteau santoku en acier inoxydable VG10 damassé, manche pakkawood 17cm.', 129.00, 10, 'couteau_santoku.jpg', 7),
('Mixeur Plongeant Bamix 200W', 'Mixeur plongeant 200W avec 3 vitesses, lame inox, lavable lave-vaisselle.', 89.00, 12, 'bamix_mixeur.jpg', 7),
('Machine à Café Expresso Delonghi', 'Machine expresso 15 bars avec buse vapeur, réservoir 1,8L, chauffe rapide.', 299.00, 7, 'delonghi_expresso.jpg', 7),
('Cocotte Fonte Le Creuset 28cm', 'Cocotte ronde en fonte émaillée 6,7L, compatible four et induction.', 349.00, 5, 'le_creuset.jpg', 7),
('Planche à Découper Bambou XL', 'Planche à découper en bambou certifié FSC, rainure jus, 50x35cm.', 39.00, 30, 'planche_bambou.jpg', 7),
('Presse-Agrumes Électrique 80W', 'Presse-agrumes électrique avec 2 cônes, bec anti-goutte, récupérateur.', 35.00, 22, 'presse_agrumes.jpg', 7),
('Friteuse à Air Philips XXL', 'Airfryer XXL 7,3L avec technologie Rapid Air, 90% moins de matières grasses.', 199.00, 8, 'airfryer_philips.jpg', 7),
('Balance Cuisine Digitale 5kg', 'Balance électronique précision 1g, tare automatique, affichage LCD.', 19.00, 40, 'balance_cuisine.jpg', 7),
('Mandoline Légumes Inox', 'Mandoline trancheuse en inox avec 5 lames interchangeables, gant inclus.', 45.00, 18, 'mandoline.jpg', 7),
('Moule à Tarte 28cm Revêtu', 'Moule à tarte avec fond amovible, revêtement antiadhésif, acier carbone.', 22.00, 28, 'moule_tarte.jpg', 7),
('Théière en Fonte Noire 1L', 'Théière japonaise en fonte avec filtre acier inoxydable, conservation chaleur.', 69.00, 10, 'theiere_fonte.jpg', 7),
('Spatule Silicone Set 3', 'Lot de 3 spatules en silicone alimentaire résistantes 230°C, ergonomiques.', 18.00, 45, 'spatules_silicone.jpg', 7),
('Moulin à Sel & Poivre Duo', 'Set moulin à sel et poivre en bois d\'acacia, mécanisme céramique réglable.', 29.00, 25, 'moulin_poivre.jpg', 7),
('Robot Pâtissier KitchenAid 5L', 'Robot pâtissier avec bol inox 5L, 10 vitesses, 3 accessoires inclus.', 599.00, 5, 'kitchenaid.jpg', 7),
('Grille-Pain 4 Tranches Inox', 'Grille-pain 4 fentes, 7 niveaux de brunissage, plateau miettes amovible.', 59.00, 15, 'grille_pain.jpg', 7),
('Wok Acier Carbone 36cm', 'Wok en acier carbone 1.5mm, manche bois, compatible toutes plaques.', 55.00, 14, 'wok_acier.jpg', 7),
('Sorbetière Automatique 1,5L', 'Sorbetière à compresseur 1,5L, température réglable, sans pré-congélation.', 149.00, 7, 'sorbetiere.jpg', 7),
('Cafetière à Piston 1L Inox', 'French press en inox double paroi, filtration triple, 1 litre.', 45.00, 20, 'french_press.jpg', 7);

-- ── 8. LIVRES (20) — id_categorie = 8
INSERT INTO produits (nom, description, prix, stock, image, id_categorie) VALUES
('Atomic Habits — James Clear', 'Comment transformer vos habitudes et changer votre vie, bestseller international.', 19.00, 30, 'atomic_habits.jpg', 8),
('Sapiens — Yuval Noah Harari', 'Une brève histoire de l\'humanité de la préhistoire à aujourd\'hui.', 24.00, 25, 'sapiens.jpg', 8),
('Le Monde de Sophie — Jostein Gaarder', 'Roman philosophique initiatique qui retrace l\'histoire de la philosophie.', 16.00, 20, 'monde_sophie.jpg', 8),
('Thinking Fast and Slow — Kahneman', 'Les deux modes de pensée qui gouvernent nos décisions et jugements.', 22.00, 18, 'thinking_fast.jpg', 8),
('Dune — Frank Herbert', 'L\'épopée de science-fiction culte, tome 1, monde de sable et épices.', 18.00, 28, 'dune.jpg', 8),
('L\'Alchimiste — Paulo Coelho', 'Voyage initiatique d\'un jeune berger andalou à la recherche de son trésor.', 14.00, 35, 'alchimiste.jpg', 8),
('Rich Dad Poor Dad — Kiyosaki', 'Ce que les riches enseignent à leurs enfants sur l\'argent, éducation financière.', 21.00, 22, 'rich_dad.jpg', 8),
('Harry Potter Tome 1 — Rowling', 'Harry Potter à l\'école des sorciers, édition collector illustrée.', 25.00, 40, 'harry_potter1.jpg', 8),
('1984 — George Orwell', 'Roman dystopique culte sur la surveillance totalitaire et la liberté.', 13.00, 30, 'orwell_1984.jpg', 8),
('Le Petit Prince — Saint-Exupéry', 'Conte poétique intemporel illustré, édition originale, pour adultes et enfants.', 12.00, 50, 'petit_prince.jpg', 8),
('Deep Work — Cal Newport', 'Retrouver la concentration dans un monde de distractions numériques.', 20.00, 20, 'deep_work.jpg', 8),
('Zero to One — Peter Thiel', 'Notes sur les startups et comment construire le futur par le cofondateur de PayPal.', 22.00, 15, 'zero_to_one.jpg', 8),
('Les Misérables — Victor Hugo', 'Édition intégrale du chef-d\'œuvre de Victor Hugo, 1900 pages.', 28.00, 12, 'les_miserables.jpg', 8),
('Influence & Manipulation — Cialdini', 'Les 6 principes de l\'influence et comment s\'en protéger, psychologie sociale.', 19.00, 25, 'influence_cialdini.jpg', 8),
('Meditations — Marc Aurèle', 'Pensées stoïciennes du philosophe-roi, nouvelle traduction en français.', 14.00, 28, 'meditations.jpg', 8),
('Cuisine du Monde — Ferrandi', '200 recettes des cuisines du monde, école Ferrandi Paris, grand format.', 45.00, 8, 'cuisine_monde.jpg', 8),
('La Bible des Plantes — Blamey', 'Encyclopédie illustrée de 2000 plantes d\'Europe et du bassin méditerranéen.', 55.00, 5, 'bible_plantes.jpg', 8),
('The Pragmatic Programmer', 'Guide de référence pour les développeurs, meilleures pratiques et conseil.', 55.00, 10, 'pragmatic_prog.jpg', 8),
('Thinking in Systems — Meadows', 'Introduction aux systèmes complexes et à la pensée systémique.', 28.00, 12, 'thinking_systems.jpg', 8),
('Pourquoi je dors — Matthew Walker', 'Les pouvoirs du sommeil et des rêves, bestseller scientifique.', 22.00, 20, 'pourquoi_dors.jpg', 8);

-- ── 9. JOUETS (20) — id_categorie = 9
INSERT INTO produits (nom, description, prix, stock, image, id_categorie) VALUES
('LEGO Technic Ferrari SF90 1:8', 'LEGO Technic 1677 pièces, moteur V8 fonctionnel, kit voiture Ferrari.', 99.00, 6, 'lego_ferrari.jpg', 9),
('Playmobil Château des Fées', 'Grand château de fées avec lumières LED, 4 personnages et 130 accessoires.', 79.00, 10, 'playmobil_chateau.jpg', 9),
('Hot Wheels Circuit Boucles & Cascades', 'Circuit voitures 6 mètres avec boucle 360°, lanceur et 2 voitures incluses.', 55.00, 12, 'hot_wheels.jpg', 9),
('Puzzle 1000 Pièces Van Gogh', 'Puzzle adulte 1000 pièces représentant La Nuit Étoilée de Van Gogh.', 22.00, 25, 'puzzle_vangogh.jpg', 9),
('Poupée Barbie Astronaute', 'Barbie astronaute avec combinaison spatiale, casque et accessoires NASA.', 29.00, 20, 'barbie_astronaute.jpg', 9),
('Jeu de Société Catan', 'Colons de Catane, jeu de stratégie 3-4 joueurs, à partir de 10 ans.', 45.00, 15, 'catan.jpg', 9),
('Microscope Éducatif 100x-1200x', 'Microscope pour enfants et débutants avec 3 objectifs, 5 lames préparées.', 79.00, 8, 'microscope.jpg', 9),
('Dinosaure RC T-Rex Télécommandé', 'Dinosaure télécommandé avec sons, effets lumineux et mouvements réalistes.', 65.00, 10, 'trex_rc.jpg', 9),
('Kit Poterie Enfant Complet', 'Tour de poterie électrique avec argile, peintures et accessoires, 6+ ans.', 59.00, 12, 'kit_poterie.jpg', 9),
('Maison de Poupée 3 Étages', 'Maison de poupée bois 3 niveaux meublée avec lumières LED, accessoires.', 129.00, 7, 'maison_poupee.jpg', 9),
('Uno Flip Edition Spéciale', 'Jeu de cartes Uno Flip avec règles supplémentaires, 2-10 joueurs.', 15.00, 40, 'uno_flip.jpg', 9),
('Cubes d\'Éveil Bébé 0-24m Set 6', 'Lot de 6 cubes d\'éveil en tissu avec hochets, miroir et bruissements.', 35.00, 20, 'cubes_eveil.jpg', 9),
('LEGO Creator Expert Eiffel Tower', 'LEGO 10307 — Tour Eiffel 10001 pièces, 149 cm de hauteur.', 629.00, 4, 'lego_eiffel.jpg', 9),
('Trottinette Enfant 3 Roues LED', 'Trottinette 3 roues avec roues LED lumineuses, frein et guidon réglable.', 79.00, 15, 'trottinette_3r.jpg', 9),
('Drone Enfant FPV 720p', 'Mini drone avec caméra HD 720p, gyroscope 6 axes, 2 batteries.', 89.00, 10, 'drone_enfant.jpg', 9),
('Train Électrique Complet Marklin', 'Set train électrique avec locomotive, 3 wagons, voies et télécommande.', 149.00, 6, 'train_marklin.jpg', 9),
('Aimants Construction Magnétiques 64p', 'Jeu de construction magnétique 64 pièces colorées, STEM éducatif.', 45.00, 18, 'aimants_magneto.jpg', 9),
('Piscine Gonflable Enfant 200cm', 'Piscine gonflable ronde 200cm avec fond renforcé et kit de réparation.', 49.00, 12, 'piscine_enfant.jpg', 9),
('Guitare Acoustique 1/2 Enfant', 'Guitare acoustique 1/2 pour enfant 5-8 ans, cordier acier, accordeur inclus.', 79.00, 9, 'guitare_enfant.jpg', 9),
('Tableau Magnétique Double Face', 'Tableau effaçable double face : blanc + vert, magnétique, avec feutres.', 59.00, 14, 'tableau_magnetique.jpg', 9);

-- ── 10. JARDINAGE (20) — id_categorie = 10
INSERT INTO produits (nom, description, prix, stock, image, id_categorie) VALUES
('Tondeuse à Gazon Électrique 1800W', 'Tondeuse électrique filaire 1800W, largeur coupe 42cm, bac 60L.', 199.00, 5, 'tondeuse_electrique.jpg', 10),
('Serre de Jardin Aluminium 6m²', 'Serre de jardin en aluminium et polycarbonate 3x2m, ventilation intégrée.', 399.00, 3, 'serre_jardin.jpg', 10),
('Robot Tondeuse Husqvarna 305', 'Robot tondeuse autonome jusqu\'à 600m², application connectée, silencieux.', 899.00, 4, 'robot_tondeuse.jpg', 10),
('Kit Potager Surélevé Bois', 'Carré potager surélevé en bois de pin 120x80x80cm, traité naturellement.', 149.00, 8, 'carre_potager.jpg', 10),
('Arrosage Automatique 30 Zones', 'Programmateur d\'arrosage automatique WiFi contrôlé app, 30 zones.', 179.00, 6, 'arrosage_auto.jpg', 10),
('Brouette 100L Galvanisée', 'Brouette en acier galvanisé 100L, pneumatique anti-crevaison, charge 250kg.', 99.00, 7, 'brouette.jpg', 10),
('Taille-Haie Bosch 18V', 'Taille-haie sans fil 18V, lame 45cm, anti-blocage, batterie incluse.', 179.00, 9, 'taille_haie_bosch.jpg', 10),
('Composteur de Jardin 300L', 'Composteur plastique recyclé 300L, trappe de récolte, ventilation.', 79.00, 10, 'composteur.jpg', 10),
('Ensemble Outils Jardin 5 pièces', 'Set 5 outils inox : bêche, fourche, râteau, sarcloir, plantoir, manches bois.', 89.00, 12, 'outils_jardin.jpg', 10),
('Pergola Bioclimatique 3x3m', 'Pergola aluminium à lames orientables, résistante pluie et soleil.', 1499.00, 2, 'pergola.jpg', 10),
('Fontaine de Jardin Solaire', 'Fontaine solaire avec panneau 10W, 3 buses interchangeables, 1200L/h.', 89.00, 11, 'fontaine_solaire.jpg', 10),
('Graines Potager Bio Kit 20 variétés', 'Collection 20 sachets graines bio : tomates, courgettes, basilic, poivrons...', 29.00, 25, 'graines_bio.jpg', 10),
('Tuyau d\'Arrosage Extensible 30m', 'Tuyau extensible 7.5 à 30m avec pistolet 8 fonctions, résistant gel.', 45.00, 18, 'tuyau_extensible.jpg', 10),
('Terrarium Plantes Carnivores', 'Kit terrarium en verre avec 3 plantes carnivores, substrat et guide.', 55.00, 10, 'terrarium.jpg', 10),
('Bâche Imperméable 4x5m', 'Bâche de protection 4x5m 150g/m², UV-résistante, œillets renforcés.', 35.00, 20, 'bache_impermeable.jpg', 10),
('Station Météo Connectée Pro', 'Station météo WiFi avec capteur extérieur, pluviomètre, anémomètre, app.', 149.00, 7, 'station_meteo.jpg', 10),
('Semoir à Main Précision', 'Semoir à main réglable pour semis en rangs, 6 becs interchangeables.', 35.00, 22, 'semoir.jpg', 10),
('Loupe Botanique x10 LED', 'Loupe de botaniste x10 avec éclairage LED intégré, grossissement 10x.', 25.00, 20, 'loupe_botanique.jpg', 10),
('Support Plantes Grimpantes 180cm', 'Tuteur treillis en acier galvanisé 180cm, extensible, pour rosiers et clématites.', 19.00, 30, 'tuteur_plantes.jpg', 10),
('Engrais Universel Granulés 5kg', 'Engrais granulés NPK 10-10-10 universel, 5kg, 3 mois d\'action.', 22.00, 28, 'engrais.jpg', 10);