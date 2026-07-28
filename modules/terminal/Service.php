<?php
namespace AIStudio\Modules\Terminal;

use AIStudio\Services\ServiceContainer;

class Service
{
    private TerminalService $terminal;
    private Api $api;

    public function __construct(ServiceContainer $c)
    {
        if ($c->has('terminal.service')) {
            $this->terminal = $c->get('terminal.service');
        } else {
            $repository = $c->has('terminal.repository') ? $c->get('terminal.repository') : new TerminalRepository();
            $security = $c->has('terminal.security') ? $c->get('terminal.security') : new TerminalSecurityService();
            $environment = $c->has('terminal.environment') ? $c->get('terminal.environment') : new TerminalEnvironmentService();
            $stream = $c->has('terminal.stream') ? $c->get('terminal.stream') : new TerminalStreamService($repository);
            $history = $c->has('terminal.history') ? $c->get('terminal.history') : new TerminalHistoryManager($repository);
            $session = $c->has('terminal.session') ? $c->get('terminal.session') : new TerminalSessionManager($repository, $environment);
            $process = $c->has('terminal.process') ? $c->get('terminal.process') : new TerminalProcessManager($repository, $security, $stream);
            $completion = $c->has('terminal.completion') ? $c->get('terminal.completion') : new TerminalCompletionService($environment);
            $logger = $c->has('terminal.logger') ? $c->get('terminal.logger') : new TerminalLogger();

            $this->terminal = new TerminalService(
                $repository,
                $security,
                $session,
                $history,
                $process,
                $stream,
                $environment,
                $completion,
                $logger
            );
        }

        $this->api = new Api($this->terminal);
    }

    public function getViewData(): array
    {
        return [
            'sessions' => $this->terminal->listSessions(),
            'shells' => $this->terminal->getAvailableShells(),
            'default_cwd' => $this->terminal->getDefaultWorkingDirectory(),
            'config' => $this->terminal->getConfig(),
        ];
    }

    public function handleApiAction(string $action, array $params = []): array
    {
        $params = array_merge($params, $_REQUEST ?? []);
        return $this->api->handleAction($action, $params);
    }
}
