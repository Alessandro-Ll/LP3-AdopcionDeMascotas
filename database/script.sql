-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20260920.b442fbfd85
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 03, 2026 at 12:14 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mascota`
--

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--
CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--
CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mascotas`
--
CREATE TABLE `mascotas` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `especie` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `raza` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `edad` int NOT NULL,
  `sexo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `caracter` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `requisitos` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `imagen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` enum('disponible','en_proceso','adoptado') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'disponible',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mascotas`
--

INSERT INTO `mascotas` (`id`, `user_id`, `nombre`, `especie`, `raza`, `edad`, `sexo`, `descripcion`, `caracter`, `requisitos`, `imagen`, `estado`, `created_at`, `updated_at`) VALUES
(1, 2, 'Bobby', 'Perro', 'Mestizo', 2, 'Macho', 'Bobby es un perro juguetón, cariñoso y muy amigable con los niños.', 'Sociable y juguetón', 'Casa con patio o espacio para ejercitarse.', NULL, 'disponible', '2026-11-13 02:25:14', '2026-11-13 03:10:06'),
(2, 2, 'Luna', 'Gato', 'Siamesa', 1, 'Hembra', 'Luna es tranquila, educada y acostumbrada a vivir en departamento.', 'Tranquila y cariñosa', 'Compromiso de vacunación y esterilización.', NULL, 'disponible', '2026-11-13 02:25:14', '2026-11-13 02:25:14'),
(3, 2, 'CHESTER', 'Perro', 'pastor aleman', 1, 'Macho', 'se busca un hogar', 'Sociable y juguetón', 'ser una persona responsable', NULL, 'disponible', '2026-11-13 03:10:39', '2026-11-13 03:10:39'),
(4, 2, 'MININA', 'Gato', 'SIAMES', 2, 'Hembra', 'GATITA SIAMES EDUCADA', 'JUGUETONA Y ALEGRE', 'UN HOGAR CONFORTABLE', NULL, 'disponible', '2026-11-19 21:43:28', '2026-11-19 21:43:28'),
(5, 2, 'Max', 'Perro', 'Labrador Mestizo', 2, 'Macho', 'Rescatado en Pillco Marca, vacunado, desparasitado y muy leal con las familias.', 'Juguetón y protector', 'Contar con patio cerrado y compromiso de paseos diarios.', NULL, 'disponible', '2026-12-01 22:19:37', '2026-12-01 22:19:37'),
(6, 2, 'Luna', 'Gato', 'Siamés Mestizo', 1, 'Hembra', 'Gatita esterilizada, acostumbrada a usar arenero y convivir en departamentos.', 'Tranquila y cariñosa', 'Ventanas protegidas y alimentación balanceada.', NULL, 'disponible', '2026-12-01 22:19:37', '2026-12-01 22:19:37'),
(7, 2, 'Rocky', 'Perro', 'Pastor Mestizo', 3, 'Macho', 'Perro guardián pero sumamente dócil con niños. Cuenta con todas sus vacunas al día.', 'Activo y obediente', 'Espacio amplio y visita previa de seguimiento.', NULL, 'disponible', '2026-12-01 22:19:37', '2026-12-01 22:19:37'),
(8, 2, 'Mishi', 'Gato', 'Atigrado Común', 1, 'Macho', 'Cachorro de 1 año rescatado del centro de Huánuco, muy sociable con otros gatos.', 'Curioso y juguetón', 'Compromiso de esterilización y cuidado responsable.', NULL, 'disponible', '2026-12-01 22:19:37', '2026-12-01 22:19:37'),
(9, 2, 'Canela', 'Perro', 'Cocker Mestizo', 4, 'Hembra', 'Perrita adulta ideal para personas mayores o familias tranquilas. Muy limpia.', 'Dulce y tranquila', 'Hogar sin mascotas agresivas y cariño constante.', NULL, 'en_proceso', '2026-12-01 22:19:37', '2026-12-01 22:19:37'),
(10, 2, 'Simba', 'Gato', 'Naranja Tabby', 2, 'Macho', 'Gato castrado, muy sano y acostumbrado a estar dentro de casa.', 'Dormilón y afectuoso', 'No dejarlo salir a la calle sin supervisión.', NULL, 'disponible', '2026-12-01 22:19:37', '2026-12-01 22:19:37'),
(11, 2, 'Toby', 'Perro', 'Beagle Mestizo', 1, 'Macho', 'Cachorro lleno de energía, ideal para familias deportistas que salgan a caminar.', 'Energético y alegre', 'Tiempo disponible para juegos y entrenamiento.', NULL, 'disponible', '2026-12-01 22:19:37', '2026-12-01 22:19:37'),
(12, 2, 'Nala', 'Gato', 'Carey', 2, 'Hembra', 'Gatita rescatada, esterilizada y con cartilla de vacunación completa.', 'Independiente y limpia', 'Compromiso de atención veterinaria anual.', NULL, 'adoptado', '2026-12-01 22:19:37', '2026-12-01 22:19:37'),
(13, 2, 'Pelusa', 'Otro', 'Conejo Cabeza de León', 1, 'Hembra', 'Conejita blanca rescatada, acostumbrada a comer heno y verduras frescas.', 'Dócil y silenciosa', 'Jaula amplia o espacio seguro libre de cables.', NULL, 'disponible', '2026-12-01 22:19:37', '2026-12-01 22:19:37'),
(14, 2, 'Bruno', 'Perro', 'Schnauzer Mestizo', 3, 'Macho', 'Perro de tamaño mediano, no bota pelo y se adapta rápido a interiores.', 'Inteligente y alerta', 'Paseos con correa y placa de identificación.', NULL, 'disponible', '2026-12-01 22:19:37', '2026-12-01 22:19:37');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--
CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000002_create_jobs_table', 1),
(2, '2026_11_10_215946_create_users_table', 1),
(3, '2026_11_10_220025_create_mascotas_table', 1),
(4, '2026_11_10_220055_create_solicitud_adopcions_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `solicitud_adopcions`
--
CREATE TABLE `solicitud_adopcions` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `mascota_id` bigint UNSIGNED NOT NULL,
  `fecha_solicitud` datetime NOT NULL,
  `estado` enum('pendiente','aprobada','rechazada') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente',
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `solicitud_adopcions`
--

INSERT INTO `solicitud_adopcions` (`id`, `user_id`, `mascota_id`, `fecha_solicitud`, `estado`, `observaciones`, `created_at`, `updated_at`) VALUES
(1, 3, 1, '2026-11-12 21:51:50', 'aprobada', 'porque se ve bien bonito', '2026-11-13 02:51:50', '2026-11-13 02:52:52'),
(2, 3, 2, '2026-11-19 16:41:05', 'rechazada', 'LE dare el amor que necesita', '2026-11-19 21:41:05', '2026-11-19 21:41:44'),
(3, 3, 1, '2026-12-01 17:19:37', 'pendiente', 'Tengo una casa con patio amplio en Amarilis y experiencia cuidando perros grandes.', '2026-12-01 22:19:37', '2026-12-01 22:19:37'),
(4, 3, 2, '2026-12-01 17:19:37', 'aprobada', 'Vivo en un departamento tranquilo y trabajo desde casa, puedo darle mucha compañía a Luna.', '2026-12-01 22:19:37', '2026-12-01 22:19:37'),
(5, 3, 5, '2026-12-01 17:19:37', 'pendiente', 'Busco una perrita tranquila para hacer compañía a mi familia, tenemos veterinario de cabecera.', '2026-12-01 22:19:37', '2026-12-01 22:19:37'),
(6, 3, 4, '2026-12-01 17:19:37', 'rechazada', 'Ya tengo otro gato esterilizado y me gustaría adoptar a Mishi para que jueguen juntos.', '2026-12-01 22:19:37', '2026-12-01 22:19:37'),
(7, 3, 3, '2026-12-01 22:45:30', 'pendiente', 'hola soy una persona responsable', '2026-12-02 03:45:30', '2026-12-02 03:45:30');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--
CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','refugio','adoptante') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'adoptante',
  `telefono` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direccion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `motivo_adopcion` text COLLATE utf8mb4_unicode_ci,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `telefono`, `direccion`, `motivo_adopcion`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrador General', 'admin@gmail.com', NULL, '$2y$12$EZWQwdwPb.55B3Oim/3FFuTRClFOHyNj71UojIAsmcHHhttJgJ3oG', 'admin', '962000001', NULL, NULL, NULL, '2026-11-13 02:25:14', '2026-11-13 02:25:14'),
(2, 'Refugio Huánuco Mascotas', 'refugio@gmail.com', NULL, '$2y$12$/amFWfUY9mWwwOK3aoLRg.2FTuybMSoT6IuTPfzUW2jIZiVKK.xN.', 'refugio', '962000002', 'Av. Universitaria 123, Amarilis', NULL, NULL, '2026-11-13 02:25:14', '2026-11-13 02:25:14'),
(3, 'Alessandro Llanto', 'adoptante@gmail.com', NULL, '$2y$12$amHatSPLPe1RebEUtECGb.H05sCSH9HuYnW1m3Inm9lKTokaLpktO', 'adoptante', '962000003', 'Jirón Dos de Mayo 456, Huánuco', 'Deseo brindar un hogar amoroso y espacio amplio.', NULL, '2026-11-13 02:25:14', '2026-11-13 02:25:14'),
(4, 'ALESSANDRO DNIRO LLANTO ILDEFONSO', 'alessandro@gmail.com', NULL, '$2y$12$gh4GC3QF/9fIh/89El/ureba.s2U6V6o0a5w3PSgd7z1vaOPR3Fg2', 'adoptante', '938550452', 'Carretera al aeropuerto KM 7.5 1', NULL, NULL, '2026-11-13 03:06:36', '2026-11-13 03:06:36'),
(5, 'USURIO', 'usuario@gmail.com', NULL, '$2y$12$UaXVlOZ8d7r5xCc1NafWwuN0Z2kAJTco1oeD7pBb4.9DjWH.9ivmS', 'adoptante', '336699669', 'usaurio calle 3', NULL, NULL, '2026-11-13 03:08:20', '2026-11-13 03:08:20'),
(6, 'Refugio Patitas Felices', 'patitas@adopciones.com', NULL, '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj4o/w.s2G6y', 'refugio', '962111222', 'Jr. Huallayco 450, Huánuco', NULL, NULL, '2026-12-01 22:19:37', '2026-12-01 22:19:37'),
(7, 'Albergue Huellitas de Amor', 'huellitas@adopciones.com', NULL, '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj4o/w.s2G6y', 'refugio', '962333444', 'Av. Universitaria 120, Pillco Marca', NULL, NULL, '2026-12-01 22:19:37', '2026-12-01 22:19:37'),
(8, 'Carlos Mendoza Ríos', 'carlos@gmail.com', NULL, '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj4o/w.s2G6y', 'adoptante', '962555666', 'Jr. Dos de Mayo 890, Huánuco', NULL, NULL, '2026-12-01 22:19:37', '2026-12-01 22:19:37'),
(9, 'María Fernanda Torres', 'maria@gmail.com', NULL, '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj4o/w.s2G6y', 'adoptante', '962777888', 'Urb. Los Portales Mz B, Amarilis', NULL, NULL, '2026-12-01 22:19:37', '2026-12-01 22:19:37'),
(10, 'José Luis Salazar', 'jose@gmail.com', NULL, '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj4o/w.s2G6y', 'adoptante', '962999000', 'Av. Esteban Pavletich 310, Amarilis', NULL, NULL, '2026-12-01 22:19:37', '2026-12-01 22:19:37');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mascotas`
--
ALTER TABLE `mascotas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mascotas_user_id_foreign` (`user_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `solicitud_adopcions`
--
ALTER TABLE `solicitud_adopcions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `solicitud_adopcions_user_id_foreign` (`user_id`),
  ADD KEY `solicitud_adopcions_mascota_id_foreign` (`mascota_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mascotas`
--
ALTER TABLE `mascotas`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `solicitud_adopcions`
--
ALTER TABLE `solicitud_adopcions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `mascotas`
--
ALTER TABLE `mascotas`
  ADD CONSTRAINT `mascotas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `solicitud_adopcions`
--
ALTER TABLE `solicitud_adopcions`
  ADD CONSTRAINT `solicitud_adopcions_mascota_id_foreign` FOREIGN KEY (`mascota_id`) REFERENCES `mascotas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `solicitud_adopcions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
