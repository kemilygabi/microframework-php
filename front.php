<?php 
// 1. O autoload.php ativa as bibliotecas do Composer no seu código
require_once _DIR_.'/vendor/autoload.php';

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

// 2. Captura os dados da requisição (URL, parâmetros, etc)
$request = Request::createFromGlobals();
$response = new Response();

// 3. Sistema de roteamento simples (Mapa de URLs)
$map = array(
    '/hello' => _DIR_.'/hello.php',
    '/bye'   => _DIR_.'/bye.php',
);

$path = $request->getPathInfo();

if (isset($map[$path])) {
    // Aqui o PHP "inclui" o arquivo da rota escolhida
    require $map[$path];
} else {
    $response->setStatusCode(404);
    $response->setContent('Página não encontrada');
}

// 4. Envia a resposta final para o navegador
$response->send();