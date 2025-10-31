/*
SQLyog Ultimate v12.09 (64 bit)
MySQL - 10.3.16-MariaDB 
*********************************************************************
*/
/*!40101 SET NAMES utf8 */;

create table `tbtpemakaia` (
	`id` int (11),
	`toolid` int (11),
	`empid` varchar (150),
	`divisionid` varchar (150),
	`deptid` varchar (150),
	`positionid` varchar (150),
	`category` varchar (150),
	`date_pemakai` date ,
	`updated` datetime ,
	`username` varchar (150)
); 
