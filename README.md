<!-- markdownlint-disable MD041 -->
<p align="center">
    <img src="https://raw.githubusercontent.com/ui-awesome/.github/refs/heads/main/logo/ui_awesome.png" alt="UI Awesome" width="25%">
    <h1 align="center">Html</h1>
    <br>
</p>
<!-- markdownlint-enable MD041 -->

<p align="center">
    <a href="https://github.com/ui-awesome/html/actions/workflows/build.yml" target="_blank">
        <img src="https://img.shields.io/github/actions/workflow/status/ui-awesome/html/build.yml?style=for-the-badge&label=PHPUnit&logo=github" alt="PHPUnit">
    </a>
    <a href="https://codecov.io/github/ui-awesome/html" target="_blank">
        <img src="https://img.shields.io/codecov/c/github/ui-awesome/html.svg?style=for-the-badge&logo=codecov&logoColor=white&label=Coverage" alt="Coverage">
    </a>
    <a href="https://dashboard.stryker-mutator.io/reports/github.com/ui-awesome/html/main" target="_blank">
        <img src="https://img.shields.io/endpoint?style=for-the-badge&url=https%3A%2F%2Fbadge-api.stryker-mutator.io%2Fgithub.com%2Fui-awesome%2Fhtml%2Fmain" alt="Mutation Testing">
    </a>
    <a href="https://github.com/ui-awesome/html/actions/workflows/static.yml" target="_blank">
        <img src="https://img.shields.io/github/actions/workflow/status/ui-awesome/html/static.yml?style=for-the-badge&label=PHPStan&logo=github" alt="PHPStan">
    </a>
</p>

<p align="center">
    <strong>A fluent, immutable PHP library for generating HTML elements with typed attribute helpers.</strong><br>
    <em>Safe by default content encoding, raw HTML when needed, and standards-compliant rendering.</em>
</p>

## Features

<picture>
    <source media="(max-width: 767px)" srcset="https://raw.githubusercontent.com/ui-awesome/html/main/docs/svgs/features-mobile.svg">
    <img src="https://raw.githubusercontent.com/ui-awesome/html/main/docs/svgs/features.svg" alt="Feature Overview" style="width: 100%;">
</picture>

### Installation

```bash
composer require ui-awesome/html:^0.8
```

### Quick start

This package provides immutable, fluent wrapper classes for common HTML elements.

`content()` encodes text and nests elements, in any combination.

#### Document skeleton + composition + immutability

```php
use uiawesome\html\flow\{Div, Main, P};
use uiawesome\html\heading\H1;
use uiawesome\html\metadata\{Link, Meta, Title};
use uiawesome\html\palpable\A;
use uiawesome\html\root\{Body, Head, Html};

$baseLink = A::tag()->class('nav-link');

echo Html::tag()
    ->lang('en')
    ->content(
        Head::tag()->content(
            Meta::tag()->charset('utf-8'),
            Meta::tag()->name('viewport')->content('width=device-width, initial-scale=1'),
            Title::tag()->content('UI Awesome HTML'),
            Link::tag()->rel('stylesheet')->href('/assets/app.css'),
        ),
        Body::tag()->class('app')->content(
            Main::tag()->class('container')->content(
                H1::tag()->content('UI Awesome HTML'),
                P::tag()->content('Build HTML with a fluent, immutable API.'),
                Div::tag()->class('nav')->content(
                    $baseLink->href('/docs')->content('Documentation'),
                    $baseLink->href('/github')->content('GitHub'),
                ),
            ),
        ),
    )
    ->render();
```

#### Text, elements and trusted markup

```php
use uiawesome\html\core\Markup;
use uiawesome\html\flow\Div;
use uiawesome\html\phrasing\Strong;

echo Div::tag()->content('<strong>encoded</strong>')->render();
// <div>
// &lt;strong&gt;encoded&lt;/strong&gt;
// </div>

echo Div::tag()->content('Tea & ', Strong::tag()->content('coffee'))->render();
// <div>
// Tea &amp; <strong>coffee</strong>
// </div>

echo Div::tag()->content(new Markup('<strong>trusted</strong>'))->render();
// <div>
// <strong>trusted</strong>
// </div>
```

