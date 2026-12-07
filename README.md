[![Latest release](https://img.shields.io/github/v/release/WebTolk/WT-Dadata?label=release&color=0FA2E6)](https://github.com/WebTolk/WT-Dadata/releases/latest)
[![Joomla 5.0.0+](https://img.shields.io/badge/Joomla-5.0.0%2B-0FA2E6?logo=joomla&logoColor=white)](#installation-and-setup)
[![PHP 8.1+](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)](#installation-and-setup)
[![GPL-3.0-or-later](https://img.shields.io/badge/license-GPL--3.0--or--later-384148)](https://www.gnu.org/licenses/gpl-3.0.html)

# WT Dadata

[Русский](#русский) · [English](#english)

## Русский

WT Dadata — библиотека для вызова DaData API из расширений Joomla. Пакет требует Joomla 5.0.0 или новее и PHP 8.1 или новее. Пакет устанавливает библиотеку PHP и системный плагин для общих настроек и проверки подключения. В API доступны 23 операции для подсказок, поиска, стандартизации и работы со статистикой DaData. [Страница проекта](https://web-tolk.ru/dev/biblioteki/wt-dadata)

### Установка и подключение

1. Установите ZIP пакета WT Dadata через менеджер расширений Joomla. [Скачать ZIP пакета](https://github.com/WebTolk/WT-Dadata/releases/download/1.0.0/pkg_wtdadata-1.0.0.zip)
2. Откройте плагин **Система — WT Dadata** и включите его.
3. Укажите ключ API DaData. Добавьте секретный ключ для стандартизации, чтения баланса и лимитов, поиска компании по email и кадастрового поиска. Тайм-аут задаётся в секундах и по умолчанию равен 10.
4. Сохраните форму. Поле состояния подключения показывает баланс, использование и остатки по данным DaData.

[Скриншот настроек в Joomla](https://web-tolk.ru/images/swjprojects/projects/124/ru-RU/gallery/8TpKrUBlrcM.png)

Код выполняется внутри расширения Joomla. Поиск по ИНН возвращает список, который может быть пустым.


```php
<?php

use Webtolk\Dadata\Dadata;

$dadata = new Dadata();
$matches = $dadata->suggestions()->findPartyById('7707083893', ['count' => 1]);
$party = $matches[0] ?? null;

$name = $party?->value;
$inn = $party?->data?->inn;
```

### Фасад

`Dadata(?string $apiKey = null, ?string $secretKey = null, ?Http $http = null, ?int $timeout = null)` загружает ключи и тайм-аут из включённого системного плагина, когда `$apiKey === null`. При переданном ключе API используются параметры конструктора. Параметр `$http` принимает `Joomla\Http\Http`. Пустой секрет считается отсутствующим.

| Метод | Клиент |
| --- | --- |
| `suggestions(): Suggestions` | Подсказки, поиск и геолокация |
| `cleaner(): Cleaner` | Стандартизация |
| `profile(): Profile` | Баланс, статистика и версии справочников |

Пример явной настройки для отдельного аккаунта DaData. Переменные окружения задаются на сервере.


```php
<?php

use Webtolk\Dadata\Dadata;

$dadata = new Dadata(
    apiKey: (string) getenv('DADATA_API_KEY'),
    secretKey: getenv('DADATA_SECRET_KEY') ?: null,
    timeout: 10,
);
```

### Suggestions

| Метод | Результат | Назначение |
| --- | --- | --- |
| `suggest(string $name, string $query, array $options = [], bool $requiresSecret = false)` | `list<Suggestion>` | Подсказки из словаря `$name`, например `country` или `postal_unit`. |
| `suggestParty(string $query, array $options = [])` | `list<Suggestion>` | Организации и ИП по названию или идентификатору. |
| `suggestFio(string $query, array $options = [])` | `list<Suggestion>` | Подсказки фамилии, имени и отчества. |
| `suggestFias(string $query, array $options = [])` | `list<Suggestion>` | Подсказки по справочнику ФИАС. |
| `suggestEmail(string $query, array $options = [])` | `list<Suggestion>` | Подсказки электронных адресов. |
| `suggestBank(string $query, array $options = [])` | `list<Suggestion>` | Банки и филиалы по строке запроса. |
| `suggestAddress(string $query, array $options = [])` | `list<AddressSuggestion>` | Подсказки почтовых адресов. |
| `findById(string $name, string $id, array $options = [], bool $requiresSecret = false)` | `list<Suggestion>` | Точный поиск в словаре, включая `cadastre`, для которого секрет обязателен. |
| `findPartyById(string $id, array $options = [])` | `list<Suggestion>` | Организация или ИП по ИНН, ИНН/КПП или ОГРН. |
| `findFiasById(string $id, array $options = [])` | `list<Suggestion>` | Запись ФИАС по идентификатору. |
| `findBankById(string $id, array $options = [])` | `list<Suggestion>` | Банк или филиал, например по БИК. |
| `findAddressById(string $id, array $options = [])` | `list<AddressSuggestion>` | Почтовый адрес по идентификатору DaData, например ФИАС. |
| `geoLocate(string $name, float $lat, float $lon, array $options = [], bool $requiresSecret = false)` | `list<Suggestion>` | Объекты выбранного словаря рядом с координатами. |
| `geoLocateAddress(float $lat, float $lon, array $options = [])` | `list<AddressSuggestion>` | Почтовые адреса рядом с координатами. |
| `ipLocateAddress(?string $ip = null, array $options = [])` | `?AddressSuggestion` | Адрес по IP. При отсутствии результата возвращает `null`. |
| `findCompanyByEmail(string $email, array $options = [])` | `list<Suggestion>` | Организации по email. Нужен секретный ключ. |
| `findAffiliatedParties(string $inn, array $options = [])` | `list<Suggestion>` | Связанные организации по ИНН. Нужен тариф «Максимальный». |

Идентификаторы передаются строками. `$options` принимает параметры выбранного метода DaData, например `count`, `kpp` для организации или `radius_meters` для поиска рядом. Явные аргументы запроса имеют приоритет над одноимёнными опциями. В адресных методах `language` и `division` приводятся к нижнему регистру. Для защищённого словаря используйте `requiresSecret: true`.

Обычная подсказка `Suggestion` содержит `value`, `unrestrictedValue` и `data` типа `?stdClass`. У `AddressSuggestion` свойство `data` имеет тип `?AddressSuggestionData`. В нём доступны `fiasId`, `kladrId`, `postalCode`, `region`, `city`, `street`, `house` и `flat`. Массив `fields` хранит поля DaData с исходными именами. Строковые свойства DTO могут быть `null`.


```php
<?php

use Webtolk\Dadata\Dadata;

$suggestions = (new Dadata())->suggestions();
$matches = $suggestions->suggestAddress('Москва, Тверская 1', [
    'count' => 5,
    'division' => 'municipal',
]);
$address = $matches[0] ?? null;
$fiasId = $address?->data?->fiasId;
$postalCode = $address?->data?->postalCode;

$nearby = $suggestions->geoLocateAddress(55.7558, 37.6176, [
    'radius_meters' => 150,
    'count' => 3,
]);
```


```php
<?php

use Webtolk\Dadata\Dadata;

$suggestions = (new Dadata())->suggestions();
$countries = $suggestions->suggest('country', 'Россия', ['count' => 3]);
$postOffices = $suggestions->geoLocate('postal_unit', 55.7558, 37.6176, [
    'count' => 3,
    'radius_meters' => 2000,
]);
$byFias = $suggestions->findById('address', 'c2deb16a-0330-4f05-821f-1d09c93331e6');
$byIp = $suggestions->ipLocateAddress('8.8.8.8');
$city = $byIp?->data?->city;
```

### Cleaner

Все методы стандартизации требуют секретный ключ. Поддерживаемые типы `NAME`, `ADDRESS`, `PHONE`, `AS_IS`, `BIRTHDATE`, `EMAIL`, `VEHICLE`, `PASSPORT`, `SIMPLE_PARTY_NAME`. Регистр имён типов приводится автоматически.

| Метод | Результат | Назначение |
| --- | --- | --- |
| `cleanAddress(string $address)` | `CleanedAddress` | Стандартизирует почтовый адрес. Возвращает результат, идентификатор ФИАС и коды качества. |
| `clean(string $type, string $value)` | `CleanedValue` | Стандартизирует одно значение по типу. |
| `cleanRecord(array $structure, array $record)` | `CleanedRecord` | Стандартизирует строку данных. Передайте типы и исходные значения в одинаковом порядке. |

`CleanedAddress` содержит `source`, `result`, `fiasId`, `postalCode`, `qc`, `qcGeo`, `qcComplete`, `qcHouse` и исходные поля DaData в `fields`. `CleanedValue` возвращает `type` и массив `fields`. `CleanedRecord` предоставляет `structure` и `data`, которые могут быть `null`, если соответствующих полей в ответе нет.


```php
<?php

use Webtolk\Dadata\Dadata;

$cleaner = (new Dadata())->cleaner();
$address = $cleaner->cleanAddress('мск тверская 1');
$phone = $cleaner->clean('PHONE', '8 495 123-45-67');
$record = $cleaner->cleanRecord(
    ['NAME', 'ADDRESS', 'PHONE'],
    ['Иван Иванович Иванов', 'мск тверская 1', '8 495 123-45-67'],
);

$normalisedAddress = $address->result;
$normalisedPhone = $phone->fields['phone'] ?? null;
$row = $record->data[0] ?? [];
```

### Profile

| Метод | Результат | Назначение |
| --- | --- | --- |
| `getBalance()` | `Balance` | Баланс в рублях в числовом свойстве `balance`. Нужен секретный ключ. |
| `getDailyStats()` | `stdClass` | Дневное использование `services` и остатки `remaining`, если их возвращает DaData. Нужен секретный ключ. |
| `getVersions()` | `stdClass` | Версии справочников DaData. Достаточно ключа API. |

Состав `services` и `remaining` зависит от аккаунта и ответа DaData. Поле плагина вычисляет дневной лимит подсказок как сумму использованных и оставшихся запросов, когда доступны оба значения.


```php
<?php

use Webtolk\Dadata\Dadata;

$profile = (new Dadata())->profile();
$balanceRub = $profile->getBalance()->balance;
$stats = $profile->getDailyStats();
$usedSuggestions = $stats->services->suggestions ?? null;
$remainingSuggestions = $stats->remaining->suggestions ?? null;
$versions = $profile->getVersions();
```

### Ошибки

`Webtolk\Dadata\DadataException` содержит `operation`, `category`, необязательные `httpStatus` и `apiCode`. Категории `CONFIGURATION`, `REQUEST`, `TRANSPORT`, `HTTP` и `RESPONSE` обозначают сбой настроек, кодирования запроса, транспорта, HTTP-ответа и разбора ответа. HTTP 403 может означать, что метод недоступен на тарифе аккаунта.

Некорректный тайм-аут, явный ключ, имя словаря или тип Cleaner могут привести к `InvalidArgumentException`. Внутренний транспортный класс `Request` используется фасадом совместно для трёх клиентов.


```php
<?php

use Webtolk\Dadata\Dadata;
use Webtolk\Dadata\DadataException;

try {
    $items = (new Dadata())->suggestions()->findBankById('044525225');
    $bankName = ($items[0] ?? null)?->value;
} catch (DadataException $error) {
    $failure = [
        'operation' => $error->operation,
        'category' => $error->category,
        'httpStatus' => $error->httpStatus,
        'apiCode' => $error->apiCode,
    ];
}
```

## English

WT Dadata connects Joomla extensions to the DaData API. The package requires Joomla 5.0.0 or later and PHP 8.1 or later. The package installs a PHP library and a system plugin for shared settings and connection status. Its 23 API methods cover suggestions, lookups, standardisation and DaData account statistics. [Project page](https://web-tolk.ru/en/dev/biblioteki/wt-dadata)

### Installation and setup

1. Install the WT Dadata ZIP using the Joomla Extension Manager. [Download the installation ZIP](https://github.com/WebTolk/WT-Dadata/releases/download/1.0.0/pkg_wtdadata-1.0.0.zip)
2. Open and enable the **System — WT Dadata** plugin.
3. Enter the DaData API token. Add the secret key for data cleaning, balance, daily statistics, company lookup by email and cadastral lookup. The timeout is in seconds and defaults to 10.
4. Save the settings. The connection status field shows the balance, usage and remaining requests supplied by DaData.

[Settings screenshot](https://web-tolk.ru/images/swjprojects/projects/124/en-GB/gallery/BjTZR5aTzy9.png)

Run the examples from a Joomla extension. A company lookup returns a list that may be empty.


```php
<?php

use Webtolk\Dadata\Dadata;

$dadata = new Dadata();
$matches = $dadata->suggestions()->findPartyById('7707083893', ['count' => 1]);
$party = $matches[0] ?? null;

$name = $party?->value;
$inn = $party?->data?->inn;
```

### Facade

`Dadata(?string $apiKey = null, ?string $secretKey = null, ?Http $http = null, ?int $timeout = null)` loads credentials and the timeout from the enabled system plugin when `$apiKey === null`. Pass an API token to use the constructor arguments for that account. The optional `$http` argument is a `Joomla\Http\Http` client. A blank secret is treated as absent.

| Method | Client |
| --- | --- |
| `suggestions(): Suggestions` | Suggestions, lookups and geolocation |
| `cleaner(): Cleaner` | Data standardisation |
| `profile(): Profile` | Balance, statistics and reference data versions |

To configure a separate DaData account, set the following environment variables on the server and construct the facade explicitly.


```php
<?php

use Webtolk\Dadata\Dadata;

$dadata = new Dadata(
    apiKey: (string) getenv('DADATA_API_KEY'),
    secretKey: getenv('DADATA_SECRET_KEY') ?: null,
    timeout: 10,
);
```

### Suggestions

| Method | Return value | Purpose |
| --- | --- | --- |
| `suggest(string $name, string $query, array $options = [], bool $requiresSecret = false)` | `list<Suggestion>` | Suggestions from the named dictionary, such as `country` or `postal_unit`. |
| `suggestParty(string $query, array $options = [])` | `list<Suggestion>` | Companies and sole proprietors by name or identifier. |
| `suggestFio(string $query, array $options = [])` | `list<Suggestion>` | Suggestions for Russian names. |
| `suggestFias(string $query, array $options = [])` | `list<Suggestion>` | Suggestions from the FIAS address register. |
| `suggestEmail(string $query, array $options = [])` | `list<Suggestion>` | Email address suggestions. |
| `suggestBank(string $query, array $options = [])` | `list<Suggestion>` | Banks and branches matching the query. |
| `suggestAddress(string $query, array $options = [])` | `list<AddressSuggestion>` | Postal address suggestions. |
| `findById(string $name, string $id, array $options = [], bool $requiresSecret = false)` | `list<Suggestion>` | Exact dictionary lookup, including `cadastre`, which requires the secret key. |
| `findPartyById(string $id, array $options = [])` | `list<Suggestion>` | Company or sole proprietor by INN, INN/KPP or OGRN. |
| `findFiasById(string $id, array $options = [])` | `list<Suggestion>` | FIAS record by identifier. |
| `findBankById(string $id, array $options = [])` | `list<Suggestion>` | Bank or branch by identifier, such as a BIC. |
| `findAddressById(string $id, array $options = [])` | `list<AddressSuggestion>` | Postal address by a supported identifier, such as a FIAS ID. |
| `geoLocate(string $name, float $lat, float $lon, array $options = [], bool $requiresSecret = false)` | `list<Suggestion>` | Records from the named dictionary near the coordinates. |
| `geoLocateAddress(float $lat, float $lon, array $options = [])` | `list<AddressSuggestion>` | Postal addresses near the coordinates. |
| `ipLocateAddress(?string $ip = null, array $options = [])` | `?AddressSuggestion` | Address for the IP. Returns `null` when the service has no location. |
| `findCompanyByEmail(string $email, array $options = [])` | `list<Suggestion>` | Companies associated with an email address. Requires the secret key. |
| `findAffiliatedParties(string $inn, array $options = [])` | `list<Suggestion>` | Affiliated companies by INN. Requires the Max plan. |

Pass identifiers as strings. `$options` accepts parameters for the selected DaData endpoint, such as `count`, `kpp` for company lookups or `radius_meters` for geolocation. Explicit method arguments take precedence over matching options. Address methods lowercase `language` and `division` strings. For a dictionary that requires the secret key, pass `requiresSecret: true`.

A `Suggestion` contains `value`, `unrestrictedValue` and `data` of type `?stdClass`. An `AddressSuggestion` has `data` of type `?AddressSuggestionData`, with properties `fiasId`, `kladrId`, `postalCode`, `region`, `city`, `street`, `house` and `flat`. Its `fields` array holds the original DaData fields. String properties can be `null`.


```php
<?php

use Webtolk\Dadata\Dadata;

$suggestions = (new Dadata())->suggestions();
$matches = $suggestions->suggestAddress('Москва, Тверская 1', [
    'count' => 5,
    'division' => 'municipal',
]);
$address = $matches[0] ?? null;
$fiasId = $address?->data?->fiasId;
$postalCode = $address?->data?->postalCode;

$nearby = $suggestions->geoLocateAddress(55.7558, 37.6176, [
    'radius_meters' => 150,
    'count' => 3,
]);
```


```php
<?php

use Webtolk\Dadata\Dadata;

$suggestions = (new Dadata())->suggestions();
$countries = $suggestions->suggest('country', 'Россия', ['count' => 3]);
$postOffices = $suggestions->geoLocate('postal_unit', 55.7558, 37.6176, [
    'count' => 3,
    'radius_meters' => 2000,
]);
$byFias = $suggestions->findById('address', 'c2deb16a-0330-4f05-821f-1d09c93331e6');
$byIp = $suggestions->ipLocateAddress('8.8.8.8');
$city = $byIp?->data?->city;
```

### Cleaner

All Cleaner methods require the secret key. Supported field types are `NAME`, `ADDRESS`, `PHONE`, `AS_IS`, `BIRTHDATE`, `EMAIL`, `VEHICLE`, `PASSPORT`, `SIMPLE_PARTY_NAME`. Type names are case-insensitive.

| Method | Return value | Purpose |
| --- | --- | --- |
| `cleanAddress(string $address)` | `CleanedAddress` | Standardises a postal address and returns the formatted result, FIAS ID and quality codes. |
| `clean(string $type, string $value)` | `CleanedValue` | Standardises one value of the given type. |
| `cleanRecord(array $structure, array $record)` | `CleanedRecord` | Standardises a record. Pass column types and source values in the same order. |

`CleanedAddress` exposes `source`, `result`, `fiasId`, `postalCode`, `qc`, `qcGeo`, `qcComplete`, `qcHouse` and the original DaData values in `fields`. `CleanedValue` has `type` and a `fields` array. The `structure` and `data` properties on `CleanedRecord` can be `null` when the corresponding response fields are absent.


```php
<?php

use Webtolk\Dadata\Dadata;

$cleaner = (new Dadata())->cleaner();
$address = $cleaner->cleanAddress('мск тверская 1');
$phone = $cleaner->clean('PHONE', '8 495 123-45-67');
$record = $cleaner->cleanRecord(
    ['NAME', 'ADDRESS', 'PHONE'],
    ['Иван Иванович Иванов', 'мск тверская 1', '8 495 123-45-67'],
);

$normalisedAddress = $address->result;
$normalisedPhone = $phone->fields['phone'] ?? null;
$row = $record->data[0] ?? [];
```

### Profile

| Method | Return value | Purpose |
| --- | --- | --- |
| `getBalance()` | `Balance` | Balance in roubles in the numeric `balance` property. Requires the secret key. |
| `getDailyStats()` | `stdClass` | Daily usage in `services` and remaining requests in `remaining`, when returned by DaData. Requires the secret key. |
| `getVersions()` | `stdClass` | DaData reference data versions. The API token is sufficient. |

The keys under `services` and `remaining` depend on the account and DaData's response. The plugin calculates the daily suggestions limit by adding the used and remaining counts when both are available.


```php
<?php

use Webtolk\Dadata\Dadata;

$profile = (new Dadata())->profile();
$balanceRub = $profile->getBalance()->balance;
$stats = $profile->getDailyStats();
$usedSuggestions = $stats->services->suggestions ?? null;
$remainingSuggestions = $stats->remaining->suggestions ?? null;
$versions = $profile->getVersions();
```

### Error handling

`Webtolk\Dadata\DadataException` exposes `operation`, `category`, and the optional `httpStatus` and `apiCode`. The categories `CONFIGURATION`, `REQUEST`, `TRANSPORT`, `HTTP` and `RESPONSE` identify failures in setup, request encoding, transport, HTTP status or response decoding. HTTP 403 can indicate that the account's plan excludes that operation.

An invalid timeout, explicit key, dictionary name or Cleaner type can raise `InvalidArgumentException`. The facade shares its internal `Request` transport across all three clients.


```php
<?php

use Webtolk\Dadata\Dadata;
use Webtolk\Dadata\DadataException;

try {
    $items = (new Dadata())->suggestions()->findBankById('044525225');
    $bankName = ($items[0] ?? null)?->value;
} catch (DadataException $error) {
    $failure = [
        'operation' => $error->operation,
        'category' => $error->category,
        'httpStatus' => $error->httpStatus,
        'apiCode' => $error->apiCode,
    ];
}
```

## Лицензия / License

GNU General Public License, version 3 or later. [GPL v3](https://www.gnu.org/licenses/gpl-3.0.html)
