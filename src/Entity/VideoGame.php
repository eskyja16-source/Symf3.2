<?php

namespace App\Entity;

// Подключаем классы для работы с бд таблицей и проверкой данных
use App\Repository\VideoGameRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

// VideoGame — это основная сущность проекта в ней хранятся данные об играх
// Каждая игра имеет название год выпуска описание цену возрастной рейтинг и обложку
// Также у каждой игры есть жанр и разраб

// Entity связывает этот класс с таблицей video_game в бд
// VideoGameRepository используется для поиска и получения данных об играх
#[ORM\Entity(repositoryClass: VideoGameRepository::class)]
class VideoGame
{
    // Айди игры создается автоматически и используется для отличия записей в бд
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Название игры не должно быть пустым и не <255
    // Assert проверяет введенные данные перед тем как они будут сохранены в бд
    #[Assert\NotBlank(message: 'Введите название игры')]
    #[Assert\Length(
        max: 255,
        maxMessage: 'Название должно быть <255 символов'
    )]
    #[ORM\Column(length: 255)]
    private ?string $name = null;

    // Год выпуска должен быть 1950-2100 и не пустой
    // Range проверяет чтобы введенное число попадало в указанный промежуток
    #[Assert\NotBlank(message: 'Введите год выпуска')]
    #[Assert\Range(
        min: 1950,
        max: 2100,
        notInRangeMessage: 'Год должен быть от {{ min }} до {{ max }}'
    )]
    #[ORM\Column]
    private ?int $releaseYear = null;

    // Описание игры хранится в текстовом поле таблицы video_game
    // NotBlank проверяет чтобы пользователь обязательно заполнил это поле
    #[Assert\NotBlank(message: 'Введите описание игры')]
    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    // Цена игры не может быть отрицательной
    // PositiveOrZero разрешает вводить ноль или положительное число
    #[Assert\NotBlank(message: 'Введите цену')]
    #[Assert\PositiveOrZero(message: 'Цена не может быть отрицательной')]
    #[ORM\Column]
    private ?float $price = null;

    // Возрастной рейтинг игры может быть только 0 6 12 16 или 18
    // Choice проверяет чтобы пользователь выбрал одно из этих значений
    #[Assert\NotBlank(message: 'Введите возрастной рейтинг')]
    #[Assert\Choice(
        choices: [0, 6, 12, 16, 18],
        message: 'Выберите рейтинг: 0, 6, 12, 16 или 18'
    )]
    #[ORM\Column]
    private ?int $ageLimit = null;

    // Здесь хранится название файла с фоткой игры
    // Сам файл находится в папке проекта а в бд записывается только его название
    #[ORM\Column(length: 255)]
    private ?string $image = null;

    // У каждой игры один жанр но в одном жанре может быть много игр
    // ManyToOne связывает игру с одним жанром из таблицы genre
    // inversedBy указывает на список игр videoGames в классе Genre
    // В таблице video_game хранится айди жанра в поле genre_id
    #[ORM\ManyToOne(inversedBy: 'videoGames')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Genre $genre = null;

    // У каждой игры один разраб но у разраба может быть много игр
    // ManyToOne связывает игру с одним разрабом из таблицы developer
    // inversedBy указывает на список игр videoGames в классе Developer
    // В таблице video_game хранится айди разраба в поле developer_id
    #[ORM\ManyToOne(inversedBy: 'videoGames')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Developer $developer = null;

    // Получаем айди игры чтобы использовать его в контроллере или на странице
    public function getId(): ?int
    {
        return $this->id;
    }

    // Получаем название игры чтобы показать его на странице или использовать в контроллере
    public function getName(): ?string
    {
        return $this->name;
    }

    // Записываем новое название игры в объект
    // Контроллер использует этот метод когда пользователь добавляет или изменяет игру
    public function setName(string $name): static
    {
        $this->name = $name;
        return $this;
    }

    // Получаем год выпуска игры
    public function getReleaseYear(): ?int
    {
        return $this->releaseYear;
    }

    // Записываем новый год выпуска в объект игры
    public function setReleaseYear(int $releaseYear): static
    {
        $this->releaseYear = $releaseYear;
        return $this;
    }

    // Получаем описание игры чтобы показать его на странице
    public function getDescription(): ?string
    {
        return $this->description;
    }

    // Записываем новое описание игры
    public function setDescription(string $description): static
    {
        $this->description = $description;
        return $this;
    }

    // Получаем цену игры
    public function getPrice(): ?float
    {
        return $this->price;
    }

    // Записываем новую цену игры
    public function setPrice(float $price): static
    {
        $this->price = $price;
        return $this;
    }

    // Получаем возрастной рейтинг игры
    public function getAgeLimit(): ?int
    {
        return $this->ageLimit;
    }

    // Записываем новый возрастной рейтинг игры
    public function setAgeLimit(int $ageLimit): static
    {
        $this->ageLimit = $ageLimit;
        return $this;
    }

    // Получаем название файла с фото чтобы показать обложку на странице
    public function getImage(): ?string
    {
        return $this->image;
    }

    // Записываем название файла с фото в объект игры
    public function setImage(string $image): static
    {
        $this->image = $image;
        return $this;
    }

    // Получаем жанр который связан с этой игрой
    // Через этот метод контроллер или Twig может узнать жанр игры
    public function getGenre(): ?Genre
    {
        return $this->genre;
    }

    // Устанавливаем жанр для игры и связываем ее с объектом Genre
    // После этого у игры будет выбранный жанр
    public function setGenre(?Genre $genre): static
    {
        $this->genre = $genre;
        return $this;
    }

    // Получаем разраба который связан с этой игрой
    // Через этот метод контроллер или Twig может узнать кто создал игру
    public function getDeveloper(): ?Developer
    {
        return $this->developer;
    }

    // Устанавливаем разраба для игры и связываем ее с объектом Developer
    // После этого у игры будет выбранный разраб
    public function setDeveloper(?Developer $developer): static
    {
        $this->developer = $developer;
        return $this;
    }
}
