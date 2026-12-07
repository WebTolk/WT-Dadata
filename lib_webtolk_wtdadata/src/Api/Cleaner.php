<?php
/**
 * Standardizes individual values and composite records using DaData Cleaner.
 * @package       WT Dadata library package
 * @subpackage    Webtolk/Dadata
 * @author        WebTolk
 * @copyright     Copyright (c) 2026 WebTolk.
 * @version       __DEPLOY_VERSION__
 * @license       GNU General Public License version 3 or later.
 * @link          https://web-tolk.ru
 */

declare(strict_types=1);

namespace Webtolk\Dadata\Api;

use InvalidArgumentException;
use stdClass;
use TypeError;
use Webtolk\Dadata\DadataException;
use Webtolk\Dadata\Dto\CleanedAddress;
use Webtolk\Dadata\Dto\CleanedRecord;
use Webtolk\Dadata\Dto\CleanedValue;
use Webtolk\Dadata\Request;

\defined('_JEXEC') or die;

final class Cleaner
{
    /**
     * The base URL for DaData Cleaner operations.
     *
     * @var    string
     * @since  1.0.0
     */
    private const BASE_URL = 'https://cleaner.dadata.ru/api/v1/clean';

    /**
     * The field types accepted by the Cleaner client.
     *
     * @var    list<string>
     * @since  1.0.0
     */
    private const TYPES = [
        'NAME',
        'ADDRESS',
        'PHONE',
        'AS_IS',
        'BIRTHDATE',
        'EMAIL',
        'VEHICLE',
        'PASSPORT',
        'SIMPLE_PARTY_NAME',
    ];

    /**
     * Create a client for the DaData Cleaner API.
     *
     * @param   Request  $request  The shared request client.
     *
     * @since   1.0.0
     */
    public function __construct(private readonly Request $request)
    {
    }

    /**
     * Standardise a postal address and retrieve the quality codes.
     *
     * This operation requires the secret key.
     *
     * @param   string  $address  The original address text.
     *
     * @return  CleanedAddress  The standardised address, quality codes and additional fields.
     *
     * @since   1.0.0
     *
     * @throws  DadataException  If the request fails or DaData returns an unexpected response.
     */
    public function cleanAddress(string $address): CleanedAddress
    {
        $response = $this->cleanSingle('ADDRESS', $address);

        try {
            return new CleanedAddress($response);
        } catch (TypeError) {
            throw new DadataException('cleanSimple', DadataException::RESPONSE, 'The cleaned address has an unexpected shape.');
        }
    }

    /**
     * Standardise one value using a Cleaner field type.
     *
     * This operation requires the secret key.
     *
     * @param   string  $type   The Cleaner field type, such as PHONE or EMAIL. Case-insensitive.
     * @param   string  $value  The original field value.
     *
     * @return  CleanedValue  The normalised field type and the response fields.
     *
     * @since   1.0.0
     *
     * @throws  DadataException           If the request fails or DaData returns an unexpected response.
     * @throws  InvalidArgumentException  If a field type is unsupported.
     */
    public function clean(string $type, string $value): CleanedValue
    {
        $type = self::normalizeType($type);

        return new CleanedValue($type, $this->cleanSingle($type, $value));
    }

    /**
     * Standardise a record using the Cleaner type of each column.
     *
     * This operation requires the secret key.
     *
     * @param   list<string>  $structure  The Cleaner field types in column order. Types are case-insensitive.
     * @param   list<string>  $record     The original field values in the same column order.
     *
     * @return  CleanedRecord  The response structure and standardised values in column order.
     *
     * @since   1.0.0
     *
     * @throws  DadataException           If the request fails or DaData returns an unexpected response.
     * @throws  InvalidArgumentException  If a field type is unsupported.
     */
    public function cleanRecord(array $structure, array $record): CleanedRecord
    {
        $operation = 'cleanRecord';
        $response = $this->request->send(
            $operation,
            self::BASE_URL,
            [
                'structure' => array_map(self::normalizeType(...), array_values($structure)),
                'data' => [array_values($record)],
            ],
            requiresSecret: true,
        );

        if (!$response instanceof stdClass) {
            throw new DadataException($operation, DadataException::RESPONSE, 'Expected a cleaned record object.');
        }

        try {
            return new CleanedRecord($response);
        } catch (TypeError) {
            throw new DadataException($operation, DadataException::RESPONSE, 'The cleaned record has an unexpected shape.');
        }
    }

    /**
     * Request a single Cleaner result and validate its response shape.
     *
     * @param   string  $type   The normalised Cleaner field type.
     * @param   string  $value  The original field value.
     *
     * @return  stdClass  The decoded result object for the value.
     *
     * @since   1.0.0
     *
     * @throws  DadataException  If the request fails or DaData returns an unexpected response.
     */
    private function cleanSingle(string $type, string $value): stdClass
    {
        $response = $this->request->send(
            'cleanSimple',
            self::BASE_URL . '/' . strtolower($type),
            [$value],
            requiresSecret: true,
        );

        if (!is_array($response) || count($response) !== 1 || !$response[0] instanceof stdClass) {
            throw new DadataException('cleanSimple', DadataException::RESPONSE, 'Expected a single cleaned value in the response array.');
        }

        return $response[0];
    }

    /**
     * Convert a Cleaner type to the uppercase form used in record structures.
     *
     * @param   string  $type  The Cleaner field type to validate.
     *
     * @return  string  The supported uppercase field type.
     *
     * @since   1.0.0
     *
     * @throws  InvalidArgumentException  If a field type is unsupported.
     */
    private static function normalizeType(string $type): string
    {
        $type = strtoupper($type);

        if (!in_array($type, self::TYPES, true)) {
            throw new InvalidArgumentException('The DaData Cleaner field type is unknown.');
        }

        return $type;
    }
}
