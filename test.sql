-- phpMyAdmin SQL Dump
-- version 4.0.4.2
-- http://www.phpmyadmin.net
--
-- Máquina: localhost
-- Data de Criação: 27-Fev-2026 às 14:31
-- Versão do servidor: 5.6.13
-- versão do PHP: 5.4.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Base de Dados: `test`
--
CREATE DATABASE IF NOT EXISTS `test` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `test`;

-- --------------------------------------------------------

--
-- Estrutura da tabela `tb_users`
--

CREATE TABLE IF NOT EXISTS `tb_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nm_user` varchar(100) NOT NULL,
  `ds_email` varchar(50) NOT NULL,
  `nm_cargo` varchar(10) NOT NULL,
  `nm_curso` varchar(10) DEFAULT NULL,
  `nm_materia` varchar(10) DEFAULT NULL,
  `ds_entrada` varchar(10) NOT NULL,
  `dt_entrada` varchar(10) DEFAULT NULL,
  `ds_saida` varchar(10) NOT NULL,
  `dt_saida` varchar(10) DEFAULT NULL,
  `ds_obs` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=48 ;

--
-- Extraindo dados da tabela `tb_users`
--

INSERT INTO `tb_users` (`id`, `nm_user`, `ds_email`, `nm_cargo`, `nm_curso`, `nm_materia`, `ds_entrada`, `dt_entrada`, `ds_saida`, `dt_saida`, `ds_obs`) VALUES
(47, 'User Teste', 'Conta@teste', 'Professor', NULL, 'Medio', 'Data', '2026-02-25', 'Incerto', NULL, 'ComentÃ¡rio legal');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
