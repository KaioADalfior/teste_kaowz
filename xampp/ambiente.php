<?php

/**
 * Utilitário do ambiente local (XAMPP) do ERP Kaowz.
 *
 * Roda com o PHP do XAMPP ANTES do composer install, por isso não usa
 * nada do Laravel. Chamado pelos scripts .bat desta pasta.
 *
 *   php xampp/ambiente.php verificar             confere versão do PHP e extensões
 *   php xampp/ambiente.php verificar --corrigir  ativa no php.ini as extensões que faltam (com backup)
 *   php xampp/ambiente.php criar-banco           cria o banco do .env, se não existir
 *   php xampp/ambiente.php testar-banco          só confere se o MySQL do XAMPP responde
 *   php xampp/ambiente.php precisa-chave         sai com 0 se o APP_KEY do .env estiver vazio
 *
 * Código de saída: 0 = ok, 1 = problema (a mensagem diz o que fazer).
 * Exceção: precisa-chave sai com 0 quando FALTA a chave (para o .bat gerar).
 */

const PHP_MINIMO = '8.4.1'; // exigido pelas versões travadas no composer.lock

const EXTENSOES_OBRIGATORIAS = [
    'pdo_mysql'  => 'conectar no MySQL/MariaDB do XAMPP',
    'pdo_sqlite' => 'rodar os testes automáticos (banco em memória)',
    'mbstring'   => 'Laravel e geração de PDF',
    'openssl'    => 'Composer (downloads HTTPS) e criptografia do Laravel',
    'fileinfo'   => 'upload de imagens',
    'curl'       => 'Composer e integrações (Shopify, Bling)',
    'zip'        => 'Composer extrair os pacotes',
    'gd'         => 'imagens nos PDFs (dompdf)',
];

const EXTENSOES_RECOMENDADAS = [
    'intl' => 'formatação de números/datas e alguns comandos do artisan',
];

$raiz = dirname(__DIR__);
$comando = $argv[1] ?? 'verificar';
$opcoes = array_slice($argv, 2);

exit(match ($comando) {
    'verificar' => verificar(in_array('--corrigir', $opcoes, true)),
    'criar-banco' => banco($raiz, true),
    'testar-banco' => banco($raiz, false),
    // Lido em PHP (e não com findstr no .bat) porque o findstr não reconhece
    // fim de linha em arquivos com quebra de linha Unix (LF).
    'precisa-chave' => trim(lerEnv($raiz.DIRECTORY_SEPARATOR.'.env')['APP_KEY'] ?? '') === '' ? 0 : 1,
    default => erro("Comando desconhecido: {$comando}"),
});

function verificar(bool $corrigir): int
{
    $ok = true;

    linha('PHP em uso: '.PHP_BINARY.' (versão '.PHP_VERSION.')');
    linha('php.ini:    '.(php_ini_loaded_file() ?: 'nenhum carregado'));

    if (version_compare(PHP_VERSION, PHP_MINIMO, '<')) {
        $ok = false;
        linha('');
        linha('[ERRO] O projeto precisa de PHP '.PHP_MINIMO.' ou mais novo.');
        linha('       Atualize o XAMPP (apachefriends.org) ou aponte XAMPP_DIR para outra instalação.');
    }

    $faltando = array_keys(array_filter(EXTENSOES_OBRIGATORIAS, fn ($_, $ext) => ! extension_loaded($ext), ARRAY_FILTER_USE_BOTH));
    $recomendadas = array_keys(array_filter(EXTENSOES_RECOMENDADAS, fn ($_, $ext) => ! extension_loaded($ext), ARRAY_FILTER_USE_BOTH));

    foreach ($faltando as $ext) {
        linha("[FALTA] extensão {$ext} — usada para ".EXTENSOES_OBRIGATORIAS[$ext]);
    }
    foreach ($recomendadas as $ext) {
        linha("[AVISO] extensão {$ext} desligada (recomendada) — ".EXTENSOES_RECOMENDADAS[$ext]);
    }

    if ($corrigir && ($faltando || $recomendadas)) {
        return ativarExtensoes(array_merge($faltando, $recomendadas)) && $ok ? 0 : 1;
    }

    if ($faltando) {
        $ok = false;
    } elseif ($ok) {
        linha('[OK] PHP e extensões prontos.');
    }

    return $ok ? 0 : 1;
}

