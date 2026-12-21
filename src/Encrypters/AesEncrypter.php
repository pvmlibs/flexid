<?php

declare(strict_types=1);

namespace Pvmlibs\FlexId\Encrypters;

use Pvmlibs\FlexId\Contracts\HMACContract;
use Pvmlibs\FlexId\Contracts\SerializerContract;
use Pvmlibs\FlexId\Encrypters\Abstract\Generic128EncrypterWithMac;
use Pvmlibs\FlexId\Encrypters\Ciphers\AesCipher;

/**
 * Encrypts/decrypts id and serializes using AES with 64-bit MAC.
 * Depending on serializer, output should be ~22-32 characters (36 for UUID).
 * It uses ecb mode, but it does not matter from safety point as we do not chain blocks and always use one,
 * consisting of 64-bit id and 64-bit MAC.
 * Notes:
 * - for the same data (input id, additionalData, secret) produces the same output
 * - includes authentication (64-bit) to utilize 128-bit block space - with MAC-then-encrypt approach
 * - first use has ~1ms additional latency for AES preparation.
 */
class AesEncrypter extends Generic128EncrypterWithMac
{
    /**
     * @param string             $base64secret 32-bit secret in base64 encoding. It will be also used for MAC, using HKDF.
     * @param HMACContract       $hmac         algorithm for signing
     * @param SerializerContract $serializer   serializer for encrypt
     * @param string             $separator    character used to separate two 64-bit parts of serialized data. It is used only when
     *                                         encoded parts are shorter than max serialized length and $serializer->isFixedLength() is false.
     * @param bool               $formatUuid   If true and $serializer is fixed length then encrypt output is formatted as UUID.
     *                                         It will not follow any specific version though (0-f is possible).
     */
    public function __construct(
        #[\SensitiveParameter]
        string $base64secret,
        HMACContract $hmac,
        SerializerContract $serializer,
        string $separator = '.',
        bool $formatUuid = false,
    ) {
        parent::__construct(new AesCipher($base64secret), $hmac, $serializer, $separator, $formatUuid);
    }
}
