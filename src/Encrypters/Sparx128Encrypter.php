<?php

declare(strict_types=1);

namespace Pvmlibs\FlexId\Encrypters;

use Pvmlibs\FlexId\Contracts\HMACContract;
use Pvmlibs\FlexId\Contracts\SerializerContract;
use Pvmlibs\FlexId\Encrypters\Abstract\Generic128EncrypterWithMac;
use Pvmlibs\FlexId\Encrypters\Ciphers\Sparx128Cipher;
use Pvmlibs\FlexId\Encrypters\Ciphers\Sparx128CipherFlexIdExt;
use Pvmlibs\FlexId\Exceptions\IdBadSignException;
use Pvmlibs\FlexId\Exceptions\IdDecodeException;

/**
 * Encrypts/decrypts id and serializes using Sparx128. It operates on 128-bit block with 256-bit key, produces 128-bit output.
 * 64 bits of plaintext will be used on MAC.
 * Depending on used serializer, max output length will be ~22-32 chars (36 for UUID).
 * It doesn't require any php extensions, but will try using FlexId extension if available for much better performance.
 * Notes:
 * - for the same data (input id, additionalData, secret) it will produce the same output
 * - when decrypting tampered output, it will throw IdDecodeException|IdBadSignException exception (MAC mismatch)
 * - includes authentication (64-bit) to utilize 128-bit block space - with MAC-then-encrypt approach.
 *
 * See more https://www.cryptolux.org/index.php/SPARX
 */
class Sparx128Encrypter extends Generic128EncrypterWithMac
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
        bool $forcePHPImplementation = false,
        string $separator = '.',
        bool $formatUuid = false,
    ) {
        // @codeCoverageIgnoreStart
        if (\extension_loaded('flexid_utils') === false || $forcePHPImplementation) {
            $cipher = new Sparx128Cipher($base64secret);
        } else {
            $cipher = new Sparx128CipherFlexIdExt($base64secret);
        }
        // @codeCoverageIgnoreEnd
        parent::__construct($cipher, $hmac, $serializer, $separator, $formatUuid);
    }
}
