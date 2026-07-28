<?php
namespace AIStudio\Modules\Terminal;

use AIStudio\Services\ServiceContainer;

class StreamController
{
    public function streamOutput(): void
    {
        header('Content-Type: text/event-stream');
        header('Cache-Control: no-cache');
        header('Connection: keep-alive');
        header('X-Accel-Buffering: no');

        $processId = $_REQUEST['process_id'] ?? '';
        if (!$processId) {
            echo "event: error\ndata: " . json_encode(['error' => 'process_id manquant']) . "\n\n";
            exit;
        }

        $container = function_exists('ai_studio_container') ? ai_studio_container() : new ServiceContainer();
        $service = new Service($container);
        $terminal = new TerminalService(
            $container->has('terminal.repository') ? $container->get('terminal.repository') : new TerminalRepository(),
            $container->has('terminal.security') ? $container->get('terminal.security') : new TerminalSecurityService(),
            $container->has('terminal.session') ? $container->get('terminal.session') : new TerminalSessionManager(new TerminalRepository(), new TerminalEnvironmentService()),
            $container->has('terminal.history') ? $container->get('terminal.history') : new TerminalHistoryManager(new TerminalRepository()),
            $container->has('terminal.process') ? $container->get('terminal.process') : new TerminalProcessManager(new TerminalRepository(), new TerminalSecurityService(), new TerminalStreamService(new TerminalRepository())),
            $container->has('terminal.stream') ? $container->get('terminal.stream') : new TerminalStreamService(new TerminalRepository()),
            $container->has('terminal.environment') ? $container->get('terminal.environment') : new TerminalEnvironmentService(),
            $container->has('terminal.completion') ? $container->get('terminal.completion') : new TerminalCompletionService(new TerminalEnvironmentService())
        );

        $lastStdout = '';
        $lastStderr = '';
        $startTime = time();
        $timeout = 300; // 5 minutes max

        while ((time() - $startTime) < $timeout) {
            if (connection_aborted()) {
                break;
            }

            $output = $terminal->getOutput($processId);
            $meta = $output['meta'] ?? [];
            $stdout = $output['stdout'] ?? '';
            $stderr = $output['stderr'] ?? '';

            // Send new stdout
            if (strlen($stdout) > strlen($lastStdout)) {
                $newOutput = substr($stdout, strlen($lastStdout));
                echo "event: output\ndata: " . json_encode(['type' => 'stdout', 'data' => $newOutput]) . "\n\n";
                $lastStdout = $stdout;
            }

            // Send new stderr
            if (strlen($stderr) > strlen($lastStderr)) {
                $newError = substr($stderr, strlen($lastStderr));
                echo "event: output\ndata: " . json_encode(['type' => 'stderr', 'data' => $newError]) . "\n\n";
                $lastStderr = $stderr;
            }

            // Check if process completed
            if ($meta['status'] === 'completed' || $meta['exit_code'] !== null) {
                echo "event: complete\ndata: " . json_encode(['exit_code' => $meta['exit_code'] ?? 0, 'status' => $meta['status'] ?? 'completed']) . "\n\n";
                break;
            }

            // Send keep-alive heartbeat
            echo ": heartbeat\n\n";
            @ob_flush();
            @flush();
            usleep(200000); // 200ms polling interval
        }

        // Close connection
        echo "event: closed\ndata: " . json_encode(['message' => 'Connexion fermée']) . "\n\n";
    }

    public function streamStatus(): void
    {
        header('Content-Type: text/event-stream');
        header('Cache-Control: no-cache');
        header('Connection: keep-alive');
        header('X-Accel-Buffering: no');

        $sessionId = $_REQUEST['session_id'] ?? '';
        if (!$sessionId) {
            echo "event: error\ndata: " . json_encode(['error' => 'session_id manquant']) . "\n\n";
            exit;
        }

        $container = function_exists('ai_studio_container') ? ai_studio_container() : new ServiceContainer();
        $service = new Service($container);

        $lastSessions = json_encode($service->getViewData()['sessions'] ?? []);
        $startTime = time();
        $timeout = 300;

        while ((time() - $startTime) < $timeout) {
            if (connection_aborted()) {
                break;
            }

            $currentData = $service->getViewData();
            $currentSessions = json_encode($currentData['sessions'] ?? []);

            if ($currentSessions !== $lastSessions) {
                echo "event: sessions-updated\ndata: " . $currentSessions . "\n\n";
                $lastSessions = $currentSessions;
            }

            echo ": heartbeat\n\n";
            @ob_flush();
            @flush();
            sleep(1);
        }
    }
}
