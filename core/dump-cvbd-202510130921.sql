-- MySQL dump 10.13  Distrib 5.5.44, for Win32 (x86)
--
-- Host: localhost    Database: cvbd
-- ------------------------------------------------------
-- Server version	5.5.44

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `bank_accounts`
--

DROP TABLE IF EXISTS `bank_accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bank_accounts` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `NAME` varchar(70) DEFAULT NULL,
  `NUMBER` varchar(40) DEFAULT NULL,
  `HOLDER_NAME` varchar(120) DEFAULT NULL,
  `CLABE_ACCOUNT` varchar(40) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bank_accounts`
--

LOCK TABLES `bank_accounts` WRITE;
/*!40000 ALTER TABLE `bank_accounts` DISABLE KEYS */;
INSERT INTO `bank_accounts` VALUES (1,'BBVA','1234-3445-3243-4343','Juan Ramírez Díaz','111172625252452452');
/*!40000 ALTER TABLE `bank_accounts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `condominiums`
--

DROP TABLE IF EXISTS `condominiums`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `condominiums` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `NUMBER` int(11) NOT NULL,
  `OBSERVATIONS` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `condominiums`
--

LOCK TABLES `condominiums` WRITE;
/*!40000 ALTER TABLE `condominiums` DISABLE KEYS */;
INSERT INTO `condominiums` VALUES (1,101,NULL),(2,502,NULL),(3,601,NULL),(4,602,NULL),(5,701,NULL),(6,702,NULL),(7,801,NULL),(8,802,NULL),(9,901,NULL),(10,902,NULL),(11,1001,NULL),(12,102,NULL),(13,1002,NULL),(14,1101,NULL),(15,1102,NULL),(16,1201,NULL),(17,1202,NULL),(18,1301,NULL),(19,1302,NULL),(20,1401,NULL),(21,1402,NULL),(22,1501,NULL),(23,201,NULL),(24,1502,NULL),(25,1601,NULL),(26,1602,NULL),(27,1701,NULL),(28,1702,NULL),(29,1801,NULL),(30,1802,NULL),(31,1901,NULL),(32,1902,NULL),(33,2001,NULL),(34,202,NULL),(35,2002,NULL),(36,2101,NULL),(37,2102,NULL),(38,2201,NULL),(39,2202,NULL),(40,2301,NULL),(41,2302,NULL),(42,2401,NULL),(43,2402,NULL),(44,2501,NULL),(45,301,NULL),(46,2502,NULL),(47,302,NULL),(48,401,NULL),(49,402,NULL),(50,501,NULL);
/*!40000 ALTER TABLE `condominiums` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `documents`
--

DROP TABLE IF EXISTS `documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `documents` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `DOCUMENT` varchar(40) NOT NULL,
  `ABBREVIATION` varchar(12) NOT NULL,
  `DETAILS` varchar(120) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `documents`
--

LOCK TABLES `documents` WRITE;
/*!40000 ALTER TABLE `documents` DISABLE KEYS */;
INSERT INTO `documents` VALUES (1,'Recibo de Cuota Mensual','RCM','Se refiere al recibo de la cuota mensual del mantenimiento de condominios.');
/*!40000 ALTER TABLE `documents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `genres`
--

DROP TABLE IF EXISTS `genres`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `genres` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `NAME` varchar(10) NOT NULL,
  `ABBREVIATION` varchar(1) NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `genres`
--

LOCK TABLES `genres` WRITE;
/*!40000 ALTER TABLE `genres` DISABLE KEYS */;
INSERT INTO `genres` VALUES (1,'Hombre','H'),(2,'Mujer','M');
/*!40000 ALTER TABLE `genres` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `owners`
--

DROP TABLE IF EXISTS `owners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `owners` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `NAME` varchar(120) NOT NULL,
  `GENRE` int(11) NOT NULL,
  `EMAIL` varchar(120) DEFAULT NULL,
  `STATUS` int(11) NOT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `NAME` (`NAME`),
  KEY `GENRE` (`GENRE`),
  KEY `FK_OWNERS_STATUS` (`STATUS`),
  CONSTRAINT `FK_OWNERS_STATUS` FOREIGN KEY (`STATUS`) REFERENCES `status` (`ID`),
  CONSTRAINT `OWNERS_ibfk_1` FOREIGN KEY (`GENRE`) REFERENCES `genres` (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=151 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `owners`
--

LOCK TABLES `owners` WRITE;
/*!40000 ALTER TABLE `owners` DISABLE KEYS */;
INSERT INTO `owners` VALUES (1,'SERGIO ISAAC MARTINEZ GALEANA',1,'sismaga@anl.com.mx',1),(2,'SALIM KALKACH',1,'skalkach@gmail.com',1),(3,'RODOLFO BASTIDA MARIN',1,'llmartina@hotmail.com',1),(4,'ARMANDO FLORES MARTINEZ',1,'bbinnquist@kswiss.com.mx',1),(5,'MARIO RODRIGUEZ PIÑA',1,'alg@249df.com',1),(6,'FORTUNA AZAR DE SABA',2,'sabaelias59@gmail.com',1),(7,'IVONNE COJAB DE ZONANA',2,'tats0569@gmail.com',1),(8,'ELI GREGO / FRIDA SACAL',1,'fridasacal@yahoo.com.mx',1),(9,'ARTURO OURFALLI',1,'dinorte@yahoo.com.mx',1),(10,'MARCOS PENHOS',1,'joliva@laurence.com.mx',1),(11,'FABIOLA PÉREZ JUÁREZ',2,'',1),(12,'DAVID Y JACOBO  MUSTRI HAMUI',1,'mustridavid@hotmail.com',1),(13,'EMILIO ANAYA AGUILAR',1,'rjacome_dm@hotmail.com',1),(14,'MARCO ANTONIO MORFIN GOMEZ',1,'morfin@usa.com',1),(15,'OLIMPIA MARIA AZUCENA GODINEZ VIVEROS',2,'oliazugv@yahoo.com.mx',1),(16,'ISAAC HUSNY LEVY',1,'veronica.aguirre@politextil.com',1),(17,'DAVID HUSNY LEVY',1,'veronics.aguirre@politextil.com',1),(18,'RUBEN SIMANCAS GATICA',1,'',1),(19,'RAUL SIMANCAS GATICA',1,'raul_simancas@hotmail.com',1),(20,'MARCOS ZAGA / SHEILA ZAGA',1,'sheilazaga@hotmail.com',1),(21,'EMILIA AMKIE MIZRAHI',2,'jatzke@dargenta.com',1),(22,'JOSE ASSA MASRI',1,'joseassa@gmail.com',1),(23,'HMI PUEBLA, S.C.',1,'maruiz@clinicaruiz.com',1),(24,'POLA ZAGA GALANTE',2,'jsaadia@flexico.com.mx',1),(25,'EMILIO MUSTRI MISERASHI',1,'emiliomustri@yahoo.com',1),(26,'LEOPOLDO BERNAL ABARCA',1,'marcopolo388@hotmail.com',1),(27,'SALVADOR JIMENEZ CRUCES',1,'director@salonesclassic.com.mx',1),(28,'CARLOS JAFIF ALFIE',1,'jafif.moises@gmail.com',1),(29,'RAMON CORTINAS DE LA MORA',1,'ramoncortinas@hotmail.com',1),(30,'EDUARDO COHEN',1,'licohen01@yahoo.com.mx',1),(31,'LETICIA ANZARUT DE ZETUNE',2,'zetune18@yahoo.com',1),(32,'GABRIELA DAPHNE TRAD REYES',2,'gabriela-trad@yahoo.com',1),(33,'RICARDO GALLARDO MENDEZ',1,'ricardogallardo@grupopravia.com',1),(34,'DAVID BAROUCH',1,'sbaruj@hotmail.com',1),(35,'JAIME ANZARUT',1,'jaimeanzarut@hotmail.com',1),(37,'JOSE MUSTRI HAMUI',1,'josemustri@hotmail.com',1),(38,'MARIA METTA HANONO',2,'gmaldonado@gim.mx',1),(39,'MOISES ANZARUT CHAINE',1,'manzarut@hotmail.com',1),(40,'JOSE CASTAÑEDA DIAZ',1,'zoracastañeda@hotmail.com',1),(41,'MAURICIO SACAL LEVY',1,'masaly@internext.com.mx',1),(42,'EDGAR / MAYER CHOMER',1,'echomer@bcotimex.com',1),(43,'JOSE LEON MUSTRI',1,'joseleonmustri@gmail.com',1),(44,'JAVIER CASTILLO BASABES',1,'xavicastle64@gmail.com',1),(45,'VERONICA URQUIETA',2,'verourquieta@yahoo.com',1),(46,'HABIB MANN',1,'isratex52@gmail.com',1),(47,'DAVID AGAMI / ELIZA AGAMI',1,'elisagami@gmail.com',1),(48,'JOSE MARIA SALAZAR/SONIA MEDINA',1,'mch@ipesamex.com',1),(49,'ISIDORO MASRI / CELIA LOBATON CHACRA',1,'celia.lobaton@gmail.com',1),(50,'SAMUEL GABAI DAVID',1,'',1),(52,'ABEL JESUS ASTORGA GALVEZ Y MONICA VIANNEY RUIZ MORALES',1,'',1),(53,'TRIGO JAVIER PEREZ DE ANDA / ELIZABETH PEREZ DE ANDA',1,'gavazquez@radiorama.com.mx',1),(54,'ENRIQUE VILLAVICENCIO CASTILLO',1,'acemire@gmail.com',1),(55,'CLAUDIA MARTINEZ',2,'clama691@hotmail.com',1),(56,'JORGE ARMANDO MORA DE LA TORRE',1,'',1),(57,'RICARDO ENCINAS SANCHEZ',1,'encinas_ricardo@yahoo.com.mx',1),(58,'JOSE ANTONIO GARCIA PEDROCHE',1,'joseantoniogp@marja14.mx',1),(59,'ROBERTO VARGAS DEL TORO',1,'roberto.vargas@acerosdeltoro.com',1),(60,'GERARDO PANDAL RUIZ',1,'virgoalma1@hotmail.com',1),(61,'VICTOR GUTIERREZ HEREDIA',1,'tesoreria@mtcenter.com.mx',1),(62,'LORENA PEREZ DE HUESCA',2,'gavazquez@radiorama.com.mx',1),(63,'JAQUELINE PEREZ DE RIHAN',2,'gavazquez@radiorama.com.mx',1),(64,'ANGELA AJURIA GONZALEZ DE SENOSIAN',2,'gelysen@hotmail.com',1),(65,'CONSTRUCCIONES DSCT S.A. DE C.V OSCAR LOANO RICO',1,'veromendoza_98@hotmail.com',1),(66,'JACQUELINE ROJKIND HALPERT',2,'jacky_rojkind@hotmail.com',1),(67,'CARLOS ADOLFO CATELLANOS ULLOA',1,'bcastellanos@vgtours.mx',1),(68,'MANUEL PATRICIO RIVERO SOLARES',1,'mrspedidos@gmail.com',1),(69,'ANTHONY CHAFIC AYOUB JILWAN / VIOLETA JILWAN NEHME',1,'vuvu.ayoub@live.com',1),(70,'KARLA CARBAJAL MENDOZA / JOSE CARLOS CARBAJAL',2,'karla@manufacturascarmen.com.mx',1),(71,'BERNARDO CARBAJAL GARCIA',1,'karla@manufacturascarmen.com.mx',1),(72,'JACQUELINE JIMENEZ LEYVA',2,'jaa-quee@hotmail.com',1),(73,'CARLOS URIARTE / AURORA BELTRAN DE URIARTE',1,'cronic67@hotmail.com',1),(74,'MATILDE LICI BERNAL ROJAS',2,'marianacultura@yahoo.com',1),(75,'MANLIO FAVIO PANO MENDOZA',1,'notaria16@btu.com.mx',1),(76,'MIGUEL ANGEL RUBIO FERNANDEZ',1,'nancy8_87@hotmail.com',1),(77,'JULIO HORACIO LUJAMBIO MORENO',1,'direccion@quimae.com.mx',1),(78,'LUIS ESCUDERO MONTOLTO',1,'lescudero@prodigy.net.mx',1),(79,'ADAN FLORES ZAVALA Y COOPROPIETARIOS',1,'gmoalcantara@hotmail.com',1),(80,'EDUARDO CUE MORAN',1,'isuela@prodigy.net.mx',1),(81,'MARYBEL NEHME JACOBO / TONY GEAITANI',2,'tonymrc@gmail.com',1),(82,'GONZALO FRIAS SAINZ',1,'disamex00@prodigy.net.mx',1),(83,'LINDA JAQUELINE CUEVAS FIGUEROA',2,'martisol84@hotmail.com',1),(84,'GERARDO ALBERTO VENTURA MELENDEZ',1,'joseminaflores@hotmail.com',1),(85,'FRANCISCO JAVIER MERINO ROLDAN',1,'direcciongral@dhapsa.com',1),(86,'MARIA DEL CARMEN GARCIA LOZANO',2,'nemracgarcia@hotmail.com',1),(87,'IVONE FIMBRES',2,'nlch.lumar@hotmail.com',1),(88,'MARIA DEL CARMEN ORTEGA MUÑOZ',2,'macarmenortega56@hotmail.com',1),(89,'TOMAS MIRANDA MOJICA',1,'mysofy88@hotmail.com',1),(90,'JULIAN VENTOSA AGUILERA',1,'mire_her@yahoo.com.mx',1),(91,'JOSE ALEJANDRO RUIZ ARRETCHE',1,'alexrmx@yahoo.com',1),(92,'MARCO ANTONIO BARRERA TAPIA',1,'ximar3@hotmail.com',1),(93,'MARIA DEL CARMEN IBARRA FARIÑA',2,'mnarvaez@sendiba.com.mx',1),(94,'MARIA CRISTINA MUÑOZ RAMIREZ',2,'ardibal@yahoo.com',1),(95,'GREGORIO CARLOS GUTIERREZ LEMUZ',1,'janreyba@gmail.com',1),(96,'RUBEN CONTRERAS REYES',1,'alejandra_torres@grupoexcelencia.mx',1),(97,'NORA MARIA GUADALUPE CAMPILLO / CELESTINO ALONSO',2,'info@alonsoabogados.com.mx',1),(103,'RODOLFO AYALA AYARZAGOITIA',1,'miraldagarza@hotmail.com',1),(104,'ARACELI MONTEMAYOR GONZALEZ',2,'rayalaya@hotmail.com',1),(105,'RAFAEL MARCOS SHABOT',1,'moisesmarcos@gmail.com',1),(106,'NINFA MAYREN BAÑOS',2,'nmayren@hotmail.com',1),(107,'ROSITA DE LA BARRERA CAMACHO',2,'rosamaria1701@gmail.com',1),(108,'ROSA MARIA CAMACHO OLVERA',2,'rosamaria1701@gmail.com',1),(109,'ESTELA PAEZ TREVIÑO',2,'estelapaez@hotmail.com',1),(110,'EDUARDO HADAD ZARUR',1,'eduardo.hadad@taponcorona.com.mx',1),(111,'JOSE LAYON AARON',1,'angyremo@hotmail.com',1),(112,'ANGEL GARCIA SHOBER',1,'claudialavin72@yahoo.com',1),(113,'MARIANA GARCIA MARTINEZ',2,'mgm.mnest@gmail.com',1),(114,'DANIELA RUIZ SALGADO',2,'ruiz.daniela0@gmail.com',1),(115,'PEDRO ERCORECA URIAGUERECA',1,'ercoreca@hotmail.com',1),(116,'ANTONIO TARACENA SOSA / GEORGINA CHAVEZ',1,'ataracena@me.com',1),(117,'MA. EUGENIA SALCEDO SERVIN / CARLOS SANCHEZ',2,'grupo_karsapan@prodigy.net.mx',1),(118,'IRWIN AVIMELECH BENOZILLO',1,'irwinderby@gmail.com',1),(119,'MERCEDES CALVO ELIZUNDIA',2,'mercelizundia@gmail.com',1),(120,'RAYMOND / GISSELLE ZETUNE',1,'rony@american-tshirts.com',1),(121,'INMOBILIARIOS WHATE HOUSE, S.A. DE C.V.',1,'',1),(122,'HILDA DOLORES CASTILLO / TONI MARTIN',2,'tmartink@me.com',1),(123,'RAINER MOHAUPT / HILDA MOHAUPT',1,'r.mohaupt@yahoo.com.au',1),(124,'JOSE ANTONIO QUINTERO NESME / MARISA MONTES',1,'jaqn@me.com',1),(125,'ENRIQUE SADA FERRIZ',1,'cuernavaca2009@hotmail.com',1),(126,'ADRIANA TALAVERA / RAUL DE LA GARZA',2,'adrianatalaveradlg@me.com',1),(127,'RICARDO DIEP / GERARDO PRIMO',1,'gerardoprimo45@gmail.com',1),(128,'IGNACIO CHAVEZ VILLA',1,'rosalindanp@gmail.com',1),(129,'GRUPO KARSAPAN, S.A DE C.V./ KARLO SANCHEZ',1,'mbacamx@yahoo.com',1),(130,'VICTOR CASSAB CHABARATI',1,'olivarezlalo@hotmail.com',1),(131,'LOZAR, S.A.   JESUS Y CAROLINA RAMOS',1,'jesusramosarias@hotmail.com',1),(132,'RUBEN BARADON CAPON',1,'liobaradon@hotmail.com',1),(133,'ESTHER FELIX AVILA / OLIVIA ARAMBUL',2,'oliviaar_226@hotmail.com',1),(134,'ROSARIO AVILA FELIX',2,'oliviaar_226@hotmail.com',1),(135,'LUIS FIMBRE MORENO / IVONNE FIMBRES',1,'nlch.lumar@hotmail.com',1),(136,'MARIO CRISTO / YOLANDA ESTRADA',1,'masecri46@gmail.com',1),(137,'ALMA ROSA COLE SANTILLAN',2,'isaanda23@gmail.com',1),(138,'JOSE GERARDO MURILLO KARAM',1,'distintivosegura@hotmail.com',1),(139,'MIGUEL VIVES',1,'jbonillahdz@gmail.com',1),(140,'RICARDO ASTUDILLO CLAVO',1,'',1),(141,'SOCORRO MENDOZA DE FIMBRES',2,'lucy.diaz@calimax.com.mx',1),(142,'JOSE FIMBRES MORENO',1,'lucy.diaz@calimax.com.mx',1),(143,'MANUEL CANGAS FERNANDEZ',1,'fonsicc@hotmail.com',1),(144,'ALEJANDRO Y LILIA BUSTOS',1,'alebuma51@gmail.com',1),(145,'EVA DUARTE LONDAIZ',2,'edl-012@hotmail.com',1),(146,'RICHARD JAMES IRVINE VERREY',1,'estefania.vazher@hotmail.com',1),(147,'FCA REBECA MACIAS PARRA Y/O MIGUEL ANGEL HERNANDEZ CAMPOS',2,'',1),(148,'KATIA PAOLA MARTINEZ DE CASTRO',2,'katushka.35@gmail.com',1),(149,'ARMANDOS BONILLA / MAYRA MONTERRUBIO',1,'abonilla@gmarbot.com',1),(150,'RODRIGO GUTIERREZ / MALU GRACIDA',1,'qfbgracida@hotmail.com',1);
/*!40000 ALTER TABLE `owners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `owners_condominiums`
--

DROP TABLE IF EXISTS `owners_condominiums`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `owners_condominiums` (
  `OWNER` int(11) NOT NULL,
  `CONDOMINIUM` int(11) NOT NULL,
  `TOWER` int(11) NOT NULL,
  KEY `OWNER` (`OWNER`),
  KEY `FK_OC_TOWER` (`TOWER`),
  KEY `FK_CONDOMINIUMID` (`CONDOMINIUM`),
  CONSTRAINT `FK_CONDOMINIUMID` FOREIGN KEY (`CONDOMINIUM`) REFERENCES `condominiums` (`ID`),
  CONSTRAINT `FK_OC_TOWER` FOREIGN KEY (`TOWER`) REFERENCES `towers` (`NUMBER`),
  CONSTRAINT `OWNERS_CONDOMINIUMS_ibfk_1` FOREIGN KEY (`OWNER`) REFERENCES `owners` (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `owners_condominiums`
--

LOCK TABLES `owners_condominiums` WRITE;
/*!40000 ALTER TABLE `owners_condominiums` DISABLE KEYS */;
INSERT INTO `owners_condominiums` VALUES (1,1,1000),(2,12,1000),(3,23,1000),(4,34,1000),(5,45,1000),(6,47,1000),(7,48,1000),(8,49,1000),(9,50,1000),(9,2,1000),(50,3,1000),(11,4,1000),(12,5,1000),(13,6,1000),(14,7,1000),(15,8,1000),(16,9,1000),(17,10,1000),(18,11,1000),(19,13,1000),(20,14,1000),(21,15,1000),(22,16,1000),(23,17,1000),(24,18,1000),(25,19,1000),(26,20,1000),(27,21,1000),(28,22,1000),(29,24,1000),(30,25,1000),(31,26,1000),(32,27,1000),(33,28,1000),(34,29,1000),(35,30,1000),(2,31,1000),(37,32,1000),(38,33,1000),(39,35,1000),(40,36,1000),(41,37,1000),(52,38,1000),(43,39,1000),(44,40,1000),(45,41,1000),(46,42,1000),(47,43,1000),(48,44,1000),(49,46,1000),(53,1,2000),(53,12,2000),(54,23,2000),(55,34,2000),(56,45,2000),(57,47,2000),(58,48,2000),(59,49,2000),(60,50,2000),(61,2,2000),(62,3,2000),(63,4,2000),(64,5,2000),(65,6,2000),(66,7,2000),(67,8,2000),(68,9,2000),(69,10,2000),(70,11,2000),(71,13,2000),(72,14,2000),(73,15,2000),(74,16,2000),(75,17,2000),(76,18,2000),(76,19,2000),(77,20,2000),(77,21,2000),(78,22,2000),(79,24,2000),(80,25,2000),(81,26,2000),(82,27,2000),(83,29,2000),(84,30,2000),(85,31,2000),(86,33,2000),(87,35,2000),(88,36,2000),(89,37,2000),(90,38,2000),(91,39,2000),(92,40,2000),(93,41,2000),(94,42,2000),(95,43,2000),(96,44,2000),(97,46,2000),(82,28,2000),(85,32,2000),(103,1,3000),(104,12,3000),(105,23,3000),(106,34,3000),(107,45,3000),(108,47,3000),(109,48,3000),(110,49,3000),(111,50,3000),(112,2,3000),(113,3,3000),(114,4,3000),(115,5,3000),(116,6,3000),(117,7,3000),(118,8,3000),(119,9,3000),(119,10,3000),(120,11,3000),(121,13,3000),(122,14,3000),(123,15,3000),(124,16,3000),(124,17,3000),(125,18,3000),(126,19,3000),(127,20,3000),(128,21,3000),(129,22,3000),(130,24,3000),(131,25,3000),(132,26,3000),(133,27,3000),(134,28,3000),(135,29,3000),(136,30,3000),(137,31,3000),(138,32,3000),(139,33,3000),(140,35,3000),(141,36,3000),(142,37,3000),(143,38,3000),(144,39,3000),(145,40,3000),(146,41,3000),(147,42,3000),(148,43,3000),(149,44,3000),(150,46,3000);
/*!40000 ALTER TABLE `owners_condominiums` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_methods`
--

DROP TABLE IF EXISTS `payment_methods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payment_methods` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `METHOD` varchar(50) NOT NULL,
  `DETAILS` varchar(120) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_methods`
--

LOCK TABLES `payment_methods` WRITE;
/*!40000 ALTER TABLE `payment_methods` DISABLE KEYS */;
INSERT INTO `payment_methods` VALUES (1,'Efectivo','Cuando el pago es en efectivo'),(2,'Transferencia','Cuando se realiza una transferencia');
/*!40000 ALTER TABLE `payment_methods` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `status`
--

DROP TABLE IF EXISTS `status`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `status` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `NAME` varchar(20) NOT NULL,
  `DETAILS` varchar(60) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `status`
--

LOCK TABLES `status` WRITE;
/*!40000 ALTER TABLE `status` DISABLE KEYS */;
INSERT INTO `status` VALUES (1,'Activo',NULL);
/*!40000 ALTER TABLE `status` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testtransaction`
--

DROP TABLE IF EXISTS `testtransaction`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `testtransaction` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(20) CHARACTER SET utf8 NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testtransaction`
--

LOCK TABLES `testtransaction` WRITE;
/*!40000 ALTER TABLE `testtransaction` DISABLE KEYS */;
/*!40000 ALTER TABLE `testtransaction` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `towers`
--

DROP TABLE IF EXISTS `towers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `towers` (
  `NUMBER` int(11) NOT NULL AUTO_INCREMENT,
  `DESCRIPTION` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`NUMBER`)
) ENGINE=InnoDB AUTO_INCREMENT=3001 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `towers`
--

LOCK TABLES `towers` WRITE;
/*!40000 ALTER TABLE `towers` DISABLE KEYS */;
INSERT INTO `towers` VALUES (1000,'TORRE 1000 CV'),(2000,'TORRE 2000 CV'),(3000,'TORRE 3000 CV');
/*!40000 ALTER TABLE `towers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transaction_types`
--

DROP TABLE IF EXISTS `transaction_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `transaction_types` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `TRANSACTION_NAME` varchar(40) NOT NULL,
  `DETAILS` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transaction_types`
--

LOCK TABLES `transaction_types` WRITE;
/*!40000 ALTER TABLE `transaction_types` DISABLE KEYS */;
INSERT INTO `transaction_types` VALUES (1,'ABONO','Movimiento que hace referencia a un abono de un propietario'),(2,'DEUDA','Movimiento que hace referencia a la deuda de un propietario');
/*!40000 ALTER TABLE `transaction_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transactions`
--

DROP TABLE IF EXISTS `transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `transactions` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `TYPE` int(11) NOT NULL,
  `OWNER` int(11) NOT NULL,
  `CONCEPT` varchar(120) NOT NULL,
  `DATE` date NOT NULL,
  `TIME` time NOT NULL,
  `AMOUNT` double NOT NULL,
  `BANK_ACCOUNT` int(11) DEFAULT NULL,
  `OBSERVATIONS` varchar(150) DEFAULT NULL,
  `payment_method` int(11) DEFAULT NULL,
  `CHARGE` double DEFAULT '0',
  `DISCOUNT` double DEFAULT '0',
  `DOCUMENT_TYPE` int(11) DEFAULT NULL,
  `APPLIED_DATE` date DEFAULT NULL,
  `LIMIT_DATE` date DEFAULT NULL,
  `installments` int(11) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `TYPE` (`TYPE`),
  KEY `OWNER` (`OWNER`),
  KEY `BANK_ACCOUNT` (`BANK_ACCOUNT`),
  KEY `PAYMENT_METHOD` (`payment_method`),
  KEY `TRANSACTIONS_ibfk_5` (`DOCUMENT_TYPE`),
  CONSTRAINT `TRANSACTIONS_ibfk_1` FOREIGN KEY (`TYPE`) REFERENCES `transaction_types` (`ID`),
  CONSTRAINT `TRANSACTIONS_ibfk_2` FOREIGN KEY (`OWNER`) REFERENCES `owners` (`ID`),
  CONSTRAINT `TRANSACTIONS_ibfk_3` FOREIGN KEY (`BANK_ACCOUNT`) REFERENCES `bank_accounts` (`ID`),
  CONSTRAINT `TRANSACTIONS_ibfk_4` FOREIGN KEY (`PAYMENT_METHOD`) REFERENCES `payment_methods` (`ID`),
  CONSTRAINT `TRANSACTIONS_ibfk_5` FOREIGN KEY (`DOCUMENT_TYPE`) REFERENCES `documents` (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transactions`
--

LOCK TABLES `transactions` WRITE;
/*!40000 ALTER TABLE `transactions` DISABLE KEYS */;
/*!40000 ALTER TABLE `transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `userprofiles`
--

DROP TABLE IF EXISTS `userprofiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `userprofiles` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `PROFILE` varchar(20) NOT NULL,
  `DETAILS` varchar(120) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `userprofiles`
--

LOCK TABLES `userprofiles` WRITE;
/*!40000 ALTER TABLE `userprofiles` DISABLE KEYS */;
INSERT INTO `userprofiles` VALUES (1,'Admin','Administrador de sistema');
/*!40000 ALTER TABLE `userprofiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `USERNAME` varchar(15) NOT NULL,
  `PASSWORD` varchar(10) NOT NULL,
  `REALNAME` varchar(120) DEFAULT NULL,
  `USERTYPE` int(11) NOT NULL,
  `STATUS` int(11) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `USERNAME` (`USERNAME`),
  KEY `STATUS` (`STATUS`),
  KEY `USERTYPE` (`USERTYPE`),
  CONSTRAINT `USERS_ibfk_1` FOREIGN KEY (`STATUS`) REFERENCES `status` (`ID`),
  CONSTRAINT `USERS_ibfk_2` FOREIGN KEY (`USERTYPE`) REFERENCES `userprofiles` (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin','CVAdmin123','Administrador del Sistema',1,1),(2,'Another','123','Administrador del Sistema',1,1);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'cvbd'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-10-13  9:21:18
