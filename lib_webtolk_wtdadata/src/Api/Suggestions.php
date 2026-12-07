<?php
/**
 * Suggests and finds records using DaData.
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
use Webtolk\Dadata\Dto\AddressSuggestion;
use Webtolk\Dadata\Dto\Suggestion;
use Webtolk\Dadata\Request;

\defined('_JEXEC') or die;

final class Suggestions
{
    /**
     * The base URL for DaData Suggestions operations.
     *
     * @var    string
     * @since  1.0.0
     */
    private const BASE_URL = 'https://suggestions.dadata.ru/suggestions/api/4_1/rs';

    /**
     * Create a client for the DaData Suggestions API.
     *
     * @param   Request  $request  The shared request client.
     *
     * @since   1.0.0
     */
    public function __construct(private readonly Request $request)
    {
    }

    /**
     * Retrieve autocomplete matches from a named DaData dictionary.
     *
     * @param   string                $name            The dictionary name, such as country.
     * @param   string                $query           The text to complete.
     * @param   array<string, mixed>  $options         Dictionary-specific filters and the result limit.
     * @param   boolean               $requiresSecret  Whether to send the secret key with the request.
     *
     * @return  list<Suggestion>  The matching dictionary records.
     *
     * @since   1.0.0
     *
     * @throws  DadataException           If the request fails or DaData returns an unexpected response.
     * @throws  InvalidArgumentException  If the name is not a single dictionary path segment.
     */
    public function suggest(string $name, string $query, array $options = [], bool $requiresSecret = false): array
    {
        return $this->fetch(
            'suggestOutward',
            $this->dictionaryPath('suggest', $name),
            ['query' => $query] + $options,
            requiresSecret: $requiresSecret,
        );
    }

    /**
     * Suggest organisations and sole proprietors.
     *
     * @param   string                $query    A name or identifier to search for.
     * @param   array<string, mixed>  $options  Filters such as status, and the result limit.
     *
     * @return  list<Suggestion>  The matching organisations and sole proprietors.
     *
     * @since   1.0.0
     *
     * @throws  DadataException  If the request fails or DaData returns an unexpected response.
     */
    public function suggestParty(string $query, array $options = []): array
    {
        return $this->fetch('suggestParty', '/suggest/party', ['query' => $query] + $options);
    }

    /**
     * Suggest personal names.
     *
     * @param   string                $query    The full or partial personal name.
     * @param   array<string, mixed>  $options  Name options such as parts and the result limit.
     *
     * @return  list<Suggestion>  The matching personal names.
     *
     * @since   1.0.0
     *
     * @throws  DadataException  If the request fails or DaData returns an unexpected response.
     */
    public function suggestFio(string $query, array $options = []): array
    {
        return $this->fetch('suggestFio', '/suggest/fio', ['query' => $query] + $options);
    }

    /**
     * Suggest address entries from the FIAS directory.
     *
     * @param   string                $query    The full or partial address.
     * @param   array<string, mixed>  $options  FIAS filters and the result limit.
     *
     * @return  list<Suggestion>  The matching FIAS entries.
     *
     * @since   1.0.0
     *
     * @throws  DadataException  If the request fails or DaData returns an unexpected response.
     */
    public function suggestFias(string $query, array $options = []): array
    {
        return $this->fetch('suggestFias', '/suggest/fias', ['query' => $query] + $options);
    }

    /**
     * Suggest completions for an email address.
     *
     * @param   string                $query    The email address text to complete.
     * @param   array<string, mixed>  $options  Email suggestion options such as count.
     *
     * @return  list<Suggestion>  The matching email addresses.
     *
     * @since   1.0.0
     *
     * @throws  DadataException  If the request fails or DaData returns an unexpected response.
     */
    public function suggestEmail(string $query, array $options = []): array
    {
        return $this->fetch('suggestEmail', '/suggest/email', ['query' => $query] + $options);
    }

    /**
     * Suggest banks and branches.
     *
     * @param   string                $query    A bank name or identifier such as a BIC.
     * @param   array<string, mixed>  $options  Bank filters and the result limit.
     *
     * @return  list<Suggestion>  The matching banks and branches.
     *
     * @since   1.0.0
     *
     * @throws  DadataException  If the request fails or DaData returns an unexpected response.
     */
    public function suggestBank(string $query, array $options = []): array
    {
        return $this->fetch('suggestBank', '/suggest/bank', ['query' => $query] + $options);
    }

    /**
     * Suggest postal addresses with structured address fields.
     *
     * @param   string                $query    The full or partial address.
     * @param   array<string, mixed>  $options  Address filters, formatting options and the result limit.
     *
     * @return  list<AddressSuggestion>  The matching addresses.
     *
     * @since   1.0.0
     *
     * @throws  DadataException  If the request fails or DaData returns an unexpected response.
     */
    public function suggestAddress(string $query, array $options = []): array
    {
        return $this->fetch('suggestAddress', '/suggest/address', ['query' => $query] + $this->addressOptions($options), AddressSuggestion::class);
    }

    /**
     * Find records in a named DaData dictionary by identifier.
     *
     * A lookup in the cadastre dictionary always requires the secret key.
     *
     * @param   string                $name            The dictionary name, such as cadastre.
     * @param   string                $id              The identifier recognised by the dictionary.
     * @param   array<string, mixed>  $options         Dictionary-specific lookup options.
     * @param   boolean               $requiresSecret  Whether to send the secret key with the request.
     *
     * @return  list<Suggestion>  The matching dictionary records.
     *
     * @since   1.0.0
     *
     * @throws  DadataException           If the request fails or DaData returns an unexpected response.
     * @throws  InvalidArgumentException  If the name is not a single dictionary path segment.
     */
    public function findById(string $name, string $id, array $options = [], bool $requiresSecret = false): array
    {
        return $this->fetch(
            'findByIdOutward',
            $this->dictionaryPath('findById', $name),
            ['query' => $id] + $options,
            requiresSecret: $requiresSecret || $name === 'cadastre',
        );
    }

    /**
     * Find an organisation or sole proprietor by INN, INN/KPP or OGRN.
     *
     * @param   string                $id       The INN, INN/KPP or OGRN to look up.
     * @param   array<string, mixed>  $options  Lookup filters such as kpp, branch_type and status.
     *
     * @return  list<Suggestion>  The matching organisations and sole proprietors.
     *
     * @since   1.0.0
     *
     * @throws  DadataException  If the request fails or DaData returns an unexpected response.
     */
    public function findPartyById(string $id, array $options = []): array
    {
        return $this->fetch('findByIdParty', '/findById/party', ['query' => $id] + $options);
    }

    /**
     * Find an address entry by its FIAS identifier.
     *
     * @param   string                $id       The FIAS identifier to look up.
     * @param   array<string, mixed>  $options  FIAS lookup options.
     *
     * @return  list<Suggestion>  The matching FIAS entries.
     *
     * @since   1.0.0
     *
     * @throws  DadataException  If the request fails or DaData returns an unexpected response.
     */
    public function findFiasById(string $id, array $options = []): array
    {
        return $this->fetch('findByIdFias', '/findById/fias', ['query' => $id] + $options);
    }

    /**
     * Find a bank or branch by identifier.
     *
     * @param   string                $id       A bank identifier such as a BIC.
     * @param   array<string, mixed>  $options  Bank lookup options.
     *
     * @return  list<Suggestion>  The matching banks and branches.
     *
     * @since   1.0.0
     *
     * @throws  DadataException  If the request fails or DaData returns an unexpected response.
     */
    public function findBankById(string $id, array $options = []): array
    {
        return $this->fetch('findByIdBank', '/findById/bank', ['query' => $id] + $options);
    }

    /**
     * Find a postal address by identifier.
     *
     * @param   string                $id       An address identifier recognised by DaData.
     * @param   array<string, mixed>  $options  Address lookup and formatting options.
     *
     * @return  list<AddressSuggestion>  The matching postal addresses.
     *
     * @since   1.0.0
     *
     * @throws  DadataException  If the request fails or DaData returns an unexpected response.
     */
    public function findAddressById(string $id, array $options = []): array
    {
        return $this->fetch('findByIdAddress', '/findById/address', ['query' => $id] + $this->addressOptions($options), AddressSuggestion::class);
    }

    /**
     * Search a named DaData dictionary around geographic coordinates.
     *
     * @param   string                $name            The dictionary name, such as postal_unit.
     * @param   float                 $lat             Latitude in decimal degrees.
     * @param   float                 $lon             Longitude in decimal degrees.
     * @param   array<string, mixed>  $options         Dictionary-specific filters, result limit and search radius.
     * @param   boolean               $requiresSecret  Whether to send the secret key with the request.
     *
     * @return  list<Suggestion>  The nearby dictionary records.
     *
     * @since   1.0.0
     *
     * @throws  DadataException           If the request fails or DaData returns an unexpected response.
     * @throws  InvalidArgumentException  If the name is not a single dictionary path segment.
     */
    public function geoLocate(string $name, float $lat, float $lon, array $options = [], bool $requiresSecret = false): array
    {
        return $this->fetch(
            'geoLocateOutward',
            $this->dictionaryPath('geolocate', $name),
            ['lat' => $lat, 'lon' => $lon] + $options,
            requiresSecret: $requiresSecret,
        );
    }

    /**
     * Find nearby addresses around geographic coordinates.
     *
     * @param   float                 $lat      Latitude in decimal degrees.
     * @param   float                 $lon      Longitude in decimal degrees.
     * @param   array<string, mixed>  $options  Address options such as radius_meters and count.
     *
     * @return  list<AddressSuggestion>  The matching nearby addresses.
     *
     * @since   1.0.0
     *
     * @throws  DadataException  If the request fails or DaData returns an unexpected response.
     */
    public function geoLocateAddress(float $lat, float $lon, array $options = []): array
    {
        return $this->fetch(
            'geoLocateAddress',
            '/geolocate/address',
            ['lat' => $lat, 'lon' => $lon] + $this->addressOptions($options),
            AddressSuggestion::class,
        );
    }

    /**
     * Determine an address from an IP address.
     *
     * @param   string|null           $ip       The IP address to look up, or null to use the request options.
     * @param   array<string, mixed>  $options  IP lookup options including address formatting.
     *
     * @return  AddressSuggestion|null  The detected address, or null if DaData finds no location.
     *
     * @since   1.0.0
     *
     * @throws  DadataException  If the request fails or DaData returns an unexpected response.
     */
    public function ipLocateAddress(?string $ip = null, array $options = []): ?AddressSuggestion
    {
        $operation = 'ipLocateAddress';
        $body = $this->addressOptions($ip === null ? $options : ['ip' => $ip] + $options);
        $response = $this->request->send($operation, self::BASE_URL . '/iplocate/address', (object) $body);

        if (!$response instanceof stdClass || !property_exists($response, 'location')) {
            throw new DadataException($operation, DadataException::RESPONSE, 'Expected an object with a location field.');
        }

        try {
            return $response->location === null ? null : new AddressSuggestion($response->location);
        } catch (TypeError) {
            throw new DadataException($operation, DadataException::RESPONSE, 'The IP location has an unexpected shape.');
        }
    }

    /**
     * Find companies associated with an email address.
     *
     * This operation requires the secret key.
     *
     * @param   string                $email    The company email address to look up.
     * @param   array<string, mixed>  $options  Company email lookup options.
     *
     * @return  list<Suggestion>  The matching companies.
     *
     * @since   1.0.0
     *
     * @throws  DadataException  If the request fails or DaData returns an unexpected response.
     */
    public function findCompanyByEmail(string $email, array $options = []): array
    {
        return $this->fetch('findByEmailCompany', '/findByEmail/company', ['query' => $email] + $options, requiresSecret: true);
    }

    /**
     * Find organisations affiliated with the INN supplied.
     *
     * @param   string                $inn      The Russian taxpayer identification number to search for.
     * @param   array<string, mixed>  $options  The affiliation scope, such as founders or managers.
     *
     * @return  list<Suggestion>  The matching affiliated parties.
     *
     * @since   1.0.0
     *
     * @throws  DadataException  If the request fails or DaData returns an unexpected response.
     */
    public function findAffiliatedParties(string $inn, array $options = []): array
    {
        return $this->fetch('findAffiliatedParty', '/findAffiliated/party', ['query' => $inn] + $options);
    }

    /**
     * Normalise the language and division options to the casing expected by DaData.
     *
     * @param   array<string, mixed>  $options  The address request options.
     *
     * @return  array<string, mixed>  The options with string language and division values lowercased.
     *
     * @since   1.0.0
     */
    private function addressOptions(array $options): array
    {
        foreach (['language', 'division'] as $name) {
            if (is_string($options[$name] ?? null)) {
                $options[$name] = strtolower($options[$name]);
            }
        }

        return $options;
    }

    /**
     * Build an operation path for one DaData dictionary.
     *
     * @param   string  $operation  The endpoint prefix, such as suggest or findById.
     * @param   string  $name       The dictionary name as a single path segment.
     *
     * @return  string  The relative path with a URL-encoded dictionary name.
     *
     * @since   1.0.0
     *
     * @throws  InvalidArgumentException  If the name is not a single dictionary path segment.
     */
    private function dictionaryPath(string $operation, string $name): string
    {
        if ($name === '' || $name === '.' || $name === '..' || strpbrk($name, "/\\") !== false) {
            throw new InvalidArgumentException('DaData requires a single dictionary name.');
        }

        return '/' . $operation . '/' . rawurlencode($name);
    }

    /**
     * Fetch a suggestions response and map its records to the requested result class.
     *
     * @param   string                $operation       The DaData operation identifier used in errors.
     * @param   string                $path            The endpoint path relative to the Suggestions API base URL.
     * @param   array<string, mixed>  $body            The request fields, including query or coordinates.
     * @param   class-string<T>       $resultClass     The result class for each returned suggestion.
     * @param   boolean               $requiresSecret  Whether to send the secret key with the request.
     *
     * @return  list<T>  The mapped suggestions in response order.
     *
     * @since   1.0.0
     *
     * @throws  DadataException  If the request fails or DaData returns an unexpected response.
     *
     * @template T of AddressSuggestion|Suggestion
     */
    private function fetch(
        string $operation,
        string $path,
        array $body,
        string $resultClass = Suggestion::class,
        bool $requiresSecret = false,
    ): array {
        $response = $this->request->send($operation, self::BASE_URL . $path, $body, $requiresSecret);

        if (!$response instanceof stdClass || !property_exists($response, 'suggestions')) {
            throw new DadataException($operation, DadataException::RESPONSE, 'Expected an object with a suggestions field.');
        }

        $suggestions = $response->suggestions ?? [];

        if (!is_array($suggestions)) {
            throw new DadataException($operation, DadataException::RESPONSE, 'Expected suggestions to be an array.');
        }

        try {
            return array_map(static fn (stdClass $item) => new $resultClass($item), $suggestions);
        } catch (TypeError) {
            throw new DadataException($operation, DadataException::RESPONSE, 'A suggestion has an unexpected shape.');
        }
    }
}
