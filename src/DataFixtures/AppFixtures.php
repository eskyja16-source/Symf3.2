<?php

namespace App\DataFixtures;

use App\Entity\Developer;
use App\Entity\Genre;
use App\Entity\VideoGame;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

// этот класс добавляет примеры жанров разрабов и игр в бд
class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // создаём жанры
        $action = new Genre();
        $action->setName('Экшен');
        $manager->persist($action);

        $strategy = new Genre();
        $strategy->setName('Стратегия');
        $manager->persist($strategy);

        $rpg = new Genre();
        $rpg->setName('RPG');
        $manager->persist($rpg);

        // создаём разрабов
        $rockstar = new Developer();
        $rockstar->setName('Rockstar Games');
        $manager->persist($rockstar);

        $valve = new Developer();
        $valve->setName('Valve');
        $manager->persist($valve);

        $riot = new Developer();
        $riot->setName('Riot Games');
        $manager->persist($riot);

        // создаём gta5
        $gta = new VideoGame();
        $gta->setName('gta5');
        $gta->setReleaseYear(2013);
        $gta->setDescription('открытый мир');
        $gta->setPrice(2999);
        $gta->setAgeLimit(18);
        $gta->setImage('gta5.png');
        $gta->setGenre($action);
        $gta->setDeveloper($rockstar);
        $manager->persist($gta);

        // создаём dota2
        $dota = new VideoGame();
        $dota->setName('dota2');
        $dota->setReleaseYear(2013);
        $dota->setDescription('моба');
        $dota->setPrice(0);
        $dota->setAgeLimit(16);
        $dota->setImage('dota2.jpg');
        $dota->setGenre($strategy);
        $dota->setDeveloper($valve);
        $manager->persist($dota);

        // создаём lol
        $lol = new VideoGame();
        $lol->setName('lol');
        $lol->setReleaseYear(2009);
        $lol->setDescription('моба');
        $lol->setPrice(0);
        $lol->setAgeLimit(12);
        $lol->setImage('lol.jpg');
        $lol->setGenre($strategy);
        $lol->setDeveloper($riot);
        $manager->persist($lol);

        // сохраняем все в бд
        $manager->flush();
    }
}