A string is text. An element renders its own markup, and `Markup` holds a string of trusted markup. `prefix()` and
`suffix()` of inline and input elements follow the same rule, while `template()` takes markup. Purify markup that comes
from users first, for example with [`ui-awesome/html-purifier`](https://github.com/ui-awesome/html-purifier), a separate
package:

```php
use uiawesome\html\core\Markup;
use uiawesome\html\flow\Div;
use uiawesome\html\purifier\Purifier;

$purifier = new Purifier();

echo Div::tag()->content(new Markup($purifier->purify($comment)))->render();
```

#### Powerful list composition

Create ordered lists, unordered lists, and description lists with a fluent API.

```php
use uiawesome\html\list\{Dl, Ol, Ul};

// Unordered list with items
$features = Ul::tag()
    ->class('feature-list')
    ->items(
        'Immutable by design',
        'Type-safe attributes',
        'Fluent API',
        'Standards-compliant',
    );

// Ordered list with custom start and nested items
$steps = Ol::tag()
    ->class('steps')
    ->start(1)
    ->reversed(false)
    ->li('Install with Composer', 1)
    ->li('Create HTML elements', 2)
    ->li('Render to string', 3);

// Description list for metadata or glossaries
$metadata = Dl::tag()
    ->class('metadata-list')
    ->dt('Package')
    ->dd('ui-awesome/html')
    ->dt('Version')
    ->dd('0.4.0')
    ->dt('License')
    ->dd('BSD-3-Clause');

// Render all lists
$html = $features->render() . PHP_EOL . $steps->render() . PHP_EOL . $metadata->render();
```

#### Typed form choices

Build selects and choice lists from typed objects. Selection state stays on the composite control while each option
keeps its own submitted value.

```php
use uiawesome\html\form\{CheckboxList, ChoiceItem, Option, Select};

$pet = Select::tag()
    ->name('pet')
    ->options(
        Option::tag()->value('dog')->content('Dog'),
        Option::tag()->value('cat')->content('Cat'),
    )
    ->value('cat');

$channels = CheckboxList::tag()
    ->id('channels')
    ->name('channels')
    ->items(
        ChoiceItem::tag()->value('email')->label('Email'),
        ChoiceItem::tag()->value('sms')->label('SMS'),
    )
    ->checked(['email']);

// Render both controls
$html = $pet->render() . PHP_EOL . $channels->render();
```

#### Attribute values from the HTML standard

Setters reject the values that the HTML standard does not define, so invalid markup fails where it is written.

```php
use uiawesome\html\embedded\Img;
use uiawesome\html\form\Form;

echo Form::tag()->method('POST')->render();
// <form method="POST">
// </form>

echo Img::tag()->src('/logo.svg')->alt('')->width(120)->render();
// <img src="/logo.svg" alt="" width="120">

Img::tag()->width('10%');
// InvalidArgumentException: Invalid value '10%' for attribute 'width'. Expected: 'value >= 0'.
```

`null` removes an attribute. An empty string renders only where the standard gives it a meaning, such as `alt=""` or
`value=""`. It throws where a value is required, such as in `src('')` or `name('')`, and renders nothing in any other
attribute, such as `placeholder('')`.

## Enum content

Pass enum cases directly to any block or inline tag's `content()` method:

```php
use uiawesome\html\flow\P;

enum ContentMessage: string
{
    case GUIDANCE = 'Capture <events> & inspect them.';
}

echo P::tag()->content(ContentMessage::GUIDANCE)->render();
// <p>
// Capture &lt;events&gt; &amp; inspect them.
// </p>
```

The enum value is HTML-encoded, not inserted as raw markup. Integer-backed enums preserve zero, and pure enums use their
name. Multiple arguments and chained calls append content in order without mutating the original tag. See
[UPGRADE.md](UPGRADE.md) before upgrading custom implementations or overrides of `content()`.

## Documentation

Practical guides for typed HTML elements, package checks, and upgrades.

- 📦 [Upgrade Guide](UPGRADE.md)
- 🧪 [Testing Guide](https://github.com/ui-awesome/html/blob/main/docs/testing.md)

The guides and the [API reference](https://yii2-framework.github.io/docs/extensions/html/reference/) generated from the
PHPDoc in `src/` are published at <https://yii2-framework.github.io/docs/extensions/html/>.

## AI assistance

AI agents: read the [documentation index](https://yii2-framework.github.io/docs/llms.txt) and fetch the Markdown version
of a page by appending `index.md` to its URL. The
[AI agents guide](https://yii2-framework.github.io/docs/project/ai-agents/) covers skill installation, client setup and
verification.

- 🤖 [`ui-awesome-html` skill](https://github.com/ui-awesome/html/blob/main/docs/agents.md): typed element composition,
  content encoding versus trusted raw HTML, immutable setters and form-control rendering contracts.

If the hosted documentation is unavailable or does not match the installed version, use the installed source PHPDoc,
[repository guides](#documentation), [skill source](skills/ui-awesome-html/SKILL.md), and [changelog](CHANGELOG.md) for
that revision.

## Package information

[![PHP](https://img.shields.io/badge/%3E%3D8.4-777BB4.svg?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/releases/8.4/en.php)
[![Latest Stable Version](https://img.shields.io/packagist/v/ui-awesome/html.svg?style=for-the-badge&logo=packagist&logoColor=white&label=Stable)](https://packagist.org/packages/ui-awesome/html)
[![Total Downloads](https://img.shields.io/packagist/dt/ui-awesome/html.svg?style=for-the-badge&logo=composer&logoColor=white&label=Downloads)](https://packagist.org/packages/ui-awesome/html)

## Project status

[![PHPStan Level Max](https://img.shields.io/badge/PHPStan-Level%20Max-4F5D95.svg?style=for-the-badge&logo=github&logoColor=white)](https://github.com/ui-awesome/html/actions/workflows/static.yml)
[![Quality](https://img.shields.io/github/actions/workflow/status/ui-awesome/html/quality.yml?style=for-the-badge&label=Quality&logo=github)](https://github.com/ui-awesome/html/actions/workflows/quality.yml)
[![StyleCI](https://img.shields.io/badge/dynamic/xml?url=https%3A%2F%2Fgithub.styleci.io%2Frepos%2F776094320%2Fshield%3Fbranch%3Dmain&query=%2F%2F*%5Blocal-name%28%29%3D%27text%27%5D%5B2%5D&label=StyleCI&style=for-the-badge&logo=github&logoColor=white&color=4F5D95)](https://github.styleci.io/repos/776094320?branch=main)

## Security

[![OpenSSF Scorecard](https://api.scorecard.dev/projects/github.com/ui-awesome/html/badge?style=for-the-badge)](https://scorecard.dev/viewer/?uri=github.com/ui-awesome/html)
[![Zizmor](https://img.shields.io/github/actions/workflow/status/ui-awesome/html/security.yml?style=for-the-badge&label=Zizmor&logo=github)](https://github.com/ui-awesome/html/actions/workflows/security.yml)

## Built with AI

[![Built with Claude Code](https://img.shields.io/badge/Built%20with-Claude%20Code-D97757.svg?style=for-the-badge&logo=claude&logoColor=white)](https://claude.com/claude-code)
[![Built with Codex](https://img.shields.io/badge/Built%20with-Codex-10A37F.svg?style=for-the-badge&logo=openaigym&logoColor=white)](https://openai.com/codex)
[![Reviewed by CodeRabbit](https://img.shields.io/badge/Reviewed%20by-CodeRabbit-FF570A.svg?style=for-the-badge&logo=coderabbit&logoColor=white)](https://www.coderabbit.ai)

## Our social networks

[![Follow on X](https://img.shields.io/badge/-Follow%20on%20X-1DA1F2.svg?style=for-the-badge&logo=x&logoColor=white&labelColor=000000)](https://x.com/Terabytesoftw)
[![Follow on Facebook](https://img.shields.io/badge/-Follow%20on%20Facebook-1877F2.svg?style=for-the-badge&logo=facebook&logoColor=white&labelColor=000000)](https://www.facebook.com/wilmer.arambula.9)

## License

[![License](https://img.shields.io/badge/License-BSD--3--Clause-brightgreen.svg?style=for-the-badge&logo=opensourceinitiative&logoColor=white&labelColor=555555)](LICENSE)
