<?php

namespace App\Repository;

// Подключаем сущность VideoGame с которой будет работать репозиторий
use App\Entity\VideoGame;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

// VideoGameRepository отвечает за получение и поиск данных об играх
// Он связывает контроллер с таблицей video_game через сущность VideoGame

// ServiceEntityRepository дает готовые методы для работы с записями в бд
class VideoGameRepository extends ServiceEntityRepository
{
    // Конструктор подключает репозиторий к сущности VideoGame
    // ManagerRegistry помогает Doctrine находить нужное подключение к бд
    // После этого контроллер может использовать этот репозиторий для получения игр
    public function __construct(ManagerRegistry $registry)
    {
        // Передаем Doctrine информацию о том что этот репозиторий работает с VideoGame
        parent::__construct($registry, VideoGame::class);
    }

}
