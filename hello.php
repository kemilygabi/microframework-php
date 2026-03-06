<?php
// Obtém o nome da URL (ex: ?name=Iolanda) ou usa 'World' como padrão
$input = $request->get('name', 'World'); 

// Define o conteúdo da resposta com segurança contra scripts (XSS)
$response->setContent(sprintf('Hello %s', htmlspecialchars($input, ENT_QUOTES, 'UTF-8')));