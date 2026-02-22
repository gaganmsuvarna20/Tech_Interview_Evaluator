<?php

namespace App\Services;

use OpenAI\Factory as OpenAIFactory;
use OpenAI\Client;

abstract class BaseAgent
{
    protected Client $client;

    public function __construct()
    {
        $apiKey = config('openai.api_key') ?? env('OPENAI_API_KEY');

        $factory = new OpenAIFactory();
        if (!empty($apiKey)) {
            $factory = $factory->withApiKey($apiKey);
        }

        $this->client = $factory->make();
    }
}
