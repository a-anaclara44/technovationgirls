<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include_once('conexao.php');

if ($_SERVER['REQUEST_METHOD'] =='POST' && isset($_POST['cadastrar_geral'])) {
    $cpfe = $_POST['cpfe'];
    $senhae = $_POST['senhae'];

    if (empty($cpfe) || empty($senhae)) {
        echo "<script>alert('Preencha todos os campos');</script>";
    } else {
        $cpfe = mysqli_real_escape_string($conexao, $cpfe);
        
        $sql_u = "SELECT CPF, Senha FROM usuarioum WHERE CPF = '$cpfe'";
        $res_u = mysqli_query($conexao, $sql_u);

        if (mysqli_num_rows($res_u) > 0) {
            $usuario = mysqli_fetch_assoc($res_u);
            if (password_verify($senhae, $usuario['Senha'])) {
                $_SESSION['usuario_cpf'] = $usuario['CPF'];
                echo "<script>alert('Bem vindo!'); window.location='?page=home';</script>";
                exit();
            }
        } 
        $sql_m = "SELECT CPFM, SenhaM FROM motorista WHERE CPFM = '$cpfe'";
        $res_m = mysqli_query($conexao, $sql_m);

        if (mysqli_num_rows($res_m) > 0) {
            $motorista = mysqli_fetch_assoc($res_m);
            if (password_verify($senhae, $motorista['SenhaM'])) {
                $_SESSION['motorista_cpf'] = $motorista['CPFM'];
                echo "<script>alert('Bem vindo!'); window.location='?page=home_motorista';</script>";
                exit();
            }
        }
        echo "<script>alert('Login e/ou senha incorretos');</script>";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cadastrar_responsavel'])) {
    $nome = $_POST['nome'];
    $cpf = $_POST['cpf'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    
    if (empty($nome) || empty($cpf) || empty($email)) {
        echo"Todos os campos são obrigatórios";
    } elseif (!preg_match('/^\d{11}$/', $cpf)) {
        echo"CPF inválido. Deve conter 11 dígitos";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo"Email inválido";
    } else {
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $result = mysqli_query($conexao, "INSERT INTO usuarioum (Nome, CPF, Email, Senha) VALUES ('$nome', '$cpf', '$email', '$hash')");
        
        if($result) {
            echo "<script>alert('Cadastro realizado com sucesso!'); window.location='?page=crianca';</script>";
            exit();
        } else {
            echo "Erro MySQL: " . mysqli_error($conexao) ;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['proximo'])) {
    $_SESSION['motorista'] = [
        'nomem' => $_POST['nomem'],
        'cpfm' => $_POST['cpfm'],
        'telefonem' => $_POST['telefonem'],
        'regiaom' => $_POST['regiaom'],
        'escolam' => isset($_POST['escolas']) ? implode(", ", $_POST['escolas']) : '',
        'senham' => $_POST['senham']
    ];
    
    header("Location: ?page=veiculo");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cadastrar_motorista'])) {
    $nomem = $_SESSION['motorista']['nomem'];
    $cpfm = $_SESSION['motorista']['cpfm'];
    $telefonem = $_SESSION['motorista']['telefonem'];
    $regiaom = $_SESSION['motorista']['regiaom'];
    $escolam = $_SESSION['motorista']['escolam'];
    $senham = $_SESSION['motorista']['senham'];
    
    $modelo = $_POST['modelo'];
    $cor = $_POST['cor'];
    $placa = $_POST['placa'];
    $cnh = $_POST['cnh'];
    
    if (!empty($nomem) && !empty($cpfm) && !empty($senham)) {
        $hash = password_hash($senham, PASSWORD_DEFAULT);
        $result = mysqli_query($conexao, "INSERT INTO motorista (NomeM, CPFM, TelefoneM, RegiãoM, EscolasM, Modelo, Cor, Placa, CNH, SenhaM) VALUES ('$nomem', '$cpfm', '$telefonem', '$regiaom', '$escolam', '$modelo', '$cor', '$placa', '$cnh', '$hash')");
        
        if($result) {
            unset($_SESSION['motorista']);
            echo "<script>alert('Motorista cadastrado com sucesso!'); window.location='?page=home_motorista';</script>";
            exit();
        } else {
            echo "Erro MySQL: " . mysqli_error($conexao);
        }
    }
}

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cadastrar_crianca'])) {
    $nomec = mysqli_real_escape_string($conexao, $_POST['nomec']);
    $serie = mysqli_real_escape_string($conexao, $_POST['serie']); 
    $escola = mysqli_real_escape_string($conexao, $_POST['escola']); 

    if (empty($nomec)|| empty($serie) || empty($escola)) {
        echo "<script>alert('Preencha todos os campos da criança');</script>";
    } else {
        $result = mysqli_query($conexao, "INSERT INTO crianca(NomeC, Serie, Escola) VALUES ('$nomec', '$serie', '$escola')");
        if($result) {
            echo "<script>alert('Cadastro finalizado!'); window.location='?page=home';</script>";
            exit();
        }
    }
}


$page = isset($_GET['page']) ? $_GET['page'] : 'inicio';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>VanVerso - App</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body>

<div class="celular">

    <?php if ($page == 'inicio'):
        ?>
        <div class="fundo">
            <h1 style="font-family: arial">VanVerso</h1>
        </div>
        <div class="tela">
            <img src="imagens/img1.jpeg" class="img1" alt="Snoppy em uma perua">
            <p style="font-weight: bold;" >Levando seu filho para o próximo nível!</p>
            <a href="?page=login" class="cadastrar">Entrar</a>
        </div>
        

    <?php elseif ($page == 'login'): ?>

            <div class="fundo">
                <h2 style="color: white;">VanVerso</h2>
            </div>
            <div class="tela">
                <form method="post" action="">
                <div class="formulario"><input type="text" name="cpfe" placeholder="CPF:"></div>
                <div class="formulario"><input type="password" name="senhae" placeholder="Senha:"></div>
                
                
                <button type="submit" name="cadastrar_geral" class="cadastrar">Login</button>
                
                <p>Ou</p>

                <a href="?page=perfis" class="entreaqui">Ainda não tem conta? Entre aqui</a>
                </form>
            </div>

    <?php elseif ($page == 'perfis'): ?>
        
            <div class="fundo2">
                <h3 style="font-size: 20px;">VanVerso</h3>
                <p>Sua jornada começa aqui!</p>
            </div>
            <div class="selecaotela">
            <div class="selecao">
               <a href="?page=motorista">
                <div class="perfis">
                   <img src="imagens/volante.png" alt="motorista icone" style="width: 50px;">
                   <span class="descricao" >Sou motorista</span>
                </div>
               </a>
               <a href="?page=responsavel">
                <div class="perfis">
                    <img src="imagens/responsavel.png" alt=" responsavel icone" style="width: 50px;">
                    <span class="descricao">Sou responsável</span>
                </div>
                </a>
            </div>

            
        

    <?php elseif ($page == 'motorista'): ?>
      <div class="principal">
        <div class="fundo3">
           <h2>Motorista</h2>
        </div>

        <div class="tela2">
            <form method="post" action="">
            <div class="content">
                <input type="text" name="nomem" placeholder="Nome:">
                <input type="text" name="cpfm" placeholder="CPF:">
                <input type="tel" name="telefonem" placeholder="(99) 99999-9999">
                <input type="password" name="senham" placeholder="Senha:">

                <div class="cadastro">
                    <div class="caixas">
                        <label>Região:</label>
                        <select name="regiaom" id="regiao" onchange="atualizar('estado')">
                            <option value="">Selecione...</option>
                            <option value="sudeste">Sudeste</option>
                            <option value="sul">Sul</option>
                        </select>
                    </div>

                    <div class="caixas">
                        <label>Estado:</label>
                        <select id="estado" onchange="atualizar('cidade')" disabled>
                            <option value="">Selecione...</option>
                        </select>
                    </div>

                    <div class="caixas">
                        <label>Cidade:</label>
                        <select id="cidade" onchange="atualizar('escola')" disabled>
                            <option value="">Selecione...</option>
                        </select>
                    </div>

                    <label class="escolas">Escolas Disponíveis:</label>
                    <div id="container-escolas" class="containerescolas">
                        <small style="color: #081B2C;">Selecione uma cidade primeiro...</small>
                    </div>

                    <div class="acoes">
                    <button type="submit" name="proximo" class="botaoproximo">Próximo</button>
                    </div>
                </div>
            </div>
            </form>
        </div>



    <?php elseif ($page == 'veiculo'): ?>
        
            <div class="fundo3">
               <h1>Sobre o Veiculo</h1>
            </div>

        <div class="content2">    
            <div id="veiculo">
                <form method="post" action="">
                <div class="sobre" ><input type="text" name="modelo" placeholder="Modelo:"></div>
                <div class="sobre" ><input type="text" name="cor" placeholder="Cor:"></div>
                <div class="sobre" ><input type="text" name="placa" placeholder="Placa:"></div>
                <div class="sobre"><input type="text"  name="cnh" placeholder="CNH:"></div>
                <div class="termos">
                    <label>
                      <input type="checkbox" name="opcao1" value="1" class="check" required>Li e Aceito os <a href="index.html"> Termos de Responsabilidade</a>
                    </label>

                </div>
                <button type="submit" name="cadastrar_motorista" class="cadastrar">Cadastrar</button>
                </div>
                </form>
            </div>

        <?php elseif ($page == 'responsavel'): ?>
        <div class="fundo3">
            <h2>Responsável</h2>
        </div>
        <div id="content3">
            <form method="post" action="">
            <div class="responsavel">
                <div class="sobre"><input type="text" name="nome" placeholder="Nome:"></div>
                <div class="sobre"><input type="text" name="cpf" placeholder="CPF:"></div>
                <div class="sobre"><input type="text" name="email" placeholder="Email:"></div>
                <div class="sobre"><input type="text" name="senha" placeholder="Senha:"></div>
                <button type="submit" name="cadastrar_responsavel" class="cadastrar">Cadastrar</button>
            </div>
            </form>
        </div>

    <?php elseif ($page == 'crianca'): ?>
        <div class="fundo3">
            <h2>Criança</h2>
        </div>
        <div id="content3">
            <div class="crianca">
                <form method="post" action="">
                  <div class="sobre"><input type="text" name="nomec" placeholder="Nome:"></div>
                  <div class="sobre"><input type="text" name="serie" placeholder="Série:"></div>
                  <div class="sobre"><input type="text" name="escola" placeholder="Escola:"></div>

                <label>
                    <input type="checkbox" name="opcao1" value="1" class="check" required>Li e Aceito os <a href="index.html"> Termos de Responsabilidade</a>
                </label> 
                <button type="submit" name="cadastrar_crianca" class="cadastrar">Cadastrar</button>
            </form>
            </div>
        </div>
    

    <?php elseif ($page == 'home'): ?>
        <div id="side-menu" class="menulateral">
            <a href="javascript:void(0)" class="fechar" onclick="toggleMenu()">×</a>
            <a href=#>Configurações</a>
            <a href="#">Minhas Viagens</a>
            <a href="#">Perfil</a>
            <a href="#">Meu filho</a>
            <a href="?page=inicio">Sair</a>
        </div>

        <div class="fundo4" style="background-color: var(--azul-escuro);"> <div class="menu-icon" onclick="toggleMenu()">
                <div></div><div></div><div></div>
            </div>
            <h3>Olá, usuário!</h3>
        </div>
    
        <div id="containerhome">
            <div class="barra">
                <span>Próxima van em: <strong>5 min</strong></span>
            </div>

            <div id="map"></div> 

            <div class="viagens-grid">
                <div class="cardshome" onclick="iniciarMapa()">
                    <span class="icon">📍</span>
                    <span class="label">Rastrear</span>
                </div>
                <div class="cardshome">
                    <span class="icon">🚌</span>
                    <span class="label">Motoristas</span>
                </div>
                <div class="cardshome">
                    <span class="icon">💳</span>
                    <span class="label">Pagamento</span>
                </div>
                <div class="cardshome">
                    <span class="icon">👤</span>
                    <span class="label">Perfil</span>
                </div>
            </div>
        </div>


  
    <?php elseif ($page == 'home_motorista'): ?>
        <div id="side-menu" class="menulateral">
            <a href="javascript:void(0)" class="fechar" onclick="toggleMenu()">×</a>
            <a href="?page=home_motorista">Painel de Controle</a>
            <a href="#">Minha Van</a>
            <a href="#">Lista de Alunos</a>
            <a href="#">Relatório Mensal</a>
            <a href="?page=inicio">Sair</a>
        </div>

        <div class="fundo4" style="background-color: var(--azul-escuro);"> <div class="menu-icon" onclick="toggleMenu()">
                <div></div><div></div><div></div>
            </div>
            <h3 style="color: var(--bege);">Painel do Motorista</h3>
        </div>
        
        <div id="containerhome">
            <div class="status-barra-motorista">
                <span id="txt-rota">Rota não iniciada</span>
                <button class="rota" id="btn-toggle-rota" onclick="gerenciarRota()">Iniciar Rota</button>
            </div>

            <div id="map"></div> 

            <div class="viagens-grid">
                <div class="cardshome">
                    <span class="icon">👥</span>
                    <span class="label">Alunos</span>
                    <small>18 presentes</small>
                </div>
                <div class="cardshome">
                    <span class="icon">📅</span>
                    <span class="label">Agenda</span>
                </div>
                <div class="cardshome">
                    <span class="icon">💰</span>
                    <span class="label">Ganhos</span>
                </div>
                <div class="cardshome">
                    <span class="icon">🛠️</span>
                    <span class="label">Manutenção</span>
                </div>
            </div>
        </div>


    <?php endif; ?>
</div>


<script>

    /*seleção de estdo cidade e regiao*/
            const baseDados = {
                "sudeste": {
                    "São Paulo": {
                        "São Paulo (Capital)": ["Escola A", "Escola B", "Colégio Objetivo", "Escola Estadual X"],
                        "Campinas": ["Escola Campineira 1", "Liceu Campinas", "Escola Técnica"]
                    },
                    "Rio de Janeiro": {
                        "Rio de Janeiro (Capital)": ["Escola Carioca", "Colégio Militar RJ", "Escola da Barra"],
                        "Niteroi": ["Colégio São José", "Colégio Niteroi", "La Salle Abel - Unidade Niterói"]
                    }, // Adicionada vírgula aqui
                    "Minas Gerais": {
                        "Belo Horizonte": ["Coleguium Ouro Preto Integral", "EABH", "Escola Estadual Pedro II"],
                        "Uberlandia": ["Colégio São Paschoall", "Colégio Batista Mineiro", "Colégio Adventista"]
                    }, // Adicionada vírgula aqui
                    "Espirito Santo": {
                        "Vitória": ["Centro de Ensino Charles Darwin", "Escola São Domingos", "Colégio Salesiano"],
                        "Viana": ["EMEF Dr. Arcílio Tononi", "Centro Educacional Dr. José Pereira Gomes", "APAE Viana"]
                    }
                },
                "sul": {
                    "Paraná": {
                        "Curitiba": ["Colégio Positivo", "Escola Curitibana", "Instituto de Educação"],
                        "Londrina": ["Colégio Premier", "Colégio Estadual Newton Guimarães","Colégio Estadual Barão do Rio Branco"]
                    },
                    "Santa Catarina": {
                        "Florianópolis":["Colégio Catarinense", "Colégio Santo Antônio Floripa", "Colégio Geração"],
                        "Joinville":["Colégio dos Santos Anjos", "Colégio Conexão Joinville", "Colégio Legado Joinville"]
                    },
                    "Rio Grande do Sul":{
                        "Porto Alegre":["Colégio Tiradentes da Brigada Militar","Eeef Professora Marina Martins De Souza", "Ete Irmão Pedro"],
                        "Caxias do Sul":["Colégio Estadual Imigrante", "Escola Estadual de Ensino Médio Melvin Jones", "Escola Estadual de Ensino Médio Evaristo de Antoni"]

                    }
                }
            };

            function atualizar(nivel) {
                const regiao = document.getElementById("regiao").value;
                const estado = document.getElementById("estado");
                const cidade = document.getElementById("cidade");
                const containerEscolas = document.getElementById("container-escolas");

                if (nivel === 'estado') {
                    resetarSelect(estado, "Selecione o Estado");
                    resetarSelect(cidade, "Selecione a Cidade");
                    containerEscolas.innerHTML = '<small style="color: #000000;">Selecione uma cidade primeiro...</small>';
                    
                    if (regiao && baseDados[regiao]) {
                        popularSelect(estado, Object.keys(baseDados[regiao]));
                        estado.disabled = false;
                    }
                } 
                
                else if (nivel === 'cidade') {
                    resetarSelect(cidade, "Selecione a Cidade");
                    containerEscolas.innerHTML = '<small style="color: #000000;">Selecione uma cidade primeiro...</small>';
                    
                    if (estado.value && baseDados[regiao][estado.value]) {
                        popularSelect(cidade, Object.keys(baseDados[regiao][estado.value]));
                        cidade.disabled = false;
                    }
                } 
                
                else if (nivel === 'escola') {
                    containerEscolas.innerHTML = ''; 
                    
                    if (cidade.value && baseDados[regiao][estado.value][cidade.value]) {
                        const escolas = baseDados[regiao][estado.value][cidade.value];
                        escolas.forEach(esc => {
                            const div = document.createElement("div");
                            div.style.display = "block"; // Garante que fiquem um abaixo do outro
                            div.innerHTML = `<label><input type="checkbox" name="escolas[]" value="${esc}"> ${esc}</label>`;
                            containerEscolas.appendChild(div);
                        });
                    }
                }
            }

            function popularSelect(selectElement, itens) {
                itens.forEach(item => {
                    let opt = document.createElement("option");
                    opt.value = item;
                    opt.innerHTML = item;
                    selectElement.appendChild(opt);
                });
            }

            function resetarSelect(selectElement, texto) {
                selectElement.innerHTML = `<option value="">${texto}</option>`;
                selectElement.disabled = true;
            }
            

    /*mapa*/


        let map; 

            function iniciarMapa() {
                const mapDiv = document.getElementById('map');
                
                if (!map) {
                    map = L.map('map').setView([-23.5505, -46.6333], 13);
                L.tileLayer('https://maps.wikimedia.org/osm-intl/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                    lang: 'pt' 
                }).addTo(map);
                }

                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition((position) => {
                        const { latitude, longitude } = position.coords;
                        map.setView([latitude, longitude], 15);

                        L.marker([latitude, longitude]).addTo(map)
                            .bindPopup('<b>Você está aqui</b>')
                            .openPopup();
                        
                        L.marker([latitude + 0.002, longitude + 0.002]).addTo(map)
                            .bindPopup('Van VanVerso - 5 min');
                        
                        map.invalidateSize();
                    }, () => {
                        alert("Erro ao obter localização. Verifique as permissões do navegador.");
                    });
                }
                
                mapDiv.scrollIntoView({ behavior: 'smooth' });
            }



    /*menu*/

        function toggleMenu() {
            const menu = document.getElementById("side-menu");
            if (menu.style.width === "250px") {
                menu.style.width = "0";
            } else {
                menu.style.width = "250px";
            }
        }

    
    /*rota do motorista*/

        let rotaAtiva = false;

            function gerenciarRota() {
                const btn = document.getElementById('btn-toggle-rota');
                const txt = document.getElementById('txt-rota');
                
                if (!rotaAtiva) {
                    rotaAtiva = true;
                    btn.innerText = "Finalizar Rota";
                    btn.classList.add('ativo');
                    txt.innerText = "Em trânsito...";
                    txt.style.color = "#28a745";
                    
                    iniciarMapa();
                } else {
                    // Finalizar Rota
                    rotaAtiva = false;
                    btn.innerText = "Iniciar Rota";
                    btn.classList.remove('ativo');
                    txt.innerText = "Rota finalizada";
                    txt.style.color = "#081B2C";
                    
                    alert("Resumo da rota: 12km percorridos em 45 min.");
                }
            }

</script>