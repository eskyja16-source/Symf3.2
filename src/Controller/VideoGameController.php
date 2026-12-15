<?php

namespace App\Controller;

// Подключение классов которые нужны для работы контроллера
use App\Entity\VideoGame;
use App\Entity\Genre;
use App\Entity\Developer;
use App\Form\VideoGameType;
use App\Repository\VideoGameRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Routing\Attribute\Route;

// Контроллер для работы с играми
// Здесь находятся добавление просмотр изменение и удаление игр

// Route связывает адрес в браузере с этим контроллером
// Когда пользователь открывает адрес /video/game Symfony запускает нужный метод
#[Route('/video/game')]
class VideoGameController extends AbstractController
{
    // Список всех игр
    // Route указывает адрес страницы и разрешает GET запрос для получения списка
    #[Route('/', name: 'app_video_game_index', methods: ['GET'])]
    public function index(VideoGameRepository $repository): Response
    {
        // findAll получает все игры из таблицы video_game через репозиторий
        $games = $repository->findAll();

        // render связывает контроллер с Twig шаблоном
        // Передаем список игр в index.html.twig чтобы показать их пользователю
        return $this->render('video_game/index.html.twig', [
            'video_games' => $games,
        ]);
    }

    // Добавление новой игры
    // Route задает адрес страницы добавления игры
    // GET открывает форму а POST отправляет заполненные данные в контроллер
    #[Route('/new', name: 'app_video_game_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        // EntityManagerInterface связывает контроллер с бд через Doctrine
        // С его помощью можно искать жанры и разрабов а также сохранять новые записи
        EntityManagerInterface $entityManager,
        // KernelInterface помогает получить путь к главной папке проекта
        // Он нужен чтобы контроллер мог найти папку с фотографиями игр
        KernelInterface $kernel
    ): Response {

        // Создаем новый объект игры в который будут записываться введенные данные
        $videoGame = new VideoGame();

        // createForm связывает класс VideoGameType с объектом VideoGame
        // VideoGameType задает поля формы а VideoGame хранит данные игры
        $form = $this->createForm(VideoGameType::class, $videoGame);

        // handleRequest связывает форму с запросом из браузера
        // Получаем данные которые пользователь ввел и отправил через форму
        $form->handleRequest($request);

        // Проверяем отправлена ли форма и правильно ли заполнены поля
        // isSubmitted проверяет отправку а isValid проверяет правильность данных
        if ($form->isSubmitted() && $form->isValid()) {

            // Получаем названия жанра и разраба из формы убирая лишние пробелы
            $genreName = trim((string) $form->get('genre')->getData());
            $developerName = trim((string) $form->get('developer')->getData());

            // Получаем выбранную фотографию из формы
            $uploadedImage = $form->get('image')->getData();

            // Ищем такую же фотографию среди файлов которые уже лежат в папке проекта
            $imageName = $this->findExistingImage($uploadedImage, $kernel);

            // Проверяем чтобы жанр был указан
            if ($genreName === '') {
                $form->get('genre')->addError(
                    new FormError('Введите жанр игры')
                );
            }

            // Проверяем чтобы разраб был указан
            if ($developerName === '') {
                $form->get('developer')->addError(
                    new FormError('Введите разработчика')
                );
            }

            // Проверяем найдена ли выбранная фотография в папке проекта
            if ($imageName === null) {
                $form->get('image')->addError(
                    new FormError('Выберите существующую фотографию из папки проекта')
                );
            }

            // Если появились ошибки снова показываем форму с сообщениями
            if (!$form->isValid()) {
                return $this->render('video_game/new.html.twig', [
                    'video_game' => $videoGame,
                    'form' => $form,
                ]);
            }

            // Ищем такой жанр в бд через репозиторий сущности Genre
            // findOneBy ищет одну запись у которой название совпадает с введенным
            $genre = $entityManager->getRepository(Genre::class)
                ->findOneBy(['name' => $genreName]);

            // Если такого жанра еще нет в бд создаем новый объект Genre
            if (!$genre) {
                $genre = new Genre();
                $genre->setName($genreName);

                // persist подготавливает новый жанр к сохранению в бд
                $entityManager->persist($genre);
            }

            // Ищем разраба в бд через репозиторий сущности Developer
            $developer = $entityManager->getRepository(Developer::class)
                ->findOneBy(['name' => $developerName]);

            // Если такого разраба еще нет в бд создаем новую запись
            if (!$developer) {
                $developer = new Developer();
                $developer->setName($developerName);
                $entityManager->persist($developer);
            }

            // Связываем игру с найденным или созданным жанром и разрабом
            // Также записываем название фотографии которая уже существует в папке проекта
            $videoGame->setGenre($genre);
            $videoGame->setDeveloper($developer);
            $videoGame->setImage($imageName);

            // Подготавливаем новую игру к сохранению в бд
            $entityManager->persist($videoGame);

            // flush записывает все подготовленные изменения в бд
            $entityManager->flush();

            // addFlash создает временное сообщение которое Twig покажет пользователю
            $this->addFlash('success', 'Игра добавлена!');

            // redirectToRoute возвращает пользователя на страницу со списком игр
            return $this->redirectToRoute('app_video_game_index');
        }

        // Если форма еще не отправлена показываем страницу добавления игры
        return $this->render('video_game/new.html.twig', [
            'video_game' => $videoGame,
            'form' => $form,
        ]);
    }

    // Изменение игры
    // id в адресе нужен чтобы Symfony нашел нужную игру в бд
    // GET открывает форму изменения а POST отправляет новые данные
    #[Route('/{id}/edit', name: 'app_video_game_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        // VideoGame $videoGame получает игру из бд по id который указан в адресе
        VideoGame $videoGame,
        EntityManagerInterface $entityManager,
        KernelInterface $kernel
    ): Response {

        // Создаем форму для изменения данных уже найденной игры
        $form = $this->createForm(VideoGameType::class, $videoGame);

        // Передаем в форму текущий жанр и разраба чтобы они отображались при открытии страницы
        $form->get('genre')->setData($videoGame->getGenre()->getName());
        $form->get('developer')->setData($videoGame->getDeveloper()->getName());

        // Получаем новые данные которые пользователь отправил через форму
        $form->handleRequest($request);

        // Проверяем отправлена ли форма и правильно ли заполнены поля
        if ($form->isSubmitted() && $form->isValid()) {

            // Получаем новые названия жанра и разраба из формы
            $genreName = trim((string) $form->get('genre')->getData());
            $developerName = trim((string) $form->get('developer')->getData());

            // Получаем новую фотографию если пользователь ее выбрал
            $uploadedImage = $form->get('image')->getData();

            // Если новую фотографию не выбрали оставляем название старой
            $imageName = $videoGame->getImage();

            // Если выбрали другую фотографию проверяем ее наличие в папке проекта
            if ($uploadedImage !== null) {
                $imageName = $this->findExistingImage($uploadedImage, $kernel);
            }

            // Проверяем чтобы жанр был указан
            if ($genreName === '') {
                $form->get('genre')->addError(
                    new FormError('Введите жанр игры')
                );
            }

            // Проверяем чтобы разраб был указан
            if ($developerName === '') {
                $form->get('developer')->addError(
                    new FormError('Введите разработчика')
                );
            }

            // Проверяем существует ли выбранная фотография в папке проекта
            if ($imageName === null || !$this->isExistingImage($imageName, $kernel)) {
                $form->get('image')->addError(
                    new FormError('Фотография не найдена в папке проекта')
                );
            }

            // Если есть ошибки снова показываем форму изменения игры
            if (!$form->isValid()) {
                return $this->render('video_game/edit.html.twig', [
                    'video_game' => $videoGame,
                    'form' => $form,
                ]);
            }

            // Ищем выбранный жанр в бд
            $genre = $entityManager->getRepository(Genre::class)
                ->findOneBy(['name' => $genreName]);

            // Если такого жанра нет добавляем новый
            if (!$genre) {
                $genre = new Genre();
                $genre->setName($genreName);
                $entityManager->persist($genre);
            }

            // Ищем выбранного разраба в бд
            $developer = $entityManager->getRepository(Developer::class)
                ->findOneBy(['name' => $developerName]);

            // Если такого разраба нет добавляем нового
            if (!$developer) {
                $developer = new Developer();
                $developer->setName($developerName);
                $entityManager->persist($developer);
            }

            // Обновляем жанр разраба и фотографию игры
            $videoGame->setGenre($genre);
            $videoGame->setDeveloper($developer);
            $videoGame->setImage($imageName);

            // flush сохраняет изменения объекта VideoGame и новые записи в бд
            $entityManager->flush();

            // Показываем временное сообщение об успешном обновлении
            $this->addFlash('success', 'Игра обновлена!');

            // Возвращаем пользователя к списку игр
            return $this->redirectToRoute('app_video_game_index');
        }

        // Если форма еще не отправлена показываем страницу изменения игры
        return $this->render('video_game/edit.html.twig', [
            'video_game' => $videoGame,
            'form' => $form,
        ]);
    }

    // Удаление игры
    // Route связывает адрес с методом удаления и разрешает только POST запрос
    #[Route('/{id}', name: 'app_video_game_delete', methods: ['POST'])]
    public function delete(
        Request $request,
        VideoGame $videoGame,
        EntityManagerInterface $entityManager
    ): Response {

        // Проверяем защитный токен который пришел из формы удаления в Twig шаблоне
        // Это нужно чтобы убедиться что запрос на удаление отправлен правильно
        if ($this->isCsrfTokenValid(
            'delete' . $videoGame->getId(),
            $request->getPayload()->getString('_token')
        )) {

            // remove помечает выбранную игру для удаления из бд
            $entityManager->remove($videoGame);

            // flush выполняет удаление записи из таблицы
            $entityManager->flush();

            // Показываем сообщение об успешном удалении
            $this->addFlash('success', 'Игра удалена!');

        } else {
            // Если защитный токен не прошел проверку показываем сообщение об ошибке
            $this->addFlash('error', 'Ошибка при удалении игры!');
        }

        // После удаления или ошибки возвращаемся к списку игр
        return $this->redirectToRoute('app_video_game_index');
    }

    // Поиск фотографии среди файлов проекта
    // Этот метод используется при добавлении и изменении игры
    // Он проверяет совпадает ли выбранная фотография с одной из фотографий в папке uploads/games
    private function findExistingImage(
        ?UploadedFile $uploadedImage,
        KernelInterface $kernel
    ): ?string {

        // Проверяем выбрана ли фотография и правильно ли она загружена
        if ($uploadedImage === null || !$uploadedImage->isValid()) {
            return null;
        }

        // Получаем формат выбранной фотографии и переводим его в маленькие буквы
        $extension = strtolower($uploadedImage->guessExtension() ?? '');

        // Разрешаем только указанные форматы фотографий
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
            return null;
        }

        // Получаем путь к папке с фотографиями через KernelInterface
        $directory = $kernel->getProjectDir() . '/public/uploads/games';

        // Проверяем существует ли эта папка
        if (!is_dir($directory)) {
            return null;
        }

        // Создаем хеш выбранной фотографии чтобы сравнить ее с файлами в папке
        $uploadedHash = hash_file('sha256', $uploadedImage->getPathname());

        if ($uploadedHash === false) {
            return null;
        }

        // Просматриваем все файлы которые находятся в папке с фотографиями
        foreach (glob($directory . '/*') ?: [] as $file) {

            // Пропускаем все что не является обычным файлом
            if (!is_file($file)) {
                continue;
            }

            // Получаем формат найденного файла
            $existingExtension = strtolower(pathinfo($file, PATHINFO_EXTENSION));

            // Пропускаем файлы с неподходящим форматом
            if (!in_array($existingExtension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
                continue;
            }

            // Сравниваем хеш выбранной и существующей фотографий
            // Если они совпадают значит содержимое фотографий одинаковое
            $existingHash = hash_file('sha256', $file);

            if ($existingHash !== false && hash_equals($existingHash, $uploadedHash)) {
                // Возвращаем только название найденного файла чтобы записать его в бд
                return basename($file);
            }
        }

        // Если такой фотографии в папке нет возвращаем null
        return null;
    }

    // Проверка наличия фотографии в папке проекта
    // Этот метод используется при изменении игры чтобы проверить старую или новую фотографию
    private function isExistingImage(
        string $imageName,
        KernelInterface $kernel
    ): bool {

        // Проверяем чтобы название файла было указано и в нем не было постороннего пути
        if ($imageName === '' || basename($imageName) !== $imageName) {
            return false;
        }

        // Проверяем существует ли файл по этому пути
        // Если файл найден возвращается true если нет возвращается false
        return is_file(
            $kernel->getProjectDir()
            . '/public/uploads/games/'
            . $imageName
        );
    }
}
