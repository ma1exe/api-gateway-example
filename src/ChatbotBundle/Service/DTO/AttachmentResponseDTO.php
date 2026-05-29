<?php

declare(strict_types=1);

namespace ChatbotBundle\Service\DTO;

class AttachmentResponseDTO implements \JsonSerializable
{
    private string $mimeType;
    private string $publicUrl;

    public function __construct(string $mimeType, string $publicUrl, int $width, int $height)
    {
        $this->mimeType = $mimeType;
        $this->publicUrl = $publicUrl;
        $this->width = $width;
        $this->height = $height;
    }

    public function jsonSerialize(): array
    {
        return [
            'type' => $this->mimeType,
            'url' => $this->publicUrl,
            'width' => $this->width,
            'height' => $this->height,
        ];
    }
}
