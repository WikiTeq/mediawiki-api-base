<?php

namespace Addwiki\Mediawiki\Api\Client\Action\Exception;

use RuntimeException;

/**
 * Thrown when the API response does not contain the expected token data.
 */
class TokenRetrievalException extends RuntimeException {
}
