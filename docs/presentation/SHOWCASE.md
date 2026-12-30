<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Legal Docs for Laravel"></p>

# HiTechCloud Legal Docs for Laravel: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Record who accepted which terms from Laravel registration and checkout.

Download: [PowerPoint](hitechcloud-legaldocs-laravel-en.pptx) · [PDF](hitechcloud-legaldocs-laravel-en.pdf)

## From loose scripts into the application

| Before | With this project |
| --- | --- |
| The accepted_terms column holds only true or false | The registration listener stores version and receipt |
| Nobody knows if the settings on the new server are right | hitechcloud:legaldocs:ping checks configuration and connection |
| Tests call the real API or are skipped | Bind your own HttpSender and the client runs without a network |

## Laravel pieces around the PHP client

<img src="images/features-en.png" alt="List documents; Record acceptance; Client from the container; One config file; Typed exceptions; Artisan commands">

## Four steps to a working client

<img src="images/flow-en.png" alt="Install → Configure → Call → Handle errors">

## What is installed

| Part | What it does |
| --- | --- |
| hitechcloud/legaldocs-laravel | This package: provider, facade, config file and commands |
| hitechcloud/legaldocs-sdk | PHP client with 3 endpoints, installed as a dependency |
| hitechcloud/laravel-core | Shared base for all HiTechCloud Laravel packages |
| config/hitechcloud-legaldocs.php | Published configuration, every value can come from .env |
| tests/PackageTest.php | Package tests, run in CI on PHP 8.2 to 8.4 with Laravel 10 to 12 |

## Set it up

1. Require the package with Composer and publish the config file
2. Add the credentials to .env
3. Run the ping command
4. Inject the client where you need it

```bash
composer require hitechcloud/legaldocs-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-legaldocs-config

# .env
HITECHCLOUD_LEGALDOCS_KEY=...

php artisan hitechcloud:legaldocs:ping
php artisan hitechcloud:legaldocs:endpoints
```

## Before you deploy

- **Server side only.** The key is shown once and must not reach a browser; an account holds up to 5 keys
- **A record, not legal advice.** The service stores acceptances; the wording of the documents is up to you
- **Use Laravel 12.** Laravel 10 and 11 are end of life: Composer blocks them for security advisories unless you allow it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-legaldocs-laravel-en.pdf)
