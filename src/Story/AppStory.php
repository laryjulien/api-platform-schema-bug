<?php

namespace App\Story;

use App\Factory\SessionFactory;
use App\Factory\SessionForceIriFactory;
use App\Factory\SessionGenIdFactory;
use App\Factory\StructureFactory;
use App\Factory\StructureTypeFactory;
use App\Factory\UserFactory;
use Zenstruck\Foundry\Attribute\AsFixture;
use Zenstruck\Foundry\Story;

#[AsFixture(name: 'main')]
final class AppStory extends Story
{
    public function build(): void
    {
        $user = UserFactory::createOne([
            'id' => 1,
        ]);
        $anotherUser = UserFactory::createOne([
            'id' => 2,
        ]);
        $structureType = StructureTypeFactory::createOne([
            'id' => 1,
        ]);
        $anotherStructureType = StructureTypeFactory::createOne([
            'id' => 2,
        ]);
        $structure = StructureFactory::createOne([
            'id' => 1,
            'type' => $structureType,
        ]);
        $anotherStructure = StructureFactory::createOne([
            'id' => 1,
            'type' => $anotherStructureType,
        ]);

        SessionFactory::createOne([
            'id' => 1,
            'creator' => $user,
            'manager' => $anotherUser,
            'structure' => $structure,
        ]);
        SessionFactory::createOne([
            'id' => 2,
            'creator' => $anotherUser,
            'manager' => $anotherUser,
            'structure' => $anotherStructure,
        ]);
        SessionFactory::createOne([
            'id' => 3,
            'creator' => $user,
            'manager' => $user,
            'structure' => $anotherStructure,
        ]);

        SessionGenIdFactory::createOne([
            'id' => 1,
            'creator' => $user,
            'manager' => $anotherUser,
            'structure' => $structure,
        ]);
        SessionGenIdFactory::createOne([
            'id' => 2,
            'creator' => $anotherUser,
            'manager' => $anotherUser,
            'structure' => $anotherStructure,
        ]);
        SessionGenIdFactory::createOne([
            'id' => 3,
            'creator' => $user,
            'manager' => $user,
            'structure' => $anotherStructure,
        ]);

        SessionForceIriFactory::createOne([
            'id' => 1,
            'creator' => $user,
            'manager' => $anotherUser,
            'structure' => $structure,
        ]);
        SessionForceIriFactory::createOne([
            'id' => 2,
            'creator' => $anotherUser,
            'manager' => $anotherUser,
            'structure' => $anotherStructure,
        ]);
        SessionForceIriFactory::createOne([
            'id' => 3,
            'creator' => $user,
            'manager' => $user,
            'structure' => $anotherStructure,
        ]);
    }
}
