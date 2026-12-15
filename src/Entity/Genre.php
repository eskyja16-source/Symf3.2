<?php

namespace App\Entity;

// Подключаем классы для работы с жанром связями и бд
use App\Repository\GenreRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

// Genre — это жанр игры
// Здесь хранятся названия жанров и список игр каждого жанра

// Entity связывает этот класс с таблицей genre в бд
// GenreRepository используется для поиска и получения данных о жанрах
#[ORM\Entity(repositoryClass: GenreRepository::class)]
class Genre
{
    // Айди жанра создается автоматически и используется для отличия записей в бд
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Название жанра которое будет храниться в таблице genre
    #[ORM\Column(length: 255)]
    private ?string $name = null;

    // Список игр которые относятся к этому жанру
    // OneToMany означает что одному жанру может соответствовать много игр
    // mappedBy указывает на поле genre в классе VideoGame где хранится связь с жанром
    #[ORM\OneToMany(targetEntity: VideoGame::class, mappedBy: 'genre')]
    private Collection $videoGames;

    // При создании жанра сразу создаем пустой список игр
    // ArrayCollection позволяет добавлять и удалять игры из этого списка
    public function __construct()
    {
        $this->videoGames = new ArrayCollection();
    }

    // Получаем айди жанра из объекта
    // Этот метод может использоваться в контроллере когда нужно узнать айди жанра
    public function getId(): ?int
    {
        return $this->id;
    }

    // Получаем название жанра чтобы использовать его в контроллере или показать на странице
    public function getName(): ?string
    {
        return $this->name;
    }

    // Меняем название жанра и возвращаем обновленный объект
    // Контроллер может использовать этот метод когда нужно изменить название
    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    // Получаем список всех игр которые относятся к этому жанру
    // Этот список можно использовать чтобы посмотреть какие игры входят в жанр
    public function getVideoGames(): Collection
    {
        return $this->videoGames;
    }

    // Добавляем игру в список игр этого жанра
    // Этот метод связывает объект Genre с объектом VideoGame
    public function addVideoGame(VideoGame $videoGame): static
    {
        // Проверяем чтобы одна и та же игра не добавилась два раза
        if (!$this->videoGames->contains($videoGame)) {
            $this->videoGames->add($videoGame);

            // Записываем выбранный жанр в саму игру
            // Так связь сохраняется и со стороны класса VideoGame
            $videoGame->setGenre($this);
        }

        return $this;
    }

    // Убираем игру из списка этого жанра
    // Если игра была связана с этим жанром также убираем обратную связь
    public function removeVideoGame(VideoGame $videoGame): static
    {
        if ($this->videoGames->removeElement($videoGame)) {

            // Если у игры был этот жанр убираем его
            if ($videoGame->getGenre() === $this) {
                $videoGame->setGenre(null);
            }
        }

        return $this;
    }
}
