<?php

namespace App\Repository;

// Подключаем сущность Genre с которой будет работать репозиторий
use App\Entity\Genre;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

// GenreRepository отвечает за получение и поиск данных о жанрах
// Он связывает контроллер с таблицей genre через сущность Genre

// ServiceEntityRepository предоставляет готовые методы для работы с записями в бд
class GenreRepository extends ServiceEntityRepository
{
    // Конструктор подключает репозиторий к сущности Genre
    // ManagerRegistry помогает Doctrine находить нужное подключение к бд
    // Благодаря этому контроллер может искать жанры через этот репозиторий
    public function __construct(ManagerRegistry $registry)
    {
        // Передаем Doctrine информацию о том что репозиторий работает с Genre
        parent::__construct($registry, Genre::class);
    }

}
