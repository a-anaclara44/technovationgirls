

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";



--
-- Estrutura para tabela `crianca`
--

CREATE TABLE `crianca` (
  `id` int(11) NOT NULL,
  `NomeC` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Serie` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Escola` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `crianca`
--

INSERT INTO `crianca` (`id`, `NomeC`, `Serie`, `Escola`) VALUES
(1, 'Crianca', '8º ano', 'IFSPGRU'),
(2, 'Crianca2', '8º ano', 'IFSPGRU'),
(3, 'crianca4', '7º ano', 'IFSPGRU'),
(4, 'crianca4', '7º ano', 'IFSPGRU'),
(5, 'Crianca2', '8º ano', 'IFSPGRU'),
(6, 'Crianca', '9º ano', 'IFSPGRU'),
(7, 'Crianca2', '8º ano', 'IFSPGRU'),
(8, 'Crianca2', '8º ano', 'IFSPGRU'),
(9, 'Crianca2', '9º ano', 'IFSP'),
(10, 'Crianca2', '8º ano', 'IFSPGRU');


--
-- Estrutura para tabela `motorista`
--

CREATE TABLE `motorista` (
  `idmotorista` int(11) NOT NULL,
  `NomeM` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `CPFM` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `TelefoneM` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `RegiãoM` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `EscolasM` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Modelo` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Cor` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Placa` varchar(45) COLLATE utf8mb4_unicode_ci NOT NULL,
  `CNH` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `SenhaM` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `motorista`
--

INSERT INTO `motorista` (`idmotorista`, `NomeM`, `CPFM`, `TelefoneM`, `RegiãoM`, `EscolasM`, `Modelo`, `Cor`, `Placa`, `CNH`, `SenhaM`) VALUES
(1, 'Arnaldo', '11122456789', '1234252677890', 'Guarujá', 'ifspgru', 'Fiat ', 'vermelho', '1234567890', '1234567890000', '$2y$10$.sOUnDy6u3JIE.XryCPPT.Bm2.oey8Zv9pB6BQJ.maxz1cLvzb..G'),
(2, 'Anna', '11122456789', '1234252677890', 'sudeste', 'Colégio Objetivo', 'Fiat ', 'vermelho', '1234567890', '1234567890000', '$2y$10$8DtYVNaUtAcf3Aej9yIex.mI3d3QmLpzrDpLnCcscL7KhaAbUNS2u'),
(3, 'motorista1', '11122456789', '1234252677890', 'sul', 'Colégio Premier', 'Fiat ', 'preto', '1234567890', '1234567890000', '$2y$10$uBqzHmrLH02cjWIZaumvx.KA.qZIttEkiZjrlU8UWIHTdgFUyROLq'),
(4, 'Anna', '11122456789', '1234252677890', 'sudeste', 'Escola Carioca', 'Fiat ', 'preto', '1234567890', '1234567890000', '$2y$10$0NRpkA1La9PWhDmtgd9DRu50fTNej5tMv2.gHRF1/YCDm0ZJ4JBD6'),
(5, 'Anna', '49709363824', '1234252677890', 'sudeste', 'Colégio Objetivo', 'Fiat ', 'preto', '1234567890', '1234567890000', '$2y$10$1z0c0y0JCJuIkQiXGwnji.yFAqweFrE0JRiGo6vtH351WO2wKXTYa'),
(6, 'amanda', '11122456789', '1234252677890', 'sul', 'Colégio dos Santos Anjos', 'Fiat ', 'preto', '1234567890', '1234567890000', '$2y$10$gEHXcb6y2bjxob0C903TlOn9p5XaiXu4WTUqHKb.mlFnAHmyQEfqK');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarioum`
--

CREATE TABLE `usuarioum` (
  `id` int(11) NOT NULL,
  `Nome` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `CPF` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Email` varchar(45) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Senha` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `usuarioum`
--

INSERT INTO `usuarioum` (`id`, `Nome`, `CPF`, `Email`, `Senha`) VALUES
(1, 'Amanda da Cruz Matos', '49709363824', 'amanda@gmail.com', ''),
(2, 'Anna Clara', '12345678900', 'anna@gmail.com', ''),
(3, 'Anna', '12345678911', 'anna@gmail.com', ''),
(4, 'Amanda da Cruz Matos', '49709363824', 'anna@gmail.com', ''),
(5, 'Amanda da Cruz Matos', '12345678911', 'anna@gmail.com', ''),
(6, 'Amanda da Cruz Matos', '49709363824', 'anna@gmail.com', ''),
(7, 'Amanda da Cruz Matos', '49709363824', 'anna@gmail.com', ''),
(8, 'Amanda da Cruz Matos', '49709363824', 'amandadacruzmatos@gmail.com', ''),
(9, 'Amanda da Cruz Matos', '12345678900', 'anna@gmail.com', ''),
(10, 'Amanda da Cruz Matos', '49709363824', 'anna@gmail.com', ''),
(11, 'Amanda da Cruz Matos', '49709363824', 'anna@gmail.com', ''),
(12, 'Amanda da Cruz Matos', '49709363824', 'anna@gmail.com', '123456'),
(13, 'Anna Clara', '49709363824', 'amanda@gmail.com', '$2y$10$sMV.ScZ7TT4mYn76T1uY9uGlX.tU/r/fO51vgDCj1IsbM11HtZQNS'),
(14, 'Amanda da Cruz Matos', '12378399112', 'anna@gmail.com', '$2y$10$2DT4bZkNvEo0SC.Rb6b5rOoqS0MznN138cXdqN2LSeQH0MFjgM.BC'),
(15, 'Amanda da Cruz Matos', '49709363824', 'anna@gmail.com', '$2y$10$k3Ut8AwdH0wTP0idIx5BOe/Vi3JkTL/B1GbRz3P8MqfXpxfJmiW8m'),
(16, 'Amanda da Cruz Matos', '49709363824', 'anna@gmail.com', '$2y$10$pLNWE0wTB2ckKpSnRR3rfeRodrrSYnd0Suzb4XLevYE3wfAiAEJIi');


--

--
-- Índices de tabela `crianca`
--
ALTER TABLE `crianca`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `motorista`
--
ALTER TABLE `motorista`
  ADD PRIMARY KEY (`idmotorista`);

--
-- Índices de tabela `usuarioum`
--
ALTER TABLE `usuarioum`
  ADD PRIMARY KEY (`id`);

--
--
ALTER TABLE `crianca`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;


--
ALTER TABLE `motorista`
  MODIFY `idmotorista` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;


--
ALTER TABLE `usuarioum`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;
