<?php

namespace App\Controller;

use App\Entity\Badge;
use App\Service\FileUploader;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class BadgeImageController extends AbstractController
{
    /** Les images de badges sont stockées hors du web et servies ici, en image uniquement. */
    #[Route('/badge/{id}/image', name: 'app_badge_image', requirements: ['id' => '\d+'])]
    public function image(Badge $badge, FileUploader $uploader): Response
    {
        if (!$badge->getImage() || !is_file($path = $uploader->getPath('badges', $badge->getImage()))) {
            throw $this->createNotFoundException();
        }
        $response = new BinaryFileResponse($path);
        if (!\in_array($response->getFile()->getMimeType(), ['image/png', 'image/jpeg', 'image/webp'], true)) {
            throw $this->createNotFoundException();
        }
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->setPublic()->setMaxAge(3600);

        return $response;
    }
}
