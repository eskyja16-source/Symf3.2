<?php

namespace App\Form;

// Подключаем сущность VideoGame с которой будет связана форма
use App\Entity\VideoGame;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

// VideoGameType отвечает за форму добавления и изменения игры
// Эта форма используется в VideoGameController и отображается через Twig шаблоны
class VideoGameType extends AbstractType
{
    // buildForm создает поля которые пользователь увидит на странице
    // Контроллер передает эту форму в Twig а пользователь заполняет ее в браузере
    public function buildForm(
        FormBuilderInterface $builder,
        array $options
    ): void {
        $builder
            // Поле для названия игры
            // TextType создает обычное текстовое поле для ввода названия
            ->add('name', TextType::class, [
                'label' => 'Название игры',
            ])

            // Поле для года выпуска
            // IntegerType позволяет вводить целое число
            ->add('releaseYear', IntegerType::class, [
                'label' => 'Год выпуска',
            ])

            // Большое поле для описания игры
            // TextareaType создает поле в котором удобно писать несколько строк текста
            ->add('description', TextareaType::class, [
                'label' => 'Описание игры',
                'attr' => [
                    'rows' => 4,
                ],
            ])

            // Поле для цены игры
            // NumberType позволяет вводить числовое значение с дробной частью
            ->add('price', NumberType::class, [
                'label' => 'Цена',
                'scale' => 2,
            ])

            // Поле для возрастного рейтинга
            // IntegerType используется потому что рейтинг указывается целым числом
            ->add('ageLimit', IntegerType::class, [
                'label' => 'Возрастной рейтинг',
            ])

            // Поле для ввода жанра игры
            // mapped false означает что Symfony не записывает это значение напрямую в VideoGame
            // Контроллер отдельно ищет или создает жанр в бд и связывает его с игрой
            ->add('genre', TextType::class, [
                'label' => 'Жанр',
                'mapped' => false,
            ])

            // Поле для ввода разраба игры
            // Это поле тоже обрабатывается отдельно в контроллере и связывается с сущностью Developer
            ->add('developer', TextType::class, [
                'label' => 'Разработчик',
                'mapped' => false,
            ])

            // Поле для выбора обложки игры с компьютера
            // FileType позволяет выбрать файл а контроллер проверяет есть ли такая фотография в папке проекта
            // mapped false означает что выбранный файл не записывается напрямую в поле image сущности VideoGame
            ->add('image', FileType::class, [
                'label' => 'Выбрать обложку',
                'mapped' => false,
                'required' => false,
                // accept указывает браузеру какие форматы файлов можно выбирать
                'attr' => [
                    'accept' => 'image/jpeg,image/png,image/webp,image/gif',
                ],
            ]);
    }

    // configureOptions настраивает связь формы с сущностью VideoGame
    // Благодаря data_class Symfony понимает с каким объектом работать при заполнении основных полей
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => VideoGame::class,
        ]);
    }
}
