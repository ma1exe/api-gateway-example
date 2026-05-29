<?php

declare(strict_types=1);

namespace ChatbotBundle\Service;

use ChatbotBundle\DTO\AttachmentDTO;
use ChatbotBundle\Service\DTO\AttachmentResponseDTO;

interface ChatBotAttachmentProviderInterface
{
    public function add(AttachmentDTO $dto): AttachmentResponseDTO;
}
