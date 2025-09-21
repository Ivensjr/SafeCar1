CREATE DATABASE  IF NOT EXISTS `hubsap45_bd_safecar` /*!40100 DEFAULT CHARACTER SET utf8 COLLATE utf8_unicode_ci */;
USE `hubsap45_bd_safecar`;
-- MySQL dump 10.13  Distrib 8.0.40, for Win64 (x86_64)
--
-- Host: br612.hostgator.com.br    Database: hubsap45_bd_safecar
-- ------------------------------------------------------
-- Server version	5.7.23-23

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `tblCarroceria`
--

DROP TABLE IF EXISTS `tblCarroceria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tblCarroceria` (
  `idCarroceria` int(11) NOT NULL,
  `carNome` varchar(45) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`idCarroceria`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tblCarroceria`
--

LOCK TABLES `tblCarroceria` WRITE;
/*!40000 ALTER TABLE `tblCarroceria` DISABLE KEYS */;
INSERT INTO `tblCarroceria` VALUES (1,'Sedan');
/*!40000 ALTER TABLE `tblCarroceria` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tblFotos_veiculos`
--

DROP TABLE IF EXISTS `tblFotos_veiculos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tblFotos_veiculos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fotVeiculo_id` int(11) DEFAULT NULL,
  `fotUrl_foto` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_fotos_veiculos_idx` (`fotVeiculo_id`),
  CONSTRAINT `FK_fotos_veiculos` FOREIGN KEY (`fotVeiculo_id`) REFERENCES `tblVeiculo` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tblFotos_veiculos`
--

LOCK TABLES `tblFotos_veiculos` WRITE;
/*!40000 ALTER TABLE `tblFotos_veiculos` DISABLE KEYS */;
INSERT INTO `tblFotos_veiculos` VALUES (2,1,'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQrYgq_TOKWlWAdQD1SHUdMi0vCNv_CpffD2Q&s'),(3,4,'uploads/veiculos/veic_68c5c6838b510.jpeg'),(4,4,'uploads/veiculos/veic_68c5c6838bbdc.jpeg'),(5,4,'uploads/veiculos/veic_68c5c6838c251.jpeg'),(6,4,'uploads/veiculos/veic_68c5c6838c8d9.jpeg'),(7,4,'uploads/veiculos/veic_68c5c6838d025.jpeg'),(8,4,'uploads/veiculos/veic_68c5c6838d7d5.jpeg'),(9,4,'uploads/veiculos/veic_68c5c6838e03e.jpeg'),(10,5,'uploads/veiculos/veic_68c5e9547f35e.jpeg'),(11,5,'uploads/veiculos/veic_68c5e95486b40.jpeg'),(12,5,'uploads/veiculos/veic_68c5e95487245.jpeg'),(13,5,'uploads/veiculos/veic_68c5e95487864.jpeg'),(14,5,'uploads/veiculos/veic_68c5e95488156.jpeg'),(15,5,'uploads/veiculos/veic_68c5e95488877.jpeg'),(16,5,'uploads/veiculos/veic_68c5e95488ec6.jpeg'),(17,9,'uploads/veiculos/veic_68c5fe9c20fd0.jpeg'),(18,9,'uploads/veiculos/veic_68c5fe9c22d5d.jpeg'),(19,9,'uploads/veiculos/veic_68c5fe9c24bc5.jpeg'),(20,9,'uploads/veiculos/veic_68c5fe9c267eb.jpeg'),(21,9,'uploads/veiculos/veic_68c5fe9c2b888.jpeg'),(22,9,'uploads/veiculos/veic_68c5fe9c2d824.jpeg'),(23,9,'uploads/veiculos/veic_68c5fe9c2f55a.jpeg');
/*!40000 ALTER TABLE `tblFotos_veiculos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tblMarca`
--

DROP TABLE IF EXISTS `tblMarca`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tblMarca` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `marNome` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tblMarca`
--

LOCK TABLES `tblMarca` WRITE;
/*!40000 ALTER TABLE `tblMarca` DISABLE KEYS */;
INSERT INTO `tblMarca` VALUES (1,'Fiat'),(2,'Volkswagen'),(3,'Chevrolet'),(4,'Toyota'),(5,'Hyundai'),(6,'Renault'),(7,'Honda'),(8,'Jeep'),(9,'Ferrari'),(10,'Lamborghini'),(11,'Rolls Royce'),(12,'BYD'),(13,'Ford'),(14,'BMW'),(15,'Mercedes'),(16,'Audi'),(17,'Citroën'),(18,'Nissan');
/*!40000 ALTER TABLE `tblMarca` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tblModelo`
--

DROP TABLE IF EXISTS `tblModelo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tblModelo` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `molNome` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
  `molMarca_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_modelo_marca_idx` (`molMarca_id`),
  CONSTRAINT `FK_modelo_marca` FOREIGN KEY (`molMarca_id`) REFERENCES `tblMarca` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tblModelo`
--

LOCK TABLES `tblModelo` WRITE;
/*!40000 ALTER TABLE `tblModelo` DISABLE KEYS */;
INSERT INTO `tblModelo` VALUES (14,'Corolla',4),(15,'Uno',1);
/*!40000 ALTER TABLE `tblModelo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tblVeiculo`
--

DROP TABLE IF EXISTS `tblVeiculo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tblVeiculo` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `veiUsuario_id` int(11) DEFAULT NULL,
  `veiAno` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `veiQuilometragem` int(11) DEFAULT NULL,
  `veiPreco` decimal(10,0) DEFAULT NULL,
  `veiTipo_combustivel` int(11) DEFAULT NULL,
  `veiDetVeiculo_id` int(11) DEFAULT NULL,
  `veiCarroceria_id` int(11) DEFAULT NULL,
  `veiTitulo` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `veiDescricao` text COLLATE utf8_unicode_ci,
  `veiFoto_principal` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `veiModelo_nome` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `veiModelo_codigo` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_veiculo_usuario_idx` (`veiUsuario_id`),
  KEY `FK_veiculo_combustivel_idx` (`veiTipo_combustivel`),
  KEY `FK_veiculo_carroceria_idx` (`veiCarroceria_id`),
  KEY `FK_veiculo_detalheVeiculo_idx` (`id`,`veiDetVeiculo_id`),
  KEY `FK_veiculo_detalheVeiculo` (`veiDetVeiculo_id`),
  CONSTRAINT `FK_veiculo_carroceria` FOREIGN KEY (`veiCarroceria_id`) REFERENCES `tblCarroceria` (`idCarroceria`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_veiculo_combustivel` FOREIGN KEY (`veiTipo_combustivel`) REFERENCES `tbl_TipoCombustivel` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_veiculo_detalheVeiculo` FOREIGN KEY (`veiDetVeiculo_id`) REFERENCES `tbl_DetVeiculo` (`id_DetVeiculo`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_veiculo_usuario` FOREIGN KEY (`veiUsuario_id`) REFERENCES `tbl_usuario` (`id_usuario`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tblVeiculo`
--

LOCK TABLES `tblVeiculo` WRITE;
/*!40000 ALTER TABLE `tblVeiculo` DISABLE KEYS */;
INSERT INTO `tblVeiculo` VALUES (1,1,'2020',45000,85000,1,1,1,NULL,NULL,NULL,'',NULL),(4,15,'2020',NULL,232323,NULL,4,NULL,'gnfgbh','dbgfxch','uploads/veiculos/veic_68c5c6838b510.jpeg','',NULL),(5,15,'2022',NULL,60000,NULL,5,NULL,'corolla','carro de véio rico','uploads/veiculos/veic_68c5e9547f35e.jpeg','',NULL),(9,15,'2010-1',NULL,1200000,NULL,11,NULL,'X5','efrrft4ty','uploads/veiculos/veic_68c5fe9c20fd0.jpeg','','');
/*!40000 ALTER TABLE `tblVeiculo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_DetVeiculo`
--

DROP TABLE IF EXISTS `tbl_DetVeiculo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_DetVeiculo` (
  `id_DetVeiculo` int(11) NOT NULL AUTO_INCREMENT,
  `detMotor` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `detCambio` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `detPotencia` decimal(5,2) DEFAULT NULL,
  `detTorque` decimal(6,2) DEFAULT NULL,
  `detVelocidaMax` decimal(6,2) DEFAULT NULL,
  `detConsumoEstrada` decimal(5,2) DEFAULT NULL,
  `detConsumoCidade` decimal(5,2) DEFAULT NULL,
  `detAutonomia` decimal(6,2) DEFAULT NULL,
  `detCor` varchar(40) COLLATE utf8_unicode_ci DEFAULT NULL,
  `detPortas` tinyint(5) DEFAULT NULL,
  `detPneu` varchar(75) COLLATE utf8_unicode_ci DEFAULT NULL,
  `detChassi` char(17) COLLATE utf8_unicode_ci NOT NULL,
  `detPlaca` char(7) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id_DetVeiculo`),
  UNIQUE KEY `detChassi_UNIQUE` (`detChassi`),
  UNIQUE KEY `detPlaca_UNIQUE` (`detPlaca`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_DetVeiculo`
--

LOCK TABLES `tbl_DetVeiculo` WRITE;
/*!40000 ALTER TABLE `tbl_DetVeiculo` DISABLE KEYS */;
INSERT INTO `tbl_DetVeiculo` VALUES (1,'1.8 Flex','Manual',139.00,18.00,200.00,12.50,9.50,550.00,'Prata',4,'195/55 R16','9BWZZZ377VT004251','ABC1234'),(4,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'hjnjgh',NULL,NULL,'9BWZZZ377VT01425','GBC-4H7'),(5,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'branco',NULL,NULL,'9BWZZZ377VT01325','DNWGB71'),(11,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'azul',NULL,NULL,'9BWZZZ377VT010252','CBA4321');
/*!40000 ALTER TABLE `tbl_DetVeiculo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_TipoCombustivel`
--

DROP TABLE IF EXISTS `tbl_TipoCombustivel`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_TipoCombustivel` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `comNome` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_TipoCombustivel`
--

LOCK TABLES `tbl_TipoCombustivel` WRITE;
/*!40000 ALTER TABLE `tbl_TipoCombustivel` DISABLE KEYS */;
INSERT INTO `tbl_TipoCombustivel` VALUES (1,'Gasolina'),(2,'Etanol'),(3,'Flex'),(4,'Diesel'),(5,'Gás'),(6,'Elétrico'),(7,'Híbrido');
/*!40000 ALTER TABLE `tbl_TipoCombustivel` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_usuario`
--

DROP TABLE IF EXISTS `tbl_usuario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_usuario` (
  `id_usuario` int(11) NOT NULL AUTO_INCREMENT,
  `usu_nome` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `usu_cpf` char(15) COLLATE utf8_unicode_ci NOT NULL,
  `usu_email` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `usu_telefone` varchar(25) COLLATE utf8_unicode_ci NOT NULL,
  `usu_nascimento` date NOT NULL,
  `usu_senha` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `reset_token` varchar(64) COLLATE utf8_unicode_ci DEFAULT NULL,
  `reset_expira` datetime DEFAULT NULL,
  `usu_foto` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_usuario`
--

LOCK TABLES `tbl_usuario` WRITE;
/*!40000 ALTER TABLE `tbl_usuario` DISABLE KEYS */;
INSERT INTO `tbl_usuario` VALUES (1,'Ivens Junior','12345678901','ivens@email.com','(11)99999-9999','1990-05-20','12345678',NULL,NULL,NULL),(2,'jota','412451244141','joao.oliveira1451@etec.gov.br','31234124124','0000-00-00','$2y$10$/',NULL,NULL,NULL),(3,'jota','412451244141','joao.oliveira1451@etec.gov.br','31234124124','0000-00-00','$2y$10$R',NULL,NULL,NULL),(4,'jota','412451244141','joao.oliveira1451@etec.gov.br','31234124124','0000-00-00','$2y$10$k',NULL,NULL,NULL),(5,'jota','123231312313','joao.oliveira1451@etec.sp.gov.br','1299666666','1231-02-13','$2y$10$W',NULL,NULL,NULL),(6,'jota','123231312313','joao.oliveira1451@etec.sp.gov.br','1299666666','1231-02-13','$2y$10$9',NULL,NULL,NULL),(7,'joao','1231313123123','oijao@gmail.com','12313331313','1314-03-12','$2y$10$V',NULL,NULL,NULL),(8,'caua','36462462647632','caua@email.com','12321321321','2022-03-12','$2y$10$mKhq7vh.1BHzWxw5Eb5k7uZUFW40BAngAGBeYGsp7syOPdc/Tu8mq',NULL,NULL,NULL),(9,'Ivens Cleber','443.411.458-19','ivens123@gmail.com','12997225962','2008-07-19','$2y$10$qQMTui5Lc4EQAP0ND7CCM..Q3FRGcfLMpypUis9zrVFl2muHtEzC2','aa6e63d9c48a52a37fbf9e373e5936390460938ef35a9c7f3515bab9be6938e6','2025-09-07 20:56:11','user_9_1757268573.jpg'),(10,'João paulo leite','214312455','joao.oliveira1451@gmail.com','12996875022','2008-12-17','$2y$10$B8EYf2R5w.Nk8wRogwDmrOoWeWJu46Gy6buOCKjwPOKCuQSjkcwlW',NULL,NULL,NULL),(11,'João paulo leite','214312455','joao.oliveira1451@gmail.com','12996875022','2008-12-17','$2y$10$NZLv5v28fksvW1UJZnxWs.I4FcpkE0IMvfBmP46QBsRa7SFKQGPii',NULL,NULL,NULL),(12,'Allyson Miguel Dos Santos Silva','45567823430','allysonmigueldossantos@gmail.com','12991459591','2010-06-19','$2y$10$3J9dufcF5l7YgEH.bQy6m.JIoUzj2XFZMPXXyB3/ycQOlfdYNS19W','387528b7dcc4933ea529f0dae6108cca396b7b1fe0e5f214b0feec5bc9858b37','2025-09-08 16:46:54','user_12_1757338747.jpg'),(13,'Giovane Santos','5961808080','giovane.s1808@gmail.com','12997573788','2008-08-18','$2y$10$VIxEZRweT3CC.1.tNq9aMOWDhBd.m9dCPpHyHWvTKq/J2/H0eTSH.','e2bb789d39f59d7414a86e6627e59ab1b4d7b0514cfadeb1926e2491f1db43c3','2025-09-08 16:57:11','user_13_1757338965.png'),(14,'Joanna Maria Lopes da Silva','54522537859','joannamaria2712@gmail.com','12991714711','2008-12-27','$2y$10$L3ZsiJgE9jThZUq5jSU9GuNP/VvwJ50KCHmbSK6aN/FWKPrCn6egO','a323d053b52284896480abd469c5d72f6209a246cd0494892fc004ce8ae4e408','2025-09-15 11:37:42',NULL),(15,'Ivens Junior','44341145819','ivensjunior827@gmail.com','12997225962','2008-07-19','$2y$10$LJjsPszSceUSGlArOwDME.vW6z4Ilppx2vqVUna1qufSnOF/Fevte',NULL,NULL,NULL),(16,'jota','887463472956943','reidelas@gmail.com','31234124124','0000-00-00','$2y$10$Phj/Zd1nZ6KpzoC30ImgSu17ExAjg1AYOHCvp3fYeF1tnJQ0tir0i',NULL,NULL,'user_16_1757727226.jpg'),(17,'sabrina amada ','888888888888','sabrina.amada@gmail.com','12991907655','2000-08-12','$2y$10$wveeQnLoz.C5Azo5PTI4qO8p2k57B/rafXKUPYPbqO7mC5W7GYa3u',NULL,NULL,NULL),(18,'gustavo alves de brito kaue','16978124','gugucaindodemoto@gmail.com','1231124124','1989-06-25','$2y$10$EVfe5ph6xSGmNVgd/Pq9LOGic.GwpyEIGUW.ViHMHy8NjqMri5w8u',NULL,NULL,'user_18_1757946230.webp');
/*!40000 ALTER TABLE `tbl_usuario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'hubsap45_bd_safecar'
--

--
-- Dumping routines for database 'hubsap45_bd_safecar'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-09-21 14:58:26
