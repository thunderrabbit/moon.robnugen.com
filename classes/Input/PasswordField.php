<?php

declare(strict_types=1);

namespace Input;

/**
 * Reads a posted password in whichever shape the browser sent it.
 *
 * The host's firewall refuses some generated passwords as attack patterns, so
 * /js/send-as-hex.js posts each password field as the hex of its UTF-8 bytes
 * under "<name>_hex" and leaves "<name>" out. The field's NAME says which
 * shape arrived, never a marker inside the value: a marker would make some
 * real password decode into another one. Not encryption; TLS and the hash are
 * unchanged.
 */
final class PasswordField
{
    /**
     * @param mixed $from the posted array ($_POST or the request's post)
     */
    public static function read(#[\SensitiveParameter] mixed $from, string $name): string
    {
        if (!is_array($from)) {
            return '';
        }
        $hexName = $name . '_hex';
        if (array_key_exists($hexName, $from)) {
            // Once the hex field is present it is the only one read, so a
            // bad one never falls back to the plain field.
            $hex = $from[$hexName];
            if (
                !is_string($hex)
                || $hex === ''
                || strlen($hex) % 2 !== 0
                || !ctype_xdigit($hex)
            ) {
                return '';
            }
            $bytes = hex2bin($hex);
            return $bytes === false ? '' : $bytes;
        }
        $plain = $from[$name] ?? '';
        return is_string($plain) ? $plain : '';
    }
}
