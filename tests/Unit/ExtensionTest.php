<?php

namespace Wexample\SymfonyRemoteAi\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Wexample\PhpRemoteAi\Class\AnthropicClient;
use Wexample\PhpRemoteAi\Class\OllamaClient;
use Wexample\PhpRemoteAi\Class\OpenAiClient;
use Wexample\SymfonyRemoteAi\DependencyInjection\WexampleSymfonyRemoteAiExtension;
use Wexample\SymfonyRemoteAi\Service\RemoteAiProviderRegistry;

class ExtensionTest extends TestCase
{
    private const array PROVIDERS = [
        'claude' => ['type' => 'anthropic', 'api_key' => 'secret'],
        'local' => ['type' => 'ollama', 'base_url' => 'http://ollama:11434'],
        'mistral' => ['type' => 'openai_compatible', 'base_url' => 'https://api.mistral.ai/v1', 'api_key' => 'other'],
    ];

    public function testEachProviderIsAClientOfSymfonyRemote(): void
    {
        $container = new ContainerBuilder();
        $container->prependExtensionConfig('wexample_symfony_remote_ai', ['providers' => self::PROVIDERS]);

        (new WexampleSymfonyRemoteAiExtension())->prepend($container);

        $this->assertSame([
            'ai_claude' => [
                'class' => AnthropicClient::class,
                'label' => 'Anthropic (claude)',
                'base_url' => 'https://api.anthropic.com/v1',
                'api_key' => 'secret',
                'api_key_required' => true,
            ],
            // No key: an Ollama server asks none, and the remote reads Up without one.
            'ai_local' => [
                'class' => OllamaClient::class,
                'label' => 'Ollama (local)',
                'base_url' => 'http://ollama:11434',
                'api_key_required' => false,
            ],
            'ai_mistral' => [
                'class' => OpenAiClient::class,
                'label' => 'OpenAI-compatible (mistral)',
                'base_url' => 'https://api.mistral.ai/v1',
                'api_key' => 'other',
                'api_key_required' => false,
            ],
        ], $container->getExtensionConfig('wexample_symfony_remote')[0]['clients']);
    }

    public function testWithoutProvidersNoClientIsDeclared(): void
    {
        $container = new ContainerBuilder();

        (new WexampleSymfonyRemoteAiExtension())->prepend($container);

        $this->assertSame([], $container->getExtensionConfig('wexample_symfony_remote'));
    }

    public function testTheRegistryIsHandedEachProvidersClientAndType(): void
    {
        $container = new ContainerBuilder();

        (new WexampleSymfonyRemoteAiExtension())->load([['providers' => self::PROVIDERS]], $container);

        $registry = $container->getDefinition(RemoteAiProviderRegistry::class);
        $this->assertSame(['claude' => 'anthropic', 'local' => 'ollama', 'mistral' => 'openai_compatible'], $registry->getArgument('$types'));

        $locator = $container->getDefinition((string) $registry->getArgument('$clients'));
        $this->assertSame(
            ['claude' => 'wexample_symfony_remote.client.ai_claude', 'local' => 'wexample_symfony_remote.client.ai_local', 'mistral' => 'wexample_symfony_remote.client.ai_mistral'],
            array_map(static fn ($reference): string => (string) $reference->getValues()[0], $locator->getArgument(0))
        );
    }
}
