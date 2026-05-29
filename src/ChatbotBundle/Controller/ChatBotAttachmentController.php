<?php

declare(strict_types=1);

namespace ChatbotBundle\Controller;

use ApiBundle\Response\JsonResponseTrait;
use AuthBundle\Security\SecurityUser;
use ChatbotBundle\DTO\AttachmentDTO;
use ChatbotBundle\Service\ChatBotAttachmentProviderInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Security;

class ChatBotAttachmentController
{
    use JsonResponseTrait;

    private const MAX_FILE_SIZE = 1024 * 1024 * 32; // 32 MB

    private ChatBotAttachmentProviderInterface $chatBotAttachmentProvider;
    private Security $security;

    public function __construct(
        ChatBotAttachmentProviderInterface $chatBotAttachmentProvider,
        Security $security
    ) {
        $this->chatBotAttachmentProvider = $chatBotAttachmentProvider;
        $this->security = $security;
    }

    public function add(Request $request): JsonResponse
    {
        try {
            $file = $this->extractUploadedFileFromRequest($request);
        } catch (\InvalidArgumentException $exception) {
            return $this->createFailedResponse(
                Response::HTTP_BAD_REQUEST,
                $exception->getMessage(),
            );
        }

        $responseDTO = $this->chatBotAttachmentProvider->add(new AttachmentDTO(
            $this->getUserId(),
            $file,
        ));

        return $this->createSuccessResponse($responseDTO->jsonSerialize());
    }

    private function extractUploadedFileFromRequest(Request $request): UploadedFile
    {
        $file = current($request->files->all());

        if (!($file instanceof UploadedFile)) {
            throw new \InvalidArgumentException('Attachment file required');
        }

        if ($file->getSize() === false) {
            throw new \InvalidArgumentException('Attachemnt file size is not recognized');
        }

        if ($file->getSize() > self::MAX_FILE_SIZE) {
            throw new \InvalidArgumentException(sprintf(
                'Attachemnt file size can not be more than %d bytes',
                self::MAX_FILE_SIZE
            ));
        }

        return $file;
    }

    private function getUserId(): int
    {
        /** @var SecurityUser $user */
        $user = $this->security->getUser();

        return $user->getId();
    }
}
