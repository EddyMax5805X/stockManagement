-- MySQL dump 10.13  Distrib 9.2.0, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: epi_db
-- ------------------------------------------------------
-- Server version	5.5.5-10.4.32-MariaDB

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

--
-- Table structure for table `item_venda`
--

DROP TABLE IF EXISTS `item_venda`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `item_venda` (
  `id_item_venda` int(11) NOT NULL AUTO_INCREMENT,
  `id_venda` int(11) NOT NULL,
  `id_produto` int(11) NOT NULL,
  `quantidade` decimal(10,2) NOT NULL,
  `preco_unitario` decimal(10,2) NOT NULL,
  `desconto_item` decimal(10,2) DEFAULT NULL,
  `subtotal_item` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id_item_venda`),
  KEY `id_venda` (`id_venda`),
  KEY `id_produto` (`id_produto`),
  CONSTRAINT `id_produto` FOREIGN KEY (`id_produto`) REFERENCES `produto` (`id_produto`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `id_venda` FOREIGN KEY (`id_venda`) REFERENCES `venda` (`id_user`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item_venda`
--

/*!40000 ALTER TABLE `item_venda` DISABLE KEYS */;
INSERT INTO `item_venda` VALUES (1,1,1,5.00,1000.00,NULL,50000.00);
/*!40000 ALTER TABLE `item_venda` ENABLE KEYS */;

--
-- Table structure for table `otp_code`
--

DROP TABLE IF EXISTS `otp_code`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `otp_code` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `code` varchar(6) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `expires_at` datetime NOT NULL,
  `is_used` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  CONSTRAINT `fk_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `otp_code`
--

/*!40000 ALTER TABLE `otp_code` DISABLE KEYS */;
/*!40000 ALTER TABLE `otp_code` ENABLE KEYS */;

--
-- Table structure for table `perfil`
--

DROP TABLE IF EXISTS `perfil`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `perfil` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nivel` varchar(255) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `descricao` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `perfil`
--

/*!40000 ALTER TABLE `perfil` DISABLE KEYS */;
INSERT INTO `perfil` VALUES (1,'Max','Administrador','Este perfil terá acesso total e controle sobre todas as funcionalidades do sistema.'),(2,'Med','Vendedor','Este perfil terá acesso limitado às funcionalidades essenciais para o processo de vendas e consultas básicas.');
/*!40000 ALTER TABLE `perfil` ENABLE KEYS */;

--
-- Table structure for table `produto`
--

DROP TABLE IF EXISTS `produto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `produto` (
  `id_produto` int(11) NOT NULL AUTO_INCREMENT,
  `nome_produto` varchar(255) NOT NULL,
  `categoria` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `preco_compra` decimal(10,2) NOT NULL,
  `preco_venda` decimal(10,2) NOT NULL,
  `unidade_medida` varchar(80) DEFAULT 'Unidade',
  `stock_atual` decimal(8,2) NOT NULL,
  `stock_minimo` decimal(8,2) DEFAULT NULL,
  `ativo` varchar(45) DEFAULT NULL,
  `data_cadastro` datetime NOT NULL,
  PRIMARY KEY (`id_produto`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produto`
--

/*!40000 ALTER TABLE `produto` DISABLE KEYS */;
INSERT INTO `produto` VALUES (1,'Prod1','Celulares','Desc',1515.00,1616.00,'Litros (l)',15.00,6.00,'1','2025-08-07 08:20:00'),(2,'Prod2','Smartwatches','Desc',15181.00,191991.00,'Unidades',84.00,8.00,'0','2025-08-07 08:05:00'),(3,'Prod3','Smartwatches','Desc',1584.00,18685.00,'Metros (m)',85.00,5.00,'0','2025-07-08 21:15:00'),(4,'AirPods','Headphones','asdasd',21312.00,12312.00,'Litro',23.00,2.00,'1','2025-08-08 17:07:00'),(5,'AirPods','Headphones','asdasd',21312.00,12312.00,'Litro',23.00,2.00,'1','2025-08-08 21:07:00'),(6,'BOOMBOX 1','Etc...','asdasd ajdg jksdgjkasghdjkasgh jhsgajhsdgfjhgfjklsdgfaskljdfhaskdjfhasjkl fk asjdfhkl asjdfhkl asjdfh ajksdfh klasjdfh kajdfhasjkldfhajkl dh',25000.00,3000.00,'Unidade',23.00,5.00,'1','0000-00-00 00:00:00'),(7,'BOOMBOX 1','Etc...','asdasd ajdg jksdgjkasghdjkasgh jhsgajhsdgfjhgfjklsdgfaskljdfhaskdjfhasjkl fk asjdfhkl asjdfhkl asjdfh ajksdfh klasjdfh kajdfhasjkldfhajkl dh',25000.00,3000.00,'Unidade',23.00,5.00,'1','0000-00-00 00:00:00'),(8,'asd asd','Headsets','gdfgdfgdfgd sfgsd fgsas d as das das das das das dasd asdasdasd  ',21312.00,12312.00,'Metros (m)',34.00,8.00,'1','0000-00-00 00:00:00'),(9,'JBL PARTYBOX 120','Etc...','Lorem ipsum dolor sit amet, consectetur adipiscing elit. In pulvinar tempus lacus, vitae sollicitudin eros tincidunt vel. Sed in odio nisi. Mauris et justo tortor. Curabitur nec lacus non ex mattis lobortis. Vestibulum commodo consequat fermentum. Proin sagittis nunc a suscipit feugiat. Suspendisse vestibulum vestibulum urna, eget malesuada dui. Vestibulum at lectus metus. Maecenas euismod tempor odio, ullamcorper tincidunt erat aliquet vitae. Morbi ultrices massa justo.',546554.00,48564.00,'Unidades',23.00,2.00,'0','0000-00-00 00:00:00'),(10,'JBL PARTYBOX 120','Etc...','asdasd asd asdagsdui gajisdghjkasgdjkgasjkdgsjksjdfasjkldfhkasjdhfk ahsfiawu ehyiruay yasdi uyasiudfy askjdfh askjdfh klsjdfh klasjdfh kasjdh jksdh kasjdfh kjd ',21312.00,12312.00,'Gramas (g)',55.00,5.00,'0','2025-08-25 09:49:25'),(11,'JBL PARTYBOX 320','Etc...','asdasdasd',35585.00,75000.00,'Unidades',36.00,5.00,'1','2025-08-28 23:35:20'),(12,'JBL PARTYBOX 720','Etc...','Lorem ipsum dolor sit amet, consectetur adipiscing elit. In pulvinar tempus lacus, vitae sollicitudin eros tincidunt vel. Sed in odio nisi. Mauris et justo tortor. Curabitur nec lacus non ex mattis lobortis. Vestibulum commodo consequat fermentum. Proin sagittis nunc a suscipit feugiat. Suspendisse vestibulum vestibulum urna, eget malesuada dui. Vestibulum at lectus metus. Maecenas euismod tempor odio, ullamcorper tincidunt erat aliquet vitae. Morbi ultrices massa justo.',2500.00,5000.00,'Unidades',23.00,5.00,'0','2025-09-04 19:35:19');
/*!40000 ALTER TABLE `produto` ENABLE KEYS */;

--
-- Table structure for table `sessao`
--

DROP TABLE IF EXISTS `sessao`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessao` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `token` varchar(255) NOT NULL,
  `is_valid` tinyint(4) NOT NULL,
  `data` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_user` (`id_user`),
  CONSTRAINT `id_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=65 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessao`
--

/*!40000 ALTER TABLE `sessao` DISABLE KEYS */;
INSERT INTO `sessao` VALUES (1,1,'_ssid689343fbab09a6.14828428',0,NULL),(2,1,'_ssid689368bb6d98b9.65865204',0,NULL),(3,1,'_ssid6893691ec8a911.79528370',0,NULL),(4,1,'_ssid68944cc46ae124.72398610',0,NULL),(5,1,'_ssid6894cf39484ed8.23789030',0,NULL),(6,1,'_ssid6894e531b771b5.87137665',0,NULL),(7,1,'_ssid6899278a227700.51657832',0,NULL),(8,1,'_ssid6899bd739a0af9.66755190',0,NULL),(9,1,'_ssid6899cf0f249fb8.67915742',0,NULL),(10,1,'_ssid6899d20ba7f365.04102230',0,NULL),(11,1,'_ssid6899d42eb9ca53.24850625',0,NULL),(12,1,'_ssid6899d436359ba6.22409335',0,NULL),(13,1,'_ssid6899d4473251f7.16085498',0,NULL),(14,1,'_ssid6899d47b7bbf75.42409072',0,NULL),(15,1,'_ssid6899d524a31490.15482179',0,NULL),(16,1,'_ssid6899d533c3e124.01304035',0,NULL),(17,1,'_ssid6899d567558383.84292598',0,NULL),(18,1,'_ssid6899d61c6bf505.27527463',0,NULL),(19,2,'_ssid6899d8347cdad1.95647999',0,NULL),(20,1,'_ssid6899e7ca61f082.32107413',0,NULL),(21,1,'_ssid6899e7db75f809.99914832',0,NULL),(22,2,'_ssid6899e7ebebd7e1.13549791',0,NULL),(23,1,'_ssid6899ea5a146b74.11022002',0,NULL),(24,2,'_ssid6899ea65264761.68311888',0,NULL),(25,1,'_ssid6899eb1d337967.36848271',0,NULL),(26,2,'_ssid6899eb24aae688.99565929',0,NULL),(27,1,'_ssid6899f6b3dd6f55.41437583',0,NULL),(28,1,'_ssid6899f9eee440c2.83567989',0,NULL),(29,1,'_ssid6899fa8d6af780.88924445',0,NULL),(30,2,'_ssid689a1007d53a42.70171322',0,NULL),(31,2,'_ssid689b9a44f11793.06025581',0,NULL),(32,87,'_ssid689cd0d1ea8d00.50719835',0,NULL),(33,87,'_ssid689cd14593c5d6.20840291',0,NULL),(34,1,'_ssid689cd49c15da20.16720365',0,NULL),(35,1,'_ssid689de5f2abe1c0.81730421',0,NULL),(36,1,'_ssid689df3aa545284.75487494',0,NULL),(37,2,'_ssid689df3dcb06b82.02493746',0,NULL),(38,2,'_ssid68a03255340eb2.95938311',0,NULL),(39,2,'_ssid68a351271457b6.38687914',0,NULL),(40,87,'_ssid68a35d97416003.09805490',0,NULL),(41,2,'_ssid68a35dbeb4c2f3.65200610',0,NULL),(42,2,'_ssid68a36f22c028a0.27888551',0,NULL),(43,2,'_ssid68a5ccd22a6fc6.14240280',0,NULL),(44,88,'_ssid68a7f450f368f4.71270101',0,NULL),(45,2,'_ssid68ac14e0a514a7.53911798',0,NULL),(46,2,'_ssid68ac62182e8662.02253281',1,NULL),(47,2,'_ssid68b0d16c553d88.64967485',1,NULL),(48,2,'_ssid68b31d8dc78df0.89931627',1,NULL),(49,1,'_ssid68b3208d26f491.33310308',1,NULL),(50,2,'_ssid68b327ceb5f1c5.94353823',0,NULL),(51,2,'_ssid68b3299a35bb89.70442203',0,NULL),(52,2,'_ssid68b32b6629e5b5.63595152',1,NULL),(53,2,'_ssid68b32baf74f433.06039414',0,NULL),(54,2,'_ssid68b9cd83489a03.79879997',0,NULL),(55,2,'_ssid68b9d04c93ab81.69288183',0,NULL),(56,2,'_ssid68b9d086ece6d9.10781376',0,NULL),(57,2,'_ssid68b9d417937661.75513305',0,NULL),(58,92,'_ssid68b9d473bd3f86.86260439',0,NULL),(59,2,'_ssid68b9d6e2a8b4f6.22326922',0,NULL),(60,2,'_ssid68ba037870dea7.39659400',0,NULL),(61,2,'_ssid68ba038b4ebee1.35559744',0,NULL),(62,92,'_ssid68bab6be2b64d7.14797592',1,NULL),(63,2,'_ssid68bae63dc00342.16935706',0,NULL),(64,2,'_ssid68c4555405ec81.63128879',0,NULL);
/*!40000 ALTER TABLE `sessao` ENABLE KEYS */;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `nome_user` varchar(255) NOT NULL,
  `username` varchar(150) NOT NULL,
  `email_user` varchar(150) NOT NULL,
  `password` varchar(95) NOT NULL,
  `id_perfil` int(11) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email_user` (`email_user`),
  KEY `id_perfil` (`id_perfil`),
  CONSTRAINT `id_perfil` FOREIGN KEY (`id_perfil`) REFERENCES `perfil` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=114 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (1,'Ednilson Paulo Sambo','Ednilson','ednilsonpaulosambo@gmail.com','$2y$10$G94Cm/xNX4g39LRh5qb04etbfDSRyf7AunAxJznDpMwTobUZx0ob2',1,1),(2,'Administrador','admin','admin@gmail.com','$2y$10$G94Cm/xNX4g39LRh5qb04etbfDSRyf7AunAxJznDpMwTobUZx0ob2',1,1),(86,'Ednilson Paulo','eddy','eddy@example.com','$2y$10$2Mt.bEqVtZcrvN.P.2tx7u01sVj3vVuVco2DcZ.uVf/prCp97XVeq',2,0),(87,'Fred Rico','fred.rico','fredrico...','$2y$10$W7IwHZznXoeFrmiWFl83I.u27kbwTMEvHUhK9ovqyU/64782hzjpC',2,0),(88,'user','user','user@gmail.com','$2y$10$2dwAZi46fLBSUOmRNtUUoe.Wdn4BfnxRtUesROTkA0fNUyGRO4NIy',2,0),(91,'Ednilson Paulo Sambo','Ednilsons','ednilsonpaulosambos@gmail.com','$2y$10$xNVZWxLXTVCrOHQgoaMuk.Ptb.LiU3nY4GxuRP9HkXhgHJK8A1Wk.',2,0),(92,'Ednilson Paulo','asdasd','asdasd@gmail.com','$2y$10$G94Cm/xNX4g39LRh5qb04etbfDSRyf7AunAxJznDpMwTobUZx0ob2',2,1),(112,'User','user1','user1@gmail.com','$2y$10$lFmqocPQieUlFEyCtOKcJedE4I0TeTdzwcjl8tFBe6GkdxFjoBdW6',2,0),(113,'Ednilson Paulo Sambo','calmpstore258','ednilsonpaulosambao@gmail.com','$2y$10$PZqskifNNZ8NHZvDBU9S2e6ta3xvJBhtsjCJrwbNsfbKeN97ElOsu',2,0);
/*!40000 ALTER TABLE `user` ENABLE KEYS */;

--
-- Table structure for table `venda`
--

DROP TABLE IF EXISTS `venda`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `venda` (
  `id_venda` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `data_venda` datetime DEFAULT NULL,
  `valor_total` decimal(10,2) NOT NULL,
  `desconto` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id_venda`),
  KEY `id_user` (`id_user`),
  CONSTRAINT `venda_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `venda`
--

/*!40000 ALTER TABLE `venda` DISABLE KEYS */;
INSERT INTO `venda` VALUES (1,1,NULL,50000.00,0.00);
/*!40000 ALTER TABLE `venda` ENABLE KEYS */;

--
-- Dumping routines for database 'epi_db'
--
