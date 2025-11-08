<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Ollama API Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains the configuration options for connecting to your
    | local Ollama instance. You can modify these values in your .env file.
    |
    */

    'url' => env('OLLAMA_URL', 'http://localhost:11434'),
    'model' => env('OLLAMA_MODEL', 'llama2'),

    /*
    |--------------------------------------------------------------------------
    | Request Timeout
    |--------------------------------------------------------------------------
    |
    | The timeout in seconds for API requests to Ollama.
    |
    */
    'timeout' => env('OLLAMA_TIMEOUT', 60),

    /*
    |--------------------------------------------------------------------------
    | Available Models
    |--------------------------------------------------------------------------
    |
    | Common Ollama model names that users might want to use.
    |
    */
    'common_models' => [
        'llama2',
        'llama2:13b',
        'llama2:70b',
        'codellama',
        'codellama:13b',
        'codellama:34b',
        'mistral',
        'mistral:7b',
        'neural-chat',
        'starling-lm',
        'openchat',
        'gemma:2b',
        'gemma:7b',
    ],
];