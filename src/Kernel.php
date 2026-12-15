<?php

namespace App;
// подключение основных классов для работы приложения
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

// Kernel — главный класс приложения симфони (настройка и запуск)
class Kernel extends BaseKernel
{
    // Подключаем настройки и запуска приложения.
    use MicroKernelTrait;
}
