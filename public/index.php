<?php
if (!isset($_SESSION)) {
    session_start();
}

// error_reporting(E_ALL);
// ini_set('display_errors', 1);


$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$basePath = '/erpcacambas';

// // 2. Se a URL começar com essa subpasta, corta ela da string!
// if (strpos($uri, $basePath) === 0) {
//     $uri = substr($uri, strlen($basePath));
// }

// 3. Se a URL ficou vazia após o corte, transforma na rota raiz '/'
if ($uri === '' || $uri === false) {
    $uri = '/';
}


// Se a URL contém a pasta base
// $basePath = dirname($_SERVER['SCRIPT_NAME']);

// if (strpos($uri, $basePath) === 0) {
//     $uri = substr($uri, strlen($basePath));
// }

// if ($uri === '' || $uri === false) {
//     $uri = '/';
// }

$method = $_SERVER['REQUEST_METHOD'];

$appPath = __DIR__ . '/../app/views/';
$pagesPath = $appPath . 'pages/';
// $coreDatas = $srcPath . 'src/Datas/';
// $coreExcel = $srcPath . 'src/Excel/';
// $corePayments = $srcPath . 'src/Payments/';
// $coreFuncoes = $srcPath . 'src/Funcoes/';
// $coreAPIs = $srcPath . 'src/API/';

if (strpos($uri, '/assets/') === 0) {
    // 1. Remove o "/assets/" da URL para pegar o caminho real
    $caminhoRequisitado = str_replace('/assets/', '', $uri);
    
    // 2. Proteção de Segurança: Impede que hackers usem "../" para ler arquivos do servidor
    $caminhoRequisitado = str_replace('..', '', $caminhoRequisitado);

    $caminhoCliente = __DIR__ . '/assets/' . $caminhoRequisitado;
    $caminhoCore    = __DIR__ . '/css/' . $caminhoRequisitado;

    // 3. Verifica onde o arquivo realmente está (Cliente ou Core)
    if (file_exists($caminhoCliente)) {
        $caminhoFisico = $caminhoCliente;
    } elseif (file_exists($caminhoCore)) {
        $caminhoFisico = $caminhoCore;
    } else {
        $caminhoFisico = '';
    }

    // 4. Verifica se o arquivo físico foi encontrado e é um arquivo válido
    if ($caminhoFisico !== '' && is_file($caminhoFisico)) {

        // 5. Descobre a extensão do arquivo (usando strtolower para evitar problemas com .MP3 maiúsculo)
        $extensao = strtolower(pathinfo($caminhoFisico, PATHINFO_EXTENSION));
        
        $mimeTypes = [
            'css'  => 'text/css',
            'js'   => 'application/javascript',
            'png'  => 'image/png',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'ico'  => 'image/x-icon',
            'mp3'  => 'audio/mpeg' // <-- MP3 adicionado aqui
        ];

        // Se a extensão estiver na lista permitida, define os cabeçalhos
        if (array_key_exists($extensao, $mimeTypes)) {
            header('Content-Type: ' . $mimeTypes[$extensao]);

            // Dica de Ouro de Performance: Manda o navegador fazer cache por 30 dias
            header('Cache-Control: public, max-age=2592000'); 
            
            // Permite que o navegador faça buffer e pule para partes específicas do áudio
            if ($extensao === 'mp3') {
                header('Accept-Ranges: bytes');
            }
        }

        // Lê o arquivo e cospe na tela do usuário
        readfile($caminhoFisico);
        exit; // Para a execução do PHP aqui
        
    } else {
        http_response_code(404);
        echo "Arquivo estático não encontrado.";
        exit;
    }
}


// 4. O Roteador (Switch Case)
switch ($uri) {
    case '/':
    case '/home':
        // Se já tiver uma rota de login pronta no seu core
        require $pagesPath . 'home.php';
        break;


    // ==========================================
    // ROTA DE ERRO 404
    // ==========================================
    default:
        http_response_code(404);
        echo $uri;
        echo '<br>';
        echo "<h1>404 - Rota não encontrada no ERP</h1>";
        break;
}


