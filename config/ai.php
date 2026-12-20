<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default AI Provider Names
    |--------------------------------------------------------------------------
    |
    | Here you may specify which of the AI providers below should be the
    | default for AI operations when no explicit provider is provided
    | for the operation. This should be any provider defined below.
    |
    */

    'default' => 'openai',
    'default_for_images' => 'gemini',
    'default_for_audio' => 'openai',
    'default_for_transcription' => 'openai',
    'default_for_embeddings' => 'openai',
    'default_for_reranking' => 'cohere',
    'default_for_classification' => 'typesafe',

    /*
    |--------------------------------------------------------------------------
    | Caching
    |--------------------------------------------------------------------------
    |
    | Below you may configure caching strategies for AI related operations
    | such as embedding generation. You are free to adjust these values
    | based on your application's available caching stores and needs.
    |
    */

    'caching' => [
        'embeddings' => [
            'cache' => false,
            'store' => env('CACHE_STORE', 'database'),
            'individually' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | AI Providers
    |--------------------------------------------------------------------------
    |
    | Below are each of your AI providers defined for this application. Each
    | represents an AI provider and API key combination which can be used
    | to perform tasks like text, image, and audio creation via agents.
    |
    */

    'providers' => [
        'anthropic' => [
            'driver' => 'anthropic',
            'key' => env('ANTHROPIC_API_KEY'),
            'url' => env('ANTHROPIC_URL', 'https://api.anthropic.com/v1'),
        ],

        'azure' => [
            'driver' => 'azure',
            'key' => env('AZURE_OPENAI_API_KEY'),
            'url' => env('AZURE_OPENAI_URL'),
            'api_version' => env('AZURE_OPENAI_API_VERSION', '2025-04-01-preview'),
            'deployment' => env('AZURE_OPENAI_DEPLOYMENT', 'gpt-6.2-sol'),
            'embedding_deployment' => env('AZURE_OPENAI_EMBEDDING_DEPLOYMENT', 'text-embedding-3-small'),
            'image_deployment' => env('AZURE_OPENAI_IMAGE_DEPLOYMENT', 'gpt-image-2.5-flare'),
            'store' => env('AZURE_OPENAI_STORE', true),
        ],

        'bedrock' => [
            'driver' => 'bedrock',
            'region' => env('AWS_BEDROCK_REGION', 'us-east-1'),
            'key' => env('AWS_BEARER_TOKEN_BEDROCK'),
            'access_key_id' => env('AWS_ACCESS_KEY_ID'),
            'secret_access_key' => env('AWS_SECRET_ACCESS_KEY'),
            'session_token' => env('AWS_SESSION_TOKEN'),
            'use_default_credential_provider' => env('AWS_USE_DEFAULT_CREDENTIALS', true),
            'assume_role' => [
                'arn' => env('AWS_BEDROCK_ASSUME_ROLE_ARN'),
                'session_name' => env('AWS_BEDROCK_ASSUME_ROLE_SESSION_NAME'),
                'duration_seconds' => env('AWS_BEDROCK_ASSUME_ROLE_DURATION_SECONDS'),
                'external_id' => env('AWS_BEDROCK_ASSUME_ROLE_EXTERNAL_ID'),
            ],
        ],

        'cohere' => [
            'driver' => 'cohere',
            'key' => env('COHERE_API_KEY'),
        ],

        'deepseek' => [
            'driver' => 'deepseek',
            'key' => env('DEEPSEEK_API_KEY'),
        ],

        'eleven' => [
            'driver' => 'eleven',
            'key' => env('ELEVENLABS_API_KEY'),
        ],

        'gemini' => [
            'driver' => 'gemini',
            'key' => env('GEMINI_API_KEY'),
            'url' => env('GEMINI_URL', 'https://generativelanguage.googleapis.com/v1beta/'),
        ],

        'groq' => [
            'driver' => 'groq',
            'key' => env('GROQ_API_KEY'),
        ],

        'jina' => [
            'driver' => 'jina',
            'key' => env('JINA_API_KEY'),
        ],

        'laravel-cloud' => [
            'driver' => 'laravel-cloud',
            'key' => env('LARAVEL_CLOUD_MODEL_GATEWAY_API_KEY'),
            'url' => env('LARAVEL_CLOUD_MODEL_GATEWAY_URL', 'https://gateway.laravel.cloud'),
        ],

        'mistral' => [
            'driver' => 'mistral',
            'key' => env('MISTRAL_API_KEY'),
        ],

        // "Yerel" (dahili modeller): uygulamanın kendi yönettiği llama.cpp motoru (llama-server), OpenAI uyumlu API'si.
        // Adres kullanıcıdan istenmez; ayarlar aşağıdaki 'local' bölümündedir.
        'local' => [
            'driver' => 'openai-compatible',
            'key' => '',
        ],

        'ollama' => [
            'driver' => 'ollama',
            'key' => env('OLLAMA_API_KEY', ''),
            'url' => env('OLLAMA_URL', 'http://localhost:11434'),
        ],

        'openai' => [
            'driver' => 'openai',
            'key' => env('OPENAI_API_KEY'),
            'url' => env('OPENAI_URL', 'https://api.openai.com/v1'),
            'store' => env('OPENAI_STORE', true),
        ],

        'openai-compatible' => [
            'driver' => 'openai-compatible',
            'url' => env('OPENAI_COMPATIBLE_URL'),
            'key' => env('OPENAI_COMPATIBLE_API_KEY'),
        ],

        'open-responses' => [
            'driver' => 'open-responses',
            'url' => env('OPEN_RESPONSES_URL'),
            'key' => env('OPEN_RESPONSES_API_KEY'),
        ],

        'openrouter' => [
            'driver' => 'openrouter',
            'key' => env('OPENROUTER_API_KEY'),
        ],

        'typesafe' => [
            'driver' => 'typesafe',
            'key' => env('TYPESAFE_API_KEY'),
        ],

        'voyageai' => [
            'driver' => 'voyageai',
            'key' => env('VOYAGEAI_API_KEY'),
        ],

        'xai' => [
            'driver' => 'xai',
            'key' => env('XAI_API_KEY'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Yerel (dahili) modeller
    |--------------------------------------------------------------------------
    |
    | Modeller Hugging Face'ten GGUF olarak indirilir ve uygulamanın kendi başlattığı
    | llama.cpp motoruyla (llama-server) çalıştırılır; Ollama gerekmez. Motoru
    | Ayarlar > AI Servisleri'nden uygulama kendisi indirir; hazır bir llama-server
    | kullanmak için LOCAL_AI_BINARY verin.
    |
    */

    'local' => [
        'models_path' => env('LOCAL_AI_MODELS_PATH', storage_path('app/ai/models')),
        'engine_path' => env('LOCAL_AI_ENGINE_PATH', storage_path('app/ai/engine')),
        'binary' => env('LOCAL_AI_BINARY'),
        // Giriş/lisans onayı isteyen (gated) Hugging Face depoları için isteğe bağlı erişim anahtarı
        'hf_token' => env('HF_TOKEN'),
        'port' => (int) env('LOCAL_AI_PORT', 8188),
        // Bağlam penceresi (token). CV + ilan bilgisi + talimat için 8192 yeterli; büyütmek RAM'i artırır.
        'context' => (int) env('LOCAL_AI_CONTEXT', 8192),
        'startup_timeout' => (int) env('LOCAL_AI_STARTUP_TIMEOUT', 180),
        // Gömme (embedding) modeli için ayrı, bağımsız ikinci llama-server: kendi portu ve küçük bağlam penceresi var
        'embedding_port' => (int) env('LOCAL_AI_EMBEDDING_PORT', 8189),
        'embedding_context' => (int) env('LOCAL_AI_EMBEDDING_CONTEXT', 2048),
    ],

    /*
    |--------------------------------------------------------------------------
    | Servis sağlık kontrolü
    |--------------------------------------------------------------------------
    |
    | "Bağlantıyı test et": istek zaman aşımı (sn), "yavaş" sayılan yanıt süresi (ms)
    | ve son sonucun kaç saniye hatırlanacağı (liste ve ajan kartlarındaki durum ışığı).
    |
    */

    // Temporary failures (unreachable, overloaded, rate-limited service) are tried again on the same
    // service before the agent moves on to a backup one: waits base * 2^n ms (at most max), with jitter.
    // rate_limit_per_minute: requests a service takes per minute, unless the service has its own limit
    // (0 = no limit). Requests over the limit wait for their turn.
    'resilience' => [
        'retries' => (int) env('AI_RETRIES', 2),
        'retry_base_ms' => (int) env('AI_RETRY_BASE_MS', 1000),
        'retry_max_ms' => (int) env('AI_RETRY_MAX_MS', 15000),
        'rate_limit_per_minute' => (int) env('AI_RATE_LIMIT_PER_MINUTE', 0),
    ],

    // An agent with an output schema answers in fields. An answer that does not fit is sent back for correction this many times
    // before the run is counted as failed.
    'structured' => [
        'repair_attempts' => (int) env('AI_STRUCTURED_REPAIR_ATTEMPTS', 1),
    ],

    // Agents that may call tools (read-only lookups into the system). A run takes at most max_steps rounds of tool calls and
    // max_calls calls in all; what a tool returns is cut at a fixed length.
    'tools' => [
        'max_steps' => (int) env('AI_TOOLS_MAX_STEPS', 5),
        'max_calls' => (int) env('AI_TOOLS_MAX_CALLS', 8),
    ],

    // Estimated cost shown on the usage dashboard: prices are kept per service/model (per million tokens), in this currency.
    'pricing' => [
        'currency' => env('AI_PRICING_CURRENCY', 'USD'),
    ],

    // The audit trail of AI use. The request text is not part of it; with store_prompts on it is kept with each
    // answer (encrypted, readable by system administrators only) and wiped after prompt_retention_days.
    'audit' => [
        'store_prompts' => (bool) env('AI_AUDIT_STORE_PROMPTS', false),
        'prompt_retention_days' => (int) env('AI_AUDIT_PROMPT_RETENTION_DAYS', 90),
    ],

    'health' => [
        'timeout' => (int) env('AI_HEALTH_TIMEOUT', 5),
        'slow_ms' => (int) env('AI_HEALTH_SLOW_MS', 2000),
        'cache_ttl' => (int) env('AI_HEALTH_CACHE_TTL', 600),
    ],

    // Document module agents. max_characters: how much of a document is shown to the review agent (a longer text is cut and the
    // scorecard says so, which also keeps it from being approved automatically). similar_threshold: % of similarity above which an
    // existing document is listed as similar. auto_approve_daily_limit: most versions the system may approve by itself in a day.
    'documents' => [
        'max_characters' => (int) env('AI_DOCUMENT_MAX_CHARACTERS', 12000),
        'similar_threshold' => (int) env('AI_DOCUMENT_SIMILAR_THRESHOLD', 30),
        // comparison by meaning (embeddings): a passage counts as already said elsewhere from this cosine on, and as "close enough to check
        // for a contradiction" from the lower one; how many passages of a text and how many not yet embedded documents one review handles
        'semantic_duplicate' => (float) env('AI_DOCUMENT_SEMANTIC_DUPLICATE', 0.8),
        'semantic_related' => (float) env('AI_DOCUMENT_SEMANTIC_RELATED', 0.65),
        'semantic_max_passages' => (int) env('AI_DOCUMENT_SEMANTIC_MAX_PASSAGES', 40),
        'semantic_index_budget' => (int) env('AI_DOCUMENT_SEMANTIC_INDEX_BUDGET', 8),
        'auto_approve_daily_limit' => (int) env('AI_DOCUMENT_AUTO_APPROVE_DAILY_LIMIT', 20),
        // allow the system to approve on a review agent that runs on a service outside the organization
        'auto_approve_remote' => (bool) env('AI_DOCUMENT_AUTO_APPROVE_REMOTE', false),
    ],

];
