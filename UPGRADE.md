# Upgrade Guide

Each release lists first what every project has to do, then the cases that apply only to some projects. When upgrading
across several releases, apply them in order, oldest first.

## 0.8.0

### Every project (0.8.0)

1. Upgrade PHP to `8.4` or later. A project on PHP `8.3` stays on `0.7.2`.

2. Update the package. `ui-awesome/html-attribute`, `ui-awesome/html-contracts`, `ui-awesome/html-interop` and
   `ui-awesome/html-mixin` are now part of `ui-awesome/html-core`, so remove them from `composer.json` first:

   ```bash
   composer remove --no-update ui-awesome/html-attribute ui-awesome/html-contracts ui-awesome/html-interop ui-awesome/html-mixin
   composer require ui-awesome/html:^0.8
   ```

   If `composer.json` lists `ui-awesome/html-core` or `ui-awesome/html-helper`, add `ui-awesome/html-core:^0.10` or
   `ui-awesome/html-helper:^0.9` to the second command.

3. Rename the namespaces in the imports of the project, here in `src` and `tests`. Class names did not change.

   ```bash
   find src tests -name '*.php' -exec perl -pi -e 's/UIAwesome\\Html\\Form\\Mixin\b/uiawesome\\html\\form\\mixin/g; s/UIAwesome\\Html\\(Embedded|Form|Interactive|Metadata|Table)\\Values\b/uiawesome\\html\\\L$1\\values/g; s/UIAwesome\\Html\\(Embedded|Flow|Form|Heading|Interactive|List|Metadata|Palpable|Phrasing|Root|Sectioning|Table)\b/uiawesome\\html\\\L$1/g; s/UIAwesome\\Html\\Html\b/uiawesome\\html\\Html/g' {} +
   ```

   | Before                                | After                                 |
   | ------------------------------------- | ------------------------------------- |
   | `UIAwesome\Html\Html`                 | `uiawesome\html\Html`                 |
   | `UIAwesome\Html\Embedded\*`           | `uiawesome\html\embedded\*`           |
   | `UIAwesome\Html\Embedded\Values\*`    | `uiawesome\html\embedded\values\*`    |
   | `UIAwesome\Html\Flow\*`               | `uiawesome\html\flow\*`               |
   | `UIAwesome\Html\Form\*`               | `uiawesome\html\form\*`               |
   | `UIAwesome\Html\Form\Mixin\*`         | `uiawesome\html\form\mixin\*`         |
   | `UIAwesome\Html\Form\Values\*`        | `uiawesome\html\form\values\*`        |
   | `UIAwesome\Html\Heading\*`            | `uiawesome\html\heading\*`            |
   | `UIAwesome\Html\Interactive\*`        | `uiawesome\html\interactive\*`        |
   | `UIAwesome\Html\Interactive\Values\*` | `uiawesome\html\interactive\values\*` |
   | `UIAwesome\Html\List\*`               | `uiawesome\html\list\*`               |
   | `UIAwesome\Html\Metadata\*`           | `uiawesome\html\metadata\*`           |
   | `UIAwesome\Html\Metadata\Values\*`    | `uiawesome\html\metadata\values\*`    |
   | `UIAwesome\Html\Palpable\*`           | `uiawesome\html\palpable\*`           |
   | `UIAwesome\Html\Phrasing\*`           | `uiawesome\html\phrasing\*`           |
   | `UIAwesome\Html\Root\*`               | `uiawesome\html\root\*`               |
   | `UIAwesome\Html\Sectioning\*`         | `uiawesome\html\sectioning\*`         |
   | `UIAwesome\Html\Table\*`              | `uiawesome\html\table\*`              |
   | `UIAwesome\Html\Table\Values\*`       | `uiawesome\html\table\values\*`       |

   A namespace inside the braces of a grouped import is not renamed, as in `UIAwesome\Html\{Flow\Div, Form\Form}`.
   Rename it by hand: `uiawesome\html\{flow\Div, form\Form}`.

