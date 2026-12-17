
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `answers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `answers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `response_id` bigint unsigned NOT NULL,
  `question_id` bigint unsigned NOT NULL,
  `question` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `answers_response_id_question_id_unique` (`response_id`,`question_id`),
  KEY `answers_question_id_foreign` (`question_id`),
  CONSTRAINT `answers_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `answers_response_id_foreign` FOREIGN KEY (`response_id`) REFERENCES `responses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `answers` WRITE;
/*!40000 ALTER TABLE `answers` DISABLE KEYS */;
/*!40000 ALTER TABLE `answers` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `audits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `audits` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `ip` varchar(45) COLLATE utf8mb4_unicode_ci NOT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity_id` bigint unsigned NOT NULL,
  `changes` json NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `audits_user_id_foreign` (`user_id`),
  KEY `audits_entity_index` (`entity`),
  KEY `audits_created_at_index` (`created_at`),
  CONSTRAINT `audits_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `audits` WRITE;
/*!40000 ALTER TABLE `audits` DISABLE KEYS */;
/*!40000 ALTER TABLE `audits` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_title_unique` (`title`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (2,'IT и технологии'),(7,'Карьера и трудоустройство'),(6,'Культура и досуг'),(1,'Образование'),(5,'Питание'),(4,'Спорт и здоровье'),(3,'Студенческая жизнь');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `choices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `choices` (
  `answer_id` bigint unsigned NOT NULL,
  `option_id` bigint unsigned NOT NULL,
  `label` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`answer_id`,`option_id`),
  KEY `choices_option_id_foreign` (`option_id`),
  CONSTRAINT `choices_answer_id_foreign` FOREIGN KEY (`answer_id`) REFERENCES `answers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `choices_option_id_foreign` FOREIGN KEY (`option_id`) REFERENCES `options` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `choices` WRITE;
/*!40000 ALTER TABLE `choices` DISABLE KEYS */;
/*!40000 ALTER TABLE `choices` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `links`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `links` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `poll_id` bigint unsigned NOT NULL,
  `code` varchar(8) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `name` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cap` bigint unsigned DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `visits` bigint unsigned NOT NULL DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `links_code_unique` (`code`),
  KEY `links_poll_id_foreign` (`poll_id`),
  CONSTRAINT `links_poll_id_foreign` FOREIGN KEY (`poll_id`) REFERENCES `polls` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `links` WRITE;
/*!40000 ALTER TABLE `links` DISABLE KEYS */;
/*!40000 ALTER TABLE `links` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_01_01_000000_polls',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `options`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `options` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `question_id` bigint unsigned NOT NULL,
  `text` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `options_question_id_text_unique` (`question_id`,`text`),
  CONSTRAINT `options_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=100 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `options` WRITE;
/*!40000 ALTER TABLE `options` DISABLE KEYS */;
INSERT INTO `options` VALUES (1,2,'Слишком простые',0),(2,2,'Оптимальные',1),(3,2,'Сложные, но выполнимые',2),(4,2,'Слишком сложные',3),(5,3,'Маршрутизация и контроллеры',0),(6,3,'Eloquent ORM',1),(7,3,'Миграции и сидеры',2),(8,3,'Валидация и Form Request',3),(9,3,'Аутентификация и авторизация',4),(10,3,'Тестирование',5),(11,4,'Меньше 2 часов',0),(12,4,'2–4 часа',1),(13,4,'5–8 часов',2),(14,4,'Больше 8 часов',3),(15,6,'PHP',0),(16,6,'Python',1),(17,6,'JavaScript / TypeScript',2),(18,6,'C# / .NET',3),(19,6,'Java / Kotlin',4),(20,6,'C / C++',5),(21,7,'VS Code',0),(22,7,'PhpStorm',1),(23,7,'Visual Studio',2),(24,7,'IntelliJ IDEA',3),(25,7,'Vim / Neovim',4),(26,7,'Sublime Text',5),(27,8,'Да, постоянно',0),(28,8,'Иногда',1),(29,8,'Пробовал(а), но отказался(-ась)',2),(30,8,'Нет, никогда',3),(31,9,'Генерация кода',0),(32,9,'Поиск ошибок',1),(33,9,'Объяснение чужого кода',2),(34,9,'Написание тестов',3),(35,9,'Документация и комментарии',4),(36,11,'MySQL / MariaDB',0),(37,11,'PostgreSQL',1),(38,11,'SQLite',2),(39,11,'MS SQL Server',3),(40,11,'MongoDB',4),(41,12,'1',0),(42,12,'2',1),(43,12,'3',2),(44,12,'4 и более',3),(45,15,'Кухни',0),(46,15,'Душевые',1),(47,15,'Интернет',2),(48,15,'Прачечная',3),(49,15,'Учебные комнаты',4),(50,15,'Охрана и пропускной режим',5),(51,17,'Каждый день',0),(52,17,'2–3 раза в неделю',1),(53,17,'Раз в неделю',2),(54,17,'Реже раза в неделю',3),(55,17,'Не занимаюсь',4),(56,18,'Футбол',0),(57,18,'Волейбол',1),(58,18,'Баскетбол',2),(59,18,'Плавание',3),(60,18,'Настольный теннис',4),(61,18,'Киберспорт',5),(62,19,'Меньше 5',0),(63,19,'5–6',1),(64,19,'7–8',2),(65,19,'Больше 8',3),(66,21,'Каждый учебный день',0),(67,21,'Несколько раз в неделю',1),(68,21,'Редко',2),(69,21,'Никогда',3),(70,24,'Вегетарианские блюда',0),(71,24,'Бизнес-ланчи',1),(72,24,'Выпечку и десерты',2),(73,24,'Кофе «с собой»',3),(74,24,'Полезные перекусы',4),(75,26,'Хакатон',0),(76,26,'Квиз',1),(77,26,'Концерт «Студенческая весна»',2),(78,26,'Кинопоказ',3),(79,26,'Турнир по настольным играм',4),(80,26,'Экскурсия на IT-предприятие',5),(81,27,'Будни, после пар',0),(82,27,'Суббота, днём',1),(83,27,'Воскресенье, днём',2),(84,28,'Да',0),(85,28,'Нет',1),(86,30,'Да, по специальности',0),(87,30,'Да, не по специальности',1),(88,30,'Нет, но ищу работу',2),(89,30,'Нет и не ищу',3),(90,31,'Backend-разработка',0),(91,31,'Frontend-разработка',1),(92,31,'Мобильная разработка',2),(93,31,'Тестирование (QA)',3),(94,31,'DevOps',4),(95,31,'Анализ данных',5),(96,32,'До 300 000 ₸',0),(97,32,'300 000 – 500 000 ₸',1),(98,32,'500 000 – 800 000 ₸',2),(99,32,'Больше 800 000 ₸',3);
/*!40000 ALTER TABLE `options` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `polls`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `polls` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `starts_at` datetime DEFAULT NULL,
  `ends_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `polls_category_id_foreign` (`category_id`),
  KEY `polls_created_at_index` (`created_at`),
  KEY `polls_deleted_at_index` (`deleted_at`),
  KEY `polls_title_index` (`title`),
  KEY `polls_status_index` (`status`),
  CONSTRAINT `polls_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `polls` WRITE;
/*!40000 ALTER TABLE `polls` DISABLE KEYS */;
INSERT INTO `polls` VALUES (1,1,'Оценка курса «Основы backend-разработки»','Помогите сделать курс лучше: оцените лекции, практические занятия и нагрузку. Опрос анонимный и займёт около 3 минут.','published',NULL,NULL,'2026-12-17 06:46:09','2026-12-17 06:46:09',NULL),(2,2,'Языки программирования и инструменты студентов','Опрос о том, какими языками и инструментами разработки пользуются студенты IT-специальностей.','published','2026-09-01 00:00:00',NULL,'2026-12-17 06:46:09','2026-12-17 06:46:09',NULL),(3,3,'Условия проживания в общежитии','Опрос для студентов, проживающих в общежитии. Результаты будут переданы в студенческий совет.','published','2026-11-01 06:00:00','2027-01-31 18:00:00','2026-12-17 06:46:09','2026-12-17 06:46:09',NULL),(4,4,'Физическая активность студентов','Узнаем, как часто студенты занимаются спортом и какие секции стоит открыть в университете.','published',NULL,NULL,'2026-12-17 06:46:09','2026-12-17 06:46:09',NULL),(5,5,'Качество питания в столовой','Оцените работу университетской столовой и буфетов. Опрос завершён, результаты переданы администрации.','closed','2026-03-01 05:00:00','2026-06-30 18:00:00','2026-12-17 06:46:09','2026-12-17 06:46:09',NULL),(6,6,'Мероприятия на весенний семестр','Выберите мероприятия, которые студенческий совет проведёт весной. Опрос начнётся после зимней сессии.','published','2027-02-01 04:00:00','2027-02-28 18:00:00','2026-12-17 06:46:09','2026-12-17 06:46:09',NULL),(7,7,'Планы после выпуска','Опрос для студентов старших курсов о планах на трудоустройство. Опрос ещё готовится и не опубликован.','draft',NULL,NULL,'2026-12-17 06:46:09','2026-12-17 06:46:09',NULL);
/*!40000 ALTER TABLE `polls` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `questions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `questions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `poll_id` bigint unsigned NOT NULL,
  `text` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `required` tinyint(1) NOT NULL,
  `position` int NOT NULL,
  `min_choices` tinyint unsigned DEFAULT NULL,
  `max_choices` tinyint unsigned DEFAULT NULL,
  `scale_max` tinyint unsigned DEFAULT NULL,
  `condition_id` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `questions_poll_id_foreign` (`poll_id`),
  KEY `questions_condition_id_foreign` (`condition_id`),
  CONSTRAINT `questions_condition_id_foreign` FOREIGN KEY (`condition_id`) REFERENCES `options` (`id`) ON DELETE SET NULL,
  CONSTRAINT `questions_poll_id_foreign` FOREIGN KEY (`poll_id`) REFERENCES `polls` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `questions` WRITE;
/*!40000 ALTER TABLE `questions` DISABLE KEYS */;
INSERT INTO `questions` VALUES (1,1,'Насколько в целом вы довольны курсом?','scale',1,0,NULL,NULL,10,NULL),(2,1,'Как вы оцениваете сложность практических заданий?','single',1,1,NULL,NULL,NULL,NULL),(3,1,'Какие темы курса оказались для вас наиболее полезными?','multiple',1,2,1,3,NULL,NULL),(4,1,'Сколько часов в неделю вы тратите на самостоятельную работу по курсу?','single',1,3,NULL,NULL,NULL,NULL),(5,1,'Что бы вы изменили в курсе?','text',0,4,NULL,NULL,NULL,NULL),(6,2,'Какой язык программирования вы считаете для себя основным?','single',1,0,NULL,NULL,NULL,NULL),(7,2,'Какими редакторами кода и IDE вы пользуетесь?','multiple',1,1,1,4,NULL,NULL),(8,2,'Пользуетесь ли вы ИИ-ассистентами при написании кода?','single',1,2,NULL,NULL,NULL,NULL),(9,2,'Для каких задач вы применяете ИИ-ассистентов?','multiple',0,3,1,5,NULL,NULL),(10,2,'Насколько уверенно вы работаете с Git?','scale',1,4,NULL,NULL,5,NULL),(11,2,'Какую СУБД вы используете чаще всего?','single',1,5,NULL,NULL,NULL,NULL),(12,3,'Сколько человек проживает в вашей комнате?','single',1,0,NULL,NULL,NULL,NULL),(13,3,'Оцените чистоту мест общего пользования','scale',1,1,NULL,NULL,5,NULL),(14,3,'Оцените качество Wi-Fi в общежитии','scale',1,2,NULL,NULL,5,NULL),(15,3,'Что нужно улучшить в первую очередь?','multiple',1,3,1,2,NULL,NULL),(16,3,'Опишите проблему, с которой вы столкнулись (если есть)','text',0,4,NULL,NULL,NULL,NULL),(17,4,'Как часто вы занимаетесь спортом?','single',1,0,NULL,NULL,NULL,NULL),(18,4,'Какие секции вы хотели бы посещать?','multiple',1,1,1,3,NULL,NULL),(19,4,'Сколько часов вы обычно спите в будние дни?','single',1,2,NULL,NULL,NULL,NULL),(20,4,'Оцените своё самочувствие во время сессии','scale',0,3,NULL,NULL,10,NULL),(21,5,'Как часто вы обедаете в столовой университета?','single',1,0,NULL,NULL,NULL,NULL),(22,5,'Оцените вкус блюд','scale',1,1,NULL,NULL,5,NULL),(23,5,'Оцените соотношение цены и качества','scale',1,2,NULL,NULL,5,NULL),(24,5,'Что бы вы хотели видеть в меню?','multiple',0,3,1,4,NULL,NULL),(25,5,'Ваши пожелания столовой','text',0,4,NULL,NULL,NULL,NULL),(26,6,'Какие мероприятия вы готовы посетить?','multiple',1,0,2,4,NULL,NULL),(27,6,'Какое время проведения вам удобнее?','single',1,1,NULL,NULL,NULL,NULL),(28,6,'Готовы ли вы помочь в организации?','single',1,2,NULL,NULL,NULL,NULL),(29,6,'Предложите своё мероприятие','text',0,3,NULL,NULL,NULL,NULL),(30,7,'Работаете ли вы сейчас?','single',1,0,NULL,NULL,NULL,NULL),(31,7,'Какие направления вам интересны?','multiple',1,1,1,3,NULL,NULL),(32,7,'Какую зарплату вы ожидаете на первой работе?','single',1,2,NULL,NULL,NULL,NULL),(33,7,'Насколько вы готовы к техническому собеседованию?','scale',1,3,NULL,NULL,10,NULL);
/*!40000 ALTER TABLE `questions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `responses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `responses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `link_id` bigint unsigned NOT NULL,
  `ip` varchar(45) COLLATE utf8mb4_unicode_ci NOT NULL,
  `agent` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `duration` int NOT NULL,
  `suspicious` tinyint(1) NOT NULL,
  `excluded` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL,
  `nonce` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `responses_nonce_unique` (`nonce`),
  KEY `responses_link_id_foreign` (`link_id`),
  KEY `responses_suspicious_index` (`suspicious`),
  KEY `responses_created_at_index` (`created_at`),
  CONSTRAINT `responses_link_id_foreign` FOREIGN KEY (`link_id`) REFERENCES `links` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `responses` WRITE;
/*!40000 ALTER TABLE `responses` DISABLE KEYS */;
/*!40000 ALTER TABLE `responses` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `digest` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tokens_digest_unique` (`digest`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `tokens` WRITE;
/*!40000 ALTER TABLE `tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `tokens` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'analyst',
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin','admin@example.test',NULL,'$2y$12$gvfe7j40LSDcKqvPj/8ZWuHrLJz.Kqy8XrGt3Phso3tX0kbQkd7By',NULL,'2026-12-17 06:46:08','2026-12-17 06:46:08','admin'),(2,'analyst','analyst@example.test',NULL,'$2y$12$2eeQ/G3HgxjcXryjtTxkY.kUB6w4fzWyY6iKqP.g57w5JNXNyUXO.',NULL,'2026-12-17 06:46:09','2026-12-17 06:46:09','analyst');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

