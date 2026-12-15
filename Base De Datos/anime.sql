-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 12, 2026 at 10:56 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `anime`
--

-- --------------------------------------------------------

--
-- Table structure for table `animadores`
--

CREATE TABLE `animadores` (
  `IDAnimadores` int(11) NOT NULL,
  `Nombre` varchar(15) NOT NULL,
  `Edad` int(11) NOT NULL,
  `Genero` varchar(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `animadores`
--

INSERT INTO `animadores` (`IDAnimadores`, `Nombre`, `Edad`, `Genero`) VALUES
(1, 'Osamu_Tezuka', 60, 'M'),
(2, 'Isao_Takahata', 82, 'M'),
(3, 'Yoshifumi_Kondō', 47, 'M'),
(4, 'Satoshi Kon', 46, 'M'),
(5, 'Hayao Miyazaki', 85, 'M'),
(6, 'Mamoru_Oshii', 75, 'M'),
(7, 'Yoshiaki_Kawaji', 75, 'M'),
(8, 'Katsuhiro_Ōtomo', 72, 'M'),
(9, 'Hideaki _Anno', 66, 'M'),
(10, 'Masaaki_Yuasa', 61, 'M'),
(11, 'Shinichirō Wata', 61, 'M'),
(12, 'Mamoru_Hosoda', 58, 'M'),
(13, 'Yutaka_Nakamura', 58, 'M'),
(14, 'Tetsurō_Araki', 52, 'M'),
(15, 'Makoto_Shinkai', 53, 'M'),
(16, 'Rie_Matsumoto', 41, 'F'),
(17, 'Naoko_Yamada', 41, 'F'),
(18, 'Sayo_Yamamoto', 49, 'F'),
(19, 'Atsuko_Ishizuka', 45, 'F'),
(20, 'Nozomu_Abe', 39, 'M'),
(21, 'Tatsuya_Yoshiha', 37, 'M'),
(22, 'Bahi_JD', 35, 'M'),
(23, 'Vincent_Chansar', 32, 'M'),
(24, 'Weilin_Zhang', 32, 'M'),
(25, 'Kerorira', 29, 'M');

-- --------------------------------------------------------

--
-- Table structure for table `arcos`
--

CREATE TABLE `arcos` (
  `IDArcos` int(11) NOT NULL,
  `Nombre` varchar(50) NOT NULL,
  `Duracion` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `arcos`
--

INSERT INTO `arcos` (`IDArcos`, `Nombre`, `Duracion`) VALUES
(1, 'Arco del Torneo de Artes Marciales (Dragon Ball)', '12 episodios'),
(2, 'Arco de la Sociedad de Almas (Bleach)', '41 episodios'),
(3, 'Arco del Examen Chunin (Naruto)', '37 episodios'),
(4, 'Arco de las Hormigas Quimera (Hunter xHunter)', '61 episodios'),
(5, 'Arco del País del Fuego / Tren Infinito (Demon Sla', '7 episodios'),
(6, 'Arco de Marineford (One Piece)', '31 episodios'),
(7, 'Arco del Distrito de Entretenimiento (Demon Slayer', '11 episodios'),
(8, 'Arco de Shibuya (Jujutsu Kaisen)', '23 episodios'),
(9, 'Arco de la Profecía de la Oscuridad (Chainsaw Man ', '15 capítulos'),
(10, 'Arco de la Aldea de los Herreros (Demon Slayer)', '11 episodios'),
(11, 'Arco de Wano Kuni (One Piece)', '190 episodios'),
(12, 'Arco de Pain (Naruto Shippuden)', '20 episodios'),
(13, 'Arco de las 4 Bestias / Festival (Toriko)', '14 episodios'),
(14, 'Arco del Examen de Cazador (Hunter x Hunter)', '26 episodios'),
(15, 'Arco de Enies Lobby (One Piece)', '46 episodios'),
(16, 'Arco de la Batalla de Trost (Attack on Titan)', '13 episodios'),
(17, 'Arco de la Resurrección de F (Dragon Ball Super)', '14 episodios'),
(18, 'Arco del Torneo del Poder (Dragon Ball Super)', '51 episodios'),
(19, 'Arco de la Isla Gyojin (One Piece)', '51 episodios'),
(20, 'Arco de Yorknew City (Hunter x Hunter)', '22 episodios'),
(21, 'Arco de la Academia U.A. (My Hero Academia)', '13 episodios'),
(22, 'Arco de la Asociación de Villanos (My Hero Academi', '12 episodios'),
(23, 'Arco de Return to Shiganshina (Attack on Titan)', '10 episodios'),
(24, 'Arco de Alabasta (One Piece)', '38 episodios'),
(25, 'Arco de Cell (Dragon Ball Z)', '40 episodios');

-- --------------------------------------------------------

--
-- Table structure for table `artistas`
--

CREATE TABLE `artistas` (
  `IDArtistas` int(11) NOT NULL,
  `Nombre` varchar(15) NOT NULL,
  `Edad` int(11) NOT NULL,
  `Genero` varchar(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `artistas`
--

INSERT INTO `artistas` (`IDArtistas`, `Nombre`, `Edad`, `Genero`) VALUES
(1, 'LiSA', 38, 'F'),
(2, 'Kenshi Yonezu', 35, 'M'),
(3, 'Aimer', 35, 'F'),
(4, 'TK from Ling To', 45, 'M'),
(5, 'Eve', 30, 'M'),
(6, 'Minami', 28, 'F'),
(7, 'UVERworld', 24, 'M'),
(8, 'Asian Kung-Fu G', 26, 'M'),
(9, 'RADWIMPS', 39, 'M'),
(10, 'FLOW', 25, 'M'),
(11, 'Linked Horizon', 50, 'M'),
(12, 'Creepy Nuts', 33, 'M'),
(13, 'MAN WITH A MISS', 15, 'M'),
(14, 'YOASOBI', 30, 'F'),
(15, 'Official Hige D', 34, 'M'),
(16, 'KANA-BOON', 34, 'M'),
(17, 'SPYAIR', 38, 'M'),
(18, 'Eir Aoi', 37, 'F'),
(19, 'Yui', 38, 'F'),
(20, 'Granrodeo', 48, 'M'),
(21, 'Zaq', 37, 'F'),
(22, 'ReoNa', 27, 'F'),
(23, 'Survive Said Th', 35, 'M'),
(24, 'The Oral Cigare', 33, 'M'),
(25, 'Queen Bee', 36, 'M');

-- --------------------------------------------------------

--
-- Table structure for table `asignaturas`
--

CREATE TABLE `asignaturas` (
  `IDAsignatura` int(11) NOT NULL,
  `Nombre` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `asignaturas`
--

INSERT INTO `asignaturas` (`IDAsignatura`, `Nombre`) VALUES
(1, 'Matematicas'),
(2, 'Espaniol'),
(3, 'Ingles'),
(4, 'Historia'),
(5, 'Biologia'),
(6, 'Fisica'),
(7, 'Quimica'),
(8, 'Educacion_Fisic'),
(9, 'Arte'),
(10, 'Musica'),
(11, 'Programacion'),
(12, 'Filosofia'),
(13, 'Economia'),
(14, 'Literatura'),
(15, 'Civica_Y_Etica'),
(16, 'Ciencias_Social'),
(17, 'Ciencias_Natura'),
(18, 'Psicologia'),
(19, 'Derecho'),
(20, 'Teatro'),
(21, 'Contabilidad'),
(22, 'Ecologia'),
(23, 'Artes_Plasticas'),
(24, 'Segunda_Lengua'),
(25, 'Geografia');

-- --------------------------------------------------------

--
-- Table structure for table `autores`
--

CREATE TABLE `autores` (
  `IDAutores` int(11) NOT NULL,
  `Nombre` varchar(15) NOT NULL,
  `Genero` varchar(1) NOT NULL,
  `Edad` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `autores`
--

INSERT INTO `autores` (`IDAutores`, `Nombre`, `Genero`, `Edad`) VALUES
(1, 'Eiichiro Oda', 'M', 51),
(2, 'Akira Toriyama', 'M', 68),
(3, 'Masashi Kishimo', 'M', 51),
(4, 'Hajime Isayama', 'M', 39),
(5, 'Tite Kubo', 'M', 49),
(6, 'Kohei Horikoshi', 'M', 39),
(7, 'Gege Akutami', 'M', 34),
(8, 'Tatsuki Fujimot', 'M', 32),
(9, 'Yoshihiro Togas', 'M', 59),
(10, 'Koyoharu Gotoug', 'N', 36),
(11, 'Sui Ishida', 'M', 39),
(12, 'Makoto Yukimura', 'M', 49),
(13, 'Hajime Yatate', 'M', 55),
(14, 'ONE', 'M', 39),
(15, 'Tsugumi Ohba', 'M', 63),
(16, 'Ken Wakui', 'M', 39),
(17, 'Naoki Urasawa', 'M', 66),
(18, 'Kentaro Miura', 'M', 54),
(19, 'Inio Asano', 'M', 45),
(20, 'Hiro Mashima', 'M', 48),
(21, 'Satoshi Tajiri', 'M', 60),
(22, 'Clamp', 'F', 50),
(23, 'Kentarou Yabuki', 'M', 45),
(24, 'Boichi', 'M', 52),
(25, 'Chugong', 'M', 40);

-- --------------------------------------------------------

--
-- Table structure for table `bandas_sonoras`
--

CREATE TABLE `bandas_sonoras` (
  `IDBandas_Sonoras` int(11) NOT NULL,
  `Instrumentos` varchar(30) NOT NULL,
  `Cancion` varchar(30) NOT NULL,
  `Premios` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bandas_sonoras`
--

INSERT INTO `bandas_sonoras` (`IDBandas_Sonoras`, `Instrumentos`, `Cancion`, `Premios`) VALUES
(1, 'Orquesta Completa', 'Gurenge', 'Japan Gold Disc Award'),
(2, 'Guitarra y Batería', 'The Rumbling', 'Crunchyroll Anime Award'),
(3, 'Piano y Cuerdas', 'Unravel', 'Ninguno'),
(4, 'Sintetizador y Bajo', 'Bling-Bang-Bang-Born', 'Ninguno'),
(5, 'Orquesta y Coros', 'Vogel im Kaempfer', 'Ninguno'),
(6, 'Banda de Rock', 'The Hero!!', 'Ninguno'),
(7, 'Violín y Piano', 'Again', 'Tokyo Anime Award'),
(8, 'Guitarra Eléctrica', 'Kaibutsu', 'Crunchyroll Anime Award'),
(9, 'Orquesta Sinfónica', 'YouSeeBIGGIRL', 'Ninguno'),
(10, 'Batería y Guitarras', 'Kaikai Kitan', 'Anime Trending Award'),
(11, 'Instrumentos Tradicionales', 'Kamado Tanjiro no Uta', 'Ninguno'),
(12, 'Piano Melancólico', 'L Lawliet Theme', 'Ninguno'),
(13, 'Banda de Jazz-Rock', 'Kick Back', 'Ninguno'),
(14, 'Orquesta Épica', 'Sasageyo', 'Ninguno'),
(15, 'Rock Alternativo', 'Sign', 'Ninguno'),
(16, 'Instrumental Acústico', 'Departure!', 'Ninguno'),
(17, 'Piano y Violonchelo', 'My War', 'Crunchyroll Anime Award'),
(18, 'Rock Pesado', 'Shinzou wo Sasageyo!', 'Ninguno'),
(19, 'Sintetizadores Modernos', 'Idol', 'MTV VMAJ'),
(20, 'Guitarra Acústica', 'Hikaru Nara', 'Ninguno'),
(21, 'Orquesta de Cámara', 'Zankoku na Tenshi no Teze', 'Animation Kobe Award'),
(22, 'Banda Sonora Mixta', 'Kingdom of Predators', 'Ninguno'),
(23, 'Instrumentos de Cuerda', 'Lilium', 'Ninguno'),
(24, 'Rock Melódico', 'Peace Sign', 'Ninguno'),
(25, 'Orquesta y Percusión', 'The World', 'Ninguno');

-- --------------------------------------------------------

--
-- Table structure for table `biomas`
--

CREATE TABLE `biomas` (
  `IDBiomas` int(11) NOT NULL,
  `Tipo_Biomas` varchar(15) NOT NULL,
  `Temperatura` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `biomas`
--

INSERT INTO `biomas` (`IDBiomas`, `Tipo_Biomas`, `Temperatura`) VALUES
(1, 'Selva_Tropical', '24-27°c'),
(2, 'Desierto', '20-30°c'),
(3, 'Sabana', '20-30°c'),
(4, 'Taiga', '-5-10°c'),
(5, 'Tundra', '-12-5°c'),
(6, 'Bosque_Templado', '10-18°c'),
(7, 'Pradera', '10-20°c'),
(8, 'Bosque_Meditera', '15-20°c'),
(9, 'Alta_Montania', '-10-10°c'),
(10, 'Bioma_Marino', '0-30°c'),
(11, 'Arrecife_de_cor', '27°c'),
(12, 'Desierto_De_Son', '28°c'),
(13, 'Manglar', '28°c'),
(14, 'Tundra_Alpina', '-2°c'),
(15, 'Oceano_abisal', '3°c'),
(16, 'Bosque_Boreal', '-3°c'),
(17, 'Selva_Lacandona', '26°c'),
(18, 'Humedal _De_Don', '18°c'),
(19, 'Bosque_De_Sequo', '13°c'),
(20, 'Cerrado_Brasile', '22°c'),
(21, 'Selva_Valdivian', '11°c'),
(22, 'Chaparral', '18°c'),
(23, 'Selva_Del_Congo', '26°c'),
(24, 'Pradera_Alpina_', '6°c'),
(25, 'Selva_Amazonica', '26°c');

-- --------------------------------------------------------

--
-- Table structure for table `colaboraciones`
--

CREATE TABLE `colaboraciones` (
  `IDColaboraciones` int(11) NOT NULL,
  `Marcas` varchar(15) NOT NULL,
  `Disenio` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `colaboraciones`
--

INSERT INTO `colaboraciones` (`IDColaboraciones`, `Marcas`, `Disenio`) VALUES
(1, 'Uniqlo', 'Estampado Anime'),
(2, 'Supreme', 'Skateboard Edic'),
(3, 'Nike', 'Tenis Personali'),
(4, 'Puma', 'Tenis Colección'),
(5, 'Adidas', 'Chamarra Deport'),
(6, 'Gucci', 'Bolso de Lujo E'),
(7, 'Vans', 'Zapatillas Chec'),
(8, 'Levis', 'Chamarra de Mez'),
(9, 'Converse', 'Tenis Chuck Tay'),
(10, 'Crocs', 'Zuecos con Jibb'),
(11, 'Casio', 'Reloj G-Shock E'),
(12, 'Swatch', 'Reloj de Pulser'),
(13, 'Zara', 'Playera Casual '),
(14, 'H&M', 'Sudadera con Ca'),
(15, 'Bershka', 'Pantalón Cargo '),
(16, 'New Era', 'Gorra Snapback '),
(17, 'Balenciaga', 'Tenis Chunky de'),
(18, 'PlayStation', 'Consola y Contr'),
(19, 'Razer', 'Audífonos Gamer'),
(20, 'SecretLab', 'Silla Ergonómic'),
(21, 'Casetify', 'Fundas para Tel'),
(22, 'Monster Energy', 'Lata Colecciona'),
(23, 'McDonalds', 'Vaso y Caja de '),
(24, 'Tamagotchi', 'Mascota Virtual'),
(25, 'Sanrio', 'Peluche Combina');

-- --------------------------------------------------------

--
-- Table structure for table `demografias`
--

CREATE TABLE `demografias` (
  `IDDemografias` int(11) NOT NULL,
  `Edad` varchar(25) NOT NULL,
  `Genero` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `demografias`
--

INSERT INTO `demografias` (`IDDemografias`, `Edad`, `Genero`) VALUES
(1, '12-18 años', 'Shonen'),
(2, '18-35 años', 'Seinen'),
(3, '12-18 años', 'Shojo'),
(4, '18-35 años', 'Josei'),
(5, 'Todos los públicos', 'Kodomomuke'),
(6, '15-25 años', 'Shonen'),
(7, '16-40 años', 'Seinen'),
(8, '13-20 años', 'Shojo'),
(9, '18-40 años', 'Josei'),
(10, 'Todos los públicos', 'Kodomomuke'),
(11, '14-22 años', 'Shonen'),
(12, '20-45 años', 'Seinen'),
(13, '12-19 años', 'Shojo'),
(14, '17-35 años', 'Josei'),
(15, 'Todos los públicos', 'Kodomomuke'),
(16, '15-30 años', 'Shonen'),
(17, '18-50 años', 'Seinen'),
(18, '13-18 años', 'Shojo'),
(19, '19-35 años', 'Josei'),
(20, 'Todos los públicos', 'Kodomomuke'),
(21, '12-25 años', 'Shonen'),
(22, '16-35 años', 'Seinen'),
(23, '14-21 años', 'Shojo'),
(24, '21-40 años', 'Josei'),
(25, 'Todos los públicos', 'Kodomomuke');

-- --------------------------------------------------------

--
-- Table structure for table `disenios`
--

CREATE TABLE `disenios` (
  `id_disenios` int(11) NOT NULL,
  `textura` varchar(15) NOT NULL,
  `tipo_disenio` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `disenios`
--

INSERT INTO `disenios` (`id_disenios`, `textura`, `tipo_disenio`) VALUES
(1, 'pixeliada', 'pixel art'),
(2, 'suave', 'cartoon'),
(3, 'rugosa', 'anime'),
(4, 'brillante', 'chibi'),
(5, 'metalica', 'robotico'),
(6, 'de madera', 'fantasia'),
(7, 'de piedra ', 'golem'),
(8, 'cristalina', 'magico'),
(9, 'escamosa', 'monstruo'),
(10, 'peluda', 'criatura'),
(11, 'plumas', 'aves'),
(12, 'humeante', 'sobrenatural'),
(13, 'sombria', 'dark fantasy'),
(14, 'agrietada', 'demoniaco'),
(15, 'gelatinosa', 'cartoon'),
(16, 'de papel', 'paper art'),
(17, 'de tela', 'munieco'),
(18, 'de porcelana', 'munieca'),
(19, 'detinta', 'comic'),
(20, 'de acuarela', 'artistico'),
(21, 'de neon', 'cyberpunk'),
(22, 'de holograma', 'sci-fi'),
(23, 'de hielo', 'elemental'),
(24, 'de lava', 'volcan'),
(25, 'de sombra', 'entidad oscura');

-- --------------------------------------------------------

--
-- Table structure for table `doblajes`
--

CREATE TABLE `doblajes` (
  `IDDoblajes` int(11) NOT NULL,
  `Idiomas` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doblajes`
--

INSERT INTO `doblajes` (`IDDoblajes`, `Idiomas`) VALUES
(1, 'Español Latino'),
(2, 'Japonés'),
(3, 'Inglés'),
(4, 'Español de Espa'),
(5, 'Portugués de Br'),
(6, 'Francés'),
(7, 'Alemán'),
(8, 'Italiano'),
(9, 'Catalán'),
(10, 'Chino Mandarín'),
(11, 'Coreano'),
(12, 'Ruso'),
(13, 'Árabe'),
(14, 'Hindi'),
(15, 'Turco'),
(16, 'Polaco'),
(17, 'Euskera'),
(18, 'Gallego'),
(19, 'Tagalo'),
(20, 'Tailandés'),
(21, 'Vietnamita'),
(22, 'Indonesio'),
(23, 'Griego'),
(24, 'Sueco'),
(25, 'Húngaro');

-- --------------------------------------------------------

--
-- Table structure for table `empresas_de_licenciamientos`
--

CREATE TABLE `empresas_de_licenciamientos` (
  `IDEmpresas_de_licenciamientos` int(11) NOT NULL,
  `Nombre` varchar(25) NOT NULL,
  `Localizacion` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `empresas_de_licenciamientos`
--

INSERT INTO `empresas_de_licenciamientos` (`IDEmpresas_de_licenciamientos`, `Nombre`, `Localizacion`) VALUES
(1, 'Crunchyroll', 'Estados Unidos'),
(2, 'Aniplex of America', 'Estados Unidos'),
(3, 'VIZ Media', 'Estados Unidos'),
(4, 'Funimation', 'Estados Unidos'),
(5, 'Toei Animation', 'Japón'),
(6, 'Pony Canyon', 'Japón'),
(7, 'Sentai Filmworks', 'Estados Unidos'),
(8, 'Netflix Anime', 'Estados Unidos'),
(9, 'Muse Communication', 'Taiwán'),
(10, 'Medialink', 'Hong Kong'),
(11, 'Madman Entertainment', 'Australia'),
(12, 'Kazé', 'Francia'),
(13, 'Panini Manga', 'México'),
(14, 'Editorial Ivrea', 'Argentina'),
(15, 'Norma Editorial', 'España'),
(16, 'Panini Comics', 'España'),
(17, 'Shueisha', 'Japón'),
(18, 'Kodansha USA', 'Estados Unidos'),
(19, 'Square Enix', 'Japón'),
(20, 'Bandai Namco Arts', 'Japón'),
(21, 'Toho Animation', 'Japón'),
(22, 'Kadokawa', 'Japón'),
(23, 'GungHo Online', 'Japón'),
(24, 'Eleven Arts', 'Estados Unidos'),
(25, 'GKIDS', 'Estados Unidos');

-- --------------------------------------------------------

--
-- Table structure for table `estudios`
--

CREATE TABLE `estudios` (
  `ID_Estudios` int(11) NOT NULL,
  `nombre` varchar(15) NOT NULL,
  `localizacion` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `estudios`
--

INSERT INTO `estudios` (`ID_Estudios`, `nombre`, `localizacion`) VALUES
(1, 'ufotable', 'tokio,japon'),
(2, 'mappa', 'tokio,japon'),
(3, 'madhouse', 'tokio,japon'),
(4, 'bones', 'tokio,japon'),
(5, 'a-1 pictures', 'tokio,japon'),
(6, 'cloverworks', 'tokio,japon'),
(7, 'wit studio', 'tokio,japon'),
(8, 'production i.g', 'tokio,japon'),
(9, 'studio pierrot', 'tokio,japon'),
(10, 'j.cstaff', 'tokio,japon'),
(11, 'shaft', 'tokio,japon'),
(12, 'toei animation', 'tokio,japon'),
(13, 'trigger', 'tokio,japon'),
(14, 'since saru', 'tokio,japon'),
(15, 'david productio', 'tokio,japon'),
(16, 'white fox', 'tokio,japon'),
(17, 'lerche', 'tokio,japon'),
(18, 'doga kobo', 'tokio,japon'),
(19, '8bit', 'tokio,japon'),
(20, 'studio deen', 'tokio,japon'),
(21, 'tms entretainme', 'tokio,japon'),
(22, 'kyoto animation', 'tokio,japon'),
(23, 'p.a. works', 'tokio,japon'),
(24, 'studio ghibli', 'tokio,japon'),
(25, 'olm', 'tokio,japon');

-- --------------------------------------------------------

--
-- Table structure for table `fandoms`
--

CREATE TABLE `fandoms` (
  `IDFandoms` int(11) NOT NULL,
  `Nombre` varchar(15) NOT NULL,
  `Integrantes` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fandoms`
--

INSERT INTO `fandoms` (`IDFandoms`, `Nombre`, `Integrantes`) VALUES
(1, 'Naruto', 100000000),
(2, 'One_piece', 100000000),
(3, 'Dragon_Ball', 80000000),
(4, 'Pokemon', 150000000),
(5, 'Demon_Slayer', 5000000),
(6, 'attack_on_Titan', 5000000),
(7, 'Jujutsu_Kaisen', 4000000),
(8, 'My_Hero_Academi', 30000000),
(9, 'Hunter_x_Hunter', 25000000),
(10, 'One_punch_Man', 25000000),
(11, 'Bleach', 6000000),
(12, 'Tokyo_Ghoul', 6800000),
(13, 'Chainsaw_Man', 4500000),
(14, 'Black_Clover', 3050000),
(15, 'Fairy_Tail', 40000000),
(16, 'Jojos', 30000000),
(17, 'Sairlor_Moon', 1000000),
(18, 'Solo_leveling', 20000000),
(19, 'Slam_Dunk', 10000000),
(20, 'Code_Geass', 30000000),
(21, 'Re:Zero', 30000000),
(22, 'Steins_Gate', 41000000),
(23, 'Berserk', 180000000),
(24, 'Vinland_saga', 275000000),
(25, 'Frieren', 180000000);

-- --------------------------------------------------------

--
-- Table structure for table `generos`
--

CREATE TABLE `generos` (
  `id_genero` int(11) NOT NULL,
  `nombre` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `generos`
--

INSERT INTO `generos` (`id_genero`, `nombre`) VALUES
(1, 'shonen'),
(2, 'shojo'),
(3, 'seinem'),
(4, 'josei'),
(5, 'kodomo'),
(6, 'accion'),
(7, 'aventura'),
(8, 'fantasia'),
(9, 'isekai'),
(10, 'romance'),
(11, 'comedia'),
(12, 'drama'),
(13, 'terror'),
(14, 'misterio'),
(15, 'psicologico'),
(16, 'sobrenatural'),
(17, 'ciencia ficcion'),
(18, 'mecha'),
(19, 'deportes'),
(20, 'artes marciales'),
(21, 'historico'),
(22, 'escolar'),
(23, 'musical'),
(24, 'cyberpunk'),
(25, 'slice of life');

-- --------------------------------------------------------

--
-- Table structure for table `guionistas`
--

CREATE TABLE `guionistas` (
  `IDGuionistas` int(11) NOT NULL,
  `Nombre` varchar(15) NOT NULL,
  `Edad` int(11) NOT NULL,
  `Genero` varchar(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guionistas`
--

INSERT INTO `guionistas` (`IDGuionistas`, `Nombre`, `Edad`, `Genero`) VALUES
(1, 'Ichiro Okouchi', 57, 'M'),
(2, 'Shoji Yonemura', 58, 'M'),
(3, 'Makoto Uezu', 49, 'M'),
(4, 'Hiroshi Seko', 50, 'M'),
(5, 'Yasuko Kobayash', 64, 'F'),
(6, 'Reiko Yoshida', 58, 'F'),
(7, 'Akatsuki Yamato', 53, 'M'),
(8, 'Koji Seko', 45, 'M'),
(9, 'Gen Urobuchi', 53, 'M'),
(10, 'Mari Okada', 49, 'F'),
(11, 'Toshiya Ono', 52, 'M'),
(12, 'Yosuke Kuroda', 57, 'M'),
(13, 'Kento Shimoyama', 48, 'M'),
(14, 'Masahiro Yokota', 60, 'M'),
(15, 'Kenji Konuta', 53, 'M'),
(16, 'Kazuyuki Fudeya', 55, 'M'),
(17, 'Shinichi Inotsu', 56, 'M'),
(18, 'Deko Akao', 58, 'F'),
(19, 'Yukinori Kitaji', 59, 'M'),
(20, 'Naruhisa Arakaw', 66, 'M'),
(21, 'Michiko Yokote', 61, 'F'),
(22, 'Natsuko Takahas', 55, 'F'),
(23, 'Tatsuhiko Uraha', 61, 'M'),
(24, 'Mamoru Yokota', 54, 'M'),
(25, 'Hideyuki Kurata', 57, 'M');

-- --------------------------------------------------------

--
-- Table structure for table `herramientas`
--

CREATE TABLE `herramientas` (
  `IDHerramientas` int(11) NOT NULL,
  `Nombre` varchar(15) NOT NULL,
  `Material` varchar(15) NOT NULL,
  `Danio` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `herramientas`
--

INSERT INTO `herramientas` (`IDHerramientas`, `Nombre`, `Material`, `Danio`) VALUES
(1, 'Espada', 'Titanio', 40),
(2, 'Espada', 'Madera', 20),
(3, 'Lanza', 'Hierro', 45),
(4, 'Hacha', 'Hierro', 40),
(5, 'Pico', 'Hierro', 30),
(6, 'Pico', 'Piedra', 25),
(7, 'Taladro', 'Hierro', 50),
(8, 'Martillo', 'Titanio', 55),
(9, 'Maza', 'Hierro', 70),
(10, 'Arco', 'Madera', 40),
(11, 'Arco', 'Metal', 60),
(12, 'Ballesta', 'Titanio', 65),
(13, 'Resoltera', 'Madera', 20),
(14, 'Baculo', 'Madera', 73),
(15, 'Motosierra', 'Metal', 80),
(16, 'Katana', 'Titanio', 50),
(17, 'Machete', 'Hierro', 60),
(18, 'Guantes', 'Metal', 70),
(19, 'Planeador', 'Tela', 10),
(20, 'Gancho', 'Metal', 46),
(21, 'Pistola', 'Titanio', 85),
(22, 'Escopeta', 'Titanio', 95),
(23, 'Escudo', 'Metal', 5),
(24, 'Granadas', 'hierro', 70),
(25, 'Haza', 'Metal', 65);

-- --------------------------------------------------------

--
-- Table structure for table `idiomas`
--

CREATE TABLE `idiomas` (
  `IDIdiomas` int(11) NOT NULL,
  `Pais` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `idiomas`
--

INSERT INTO `idiomas` (`IDIdiomas`, `Pais`) VALUES
(1, 'Alemania'),
(2, 'Argentina'),
(3, 'Canada'),
(4, 'Brasil'),
(5, 'Australia'),
(6, 'Chile'),
(7, 'China'),
(8, 'Colombia'),
(9, 'Corea_Del_Sur'),
(10, 'Egipto'),
(11, 'Espania'),
(12, 'Estados_Unidos'),
(13, 'Francia'),
(14, 'India'),
(15, 'Italia'),
(16, 'Japon'),
(17, 'Mexico'),
(18, 'Nigeria'),
(19, 'Nueva_Zalanda'),
(20, 'Peru'),
(21, 'Reino_Unido'),
(22, 'Sudafrica'),
(23, 'Turquia'),
(24, 'Suiza'),
(25, 'Tailandia');

-- --------------------------------------------------------

--
-- Table structure for table `intros`
--

CREATE TABLE `intros` (
  `IDIntros` int(11) NOT NULL,
  `Duracion` varchar(30) NOT NULL,
  `Ending` varchar(30) NOT NULL,
  `Anime` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `intros`
--

INSERT INTO `intros` (`IDIntros`, `Duracion`, `Ending`, `Anime`) VALUES
(1, '1:30 min', 'Ending 1', 'Fullmetal Alchemist: Brotherho'),
(2, '1:35 min', 'Ending 2', 'Naruto Shippuden'),
(3, '1:28 min', 'Ending 1', 'Attack on Titan'),
(4, '1:32 min', 'Ending 3', 'Bleach'),
(5, '1:30 min', 'Ending 1', 'Jujutsu Kaisen'),
(6, '1:25 min', 'Ending 4', 'One Piece'),
(7, '1:30 min', 'Ending 1', 'Death Note'),
(8, '1:33 min', 'Ending 2', 'Demon Slayer'),
(9, '1:30 min', 'Ending 1', 'Chainsaw Man'),
(10, '1:35 min', 'Ending 1', 'Hunter x Hunter'),
(11, '1:29 min', 'Ending 1', 'Tokyo Ghoul'),
(12, '1:31 min', 'Ending 5', 'Naruto'),
(13, '1:30 min', 'Ending 2', 'My Hero Academia'),
(14, '1:27 min', 'Ending 1', 'Mob Psycho 100'),
(15, '1:34 min', 'Ending 1', 'Steins;Gate'),
(16, '1:30 min', 'Ending 1', 'Vinland Saga'),
(17, '1:28 min', 'Ending 1', 'Spy x Family'),
(18, '1:32 min', 'Ending 1', 'Blue Lock'),
(19, '1:30 min', 'Ending 3', 'Bleach'),
(20, '1:35 min', 'Ending 1', 'Dr. Stone'),
(21, '1:26 min', 'Ending 2', 'Jujutsu Kaisen'),
(22, '1:30 min', 'Ending 2', 'Attack on Titan'),
(23, '1:33 min', 'Ending 6', 'One Piece'),
(24, '1:30 min', 'Ending 1', 'Cyberpunk: Edgerunners'),
(25, '1:29 min', 'Ending 1', 'Solo Leveling');

-- --------------------------------------------------------

--
-- Table structure for table `mangas`
--

CREATE TABLE `mangas` (
  `IDMangas` int(11) NOT NULL,
  `Nombre` varchar(15) NOT NULL,
  `Cantidad` int(11) NOT NULL,
  `Anime` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mangas`
--

INSERT INTO `mangas` (`IDMangas`, `Nombre`, `Cantidad`, `Anime`) VALUES
(1, 'One Piece Vol. ', 108, 'One Piece'),
(2, 'Naruto Vol. 1', 72, 'Naruto'),
(3, 'Dragon Ball Vol', 42, 'Dragon Ball Z'),
(4, 'Attack on Titan', 34, 'Attack on Titan'),
(5, 'Bleach Vol. 1', 74, 'Bleach'),
(6, 'Demon Slayer Vo', 23, 'Demon Slayer'),
(7, 'Jujutsu Kaisen ', 30, 'Jujutsu Kaisen'),
(8, 'Chainsaw Man Vo', 16, 'Chainsaw Man'),
(9, 'My Hero Academi', 42, 'My Hero Academi'),
(10, 'Hunter x Hunter', 37, 'Hunter x Hunter'),
(11, 'Fullmetal Alche', 27, 'Fullmetal Alche'),
(12, 'Death Note Vol.', 12, 'Death Note'),
(13, 'Tokyo Ghoul Vol', 14, 'Tokyo Ghoul'),
(14, 'Vinland Saga Vo', 28, 'Vinland Saga'),
(15, 'Spy x Family Vo', 13, 'Spy x Family'),
(16, 'Blue Lock Vol. ', 29, 'Blue Lock'),
(17, 'Dr. Stone Vol. ', 26, 'Dr. Stone'),
(18, 'Solo Leveling V', 8, 'Solo Leveling'),
(19, 'Tokyo Revengers', 31, 'Tokyo Revengers'),
(20, 'Black Clover Vo', 36, 'Black Clover'),
(21, 'Haikyu!! Vol. 1', 45, 'Haikyu!!'),
(22, 'Boku no Hero Ac', 42, 'My Hero Academi'),
(23, 'Berserk Vol. 1', 41, 'Berserk'),
(24, 'Chobits Vol. 1', 8, 'Chobits'),
(25, 'Sailor Moon Vol', 18, 'Sailor Moon');

-- --------------------------------------------------------

--
-- Table structure for table `mercancias`
--

CREATE TABLE `mercancias` (
  `IDMercancias` int(11) NOT NULL,
  `Nombre` varchar(15) NOT NULL,
  `Color` varchar(15) NOT NULL,
  `Disenio` varchar(15) NOT NULL,
  `Precio` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mercancias`
--

INSERT INTO `mercancias` (`IDMercancias`, `Nombre`, `Color`, `Disenio`, `Precio`) VALUES
(1, 'Camiseta Goku S', 'Naranja', 'Estampado Front', 299.99),
(2, 'Sudadera Akatsu', 'Negro', 'Nubes Rojas', 549.5),
(3, 'Figura Luffy Ge', 'Blanco', 'Edición Colecci', 1250),
(4, 'Taza Nezuko', 'Rosa', 'Chibi', 180),
(5, 'Gorra Trafalgar', 'Amarillo y Negr', 'Logotipo Heart ', 250),
(6, 'Llavero Gojo Sa', 'Azul', 'Acrílico', 95),
(7, 'Poster Attack o', 'Sepia', 'Escudo de la Le', 120),
(8, 'Mochila Tanjiro', 'Verde y Negro', 'Patrón de cuadr', 680),
(9, 'Sudadera Levi A', 'Verde Olivo', 'Alas de la Libe', 599),
(10, 'Figura Naruto U', 'Naranja', 'Modo Sabio', 890),
(11, 'Playera Killua ', 'Blanco', 'Minimalista', 280),
(12, 'Cuaderno Death ', 'Negro', 'Libreta con plu', 150),
(13, 'Chamarra Tokyo ', 'Negro', 'Bordado dorado', 750),
(14, 'Llavero Totoro', 'Gris', 'Peluche pequeño', 110),
(15, 'Pantuflas Nezuk', 'Rosa', 'Estilo garras', 320),
(16, 'Katana de Decor', 'Verde y Blanco', 'Wado Ichimonji', 1450),
(17, 'Gorro Chopper', 'Rosa y Blanco', 'Con cuernos', 220),
(18, 'Playera Bakugo ', 'Rojo', 'Explosión gráfi', 290),
(19, 'Lámpara LED Gok', 'Multicolor', 'Acrílico 3D', 450),
(20, 'Bolsa Sailor Mo', 'Azul Marino', 'Silueta de Luna', 130),
(21, 'Sudadera Chains', 'Naranja', 'Rostro de Demon', 620),
(22, 'Pulsera Jujutsu', 'Negro', 'Símbolo Sukuna', 85),
(23, 'Termo One Piece', 'Dorado', 'Jolly Roger', 240),
(24, 'Mascarilla Kaka', 'Azul Oscuro', 'Protector facia', 99),
(25, 'Tenis personali', 'Rosa y Blanco', 'Diseño Nezuko', 899);

-- --------------------------------------------------------

--
-- Table structure for table `paises`
--

CREATE TABLE `paises` (
  `IDPaises` int(11) NOT NULL,
  `Lenguajes` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `paises`
--

INSERT INTO `paises` (`IDPaises`, `Lenguajes`) VALUES
(1, 'Japonés'),
(2, 'Español'),
(3, 'Inglés'),
(4, 'Portugués'),
(5, 'Francés'),
(6, 'Alemán'),
(7, 'Italiano'),
(8, 'Coreano'),
(9, 'Chino'),
(10, 'Ruso'),
(11, 'Árabe'),
(12, 'Hindi'),
(13, 'Turco'),
(14, 'Polaco'),
(15, 'Holandés'),
(16, 'Vietnamita'),
(17, 'Tailandés'),
(18, 'Indonesio'),
(19, 'Griego'),
(20, 'Sueco'),
(21, 'Danés'),
(22, 'Finlandés'),
(23, 'Checo'),
(24, 'Rumano'),
(25, 'Ucraniano');

-- --------------------------------------------------------

--
-- Table structure for table `peliculas`
--

CREATE TABLE `peliculas` (
  `IDPeliculas` int(11) NOT NULL,
  `Nombre` varchar(15) NOT NULL,
  `Anime` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `peliculas`
--

INSERT INTO `peliculas` (`IDPeliculas`, `Nombre`, `Anime`) VALUES
(1, 'The_End_of_Evan', 'Neon_Genesis_Ev'),
(2, 'Demon_Slayer_Mu', 'Demon_Slayer'),
(3, 'Jujutsu_Kaisen_', 'Jujutsu_Kaisen'),
(4, 'The_Disappearan', 'The_Melancholy_'),
(5, 'Cowboy_Bebop_Kn', 'Cowboy_Bebop'),
(6, 'One_Piece_Film:', 'One_Piece'),
(7, 'Dragon_Ball_Sup', 'Dragon_Ball_Sup'),
(8, 'Hunter_x_Hunter', 'Hunter_x_Hunte'),
(9, 'Rascal_Does_Not', 'Rascal_Does_Not'),
(10, 'Made_in_Abyss:_', 'Made_in_Abyss'),
(11, 'Psycho-Pass:_Th', 'Psycho-Pass'),
(12, 'My_Hero_Academi', 'My_Hero_Academi'),
(13, 'Violet_Evergard', 'Violet_Evergard'),
(14, 'KonoSuba:_God\'s', 'KonuSuba'),
(15, 'Steins;Gate:The', 'Steins;Gate'),
(16, 'El_viaje_de_Chi', 'El_viaje_de_Chi'),
(17, 'Your_Name_(Kimi', 'Your_Name_(Kimi'),
(18, 'A_Silent_Voice_', 'A_Silent_Voice_'),
(19, 'El_increíble_ca', 'El_increíble_ca'),
(20, 'Perfect_Blue', 'Perfect_Blue'),
(21, 'Akira', 'Akira'),
(22, 'Paprika', 'Paprika'),
(23, 'Quiero_comerme_', 'Quiero_comerme_'),
(24, 'Quiero_comerme_', 'Quiero_comerme_'),
(25, 'El_tiempo_conti', 'El_tiempo_conti');

-- --------------------------------------------------------

--
-- Table structure for table `personajes`
--

CREATE TABLE `personajes` (
  `ID_personajes` int(11) NOT NULL,
  `Nombre` varchar(15) NOT NULL,
  `Genero` varchar(1) NOT NULL,
  `Edad` int(11) NOT NULL,
  `Estatura` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `personajes`
--

INSERT INTO `personajes` (`ID_personajes`, `Nombre`, `Genero`, `Edad`, `Estatura`) VALUES
(1, 'GOKU', 'M', 300, 175),
(2, 'Inuyasha', 'm', 500, 175),
(3, 'luffy', 'm', 30, 160),
(4, 'ahome', 'f', 17, 158),
(5, 'milk', 'f', 30, 160),
(6, 'saitama', 'm', 49, 170),
(7, 'picoro', 'm', 65, 175),
(8, 'saka moto', 'm', 40, 180),
(9, 'inoske', 'm', 15, 164),
(10, 'tanjiro', 'm', 15, 165),
(11, 'nezuko', 'f', 14, 153),
(12, 'zenitsu', 'm', 16, 164),
(13, 'kanao', 'f', 16, 156),
(14, 'genya', 'm', 16, 180),
(15, 'giyu', 'm', 21, 176),
(16, 'shinobu', 'f', 18, 151),
(17, 'kyojuro', 'm', 20, 177),
(18, 'tengen', 'm', 23, 198),
(19, 'mitsuri', 'f', 19, 167),
(20, 'obanai', 'm', 21, 162),
(21, 'muichiro', 'm', 14, 160),
(22, 'gyomei', 'm', 27, 220),
(23, 'sanemi', 'm', 21, 179),
(24, 'akaza', 'm', 133, 173),
(25, 'muzan', 'm', 1000, 179);

-- --------------------------------------------------------

--
-- Table structure for table `plataformas`
--

CREATE TABLE `plataformas` (
  `IDPlataformas` int(11) NOT NULL,
  `Nombre` varchar(15) NOT NULL,
  `Dispositivos` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `plataformas`
--

INSERT INTO `plataformas` (`IDPlataformas`, `Nombre`, `Dispositivos`) VALUES
(1, 'Crunchyroll', 'Television'),
(2, 'Nextflix', 'Multiplataforma'),
(3, 'Amazon_Prime_Vi', 'Multiplataforma'),
(4, 'Disney+', 'Television'),
(5, 'Hulu', 'Celular'),
(6, 'HBO_Max', 'Multiplataforma'),
(7, 'Aniwatch', 'Celular'),
(8, 'Anime_Onegai', 'Television'),
(9, 'Anime_Box', 'Celular'),
(10, 'Funimation', 'Multiplataforma'),
(11, 'Animation_Digit', 'Multiplataforma'),
(12, 'Wakanim', 'Celular'),
(13, 'VRV', 'Celular'),
(14, 'RetroCrush', 'Television'),
(15, 'Tubi', 'Celular'),
(16, 'Pluto_TV', 'Multiplataforma'),
(17, 'Youtube', 'Multiplataforma'),
(18, 'Bilibili', 'Celular'),
(19, 'IQIYI', 'Celular'),
(20, 'Laftel', 'Multiplataforma'),
(21, 'Plex', 'Celular'),
(22, 'Apple_TV+', 'Television'),
(23, 'Mercado_Play', 'Television'),
(24, 'JioCinema', 'Celular'),
(25, 'Kawaii', 'Celular');

-- --------------------------------------------------------

--
-- Table structure for table `poderes`
--

CREATE TABLE `poderes` (
  `IDPoderes` int(11) NOT NULL,
  `Nombre` varchar(15) NOT NULL,
  `Habilidad` varchar(15) NOT NULL,
  `Anime` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `poderes`
--

INSERT INTO `poderes` (`IDPoderes`, `Nombre`, `Habilidad`, `Anime`) VALUES
(1, 'Kamehameha', 'Onda de energía', 'Dragon Ball Z'),
(2, 'Gear 5', 'Flexibilidad ex', 'One Piece'),
(3, 'Rasengan', 'Esfera concentr', 'Naruto'),
(4, 'Bankai', 'Liberación defi', 'Bleach'),
(5, 'Titán de Ataque', 'Precognición de', 'Attack on Titan'),
(6, 'Ilimitado', 'Manipulación de', 'Jujutsu Kaisen'),
(7, 'Poder de la Mot', 'Extremidades co', 'Chainsaw Man'),
(8, 'Respiración del', 'Técnicas de esp', 'Demon Slayer'),
(9, 'One For All', 'Acumulación y t', 'My Hero Academi'),
(10, 'Nen', 'Control y manip', 'Hunter x Hunter'),
(11, 'Kagune', 'Órgano de comba', 'Tokyo Ghoul'),
(12, 'Death Note', 'Asesinato por e', 'Death Note'),
(13, 'Alquimia', 'Transmutación d', 'Fullmetal Alche'),
(14, 'Ojos de Dios', 'Visión divina y', 'Kekkai Sensen'),
(15, 'Time Leap', 'Salto temporal ', 'Tokyo Revengers'),
(16, 'Flow Egoísta', 'Optimización ex', 'Blue Lock'),
(17, 'Telepatía', 'Lectura mental ', 'Spy x Family'),
(18, 'Petrificación', 'Luz científica ', 'Dr. Stone'),
(19, 'Monarca de las ', 'Extracción y co', 'Solo Leveling'),
(20, 'Anti-Magia', 'Negación total ', 'Black Clover'),
(21, 'Magia de Fuego', 'Generación masi', 'Fairy Tail'),
(22, 'Cañón de Dragón', 'Explosión de en', 'Yu Yu Hakusho'),
(23, 'Geass', 'Orden absoluta ', 'Code Geass'),
(24, 'Alquimia de Hie', 'Manipulación de', 'Fullmetal Alche'),
(25, 'Bankai Zanka no', 'Calor extremo d', 'Bleach');

-- --------------------------------------------------------

--
-- Table structure for table `presupuestos`
--

CREATE TABLE `presupuestos` (
  `IDPresupuestos` int(11) NOT NULL,
  `Cantidad` varchar(30) NOT NULL,
  `Estudio` varchar(30) NOT NULL,
  `Anime` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `presupuestos`
--

INSERT INTO `presupuestos` (`IDPresupuestos`, `Cantidad`, `Estudio`, `Anime`) VALUES
(1, '$2,000,000 USD', 'MAPPA', 'Chainsaw Man'),
(2, '$3,500,000 USD', 'ufotable', 'Demon Slayer'),
(3, '$1,800,000 USD', 'Wit Studio', 'Attack on Titan'),
(4, '$2,500,000 USD', 'Toei Animation', 'One Piece'),
(5, '$1,500,000 USD', 'Bones', 'Fullmetal Alchemist: Brotherho'),
(6, '$2,200,000 USD', 'Studio Pierrot', 'Bleach'),
(7, '$1,200,000 USD', 'Madhouse', 'Hunter x Hunter'),
(8, '$3,000,000 USD', 'Kyoto Animation', 'Violet Evergarden'),
(9, '$1,900,000 USD', 'A-1 Pictures', 'Sword Art Online'),
(10, '$2,100,000 USD', 'CloverWorks', 'Spy x Family'),
(11, '$1,400,000 USD', 'Production I.G', 'Haikyu!!'),
(12, '$2,600,000 USD', 'Wit Studio', 'Spy x Family'),
(13, '$1,300,000 USD', 'Trigger', 'Cyberpunk: Edgerunners'),
(14, '$1,600,000 USD', 'David Production', 'JoJos Bizarre Adventure'),
(15, '$2,800,000 USD', 'MAPPA', 'Jujutsu Kaisen'),
(16, '$1,100,000 USD', 'Studio Pierrot', 'Naruto'),
(17, '$2,400,000 USD', 'ufotable', 'Fate/Zero'),
(18, '$1,700,000 USD', 'Bones', 'My Hero Academia'),
(19, '$2,000,000 USD', 'Sunrise', 'Mobile Suit Gundam'),
(20, '$1,500,000 USD', 'Toei Animation', 'Dragon Ball Super'),
(21, '$2,300,000 USD', 'TMS Entertainment', 'Dr. Stone'),
(22, '$1,200,000 USD', 'White Fox', 'Re:Zero'),
(23, '$1,800,000 USD', 'Kinema Citrus', 'Made in Abyss'),
(24, '$1,400,000 USD', 'Science Saru', 'Keep Your Hands Off Eizouken!'),
(25, '$2,500,000 USD', 'A-1 Pictures', 'Solo Leveling');

-- --------------------------------------------------------

--
-- Table structure for table `temporadas`
--

CREATE TABLE `temporadas` (
  `IDTemporadas` int(11) NOT NULL,
  `Can_Episodios` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `temporadas`
--

INSERT INTO `temporadas` (`IDTemporadas`, `Can_Episodios`) VALUES
(1, 12),
(2, 24),
(3, 13),
(4, 26),
(5, 11),
(6, 25),
(7, 10),
(8, 22),
(9, 38),
(10, 51),
(11, 16),
(12, 20),
(13, 21),
(14, 14),
(15, 15),
(16, 18),
(17, 23),
(18, 28),
(19, 30),
(20, 37),
(21, 40),
(22, 45),
(23, 50),
(24, 64),
(25, 100);

-- --------------------------------------------------------

--
-- Table structure for table `tipo_personajes`
--

CREATE TABLE `tipo_personajes` (
  `IDTipo_Personajes` int(11) NOT NULL,
  `Nombre` varchar(15) NOT NULL,
  `Vestimenta` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tipo_personajes`
--

INSERT INTO `tipo_personajes` (`IDTipo_Personajes`, `Nombre`, `Vestimenta`) VALUES
(1, 'Son_Goku', 'Traje_De_Artes_'),
(2, 'Bob_Esponja', 'Pantalones_Cuad'),
(3, 'Naruto_Uzumaki', 'Chandal_Deporti'),
(4, 'Monkey_D._Luffy', 'Pirata'),
(5, 'Ichigo_Kurosaki', 'Shinigami'),
(6, 'Levi_Ackerman', 'Uniforme_Milita'),
(7, 'Satoru_Gojo', 'Traje'),
(8, 'Tanjiro_Kamado', 'Haori'),
(9, 'Edward_Elric', 'Chaqueta'),
(10, 'Saitama', 'Disfras_Amarill'),
(11, 'Izuku_Midoriya', 'Traje_Verde'),
(12, 'Spike_Spiegel', 'Traje_Azul'),
(13, 'Mikasa_Ackerman', 'Uniforme_Milita'),
(14, 'Rem', 'Maid'),
(15, 'Killua_Zoldyck', 'Escolar'),
(16, 'Roronoa_Zoro', 'Pirata'),
(17, 'Kakashi_Hatake', 'Chaleco_Tactico'),
(18, 'Natsu_Dragneel', 'Chaleco_Begro'),
(19, 'Shoto_Todoroki', 'Traje_Azul'),
(20, 'Yusuke_Urameshi', 'Uniforme_Escola'),
(21, 'Ryuko_Matoi', 'Uniforme_Escola'),
(22, 'Light_Yagami', 'Ropa_Formal'),
(23, 'Lelouch_Lampero', 'Uniforme_Escola'),
(24, 'Shinji_Ikari', 'Traje_De_Piloto'),
(25, 'Megumin', 'Traje_De_Bruja');

-- --------------------------------------------------------

--
-- Table structure for table `titulos`
--

CREATE TABLE `titulos` (
  `id_titulos` int(11) NOT NULL,
  `nombre` varchar(15) NOT NULL,
  `fecha_de_lanzamiento` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `titulos`
--

INSERT INTO `titulos` (`id_titulos`, `nombre`, `fecha_de_lanzamiento`) VALUES
(1, 'Neon Genesis Ev', '1995-10-04'),
(2, 'Cowboy Bebop', '1998-04-03'),
(3, 'One Piece', '1999-10-20'),
(4, 'Naruto', '2002-10-03'),
(5, 'Bleach', '2004-10-05'),
(6, 'Death Note', '2006-10-04'),
(7, 'Dragon Ball Z', '1989-04-26'),
(8, 'Fullmetal Alche', '2009-04-05'),
(9, 'InuYasha', '2000-10-16'),
(10, 'Steins;Gate', '2011-04-06'),
(11, 'Attack on Titan', '2013-04-07'),
(12, 'Haikyuu', '2014-04-06'),
(13, 'Pokémon', '1997-04-01'),
(14, 'One Punch Man', '2015-10-05'),
(15, 'My Hero Academi', '2016-04-03'),
(16, 'Demon Slayer', '2019-04-06'),
(17, 'Vinland Saga', '2019-07-07'),
(18, 'Jujutsu Kaisen', '2020-10-03'),
(19, 'Tokyo Revengers', '2021-04-11'),
(20, 'Chainsaw Man', '2022-10-12'),
(21, 'Spy x Family', '2022-04-09'),
(22, 'Blue Lock', '2022-10-09'),
(23, 'Frieren: Beyond', '2023-09-29'),
(24, 'Kengan Ashura', '2019-07-31'),
(25, 'Baki', '2018-06-25'),
(26, 'Fullmetal_Alche', '0000-00-00'),
(27, 'Death_Note', '0000-00-00'),
(28, 'Shingeki_no_Kyo', '0000-00-00'),
(29, 'One_Punch_Man', '0000-00-00'),
(30, 'Kimetsu_no_Yaib', '0000-00-00'),
(31, 'Jujutsu_Kaisen', '0000-00-00'),
(32, 'Cowboy_Bebop', '0000-00-00'),
(33, 'Naruto', '0000-00-00'),
(34, 'Bleach', '0000-00-00'),
(35, 'One_Piece', '0000-00-00'),
(36, 'Dragon_Ball_Z', '0000-00-00'),
(37, 'Hunter_x_Hunter', '0000-00-00'),
(38, 'Steins_Gate', '0000-00-00'),
(39, 'Mob_Psycho_100', '0000-00-00'),
(40, 'Vinland_Saga', '0000-00-00'),
(41, 'Spy_x_Family', '0000-00-00'),
(42, 'Chainsaw_Man', '0000-00-00'),
(43, 'Blue_Lock', '0000-00-00'),
(44, 'Bocchi_the_Rock', '0000-00-00'),
(45, 'Cyberpunk_Edger', '0000-00-00'),
(46, 'Tokyo_Revengers', '0000-00-00'),
(47, 'Boku_no_Hero_Ac', '0000-00-00'),
(48, 'Haikyuu!!', '0000-00-00'),
(49, 'Banana_Fish', '0000-00-00'),
(50, 'Solo_Leveling', '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `tramas`
--

CREATE TABLE `tramas` (
  `IDTramas` int(11) NOT NULL,
  `Nombre` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tramas`
--

INSERT INTO `tramas` (`IDTramas`, `Nombre`) VALUES
(1, 'Isekai'),
(2, 'Shonen'),
(3, 'Slice_Of_Life'),
(4, 'Romance'),
(5, 'Harem'),
(6, 'Mecha'),
(7, 'Magia'),
(8, 'Sobrenatural'),
(9, 'Terror'),
(10, 'Post-Apocalipti'),
(11, 'Deportivo'),
(12, 'Cocina'),
(13, 'Idols'),
(14, 'Misterio'),
(15, 'Psicologico'),
(16, 'Ciencia_Ficcion'),
(17, 'Historico'),
(18, 'Militar'),
(19, 'Comedia'),
(20, 'Ecchi'),
(21, 'Yaoi'),
(22, 'Yuri'),
(23, 'Recuentros'),
(24, 'Venganza'),
(25, 'Supervivencia');

-- --------------------------------------------------------

--
-- Table structure for table `valoraciones`
--

CREATE TABLE `valoraciones` (
  `IDValoraciones` int(11) NOT NULL,
  `Cantidad` varchar(30) NOT NULL,
  `Anime` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `valoraciones`
--

INSERT INTO `valoraciones` (`IDValoraciones`, `Cantidad`, `Anime`) VALUES
(1, '4.9 / 5.0', 'Fullmetal Alchemist: Brotherho'),
(2, '4.8 / 5.0', 'Attack on Titan'),
(3, '4.7 / 5.0', 'Steins;Gate'),
(4, '4.9 / 5.0', 'Hunter x Hunter'),
(5, '4.6 / 5.0', 'Jujutsu Kaisen'),
(6, '4.8 / 5.0', 'Demon Slayer'),
(7, '4.5 / 5.0', 'One Piece'),
(8, '4.4 / 5.0', 'Naruto Shippuden'),
(9, '4.7 / 5.0', 'Bleach'),
(10, '4.6 / 5.0', 'Chainsaw Man'),
(11, '4.5 / 5.0', 'My Hero Academia'),
(12, '4.8 / 5.0', 'Death Note'),
(13, '4.4 / 5.0', 'Tokyo Ghoul'),
(14, '4.7 / 5.0', 'Vinland Saga'),
(15, '4.6 / 5.0', 'Spy x Family'),
(16, '4.5 / 5.0', 'Blue Lock'),
(17, '4.6 / 5.0', 'Dr. Stone'),
(18, '4.8 / 5.0', 'Solo Leveling'),
(19, '4.3 / 5.0', 'Tokyo Revengers'),
(20, '4.5 / 5.0', 'Black Clover'),
(21, '4.7 / 5.0', 'Haikyu!!'),
(22, '4.4 / 5.0', 'Fairy Tail'),
(23, '4.9 / 5.0', 'Mob Psycho 100'),
(24, '4.6 / 5.0', 'Cyberpunk: Edgerunners'),
(25, '4.7 / 5.0', 'Bocchi the Rock!');

-- --------------------------------------------------------

--
-- Table structure for table `ventas`
--

CREATE TABLE `ventas` (
  `IDVentas` int(11) NOT NULL,
  `Total_Ganado` varchar(30) NOT NULL,
  `Anime` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ventas`
--

INSERT INTO `ventas` (`IDVentas`, `Total_Ganado`, `Anime`) VALUES
(1, '$516,000,000 USD', 'One Piece'),
(2, '$450,000,000 USD', 'Dragon Ball'),
(3, '$300,000,000 USD', 'Naruto'),
(4, '$250,000,000 USD', 'Demon Slayer'),
(5, '$180,000,000 USD', 'Attack on Titan'),
(6, '$160,000,000 USD', 'Bleach'),
(7, '$150,000,000 USD', 'My Hero Academia'),
(8, '$140,000,000 USD', 'Jujutsu Kaisen'),
(9, '$130,000,000 USD', 'Slam Dunk'),
(10, '$120,000,000 USD', 'Fullmetal Alchemist'),
(11, '$110,000,000 USD', 'Hunter x Hunter'),
(12, '$100,000,000 USD', 'Tokyo Revengers'),
(13, '$90,000,000 USD', 'Haikyu!!'),
(14, '$85,000,000 USD', 'Spy x Family'),
(15, '$80,000,000 USD', 'Chainsaw Man'),
(16, '$75,000,000 USD', 'Death Note'),
(17, '$70,000,000 USD', 'Tokyo Ghoul'),
(18, '$65,000,000 USD', 'Black Clover'),
(19, '$60,000,000 USD', 'Vinland Saga'),
(20, '$55,000,000 USD', 'Dr. Stone'),
(21, '$50,000,000 USD', 'Blue Lock'),
(22, '$45,000,000 USD', 'Fairy Tail'),
(23, '$40,000,000 USD', 'Solo Leveling'),
(24, '$35,000,000 USD', 'Sailor Moon'),
(25, '$30,000,000 USD', 'Neon Genesis Evangelion');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `animadores`
--
ALTER TABLE `animadores`
  ADD PRIMARY KEY (`IDAnimadores`);

--
-- Indexes for table `arcos`
--
ALTER TABLE `arcos`
  ADD PRIMARY KEY (`IDArcos`);

--
-- Indexes for table `artistas`
--
ALTER TABLE `artistas`
  ADD PRIMARY KEY (`IDArtistas`);

--
-- Indexes for table `asignaturas`
--
ALTER TABLE `asignaturas`
  ADD PRIMARY KEY (`IDAsignatura`);

--
-- Indexes for table `autores`
--
ALTER TABLE `autores`
  ADD PRIMARY KEY (`IDAutores`);

--
-- Indexes for table `bandas_sonoras`
--
ALTER TABLE `bandas_sonoras`
  ADD PRIMARY KEY (`IDBandas_Sonoras`);

--
-- Indexes for table `biomas`
--
ALTER TABLE `biomas`
  ADD PRIMARY KEY (`IDBiomas`);

--
-- Indexes for table `colaboraciones`
--
ALTER TABLE `colaboraciones`
  ADD PRIMARY KEY (`IDColaboraciones`);

--
-- Indexes for table `demografias`
--
ALTER TABLE `demografias`
  ADD PRIMARY KEY (`IDDemografias`);

--
-- Indexes for table `disenios`
--
ALTER TABLE `disenios`
  ADD PRIMARY KEY (`id_disenios`);

--
-- Indexes for table `doblajes`
--
ALTER TABLE `doblajes`
  ADD PRIMARY KEY (`IDDoblajes`);

--
-- Indexes for table `empresas_de_licenciamientos`
--
ALTER TABLE `empresas_de_licenciamientos`
  ADD PRIMARY KEY (`IDEmpresas_de_licenciamientos`);

--
-- Indexes for table `estudios`
--
ALTER TABLE `estudios`
  ADD PRIMARY KEY (`ID_Estudios`);

--
-- Indexes for table `fandoms`
--
ALTER TABLE `fandoms`
  ADD PRIMARY KEY (`IDFandoms`);

--
-- Indexes for table `generos`
--
ALTER TABLE `generos`
  ADD PRIMARY KEY (`id_genero`);

--
-- Indexes for table `guionistas`
--
ALTER TABLE `guionistas`
  ADD PRIMARY KEY (`IDGuionistas`);

--
-- Indexes for table `herramientas`
--
ALTER TABLE `herramientas`
  ADD PRIMARY KEY (`IDHerramientas`);

--
-- Indexes for table `idiomas`
--
ALTER TABLE `idiomas`
  ADD PRIMARY KEY (`IDIdiomas`);

--
-- Indexes for table `intros`
--
ALTER TABLE `intros`
  ADD PRIMARY KEY (`IDIntros`);

--
-- Indexes for table `mangas`
--
ALTER TABLE `mangas`
  ADD PRIMARY KEY (`IDMangas`);

--
-- Indexes for table `mercancias`
--
ALTER TABLE `mercancias`
  ADD PRIMARY KEY (`IDMercancias`);

--
-- Indexes for table `paises`
--
ALTER TABLE `paises`
  ADD PRIMARY KEY (`IDPaises`);

--
-- Indexes for table `peliculas`
--
ALTER TABLE `peliculas`
  ADD PRIMARY KEY (`IDPeliculas`);

--
-- Indexes for table `personajes`
--
ALTER TABLE `personajes`
  ADD PRIMARY KEY (`ID_personajes`);

--
-- Indexes for table `plataformas`
--
ALTER TABLE `plataformas`
  ADD PRIMARY KEY (`IDPlataformas`);

--
-- Indexes for table `poderes`
--
ALTER TABLE `poderes`
  ADD PRIMARY KEY (`IDPoderes`);

--
-- Indexes for table `presupuestos`
--
ALTER TABLE `presupuestos`
  ADD PRIMARY KEY (`IDPresupuestos`);

--
-- Indexes for table `temporadas`
--
ALTER TABLE `temporadas`
  ADD PRIMARY KEY (`IDTemporadas`);

--
-- Indexes for table `tipo_personajes`
--
ALTER TABLE `tipo_personajes`
  ADD PRIMARY KEY (`IDTipo_Personajes`);

--
-- Indexes for table `titulos`
--
ALTER TABLE `titulos`
  ADD PRIMARY KEY (`id_titulos`);

--
-- Indexes for table `tramas`
--
ALTER TABLE `tramas`
  ADD PRIMARY KEY (`IDTramas`);

--
-- Indexes for table `valoraciones`
--
ALTER TABLE `valoraciones`
  ADD PRIMARY KEY (`IDValoraciones`);

--
-- Indexes for table `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`IDVentas`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `animadores`
--
ALTER TABLE `animadores`
  MODIFY `IDAnimadores` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `arcos`
--
ALTER TABLE `arcos`
  MODIFY `IDArcos` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `artistas`
--
ALTER TABLE `artistas`
  MODIFY `IDArtistas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `asignaturas`
--
ALTER TABLE `asignaturas`
  MODIFY `IDAsignatura` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `autores`
--
ALTER TABLE `autores`
  MODIFY `IDAutores` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `bandas_sonoras`
--
ALTER TABLE `bandas_sonoras`
  MODIFY `IDBandas_Sonoras` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `biomas`
--
ALTER TABLE `biomas`
  MODIFY `IDBiomas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `colaboraciones`
--
ALTER TABLE `colaboraciones`
  MODIFY `IDColaboraciones` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `demografias`
--
ALTER TABLE `demografias`
  MODIFY `IDDemografias` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `disenios`
--
ALTER TABLE `disenios`
  MODIFY `id_disenios` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `doblajes`
--
ALTER TABLE `doblajes`
  MODIFY `IDDoblajes` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `empresas_de_licenciamientos`
--
ALTER TABLE `empresas_de_licenciamientos`
  MODIFY `IDEmpresas_de_licenciamientos` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `estudios`
--
ALTER TABLE `estudios`
  MODIFY `ID_Estudios` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `fandoms`
--
ALTER TABLE `fandoms`
  MODIFY `IDFandoms` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `generos`
--
ALTER TABLE `generos`
  MODIFY `id_genero` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `guionistas`
--
ALTER TABLE `guionistas`
  MODIFY `IDGuionistas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `herramientas`
--
ALTER TABLE `herramientas`
  MODIFY `IDHerramientas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `idiomas`
--
ALTER TABLE `idiomas`
  MODIFY `IDIdiomas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `intros`
--
ALTER TABLE `intros`
  MODIFY `IDIntros` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `mangas`
--
ALTER TABLE `mangas`
  MODIFY `IDMangas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `mercancias`
--
ALTER TABLE `mercancias`
  MODIFY `IDMercancias` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `paises`
--
ALTER TABLE `paises`
  MODIFY `IDPaises` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `peliculas`
--
ALTER TABLE `peliculas`
  MODIFY `IDPeliculas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `personajes`
--
ALTER TABLE `personajes`
  MODIFY `ID_personajes` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `plataformas`
--
ALTER TABLE `plataformas`
  MODIFY `IDPlataformas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `poderes`
--
ALTER TABLE `poderes`
  MODIFY `IDPoderes` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `presupuestos`
--
ALTER TABLE `presupuestos`
  MODIFY `IDPresupuestos` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `temporadas`
--
ALTER TABLE `temporadas`
  MODIFY `IDTemporadas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `tipo_personajes`
--
ALTER TABLE `tipo_personajes`
  MODIFY `IDTipo_Personajes` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `titulos`
--
ALTER TABLE `titulos`
  MODIFY `id_titulos` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `tramas`
--
ALTER TABLE `tramas`
  MODIFY `IDTramas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `valoraciones`
--
ALTER TABLE `valoraciones`
  MODIFY `IDValoraciones` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `ventas`
--
ALTER TABLE `ventas`
  MODIFY `IDVentas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