/**
 * Tira o ";" da frente de "extension=xxx" no php.ini carregado, depois de
 * salvar uma cópia de segurança ao lado. A mudança vale para os próximos
 * comandos PHP (este processo já carregou o ini antigo).
 */
function ativarExtensoes(array $extensoes): bool
{
    $ini = php_ini_loaded_file();

    if (! $ini || ! is_writable($ini)) {
        linha('[ERRO] Não consegui gravar no php.ini ('.($ini ?: 'nenhum').').');
        linha('       Abra o arquivo, tire o ";" da frente destas linhas e salve: '
            .implode(', ', array_map(fn ($e) => "extension={$e}", $extensoes)));

        return false;
    }

    $conteudo = file_get_contents($ini);
    $backup = $ini.'.bak-'.date('Ymd-His');
    copy($ini, $backup);
    linha("Backup do php.ini salvo em: {$backup}");

    foreach ($extensoes as $ext) {
        // O php.ini do XAMPP usa quebra de linha do Windows (\r\n): o \r é preservado no grupo 3.
        $padrao = '/^[ \t]*;[ \t]*extension[ \t]*=[ \t]*"?(php_)?'.preg_quote($ext, '/').'(\.dll)?"?[ \t]*(\r?)$/mi';

        if (preg_match($padrao, $conteudo)) {
            $conteudo = preg_replace($padrao, "extension={$ext}".'${3}', $conteudo, 1);
        } else {
            $conteudo = rtrim($conteudo)."\r\nextension={$ext}\r\n";
        }

        linha("[ATIVADA] extension={$ext}");
    }

    file_put_contents($ini, $conteudo);

    return true;
}

/**
 * Lê as variáveis DB_* do .env e conecta no MySQL do XAMPP. Com
 * $criar = true, cria o banco (utf8mb4) se ele ainda não existir.
 */
function banco(string $raiz, bool $criar): int
{
    $env = lerEnv($raiz.DIRECTORY_SEPARATOR.'.env');

    $host = $env['DB_HOST'] ?? '127.0.0.1';
    $porta = $env['DB_PORT'] ?? '3306';
    $nome = $env['DB_DATABASE'] ?? 'erp_kaowz';
    $usuario = $env['DB_USERNAME'] ?? 'root';
    $senha = $env['DB_PASSWORD'] ?? '';

    if (! preg_match('/^[A-Za-z0-9_]+$/', $nome)) {
        return erro("DB_DATABASE inválido no .env: \"{$nome}\" (use só letras, números e _).");
    }

    try {
        $pdo = new PDO("mysql:host={$host};port={$porta}", $usuario, $senha, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 5,
        ]);
    } catch (Throwable $e) {
        linha("[ERRO] O MySQL não respondeu em {$host}:{$porta}.");
        linha('       Abra o XAMPP Control Panel e clique em "Start" na linha do MySQL.');
        linha('       Detalhe: '.$e->getMessage());

        return 1;
    }

    if (! $criar) {
        linha("[OK] MySQL respondendo em {$host}:{$porta}.");

        return 0;
    }

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$nome}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    linha("[OK] Banco \"{$nome}\" pronto em {$host}:{$porta}.");

    return 0;
}

function lerEnv(string $arquivo): array
{
    if (! is_file($arquivo)) {
        return [];
    }

    $valores = [];

    foreach (file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $linha) {
        $linha = trim($linha);

        if ($linha === '' || str_starts_with($linha, '#') || ! str_contains($linha, '=')) {
            continue;
        }

        [$chave, $valor] = explode('=', $linha, 2);
        $valores[trim($chave)] = trim(trim($valor), "\"'");
    }

    return $valores;
}

function linha(string $texto): void
{
    fwrite(STDOUT, $texto.PHP_EOL);
}

function erro(string $mensagem): int
{
    fwrite(STDERR, '[ERRO] '.$mensagem.PHP_EOL);

    return 1;
}
