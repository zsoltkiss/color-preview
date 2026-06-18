<?php

namespace Zsoltkiss\ColorPreview;

require 'vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class Preview
{
    public static function showColor()
    {
        $loader = new FilesystemLoader(__DIR__ . '/templates');
        $twig = new Environment($loader);

        $color = urldecode($_GET['color']);

        echo $twig->render('result.html.twig', [
            'customColor'=> $color
        ]);
    }
}

