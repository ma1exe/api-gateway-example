<?php

declare(strict_types=1);

namespace ChatbotBundle\DTO;

use Symfony\Component\HttpFoundation\File\UploadedFile;

class AttachmentDTO
{
    private int $userId;
    private UploadedFile $file;

    public function __construct(int $userId, UploadedFile $file)
    {
        $this->userId = $userId;
        $this->file = $file;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getFile(): UploadedFile
    {
        return $this->file;
    }
}
