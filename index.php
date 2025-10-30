<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config.php';

use Repository\UserRepository;
use Session\UserSession;
use Strategy\PlainAuthStrategy;
use Game\DuolingoCLI;
use Observer\EventDispatcher;
use Observer\UserEventLogger;

// Observers mínimos
EventDispatcher::addListener('user.registered', new UserEventLogger());
EventDispatcher::addListener('user.logged_in', new UserEventLogger());
EventDispatcher::addListener('exercise.answered', new UserEventLogger());
EventDispatcher::addListener('lesson.completed', new UserEventLogger());

$repo = new UserRepository();
$session = UserSession::getInstance();
$auth = new PlainAuthStrategy();

function parseArgs(array $argv): array {
    $args = [];
    $command = null;
    foreach ($argv as $i => $arg) {
        if ($i === 0) continue; // nome do script
        if (substr($arg, 0, 2) === '--') {
            $key = substr($arg, 2);
            $value = $argv[$i + 1] ?? null;
            if ($value !== null && substr($value, 0, 2) !== '--') {
                $args[$key] = $value;
            } else {
                $args[$key] = true;
            }
        } else if ($command === null) {
            $command = $arg;
        }
    }
    $args['_command'] = $command;
    return $args;
}

function printUsage(): void {
    echo "SingleLingo CLI\n";
    echo "Comandos:\n";
    echo "  register --nome <nome> --telefone <tel> --senha <senha>\n";
    echo "  login --telefone <tel> --senha <senha>\n";
    echo "  start --idioma <en|es|pt>\n";
    echo "  status --idioma <en|es|pt>\n";
    echo "  whoami\n";
    echo "  logout\n";
}

$args = parseArgs($argv);
$cmd = $args['_command'] ?? null;

if (!$cmd) {
    printUsage();
    exit(0);
}

try {
    switch ($cmd) {
        case 'register':
            $nome = $args['nome'] ?? null;
            $telefone = $args['telefone'] ?? null;
            $senha = $args['senha'] ?? null;
            if (!$nome || !$telefone || !$senha) {
                throw new InvalidArgumentException('Campos obrigatórios: --nome --telefone --senha');
            }
            $repo->insert(['nome' => $nome, 'telefone' => $telefone, 'senha' => $senha]);
            EventDispatcher::dispatch('user.registered', ['telefone' => $telefone]);
            echo "Usuario cadastrado: {$telefone}\n";
            break;
        case 'login':
            $telefone = $args['telefone'] ?? null;
            $senha = $args['senha'] ?? null;
            if (!$telefone || !$senha) {
                throw new InvalidArgumentException('Campos obrigatórios: --telefone --senha');
            }
            $user = $repo->get($telefone);
            if (!$auth->validate($senha, $user['senha'])) {
                throw new RuntimeException('Credenciais inválidas');
            }
            $session->login($telefone);
            EventDispatcher::dispatch('user.logged_in', ['telefone' => $telefone]);
            echo "Login realizado: {$telefone}\n";
            break;
        case 'whoami':
            $current = $session->current();
            echo $current ? "Usuario logado: {$current}\n" : "Nenhum usuario logado\n";
            break;
        case 'start':
            $idioma = $args['idioma'] ?? null;
            if (!$idioma) {
                throw new InvalidArgumentException('Informe --idioma (ex: en, es, pt)');
            }
            $game = new DuolingoCLI();
            $game->run($idioma);
            break;
        case 'status':
            $idioma = $args['idioma'] ?? null;
            if (!$idioma) {
                throw new InvalidArgumentException('Informe --idioma (ex: en, es, pt)');
            }
            $current = $session->current();
            if (!$current) {
                echo "Nenhum usuario logado\n";
                break;
            }
            $progressRepo = new Repository\ProgressRepository();
            $state = $progressRepo->getProgress($current, $idioma);
            echo "Progresso em {$idioma}: índice=" . $state['index'] . ", score=" . $state['score'] . "\n";
            break;
        case 'logout':
            $session->logout();
            echo "Logout realizado\n";
            break;
        default:
            printUsage();
    }
} catch (Throwable $e) {
    error_log('[CLI ERROR] ' . $e->getMessage());
    fwrite(STDERR, "Erro: " . $e->getMessage() . "\n");
    exit(1);
}

