<?php

namespace Wexample\SymfonyRemoteAi\Tests\Unit;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ServiceLocator;
use Wexample\PhpRemote\Class\RemoteRegistry;
use Wexample\PhpRemote\Class\RemoteStatus;
use Wexample\PhpRemote\Enum\RemoteState;
use Wexample\PhpRemote\Interface\RemoteInterface;
use Wexample\PhpRemoteAi\Class\OllamaClient;
use Wexample\SymfonyRemoteAi\Service\RemoteAiProviderRegistry;

class RemoteAiProviderRegistryTest extends TestCase
{
    private function registry(): RemoteAiProviderRegistry
    {
        $client = new OllamaClient('http://ollama:11434');
        $remote = new class () implements RemoteInterface {
            public function getKey(): string
            {
                return 'ai_local';
            }

            public function getLabel(): string
            {
                return 'Ollama (local)';
            }

            public function checkStatus(): RemoteStatus
            {
                return RemoteStatus::unconfigured('Missing: base_url.');
            }
        };

        return new RemoteAiProviderRegistry(
            new ServiceLocator(['local' => static fn (): OllamaClient => $client]),
            ['local' => 'ollama'],
            new RemoteRegistry([$remote])
        );
    }

    public function testAProviderIsFoundByItsKeyWithItsTypeAndItsClient(): void
    {
        $registry = $this->registry();

        $this->assertSame(['local'], $registry->getKeys());
        $this->assertTrue($registry->has('local'));
        $this->assertFalse($registry->has('unknown'));
        $this->assertSame('ollama', $registry->getType('local'));
        $this->assertInstanceOf(OllamaClient::class, $registry->getClient('local'));
    }

    public function testItsStatusIsTheOneOfItsRemote(): void
    {
        $this->assertSame(RemoteState::Unconfigured, $this->registry()->getStatus('local')->state);
    }

    public function testAProviderNotConfiguredIsRefused(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->registry()->getClient('unknown');
    }
}
