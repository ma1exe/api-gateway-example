<?php

declare(strict_types=1);

namespace ChatbotBundle\Infrastructure\DataProvider;

use ApiBundle\Response\JsonResponseTrait;
use ChatbotBundle\Exception\Attachment\GetAttachmentException;
use ChatbotBundle\Exception\Attachment\UploadAttachmentException;
use ChatbotBundle\DTO\AttachmentDTO;
use ChatbotBundle\Service\ChatBotAttachmentProviderInterface;
use ChatbotBundle\Service\DTO\AttachmentResponseDTO;
use Ramsey\Uuid\Uuid;
use Symfony\Component\String\Slugger\SluggerInterface;
use UniSender\ChatbotClient\Client\Attachment\AttachmentClientInterface;
use UniSender\FileStorageFacade\PathDescription\User\ChatBot\AttachmentChatBotPathDescription;
use UniSender\FileStorageFacade\Service\FileManagerInterface;
use UniSender\FileStorageFacade\VO\File;

class ChatBotAttachmentProvider implements ChatBotAttachmentProviderInterface
{
    use JsonResponseTrait;

    private AttachmentClientInterface $chatBotAttachmentClient;

    private FileManagerInterface $fileManager;

    private SluggerInterface $slugger;

    public function __construct(
        AttachmentClientInterface $chatBotAttachmentClient,
        FileManagerInterface $fileManager,
        SluggerInterface $slugger
    ) {
        $this->chatBotAttachmentClient = $chatBotAttachmentClient;
        $this->fileManager = $fileManager;
        $this->slugger = $slugger;
    }

    public function add(AttachmentDTO $dto): AttachmentResponseDTO
    {
        $time = time();

        $generatedFileName = $this->generateFileName(
            pathinfo($dto->getFile()->getClientOriginalName(), \PATHINFO_FILENAME),
            $dto->getFile()->getClientOriginalExtension()
        );

        $result = $this->fileManager->writeFile(
            new AttachmentChatBotPathDescription($time, $dto->getUserId(), $generatedFileName),
            $dto->getFile()->getContent()
        );

        if (!$result) {
            throw new UploadAttachmentException('Unable to save file');
        }

        [$width, $height] = @getimagesize($dto->getFile()->getRealPath());

        $savedFile = $this->getFile($dto->getUserId(), $time, $generatedFileName);

        return new AttachmentResponseDTO(
            $savedFile->getMimetype(),
            $savedFile->getPublicUrl(),
            $width ?: 0,
            $height ?: 0
        );
    }

    private function generateFileName(string $clientOriginalName, string $clientOriginalExtension): string
    {
        if ($clientOriginalName === '') {
            $result = Uuid::uuid4()->toString();
        } else {
            $result = $this->slugger->slug($clientOriginalName)->toString();
        }

        if ($clientOriginalExtension !== '') {
            $result = $result . '.' . $this->slugger->slug($clientOriginalExtension)->toString();
        }

        return $result;
    }

    private function getFile(int $userId, int $time, string $filename): File
    {
        $resource = $this->fileManager->get(
            new AttachmentChatBotPathDescription($time, $userId, $filename),
        );

        if (!($resource instanceof File)) {
            throw new GetAttachmentException('Failed to get the file');
        }

        return $resource;
    }
}
