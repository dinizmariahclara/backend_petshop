<?php
//LÓGICA DE NEGÓCIO

require "config.php"; //importar código

$rota = $_GET["rota"] ?? "teste";
//A maioria das functions possuem essa estrutura de acesso ao BD
//O que muda de uma para outra é o CONTEÚDO DA QUERY
function listarAnimais($con){ //rota=animais
    $stmt = $con->query("SELECT * FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function listarRacas($con){ //rota=racas
    $stmt = $con->query("SELECT raca FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function listarEspecies($con){ //rota=especies
    $stmt = $con->query("SELECT especie FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function calcularIdadeMedia($con){ //rota=mediaidade
    $stmt = $con->query("SELECT AVG(idade) AS idade_media FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function listarServicos($con){ //rota=servicos
    $stmt = $con->query("SELECT * FROM Servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function listarCategoria($con){ //rota=categoria
    $stmt = $con->query("SELECT categoria FROM Servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function calcularPreco($con){ //rota=mediapreco
    $stmt = $con->query("SELECT AVG(preco) AS media_preco FROM Servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function calcularDuracao($con){ //rota=mediaduracao
    $stmt = $con->query("SELECT AVG(duracao_minutos) AS media_duracao FROM Servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function juntarTabelas($con){ //rota=animais_servicos
    $stmt = $con->query(" SELECT * FROM Animais INNER JOIN Servicos ON Animais.id = Servicos.id");
    $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($resultado);
}

function teste(){
    echo json_encode(["erro" => "Escolha uma rota válida!"]);
}

switch($rota){
    case('animais'):
        listarAnimais($con);
        break;
    case('racas'):
        listarRacas($con);
        break;
    case('especies'):
        listarEspecies($con);
        break;
    case('mediaidade'):
        calcularIdadeMedia($con);
        break;
    case('servicos'):
        listarServicos($con);
        break;
    case('categoria'):
        listarCategoria($con);
        break;
    case('mediapreco'):
        calcularPreco($con);
        break;
    case('mediaduracao'):
        calcularDuracao($con);
        break;
    case('animais_servicos'):
        juntarTabelas($con);
        break;
    default:
        teste();
}
?>