<?php

namespace App\Service;

use Filestack\FilestackClient;
use Filestack\FilestackException;
use Psr\Log\LoggerInterface;

class UploadService
{
    /**
     * @var FilestackClient
     */
    private $client;

    public function __construct(string $apiKey, private readonly LoggerInterface  $logger)
    {
        $this->client = new FilestackClient($apiKey);
    }

    public function upload($filepath): ?string
    {
        try {
            return $this->client->upload($filepath)->handle;
        } catch (FilestackException $exception) {
            $this->logger->error(self::class . ': ' . $exception->getMessage());
        }
        return null;
    }
}
