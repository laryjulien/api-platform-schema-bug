<?php

declare(strict_types=1);

namespace App\Tests\Api;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use ApiPlatform\Symfony\Bundle\Test\Client;
use App\Entity\Session;
use App\Entity\SessionForceIri;
use App\Entity\SessionGenId;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Zenstruck\Foundry\Test\ResetDatabase;

class Test extends ApiTestCase
{
    use ResetDatabase;

    protected static ?bool $alwaysBootKernel = false;
    private Client $client;

    protected function setUp(): void
    {
        $this->client = self::createClient();
    }

    public function testSessionGetCollection(): void
    {
        $this->client->request(Request::METHOD_GET, '/api/sessions');

        self::assertResponseStatusCodeSame(Response::HTTP_OK);
        self::assertMatchesResourceCollectionJsonSchema(Session::class);
    }

    public function testSessionGenIdGetCollection(): void
    {
        $this->client->request(Request::METHOD_GET, '/api/session_gen_ids');

        self::assertResponseStatusCodeSame(Response::HTTP_OK);
        self::assertMatchesResourceCollectionJsonSchema(SessionGenId::class);
    }

    public function testSessionForceIriGetCollection(): void
    {
        $this->client->request(Request::METHOD_GET, '/api/session_force_iris');

        self::assertResponseStatusCodeSame(Response::HTTP_OK);
        self::assertMatchesResourceCollectionJsonSchema(SessionForceIri::class);
    }
}
