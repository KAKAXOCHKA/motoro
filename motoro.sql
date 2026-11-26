CREATE DATABASE IF NOT EXISTS motoro CHARACTER SET utf8mb4 COLLATE utf8mb4_polish_ci;
USE motoro;

DROP TABLE IF EXISTS zamowienia;
DROP TABLE IF EXISTS ulubione;
DROP TABLE IF EXISTS ogloszenia;
DROP TABLE IF EXISTS marki;
DROP TABLE IF EXISTS uzytkownicy;

CREATE TABLE uzytkownicy (
  id INT AUTO_INCREMENT PRIMARY KEY,
  imie VARCHAR(60) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  haslo VARCHAR(255) NOT NULL,
  telefon VARCHAR(20) DEFAULT NULL,
  rola ENUM('uzytkownik','admin') NOT NULL DEFAULT 'uzytkownik',
  utworzono TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE marki (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nazwa VARCHAR(50) NOT NULL UNIQUE,
  slug VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE ogloszenia (
  id INT AUTO_INCREMENT PRIMARY KEY,
  sprzedawca_id INT NOT NULL,
  marka_id INT NOT NULL,
  model VARCHAR(80) NOT NULL,
  rok SMALLINT NOT NULL,
  przebieg INT NOT NULL,
  cena DECIMAL(10,2) NOT NULL,
  paliwo ENUM('Benzyna','Diesel','Hybryda','Elektryczny') NOT NULL,
  skrzynia ENUM('Manualna','Automatyczna') NOT NULL,
  moc_km SMALLINT DEFAULT NULL,
  opis TEXT,
  zdjecie VARCHAR(255) DEFAULT NULL,
  status ENUM('aktywne','sprzedane') NOT NULL DEFAULT 'aktywne',
  sprzedawca_widzial TINYINT(1) NOT NULL DEFAULT 1,
  dodano TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (sprzedawca_id) REFERENCES uzytkownicy(id) ON DELETE CASCADE,
  FOREIGN KEY (marka_id) REFERENCES marki(id)
) ENGINE=InnoDB;

CREATE TABLE ulubione (
  uzytkownik_id INT NOT NULL,
  ogloszenie_id INT NOT NULL,
  PRIMARY KEY (uzytkownik_id, ogloszenie_id),
  FOREIGN KEY (uzytkownik_id) REFERENCES uzytkownicy(id) ON DELETE CASCADE,
  FOREIGN KEY (ogloszenie_id) REFERENCES ogloszenia(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE zamowienia (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ogloszenie_id INT NOT NULL,
  kupujacy_id INT NOT NULL,
  kwota DECIMAL(10,2) NOT NULL,
  data_zakupu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (ogloszenie_id) REFERENCES ogloszenia(id) ON DELETE CASCADE,
  FOREIGN KEY (kupujacy_id) REFERENCES uzytkownicy(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO uzytkownicy (imie, email, haslo, telefon, rola) VALUES
('Administrator', 'admin@motoro.pl', '$2y$10$y1Kq5i//Jr55a2tsMe20ke/vys8Zjd1QaV8aLy7EHJtDRw7RzeVWS', NULL, 'admin'),
('Jan Kowalski', 'jan@motoro.pl', '$2y$10$dFo/0sP1mLTK3wLwndqj5efLhGoEmmjgwqcOJJaIHWIOUcHyymQPy', '600100200','uzytkownik'),
('Anna Nowak', 'anna@motoro.pl', '$2y$10$dFo/0sP1mLTK3wLwndqj5efLhGoEmmjgwqcOJJaIHWIOUcHyymQPy', '600300400','uzytkownik');

INSERT INTO marki (nazwa, slug) VALUES
('Mercedes-Benz','mercedes-benz'),('BMW','bmw'),('Audi','audi'),('Volkswagen','volkswagen'),
('Toyota','toyota'),('Skoda','skoda'),('Tesla','tesla'),('Porsche','porsche');

INSERT INTO ogloszenia (sprzedawca_id, marka_id, model, rok, przebieg, cena, paliwo, skrzynia, moc_km, opis) VALUES
(2,1,'C 220 d AMG Line',2021,64000,159900,'Diesel','Automatyczna',194,'Pierwszy właściciel, salon Polska, serwisowany w ASO. Pakiet AMG, kamera 360, nagłośnienie Burmester.'),
(2,2,'320i M Sport',2022,38000,174500,'Benzyna','Automatyczna',184,'Bezwypadkowy, gwarancja do 2025. Skórzana tapicerka, Head-Up Display.'),
(2,3,'A4 Avant 40 TDI',2020,98000,119000,'Diesel','Automatyczna',204,'Kombi, quattro, wirtualny kokpit, LED Matrix.'),
(2,7,'Model 3 Long Range',2022,41000,189000,'Elektryczny','Automatyczna',351,'Zasięg ok. 560 km, Autopilot, ładowanie Supercharger.'),
(3,4,'Golf VIII 1.5 TSI',2021,52000,89900,'Benzyna','Manualna',150,'Salon Polska, bezwypadkowy, Apple CarPlay.'),
(3,5,'Corolla 2.0 Hybrid',2023,15000,124000,'Hybryda','Automatyczna',196,'Prawie nowa, gwarancja producenta, niskie spalanie.'),
(3,6,'Octavia RS',2021,70000,139000,'Benzyna','Automatyczna',245,'Sportowa wersja RS, adaptacyjne zawieszenie, Virtual Cockpit.'),
(3,8,'Macan S',2019,87000,289000,'Benzyna','Automatyczna',354,'Sport Chrono, pneumatyka, szyberdach panoramiczny.'),
(3,1,'GLC 300 de 4MATIC',2022,30000,279900,'Hybryda','Automatyczna',306,'Plug-in hybrid, pakiet AMG, napęd 4x4.');