4. Apply the [HTML Core `0.10.0` guide](https://github.com/ui-awesome/html-core/blob/main/UPGRADE.md#0100). It covers
   `html()`, `tag()` with an array, `config()`, the values of the global attributes and the imports of
   `UIAwesome\Html\Attribute`, `Contracts`, `Core`, `Interop` and `Mixin`.

### Only if the project does one of these (0.8.0)

- **Passes markup as a string to `Dl`, `Tr`, `Details`, `Dialog` or `ChoiceItem::label()`.** A string is encoded and an
  element renders its markup. Pass an element or `new Markup('<b>Tea</b>')`, of `uiawesome\html\core\Markup`.
- **Calls `caption()`, `thead()` or `tfoot()` of a `Table`, or `summary()` of a `Details`, more than once.** The last
  call replaces the others, and `clearContent()` keeps them.
- **Replaces classes with a second call of `itemAttributes()`, `itemContainerAttributes()` or `itemLabelAttributes()` of
  a `CheckboxList` or `RadioList`, or of `ChoiceItem::labelAttributes()`.** The classes add up. Pass `['class' => null]`
  before the new classes.
- **Passes a value to `Ul::li()`.** Remove the second argument. Only the items of an `Ol` have one.
- **Calls `isList()` of a `CheckboxList` or `RadioList`.** Use `instanceof AbstractChoiceList`.
- **Uses `Wrap::OFF`.** It was removed; `wrap()` takes `Wrap::HARD` or `Wrap::SOFT`.
- **Uses the trait `Form\Mixin\HasIntLikeAttribute` or `Form\Mixin\HasPattern`.** They were removed. Call
  `uiawesome\html\core\attribute\validation\AttributeValidator::integer()`, and declare `pattern()` in your class.
- **Sets `height()` or `width()` of `Iframe`, `Img`, `InputImage`, `Source` or `Video` with a unit**, such as `100%` or
  `10rem`. It throws `InvalidArgumentException`. Use `style()` or a class.
- **Sets a number with a leading `+`, a trailing point or spaces, or passes text to `max()`, `min()`, `step()`,
  `size()`, `Li::value()`, `Meter::value()` or `Progress::value()`.** They throw `InvalidArgumentException`. Pass a
  number: `size()` starts at `1`, and `step()` and `Progress::max()` are greater than `0`. `step()` also takes `any`,
  and the date and time inputs keep their text in `max()` and `min()`.
- **Passes an empty string to an attribute that needs a value**, such as `src()`, `action()`, `name()`, `for()`,
  `width()`, `max()`, `Button::type()`, `Link::href()`, `crossorigin()`, `preload()` or `capture()`. It throws
  `InvalidArgumentException`. Pass `null`, or `anonymous` to `crossorigin()` for what the empty value meant.
- **Passes an empty string to `alt()`, `headers()`, `value()`, `Iframe::sandbox()` or `href()` of `A` or `Base` to leave
  it out.** It renders `name=""`, and `sandbox=""` applies every restriction. Pass `null`.
- **Passes several IDs to `commandfor()`, `Label::for()`, `form()`, `list()` or `popoverTarget()`.** They take one ID.
- **Passes a value that HTML does not define to `Button::command()`, `Form::acceptCharset()`, `Form::autocomplete()`,
  `formenctype()`, `formmethod()`, `formtarget()`, `headers()`, `Iframe::name()`, `Iframe::sandbox()`,
  `InputFile::capture()` or `Track::srclang()`.** It throws `InvalidArgumentException`. A custom command starts with
  `--`, a frame name does not start with `_`, and `srclang()` takes a language tag such as `en-US`.

## 0.7.0

### Only if the project does one of these (0.7.0)

- **Configures a tag with an array, in `tag()`, `loadDefault()` or `SimpleFactory::configure()`.** Remove the numeric
  keys and the keys that match no public method or property. They throw `UIAwesome\Html\Core\Exception\ConfigException`.
- **Implements `ContentInterface`, or overrides `content()` or `html()`.** Accept `UnitEnum` too:

  ```php
  public function content(string|Stringable|UnitEnum ...$values): static;

  public function html(string|Stringable|UnitEnum ...$values): static;
  ```

- **Sets `checked()` and a raw `checked` attribute on the same checkbox, radio or list.** `checked()` wins, also with
  `false` or `null`. Remove the raw attribute.

## 0.5.0

### Only if the project does one of these (0.5.0)

- **Calls `Select::options()`.** Pass `Option` elements instead of arrays:

  ```php
  // before
  $select->options(['dog', 'Dog'], ['cat', 'Cat']);

  // after
  $select->options(Option::tag()->value('dog')->content('Dog'), Option::tag()->value('cat')->content('Cat'));
  ```

- **Uses `SimpleFactory::$defaults`, `SimpleFactory::getDefaults()` or `SimpleFactory::setDefaults()`.** They were
  removed. Apply a `Config` before the setters that must win over it:

  ```php
  $select = Select::tag()->config($config, new ComponentContext('field.control.select'))->id('country');
  ```

- **Relies on the exception of `type()` in `Link`, `Script`, `Style` or `A`.** They accept any value; validate it before
  the call.

## 0.4.0

### Every project (0.4.0)

1. Upgrade PHP to `8.3` or later, then update the package:

   ```bash
   composer require ui-awesome/html:^0.4
   ```

2. Replace `widget()` with `tag()`, as in `Div::tag()`.

3. Replace the imports. These classes of `UIAwesome\Html` were renamed:

   | Before                                              | After                                                 |
   | --------------------------------------------------- | ----------------------------------------------------- |
   | `Document\{Body, Head, Html}`                       | `Root\{Body, Head, Html}`                             |
   | `FormControl\{Button, Form, Select, TextArea}`      | `Form\{Button, Form, Select, TextArea}`               |
   | `FormControl\Input\Button`                          | `Form\Button`                                         |
   | `FormControl\Input\{Datetime, DatetimeLocal}`       | `Form\InputDateTimeLocal`                             |
   | `FormControl\Input\*`, such as `Text` or `Checkbox` | `Form\Input*`, such as `InputText` or `InputCheckbox` |
   | `FormControl\Label`                                 | `Phrasing\Label`                                      |
   | `Group\{Div, Hr, Main, P}`                          | `Flow\{Div, Hr, Main, P}`                             |
   | `Group\{Li, Ol, Ul}`                                | `List\{Li, Ol, Ul}`                                   |
   | `Multimedia\Img`                                    | `Embedded\Img`                                        |
   | `Semantic\{Footer, Header}`                         | `Root\{Footer, Header}`                               |
   | `Semantic\H`                                        | `Heading\H1` to `Heading\H6`                          |
   | `Semantic\{Nav, Section}`                           | `Sectioning\{Nav, Section}`                           |
   | `Textual\A`                                         | `Palpable\A`                                          |
   | `Textual\{I, Span}`                                 | `Phrasing\{I, Span}`                                  |

### Only if the project does one of these (0.4.0)

- **Passes markup to `content()`.** It is encoded. Use `html()`.
- **Uses `items()`, `groups()` or `prompt()` of `Select`.** Use `options()`, `option()` and `optgroup()`.
- **Uses `ButtonGroup`, `CheckboxList` or `RadioList`.** They were removed. `CheckboxList` and `RadioList` return in
  `0.5.0`, in `UIAwesome\Html\Form`.
