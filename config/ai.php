<?php
return [
    'default_provider' => 'ollama',
    'providers' => [
        'ollama' => [
            'host' => 'http://127.0.0.1:11434',
            'model' => 'llama3',
            'timeout' => 120,
        ],
        'mistral' => [
            'api_key' => '',
            'model' => 'mistral-medium-latest',
            'endpoint' => 'https://api.mistral.ai/v1/chat/completions',
            'timeout' => 120,
        ],
        'openai' => [
            'api_key' => '',
            'model' => 'gpt-4',
            'endpoint' => 'https://api.openai.com/v1/chat/completions',
            'timeout' => 120,
        ],
        'anthropic' => [
            'api_key' => '',
            'model' => 'claude-3.5-sonnet',
            'endpoint' => 'https://api.anthropic.com/v1/chat/completions',
            'timeout' => 120,
        ],
        'gemini' => [
            'api_key' => '', // Set this via secure configuration or environment variable
            'model' => 'gemini-pro',
            // Use the Generative Language API model generateContent endpoint.
            // The provider will replace {model} with the normalized model id.
            'endpoint' => 'https://generativelanguage.googleapis.com/v1/models/{model}:generateContent',
            'timeout' => 120,
        ],
        'deepseek' => [
            'api_key' => '',
            'model' => 'deepseek-standard',
            'endpoint' => 'https://api.deepseek.ai/v1/chat/completions',
            'timeout' => 120,
        ],
    ],
];
