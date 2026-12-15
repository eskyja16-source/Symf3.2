<?php

namespace App\Entity;

// Подключаем классы для работы с разрабом связями и бд
use App\Repository\DeveloperRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

// Developer — это разраб игры
// Здесь хранятся названия разрабов и список их игр

// Entity связывает этот класс с таблицей developer в бд
// DeveloperRepository используется для поиска и получения данных об этом разрабе
#[ORM\Entity(repositoryClass: DeveloperRepository::class)]
class Developer
{
    // Айди разраба создается автоматически и используется для отличия записей в бд
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Название компании разраба которое будет храниться в таблице developer
    #[ORM\Column(length: 255)]
    private ?string $name = null;

    // Список игр которые относятся к этому разрабу
    // OneToMany означает что одному разрабу может соответствовать много игр
    // mappedBy указывает на поле developer в классе VideoGame где хранится связь с разрабом
    #[ORM\OneToMany(targetEntity: VideoGame::class, mappedBy: 'developer')]
    private Collection $videoGames;

    // При создании разраба сразу создаем пустой список игр
    // ArrayCollection позволяет добавлять и удалять игры из этого списка
    public function __construct()
    {
        $this->videoGames = new ArrayCollection();
    }

    // Получаем айди разраба из объекта
    // Этот метод может использоваться в контроллере когда нужно узнать айди разраба
    public function getId(): ?int
    {
        return $this->id;
    }

    // Получаем название разраба чтобы использовать его в контроллере или показать на странице
    public function getName(): ?string
    {
        return $this->name;
    }

    // Меняем название разраба и возвращаем обновленный объект
    // Контроллер может использовать этот метод когда нужно изменить название
    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    // Получаем список всех игр которые связаны с этим разрабом
    // Этот список можно использовать чтобы посмотреть какие игры выпустила компания
    public function getVideoGames(): Collection
    {
        return $this->videoGames;
    }

    // Добавляем игру в список игр этого разраба
    // Этот метод связывает объект Developer с объектом VideoGame
    public function addVideoGame(VideoGame $videoGame): static
    {
        // Проверяем чтобы игра не добавилась два раза
        if (!$this->videoGames->contains($videoGame)) {
            $this->videoGames->add($videoGame);

            // Записываем этого разраба в саму игру
            // Так связь сохраняется и со стороны класса VideoGame
            $videoGame->setDeveloper($this);
        }

        return $this;
    }

    // Убираем игру из списка этого разраба
    // Если игра была связана с этим разрабом также убираем обратную связь
    public function removeVideoGame(VideoGame $videoGame): static
    {
        if ($this->videoGames->removeElement($videoGame)) {

            // Если у игры был этот разраб убираем связь
            if ($videoGame->getDeveloper() === $this) {
                $videoGame->setDeveloper(null);
            }
        }

        return $this;
    }
}
