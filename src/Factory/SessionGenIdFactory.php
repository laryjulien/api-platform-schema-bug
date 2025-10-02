<?php

namespace App\Factory;

use App\Entity\SessionGenId;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<SessionGenId>
 */
final class SessionGenIdFactory extends PersistentObjectFactory
{
    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    public function __construct()
    {
    }

    public static function class(): string
    {
        return SessionGenId::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    protected function defaults(): array|callable
    {
        return [
            'creator' => UserFactory::new(),
            'fromDate' => \DateTimeImmutable::createFromMutable(self::faker()->dateTimeThisYear('now')),
            'manager' => UserFactory::new(),
            'structure' => StructureFactory::new(),
            'toDate' => \DateTimeImmutable::createFromMutable(self::faker()->dateTimeThisYear()),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(SessionGenId $session): void {})
        ;
    }
}
