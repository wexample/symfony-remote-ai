## Providers

`type` is one of `open_ai`, `openai_compatible`, `anthropic`, `ollama`, `tabpfn`, `typesafe`. `open_ai`, `anthropic`, `tabpfn` and `typesafe` answer at their public address unless `base_url` says otherwise, and nothing without a key; `openai_compatible` and `ollama` need a `base_url`, and their key only where the service asks one.

Each provider `<key>` is the client `ai_<key>` of `symfony-remote` — the service `wexample_symfony_remote.client.ai_<key>`, the remote `ai_<key>` —, so what `symfony-remote` gives a client applies: its `options` and its quota are set under `wexample_symfony_remote.clients.ai_<key>`.

## The registry

```php
public function __construct(private RemoteAiProviderRegistry $providers) {}

$this->providers->getKeys();             // ['open_ai', 'local', 'mistral']
$this->providers->getType('local');      // 'ollama'
$this->providers->getStatus('local');    // php-remote's RemoteStatus: unconfigured, up or down
$this->providers->getClient('local');    // php-remote-ai's ModelProviderClientInterface
```

A key that is not configured is refused with an `InvalidArgumentException`. `getStatus()` is the check of the provider's remote: asked once, whatever retries its client is allowed.
