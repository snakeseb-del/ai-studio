<?php
namespace AIStudio\Modules\PromptBuilder\Services;

class TemplateService
{
    public function getTemplates(): array
    {
        return [
            'system' => [
                'id' => 'system',
                'name' => 'System Prompt',
                'template' => 'You are a helpful AI assistant. Your role is to...',
                'category' => 'system'
            ],
            'chat' => [
                'id' => 'chat',
                'name' => 'Chat Template',
                'template' => 'Engage in a conversation about {topic}. Keep responses concise and helpful.',
                'category' => 'chat'
            ],
            'code' => [
                'id' => 'code',
                'name' => 'Code Generation',
                'template' => 'Write {language} code to {task}. Include comments and error handling.',
                'category' => 'code'
            ],
            'analysis' => [
                'id' => 'analysis',
                'name' => 'Data Analysis',
                'template' => 'Analyze the following data: {data}. Provide insights on {aspect}.',
                'category' => 'analysis'
            ],
            'creative' => [
                'id' => 'creative',
                'name' => 'Creative Writing',
                'template' => 'Write {type} about {topic}. Target audience: {audience}. Tone: {tone}.',
                'category' => 'creative'
            ],
        ];
    }

    public function getTemplate(string $id): ?array
    {
        $templates = $this->getTemplates();
        return $templates[$id] ?? null;
    }

    public function replaceVariables(string $template, array $variables): string
    {
        foreach ($variables as $key => $value) {
            $template = str_replace('{' . $key . '}', $value, $template);
        }
        return $template;
    }
}
