# StructArmed for Mammatus

🏛️ [StructArmed](https://github.com/boundwize/structarmed) preset, architectures, and rules for [Mammatus](https://github.com/MammatusPHP/app) applications.

![Continuous Integration](https://github.com/MammatusPHP/structarmed/workflows/Continuous%20Integration/badge.svg)
[![Latest Stable Version](https://poser.pugx.org/mammatus/structarmed/v/stable.png)](https://packagist.org/packages/mammatus/structarmed)
[![Total Downloads](https://poser.pugx.org/mammatus/structarmed/downloads.png)](https://packagist.org/packages/mammatus/structarmed)
[![License](https://poser.pugx.org/mammatus/structarmed/license.png)](https://packagist.org/packages/mammatus/structarmed)

Mammatus calls into an application through crons, workers, and the messages those workers handle. This package checks
that an application keeps to what Mammatus expects of those, and to the architecture it picks.

## Installation

To install via [Composer](https://getcomposer.org/), use the command below, it will automatically detect the latest version and bind it with `^`.

```bash
composer require mammatus/structarmed --dev
```

## Usage

Pick an architecture, and put what is specific to the application on top:

```php
<?php

declare(strict_types=1);

use Mammatus\Cron\Contracts\Action;
use Mammatus\Kubernetes\Attributes\SplitOut;
use Mammatus\Queue\Contracts\Worker;
use Mammatus\StructArmed\Architecture;
use Mammatus\StructArmed\Rules\MayOnlyUseRule;
use Mammatus\StructArmed\Rules\MustPairAttributeWithInterfaceRule;

return Architecture::hexagonalWithDDD()
    // A protocol, on its own inside the infrastructure, with files to read
    ->layer('Protocol', 'src/Infrastructure/Protocol/')
    ->rule('protocol.may_only_use_the_domain', new MayOnlyUseRule('Protocol', 'Domain', 'fopen', 'fread', 'fclose'))
    ->rule('source.must_run_in_its_own_pod', new MustPairAttributeWithInterfaceRule('Source', SplitOut::class, Action::class, Worker::class));
```

Save it as `etc/qa/structarmed.php`, and check the application with:

```bash
vendor/bin/structarmed analyse --config=./etc/qa/structarmed.php
```

With [`wyrihaximus/makefiles`](https://github.com/WyriHaximus/Makefiles), add it to `make` through `etc/Makefile`:

<!-- markdownlint-disable MD010 -->
```makefile
structarmed: ## Check the architecture (StructArmed) ##*ELCH*##^static-analysis^##
	$(DOCKER_SHELL) vendor/bin/structarmed analyse --config=./etc/qa/structarmed.php --no-progress --no-cache
```
<!-- markdownlint-enable MD010 -->

## Architectures

|                                                         | `hexagonal()` | `hexagonalWithDDD()` | `DDD()` |
|---------------------------------------------------------|---------------|----------------------|---------|
| The application reaches the outside world through ports | Yes           | Yes                  | No      |
| The domain stands on its own                            | No            | Yes                  | Yes     |

### `hexagonal()`

[Hexagonal architecture](https://alistair.cockburn.us/hexagonal-architecture): the application reaches the outside
world through ports: interfaces of its own, with adapters for them in the infrastructure. The crons, the workers, and
their messages are part of the application, as Mammatus is the adapter that calls it.

| Layer            | Path                  | May use                                                     |
|------------------|-----------------------|-------------------------------------------------------------|
| `Application`    | `src/Application/`    | Itself, and packages for annotations, logging, and messages |
| `Infrastructure` | `src/Infrastructure/` | Everything, except holding crons, workers, or messages      |
| `Elsewhere`      | The rest of `src/`    | Nothing                                                     |

The packages the application may use are [`php-di/php-di`](https://github.com/PHP-DI/PHP-DI)'s attributes,
[`eventsauce/object-hydrator`](https://github.com/EventSaucePHP/ObjectHydrator),
[`mammatus/cron-attributes`](https://github.com/MammatusPHP/cron-attributes),
[`mammatus/cron-contracts`](https://github.com/MammatusPHP/cron-contracts),
[`mammatus/kubernetes-attributes`](https://github.com/MammatusPHP/kubernetes-attributes),
[`mammatus/queue-attributes`](https://github.com/MammatusPHP/queue-attributes),
[`mammatus/queue-contracts`](https://github.com/MammatusPHP/queue-contracts),
[`open-telemetry/api`](https://github.com/opentelemetry-php/api)'s instrumentation,
[`psr/log`](https://github.com/php-fig/log), and
[`wyrihaximus/psr-3-context-logger`](https://github.com/WyriHaximus/php-psr-3-context-logger).

### `hexagonalWithDDD()`

Hexagonal architecture around a domain that stands on its own, as in
[Explicit Architecture](https://herbertograca.com/2017/11/16/explicit-architecture-01-ddd-hexagonal-onion-clean-cqrs-how-i-put-it-all-together/).

| Layer            | Path                  | May use                                                                 |
|------------------|-----------------------|-------------------------------------------------------------------------|
| `Domain`         | `src/Domain/`         | Itself                                                                  |
| `Application`    | `src/Application/`    | Itself, the domain, and packages for annotations, logging, and messages |
| `Infrastructure` | `src/Infrastructure/` | Everything, except holding crons, workers, or messages                  |
| `Elsewhere`      | The rest of `src/`    | Nothing                                                                 |

### `DDD()`

Domain-driven design: the domain stands on its own, whatever the rest of the application looks like.

| Layer    | Path          | May use    |
|----------|---------------|------------|
| `Domain` | `src/Domain/` | Itself     |
| `Source` | `src/`        | Everything |

## What every application gets

Every architecture comes with `MammatusPreset`, which holds what every Mammatus application shares:

| Rule key                                           | Checks                                                                                                     |
|----------------------------------------------------|------------------------------------------------------------------------------------------------------------|
| `source.must_match_psr4`                           | Classes in `src/` match the PSR-4 autoloading in `composer.json`                                           |
| `tests.must_match_psr4`                            | Classes in `tests/` match the PSR-4 autoloading in `composer.json`                                         |
| `source.must_pair_cron_with_action`                | A class carries `#[Cron]` and implements `Action`, or neither                                              |
| `source.must_pair_consumer_with_worker`            | A class carries `#[Consumer]` and implements `Worker`, or neither                                          |
| `source.may_not_depend_on_entry_point`             | Nothing but Mammatus calls crons and workers                                                               |
| `source.may_not_contain_proxies`                   | A class does more than pass its calls on to another class of the application                               |
| `source.must_name_crons_after_what_they_do`        | `SyncBuilds`, not `SyncBuildsCron`                                                                         |
| `source.must_name_workers_after_who_does_the_work` | `DirectoryResolver`, not `ResolveDirectory` or `ResolveDirectoryWorker`                                    |
| `source.may_not_call_getenv`                       | Configuration comes in through the container                                                               |
| `source.may_not_use_superglobals`                  | No `$_SERVER`, `$_ENV`, and the like                                                                       |
| `source.may_not_exit`                              | Mammatus decides when the application stops                                                                |
| `source.may_not_call_assert`                       | No `assert()` in `src/`                                                                                    |
| `tests.may_not_call_assert`                        | No `assert()` in `tests/`                                                                                  |
| `tests.may_not_extend_phpunit`                     | Tests extend [`wyrihaximus/test-utilities`](https://github.com/WyriHaximus/php-test-utilities)' `TestCase` |

The architectures add their own:

| Rule key                                       | Architectures                       |
|------------------------------------------------|-------------------------------------|
| `domain.may_only_use_itself`                   | `hexagonalWithDDD()`, `DDD()`       |
| `source.must_be_in_a_layer`                    | `hexagonal()`, `hexagonalWithDDD()` |
| `application.may_only_reach_out_through_ports` | `hexagonal()`, `hexagonalWithDDD()` |
| `infrastructure.may_not_contain_crons`         | `hexagonal()`, `hexagonalWithDDD()` |
| `infrastructure.may_not_contain_workers`       | `hexagonal()`, `hexagonalWithDDD()` |
| `infrastructure.may_not_contain_messages`      | `hexagonal()`, `hexagonalWithDDD()` |

Skip a rule by its key, the whole rule or for some paths:

```php
return Architecture::hexagonalWithDDD()
    ->skipRule('source.may_not_contain_proxies')
    ->skip(['source.may_not_call_getenv' => ['src/Infrastructure/Environment.php']]);
```

## Rules

The rules the preset and architectures use are there for applications to use as well. Each class documents itself with
examples of what it allows and what not.

| Rule                                                                                     | Checks                                                                                        |
|------------------------------------------------------------------------------------------|-----------------------------------------------------------------------------------------------|
| [`MayOnlyUseRule`](src/Rules/MayOnlyUseRule.php)                                         | A layer uses nothing but itself, the layers and packages it receives, and what comes with PHP |
| [`MustPairAttributeWithInterfaceRule`](src/Rules/MustPairAttributeWithInterfaceRule.php) | A class carries the attribute and implements one of the interfaces, or neither                |
| [`MustBeNamedRule`](src/Rules/MustBeNamedRule.php)                                       | A class implementing an interface has a name matching a pattern                               |
| [`MayNotDependOnEntryPointRule`](src/Rules/MayNotDependOnEntryPointRule.php)             | No class depends on a cron or a worker                                                        |
| [`MayNotBeProxyRule`](src/Rules/MayNotBeProxyRule.php)                                   | A class does more than pass every call on to the same class of the application                |

`MayOnlyUseRule` looks at packages as well as layers, where StructArmed's `ruleset()` looks at layers alone. What comes
with PHP to reach files, databases, other programs, and other machines, such as `unlink`, `PDO`, or `exec`, counts as
something a layer has to receive:

```php
->rule('infrastructure.may_only_use', new MayOnlyUseRule('Infrastructure', 'Domain', 'Application', 'Psr\Log', 'copy', 'unlink'))
```

## License

The MIT License (MIT)

Copyright © 2026 Cees-Jan Kiewiet

<!-- vale write-good = NO -->
<!-- vale proselint.CurlyQuotes = NO -->
Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

<!-- vale neighbor.AllCapsProse = NO -->
THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
<!-- vale neighbor.AllCapsProse = yes -->
<!-- vale write-good = yes -->
<!-- vale proselint.CurlyQuotes = yes -->
