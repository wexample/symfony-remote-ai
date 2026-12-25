# symfony-remote-ai

Version: 6.0.2

The AI providers of a Symfony app — OpenAI and the services speaking its api, Anthropic, Ollama —, declared as symfony-remotes, their models asked through php-remote-ai

## Table of Contents

- [Installation](#installation)
- [Introduction](#introduction)

## Installation

```php
// config/bundles.php
Wexample\SymfonyRemote\WexampleSymfonyRemoteBundle::class => ['all' => true],
Wexample\SymfonyRemoteAi\WexampleSymfonyRemoteAiBundle::class => ['all' => true],
```

```yaml
# config/packages/wexample_symfony_remote_ai.yaml
wexample_symfony_remote_ai:
  providers:
    open_ai:
      type: open_ai
      api_key: '%env(OPENAI_API_KEY)%'
    local:
      type: ollama
      base_url: '%env(OLLAMA_URL)%'      # required: an Ollama server has no public address
    mistral:
      type: openai_compatible            # any service speaking OpenAI's api at its own url
      base_url: 'https://api.mistral.ai/v1'
      api_key: '%env(MISTRAL_API_KEY)%'
```

A key or a url left empty does not fail the app: the provider reads Unconfigured among the remotes.

`symfony-remote-ai` declares the AI providers of a Symfony app — OpenAI and the services speaking its api, Anthropic, Ollama, TabPFN, TypeSafe — as remotes of `symfony-remote`, each a client of `wexample/php-remote-ai`: what a discovery asks which models there are.

Each provider is a client declared through `symfony-remote`, so `remote:status` checks it: unconfigured while its url or its key is missing, otherwise up or down from one request.
