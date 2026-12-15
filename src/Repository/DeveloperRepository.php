<?php

namespace App\Repository;

// Подключаем сущность Developer с которой будет работать репозиторий
use App\Entity\Developer;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

// DeveloperRepository отвечает за получение и поиск данных о разрабах
// Он связывает контроллер с таблицей developer через сущность Developer

// ServiceEntityRepository предоставляет готовые методы для работы с записями в бд
class DeveloperRepository extends ServiceEntityRepository
{
    // Конструктор подключает репозиторий к сущности Developer
    // ManagerRegistry помогает Doctrine находить нужное подключение к бд
    // Благодаря этому контроллер может искать разрабов через этот репозиторий
    public function __construct(ManagerRegistry $registry)
    {
        // Передаем Doctrine информацию о том что репозиторий работает с Developer
        parent::__construct($registry, Developer::class);
    }

}
