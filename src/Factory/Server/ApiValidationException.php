<?php

declare(strict_types=1);

namespace SimpleAsFuck\ApiToolkit\Factory\Server;

use SimpleAsFuck\ApiToolkit\Data\Server\ApiException;
use SimpleAsFuck\HttpCodes\Data\HttpCode;
use SimpleAsFuck\Validator\Factory\Exception;

final class ApiValidationException extends Exception
{
    public function create(string $message): \Exception
    {
        return new ApiException($message, HttpCode::BadRequest->value);
    }
}
