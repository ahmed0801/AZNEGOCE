<?php

/**
 * NEGOBOT — assistant ERP (lecture seule) + recherche web.
 *
 * 100 % GRATUIT possible : fournisseurs IA avec offre gratuite (sans carte bancaire) :
 *   NEGOBOT_PROVIDER=gemini     → clé gratuite sur https://aistudio.google.com/apikey        (recommandé : meilleure qualité, beaucoup de tokens)
 *   NEGOBOT_PROVIDER=groq       → (modèle openai/gpt-oss-120b) clé gratuite sur https://console.groq.com/keys             (très rapide, limites de tokens/minute plus serrées)
 *   NEGOBOT_PROVIDER=openrouter → clé gratuite sur https://openrouter.ai/keys                (modèles « :free »)
 *   NEGOBOT_PROVIDER=mistral    → clé gratuite sur https://console.mistral.ai
 *   NEGOBOT_PROVIDER=anthropic  → API Claude (payante)
 * Dans .env :  NEGOBOT_PROVIDER=…   NEGOBOT_API_KEY=…   (facultatif : NEGOBOT_MODEL=…)
 * Secours automatique si la limite gratuite est atteinte :  NEGOBOT_FALLBACK_PROVIDER=groq  NEGOBOT_FALLBACK_API_KEY=…
 * Recherche web gratuite : TAVILY_API_KEY=… (1000 recherches/mois gratuites, tavily.com) ; sans clé, NEGOBOT utilise DuckDuckGo.
 */
return [
    'provider'    => env('NEGOBOT_PROVIDER', env('ANTHROPIC_API_KEY') && !env('NEGOBOT_API_KEY') ? 'anthropic' : 'gemini'),
    'api_key'     => env('NEGOBOT_API_KEY', env('ANTHROPIC_API_KEY')),
    'model'       => env('NEGOBOT_MODEL'),                       // vide = modèle conseillé du fournisseur
    'base_url'    => env('NEGOBOT_BASE_URL'),                    // vide = adresse officielle du fournisseur
    'fallback'    => ['provider' => env('NEGOBOT_FALLBACK_PROVIDER'), 'api_key' => env('NEGOBOT_FALLBACK_API_KEY'), 'model' => env('NEGOBOT_FALLBACK_MODEL')],

    // Modèles et adresses conseillés. Les noms de modèles gratuits évoluent : à ajuster avec NEGOBOT_MODEL si besoin.
    'presets' => [
        'gemini'     => ['type' => 'openai', 'base' => 'https://generativelanguage.googleapis.com/v1beta/openai', 'model' => 'gemini-2.5-flash', 'result_chars' => 12000, 'history' => 12],
        'groq'       => ['type' => 'openai', 'base' => 'https://api.groq.com/openai/v1', 'model' => 'openai/gpt-oss-120b', 'result_chars' => 3500, 'history' => 6],
        'openrouter' => ['type' => 'openai', 'base' => 'https://openrouter.ai/api/v1', 'model' => 'meta-llama/llama-3.3-70b-instruct:free', 'result_chars' => 6000, 'history' => 8],
        'mistral'    => ['type' => 'openai', 'base' => 'https://api.mistral.ai/v1', 'model' => 'mistral-small-latest', 'result_chars' => 8000, 'history' => 10],
        'anthropic'  => ['type' => 'anthropic', 'base' => 'https://api.anthropic.com/v1', 'model' => 'claude-sonnet-5-5', 'result_chars' => 14000, 'history' => 12],
        'custom'     => ['type' => 'openai', 'base' => null, 'model' => null, 'result_chars' => 6000, 'history' => 8],   // tout service compatible OpenAI (Ollama, LM Studio…) via NEGOBOT_BASE_URL
    ],

    'max_tokens'   => (int) env('NEGOBOT_MAX_TOKENS', 1800),
    'max_steps'    => (int) env('NEGOBOT_MAX_STEPS', 7),         // tours d'outils par question
    'web_search'   => (bool) env('NEGOBOT_WEB_SEARCH', true),
    'web_max_uses' => (int) env('NEGOBOT_WEB_MAX_USES', 4),
    'tavily_key'   => env('TAVILY_API_KEY'),
    'daily_limit'  => (int) env('NEGOBOT_DAILY_LIMIT', 100),     // questions par utilisateur et par jour (protège le quota gratuit)
    'timeout'      => 90,

    // ── Assistant du PORTAIL client (même moteur gratuit, plafonds serrés pour économiser le quota) ──
    'portal_enabled'     => (bool) env('NEGOBOT_PORTAL', true),
    'portal_daily_user'  => (int) env('NEGOBOT_PORTAL_DAILY_USER', 12),     // questions « IA » par utilisateur et par jour (les réponses rapides sont illimitées)
    'portal_daily_total' => (int) env('NEGOBOT_PORTAL_DAILY_TOTAL', 300),   // plafond global de tous les clients par jour : le quota gratuit de l'équipe reste protégé
    'portal_max_steps'   => (int) env('NEGOBOT_PORTAL_MAX_STEPS', 3),
    'portal_max_tokens'  => (int) env('NEGOBOT_PORTAL_MAX_TOKENS', 650),
];
