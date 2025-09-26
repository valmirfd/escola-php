<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class ParentStudent extends Entity
{

    protected $dates   = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts   = [];


    /**
     * Método que retorna a imagem ou caminho conforme se fizer necessário
     *
     * @param string $classImage
     * @param string $sizeImage
     * @return mixed
     */
    public function image(string $classImage = '', string $sizeImage = 'regular')
    {
        if (empty($this->attributes['image'])) {

            return $this->handleWithEmptyImage($classImage);
        }

        if (is_string($this->attributes['image'])) {

            return $this->handleWithSingleImage($classImage, $sizeImage);
        }

        if (url_is('api/parents*')) {

            return $this->handleWithImagesForAPI();
        }
    }

    /// Métodos privados

    private function handleWithEmptyImage(string $classImage): string
    {

        if (url_is('api/parents*')) {

            return site_url('image/advert-no-image.png');
        }

        return img(
            [
                'src'       => route_to('web.image', 'advert-no-image.png', 'regular'),
                'alt'       => 'No image yet',
                'title'     => 'No image yet',
                'class'     => $classImage,
            ]
        );
    }


    private function handleWithSingleImage(string $classImage, string $sizeImage): string
    {

        if (url_is('api/adverts*')) {

            return $this->buildRouteForImageAPI($this->attributes['images']);
        }

        return img(
            [
                'src'       => route_to('web.image', $this->attributes['images'], $sizeImage),
                'alt'       => $this->attributes['title'],
                'title'     => $this->attributes['title'],
                'class'     => $classImage,
            ]
        );
    }


    private function handleWithImagesForAPI(): array
    {
        $images = [];

        foreach ($this->attributes['images'] as $image) {

            $images[] = $this->buildRouteForImageAPI($image->image);
        }

        return $images;
    }


    private function buildRouteForImageAPI(string $image): string
    {
        return route_to('web.image', $image, 'small');
    }
}
