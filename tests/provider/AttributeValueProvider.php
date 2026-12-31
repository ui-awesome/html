<?php

declare(strict_types=1);

namespace uiawesome\html\tests\provider;

use Closure;
use Stringable;
use uiawesome\html\embedded\{Audio, Iframe, Img, Source, Track, Video};
use uiawesome\html\embedded\values\Sandbox;
use uiawesome\html\form\{
    Button,
    CheckboxList,
    Fieldset,
    Form,
    InputColor,
    InputDate,
    InputFile,
    InputImage,
    InputNumber,
    InputRange,
    InputSubmit,
    InputText,
    Meter,
    Option,
    Output,
    Progress,
    Select,
    TextArea,
};
use uiawesome\html\interactive\{Details, Dialog};
use uiawesome\html\list\{Li, Ol};
use uiawesome\html\metadata\{Base, Link, Script, Style, Template};
use uiawesome\html\palpable\A;
use uiawesome\html\phrasing\Label;
use uiawesome\html\table\{Col, Colgroup, Td, Th};

use function array_column;
use function implode;

/**
 * Data provider for {@see \uiawesome\html\tests\AttributeValueTest} test cases.
 *
 * Provides values of element-specific attributes that the HTML standard defines as valid and as not valid.
 */
final class AttributeValueProvider
{
    /**
     * @return array<string, array{Closure(): Stringable, string, string, string}>
     */
    public static function invalid(): array
    {
        $any = 'floating-point number';
        $dimension = 'value >= 0';
        $span = '1 <= value <= 1000';
        $positive = 'value >= 1';
        $id = 'text without whitespace';
        $name = 'name that does not start with "_"';
        $controlName = 'non-empty text other than "isindex"';
        $target = 'name that does not start with "_", or _blank, _parent, _self or _top';

        return [
            'a hreflang empty' => [
                static fn(): A => A::tag()->hreflang(''),
                '',
                'hreflang',
                'BCP 47 language tag',
            ],
            'a target empty' => [
                static fn(): A => A::tag()->target(''),
                '',
                'target',
                $target,
            ],
            'a type empty' => [
                static fn(): A => A::tag()->type(''),
                '',
                'type',
                'text that is not blank',
            ],
            'audio src empty' => [
                static fn(): Audio => Audio::tag()->src(''),
                '',
                'src',
                'text that is not blank',
            ],
            'button commandfor' => [
                static fn(): Button => Button::tag()->commandfor('my dialog'),
                'my dialog',
                'commandfor',
                $id,
            ],
            'button commandfor empty' => [
                static fn(): Button => Button::tag()->commandfor(''),
                '',
                'commandfor',
                $id,
            ],
            'button form' => [
                static fn(): Button => Button::tag()->form('my form'),
                'my form',
                'form',
                $id,
            ],
            'button form empty' => [
                static fn(): Button => Button::tag()->form(''),
                '',
                'form',
                $id,
            ],
            'button formaction empty' => [
                static fn(): Button => Button::tag()->formaction(''),
                '',
                'formaction',
                'text that is not blank',
            ],
            'button formtarget' => [
                static fn(): Button => Button::tag()->formtarget('_new'),
                '_new',
                'formtarget',
                $target,
            ],
            'button name empty' => [
                static fn(): Button => Button::tag()->name(''),
                '',
                'name',
                $controlName,
            ],
            'button name forbidden' => [
                static fn(): Button => Button::tag()->name('isindex'),
                'isindex',
                'name',
                $controlName,
            ],
            'button popovertarget' => [
                static fn(): Button => Button::tag()->popoverTarget('my menu'),
                'my menu',
                'popovertarget',
                $id,
            ],
            'checkbox list name forbidden' => [
                static fn(): CheckboxList => CheckboxList::tag()->name('isindex'),
                'isindex',
                'name',
                $controlName,
            ],
            'col span sign' => [
                static fn(): Col => Col::tag()->span('+2'),
                '+2',
                'span',
                $span,
            ],
            'colgroup span sign' => [
                static fn(): Colgroup => Colgroup::tag()->span('+2'),
                '+2',
                'span',
                $span,
            ],
            'details name empty' => [
                static fn(): Details => Details::tag()->name(''),
                '',
                'name',
                'non-empty text',
            ],
            'fieldset form' => [
                static fn(): Fieldset => Fieldset::tag()->form('my form'),
                'my form',
                'form',
                $id,
            ],
            'fieldset name forbidden' => [
                static fn(): Fieldset => Fieldset::tag()->name('isindex'),
                'isindex',
                'name',
                $controlName,
            ],
            'form action empty' => [
                static fn(): Form => Form::tag()->action(''),
                '',
                'action',
                'text that is not blank',
            ],
            'form name empty' => [
                static fn(): Form => Form::tag()->name(''),
                '',
                'name',
                'non-empty text',
            ],
            'iframe height' => [
                static fn(): Iframe => Iframe::tag()->height('100%'),
                '100%',
                'height',
                $dimension,
            ],
            'iframe name' => [
                static fn(): Iframe => Iframe::tag()->name('_preview'),
                '_preview',
                'name',
                $name,
            ],
            'iframe name empty' => [
                static fn(): Iframe => Iframe::tag()->name(''),
                '',
                'name',
                $name,
            ],
            'iframe name keyword' => [
                static fn(): Iframe => Iframe::tag()->name('_blank'),
                '_blank',
                'name',
                $name,
            ],
            'iframe sandbox repeated' => [
                static fn(): Iframe => Iframe::tag()->sandbox('allow-forms ALLOW-FORMS'),
                'allow-forms ALLOW-FORMS',
                'sandbox',
                'unique keywords separated by spaces',
            ],
            'iframe src blank' => [
                static fn(): Iframe => Iframe::tag()->src(' '),
                ' ',
                'src',
                'text that is not blank',
            ],
            'iframe width' => [
                static fn(): Iframe => Iframe::tag()->width(-1),
                '-1',
                'width',
                $dimension,
            ],
            'img height' => [
                static fn(): Img => Img::tag()->height('10.5'),
                '10.5',
                'height',
                $dimension,
            ],
            'img height empty' => [
                static fn(): Img => Img::tag()->height(''),
                '',
                'height',
                $dimension,
            ],
            'img height unit' => [
                static fn(): Img => Img::tag()->height('10px'),
                '10px',
                'height',
                $dimension,
            ],
            'img sizes empty' => [
                static fn(): Img => Img::tag()->sizes(''),
                '',
                'sizes',
                'text that is not blank',
            ],
            'img src empty' => [
                static fn(): Img => Img::tag()->src(''),
                '',
                'src',
                'text that is not blank',
            ],
            'img srcset empty' => [
                static fn(): Img => Img::tag()->srcset(''),
                '',
                'srcset',
                'text that is not blank',
            ],
            'img usemap empty' => [
                static fn(): Img => Img::tag()->usemap(''),
                '',
                'usemap',
                'text that is not blank',
            ],
            'img width' => [
                static fn(): Img => Img::tag()->width(-1),
                '-1',
                'width',
                $dimension,
            ],
            'img width percentage' => [
                static fn(): Img => Img::tag()->width('10%'),
                '10%',
                'width',
                $dimension,
            ],
            'img width sign' => [
                static fn(): Img => Img::tag()->width('+10'),
                '+10',
                'width',
                $dimension,
            ],
            'input color list' => [
                static fn(): InputColor => InputColor::tag()->list('my colors'),
                'my colors',
                'list',
                $id,
            ],
            'input date list' => [
                static fn(): InputDate => InputDate::tag()->list('my dates'),
                'my dates',
                'list',
                $id,
            ],
            'input date max empty' => [
                static fn(): InputDate => InputDate::tag()->max(''),
                '',
                'max',
                'text that is not blank',
            ],
            'input date min empty' => [
                static fn(): InputDate => InputDate::tag()->min(''),
                '',
                'min',
                'text that is not blank',
            ],
            'input date step' => [
                static fn(): InputDate => InputDate::tag()->step('day'),
                'day',
                'step',
                "{$any} > 0",
            ],
            'input form' => [
                static fn(): InputText => InputText::tag()->form('my form'),
                'my form',
                'form',
                $id,
            ],
            'input image formtarget' => [
                static fn(): InputImage => InputImage::tag()->formtarget('_new'),
                '_new',
                'formtarget',
                $target,
            ],
            'input image height' => [
                static fn(): InputImage => InputImage::tag()->height('auto'),
                'auto',
                'height',
                $dimension,
            ],
            'input image width' => [
                static fn(): InputImage => InputImage::tag()->width('auto'),
                'auto',
                'width',
                $dimension,
            ],
            'input name forbidden' => [
                static fn(): InputText => InputText::tag()->name('isindex'),
                'isindex',
                'name',
                $controlName,
            ],
            'input number max' => [
                static fn(): InputNumber => InputNumber::tag()->max('ten'),
                'ten',
                'max',
                $any,
            ],
            'input number max empty' => [
                static fn(): InputNumber => InputNumber::tag()->max(''),
                '',
                'max',
                $any,
            ],
            'input number max sign' => [
                static fn(): InputNumber => InputNumber::tag()->max('+10'),
                '+10',
                'max',
                $any,
            ],
            'input number max trailing point' => [
                static fn(): InputNumber => InputNumber::tag()->max('10.'),
                '10.',
                'max',
                $any,
            ],
            'input number min' => [
                static fn(): InputNumber => InputNumber::tag()->min('zero'),
                'zero',
                'min',
                $any,
            ],
            'input number min infinite' => [
                static fn(): InputNumber => InputNumber::tag()->min(-INF),
                '-INF',
                'min',
                $any,
            ],
            'input number min whitespace' => [
                static fn(): InputNumber => InputNumber::tag()->min(' 1'),
                ' 1',
                'min',
                $any,
            ],
            'input number step' => [
                static fn(): InputNumber => InputNumber::tag()->step(0),
                '0',
                'step',
                "{$any} > 0",
            ],
            'input number step empty' => [
                static fn(): InputNumber => InputNumber::tag()->step(''),
                '',
                'step',
                "{$any} > 0",
            ],
            'input range max' => [
                static fn(): InputRange => InputRange::tag()->max('100%'),
                '100%',
                'max',
                $any,
            ],
            'input range min' => [
                static fn(): InputRange => InputRange::tag()->min('0%'),
                '0%',
                'min',
                $any,
            ],
            'input range step' => [
                static fn(): InputRange => InputRange::tag()->step(-1),
                '-1',
                'step',
                "{$any} > 0",
            ],
            'input submit formtarget' => [
                static fn(): InputSubmit => InputSubmit::tag()->formtarget('_new'),
                '_new',
                'formtarget',
                $target,
            ],
            'input text autocomplete empty' => [
                static fn(): InputText => InputText::tag()->autocomplete(''),
                '',
                'autocomplete',
                'text that is not blank',
            ],
            'input text dirname empty' => [
                static fn(): InputText => InputText::tag()->dirname(''),
                '',
                'dirname',
                'non-empty text',
            ],
            'input text list' => [
                static fn(): InputText => InputText::tag()->list('my list'),
                'my list',
                'list',
                $id,
            ],
            'input text maxlength sign' => [
                static fn(): InputText => InputText::tag()->maxlength('+5'),
                '+5',
                'maxlength',
                $dimension,
            ],
            'input text minlength sign' => [
                static fn(): InputText => InputText::tag()->minlength('+5'),
                '+5',
                'minlength',
                $dimension,
            ],
            'input text size' => [
                static fn(): InputText => InputText::tag()->size(0),
                '0',
                'size',
                $positive,
            ],
            'label for' => [
                static fn(): Label => Label::tag()->for('first last'),
                'first last',
                'for',
                $id,
            ],
            'label for empty' => [
                static fn(): Label => Label::tag()->for(''),
                '',
                'for',
                $id,
            ],
            'li value' => [
                static fn(): Li => Li::tag()->value('two'),
                'two',
                'value',
                'integer',
            ],
            'li value boolean' => [
                static fn(): Li => Li::tag()->value(true),
                'true',
                'value',
                'integer',
            ],
            'li value empty' => [
                static fn(): Li => Li::tag()->value(''),
                '',
                'value',
                'integer',
            ],
            'li value fraction' => [
                static fn(): Li => Li::tag()->value(1.5),
                '1.5',
                'value',
                'integer',
            ],
            'link href empty' => [
                static fn(): Link => Link::tag()->href(''),
                '',
                'href',
                'text that is not blank',
            ],
            'link type empty' => [
                static fn(): Link => Link::tag()->type(''),
                '',
                'type',
                'text that is not blank',
            ],
            'meter high' => [
                static fn(): Meter => Meter::tag()->high('high'),
                'high',
                'high',
                $any,
            ],
            'meter low' => [
                static fn(): Meter => Meter::tag()->low('low'),
                'low',
                'low',
                $any,
            ],
            'meter max' => [
                static fn(): Meter => Meter::tag()->max('100%'),
                '100%',
                'max',
                $any,
            ],
            'meter min' => [
                static fn(): Meter => Meter::tag()->min('0%'),
                '0%',
                'min',
                $any,
            ],
            'meter optimum' => [
                static fn(): Meter => Meter::tag()->optimum('80%'),
                '80%',
                'optimum',
                $any,
            ],
            'meter value' => [
                static fn(): Meter => Meter::tag()->value('50%'),
                '50%',
                'value',
                $any,
            ],
            'meter value boolean' => [
                static fn(): Meter => Meter::tag()->value(true),
                'true',
                'value',
                $any,
            ],
            'meter value empty' => [
                static fn(): Meter => Meter::tag()->value(''),
                '',
                'value',
                $any,
            ],
            'ol li value' => [
                static fn(): Ol => Ol::tag()->li('value', '+3'),
                '+3',
                'value',
                'integer',
            ],
            'output form' => [
                static fn(): Output => Output::tag()->form('my form'),
                'my form',
                'form',
                $id,
            ],
            'output name forbidden' => [
                static fn(): Output => Output::tag()->name('isindex'),
                'isindex',
                'name',
                $controlName,
            ],
            'progress max' => [
                static fn(): Progress => Progress::tag()->max(0),
                '0',
                'max',
                "{$any} > 0",
            ],
            'progress value' => [
                static fn(): Progress => Progress::tag()->value(-0.1),
                '-0.1',
                'value',
                "{$any} >= 0",
            ],
            'progress value text' => [
                static fn(): Progress => Progress::tag()->value('50%'),
                '50%',
                'value',
                "{$any} >= 0",
            ],
            'select form' => [
                static fn(): Select => Select::tag()->form('my form'),
                'my form',
                'form',
                $id,
            ],
            'select name forbidden' => [
                static fn(): Select => Select::tag()->name('isindex'),
                'isindex',
                'name',
                $controlName,
            ],
            'select size' => [
                static fn(): Select => Select::tag()->size(0),
                '0',
                'size',
                $positive,
            ],
            'source height' => [
                static fn(): Source => Source::tag()->height('50%'),
                '50%',
                'height',
                $dimension,
            ],
            'source sizes empty' => [
                static fn(): Source => Source::tag()->sizes(''),
                '',
                'sizes',
                'text that is not blank',
            ],
            'source srcset empty' => [
                static fn(): Source => Source::tag()->srcset(''),
                '',
                'srcset',
                'text that is not blank',
            ],
            'source type empty' => [
                static fn(): Source => Source::tag()->type(''),
                '',
                'type',
                'text that is not blank',
            ],
            'source width' => [
                static fn(): Source => Source::tag()->width('50%'),
                '50%',
                'width',
                $dimension,
            ],
            'style type empty' => [
                static fn(): Style => Style::tag()->type(''),
                '',
                'type',
                'text that is not blank',
            ],
            'td colspan empty' => [
                static fn(): Td => Td::tag()->colspan(''),
                '',
                'colspan',
                $span,
            ],
            'td colspan sign' => [
                static fn(): Td => Td::tag()->colspan('+2'),
                '+2',
                'colspan',
                $span,
            ],
            'td headers' => [
                static fn(): Td => Td::tag()->headers('name name'),
                'name name',
                'headers',
                'unique IDs separated by spaces',
            ],
            'td rowspan sign' => [
                static fn(): Td => Td::tag()->rowspan('+2'),
                '+2',
                'rowspan',
                '0 <= value <= 65534',
            ],
            'textarea cols sign' => [
                static fn(): TextArea => TextArea::tag()->cols('+2'),
                '+2',
                'cols',
                $positive,
            ],
            'textarea form' => [
                static fn(): TextArea => TextArea::tag()->form('my form'),
                'my form',
                'form',
                $id,
            ],
            'textarea name forbidden' => [
                static fn(): TextArea => TextArea::tag()->name('isindex'),
                'isindex',
                'name',
                $controlName,
            ],
            'textarea rows sign' => [
                static fn(): TextArea => TextArea::tag()->rows('+2'),
                '+2',
                'rows',
                $positive,
            ],
            'th headers' => [
                static fn(): Th => Th::tag()->headers('name name'),
                'name name',
                'headers',
                'unique IDs separated by spaces',
            ],
            'track label empty' => [
                static fn(): Track => Track::tag()->label(''),
                '',
                'label',
                'non-empty text',
            ],
            'track srclang' => [
                static fn(): Track => Track::tag()->srclang('en_US'),
                'en_US',
                'srclang',
                'BCP 47 language tag',
            ],
            'track srclang empty' => [
                static fn(): Track => Track::tag()->srclang(''),
                '',
                'srclang',
                'BCP 47 language tag',
            ],
            'video height' => [
                static fn(): Video => Video::tag()->height('100%'),
                '100%',
                'height',
                $dimension,
            ],
            'video poster empty' => [
                static fn(): Video => Video::tag()->poster(''),
                '',
                'poster',
                'text that is not blank',
            ],
            'video width' => [
                static fn(): Video => Video::tag()->width('100%'),
                '100%',
                'width',
                $dimension,
            ],
        ];
    }

    /**
     * @return array<string, array{Closure(): Stringable, string, string, string}>
     */
    public static function invalidKeyword(): array
    {
        $enctype = "application/x-www-form-urlencoded', 'multipart/form-data', 'text/plain";
        $method = "dialog', 'get', 'post";

        return [
            'audio preload empty' => [
                static fn(): Audio => Audio::tag()->preload(''),
                '',
                'preload',
                "auto', 'metadata', 'none",
            ],
            'button command' => [
                static fn(): Button => Button::tag()->command('toggle'),
                'toggle',
                'command',
                "close', 'hide-popover', 'request-close', 'show-modal', 'show-popover', 'toggle-popover",
            ],
            'button command empty' => [
                static fn(): Button => Button::tag()->command(''),
                '',
                'command',
                "close', 'hide-popover', 'request-close', 'show-modal', 'show-popover', 'toggle-popover",
            ],
            'button formenctype' => [
                static fn(): Button => Button::tag()->formenctype('json'),
                'json',
                'formenctype',
                $enctype,
            ],
            'button formmethod' => [
                static fn(): Button => Button::tag()->formmethod('put'),
                'put',
                'formmethod',
                $method,
            ],
            'button type empty' => [
                static fn(): Button => Button::tag()->type(''),
                '',
                'type',
                "button', 'reset', 'submit",
            ],
            'form accept-charset' => [
                static fn(): Form => Form::tag()->acceptCharset('iso-8859-1'),
                'iso-8859-1',
                'accept-charset',
                'utf-8',
            ],
            'form autocomplete' => [
                static fn(): Form => Form::tag()->autocomplete('email'),
                'email',
                'autocomplete',
                "off', 'on",
            ],
            'form autocomplete empty' => [
                static fn(): Form => Form::tag()->autocomplete(''),
                '',
                'autocomplete',
                "off', 'on",
            ],
            'form method empty' => [
                static fn(): Form => Form::tag()->method(''),
                '',
                'method',
                $method,
            ],
            'iframe loading empty' => [
                static fn(): Iframe => Iframe::tag()->loading(''),
                '',
                'loading',
                "eager', 'lazy",
            ],
            'iframe sandbox' => [
                static fn(): Iframe => Iframe::tag()->sandbox('allow-forms allow-all'),
                'allow-all',
                'sandbox',
                implode("', '", array_column(Sandbox::cases(), 'value')),
            ],
            'img crossorigin empty' => [
                static fn(): Img => Img::tag()->crossorigin(''),
                '',
                'crossorigin',
                "anonymous', 'use-credentials",
            ],
            'input file capture' => [
                static fn(): InputFile => InputFile::tag()->capture('camera'),
                'camera',
                'capture',
                "environment', 'user",
            ],
            'input file capture empty' => [
                static fn(): InputFile => InputFile::tag()->capture(''),
                '',
                'capture',
                "environment', 'user",
            ],
            'input image formenctype' => [
                static fn(): InputImage => InputImage::tag()->formenctype('json'),
                'json',
                'formenctype',
                $enctype,
            ],
            'input image formmethod' => [
                static fn(): InputImage => InputImage::tag()->formmethod('put'),
                'put',
                'formmethod',
                $method,
            ],
            'input submit formenctype' => [
                static fn(): InputSubmit => InputSubmit::tag()->formenctype('json'),
                'json',
                'formenctype',
                $enctype,
            ],
            'input submit formmethod' => [
                static fn(): InputSubmit => InputSubmit::tag()->formmethod('put'),
                'put',
                'formmethod',
                $method,
            ],
            'textarea wrap' => [
                static fn(): TextArea => TextArea::tag()->wrap('off'),
                'off',
                'wrap',
                "hard', 'soft",
            ],
            'th scope empty' => [
                static fn(): Th => Th::tag()->scope(''),
                '',
                'scope',
                "col', 'colgroup', 'row', 'rowgroup",
            ],
        ];
    }

    /**
     * @return array<string, array{Closure(): Stringable, string}>
     */
    public static function omitted(): array
    {
        return [
            'audio controlslist' => [
                static fn(): Audio => Audio::tag()->controlslist(''),
                "<audio>\n</audio>",
            ],
            'iframe srcdoc' => [
                static fn(): Iframe => Iframe::tag()->srcdoc(''),
                "<iframe>\n</iframe>",
            ],
            'input text placeholder' => [
                static fn(): InputText => InputText::tag()->placeholder(''),
                '<input type="text">',
            ],
            'option label' => [
                static fn(): Option => Option::tag()->label(''),
                "<option>\n</option>",
            ],
            'script type' => [
                static fn(): Script => Script::tag()->type(''),
                "<script>\n</script>",
            ],
        ];
    }

    /**
     * @return array<string, array{Closure(): Stringable, string}>
     */
    public static function valid(): array
    {
        return [
            'a href empty' => [
                static fn(): A => A::tag()->href(''),
                'href=""',
            ],
            'audio controlslist case' => [
                static fn(): Audio => Audio::tag()->controlslist('NoDownload'),
                'controlslist="NoDownload"',
            ],
            'audio controlslist padded' => [
                static fn(): Audio => Audio::tag()->controlslist(' nodownload '),
                'controlslist=" nodownload "',
            ],
            'audio preload case' => [
                static fn(): Audio => Audio::tag()->preload('Metadata'),
                'preload="Metadata"',
            ],
            'base href empty' => [
                static fn(): Base => Base::tag()->href(''),
                'href=""',
            ],
            'button command case' => [
                static fn(): Button => Button::tag()->command('Show-Modal'),
                'command="Show-Modal"',
            ],
            'button command custom' => [
                static fn(): Button => Button::tag()->command('--rotate'),
                'command="--rotate"',
            ],
            'button formmethod case' => [
                static fn(): Button => Button::tag()->formmethod('POST'),
                'formmethod="POST"',
            ],
            'button formtarget' => [
                static fn(): Button => Button::tag()->formtarget('results'),
                'formtarget="results"',
            ],
            'button popovertargetaction case' => [
                static fn(): Button => Button::tag()->popoverTargetAction('Show'),
                'popovertargetaction="Show"',
            ],
            'button type case' => [
                static fn(): Button => Button::tag()->type('Submit'),
                'type="Submit"',
            ],
            'dialog closedby case' => [
                static fn(): Dialog => Dialog::tag()->closedby('Any'),
                'closedby="Any"',
            ],
            'form accept-charset case' => [
                static fn(): Form => Form::tag()->acceptCharset('UTF-8'),
                'accept-charset="UTF-8"',
            ],
            'form autocomplete case' => [
                static fn(): Form => Form::tag()->autocomplete('Off'),
                'autocomplete="Off"',
            ],
            'form enctype case' => [
                static fn(): Form => Form::tag()->enctype('Multipart/Form-Data'),
                'enctype="Multipart/Form-Data"',
            ],
            'form method case' => [
                static fn(): Form => Form::tag()->method('POST'),
                'method="POST"',
            ],
            'iframe loading case' => [
                static fn(): Iframe => Iframe::tag()->loading('Lazy'),
                'loading="Lazy"',
            ],
            'iframe name' => [
                static fn(): Iframe => Iframe::tag()->name('preview'),
                'name="preview"',
            ],
            'iframe referrerpolicy case' => [
                static fn(): Iframe => Iframe::tag()->referrerpolicy('Origin'),
                'referrerpolicy="Origin"',
            ],
            'iframe sandbox empty' => [
                static fn(): Iframe => Iframe::tag()->sandbox(''),
                'sandbox=""',
            ],
            'iframe sandbox empty stringable' => [
                static fn(): Iframe => Iframe::tag()->sandbox(
                    new class implements Stringable {
                        public function __toString(): string
                        {
                            return '';
                        }
                    },
                ),
                'sandbox=""',
            ],
            'iframe sandbox enum' => [
                static fn(): Iframe => Iframe::tag()->sandbox(Sandbox::ALLOW_SCRIPTS),
                'sandbox="allow-scripts"',
            ],
            'iframe sandbox list' => [
                static fn(): Iframe => Iframe::tag()->sandbox("allow-forms\tAllow-Scripts"),
                "sandbox=\"allow-forms\tAllow-Scripts\"",
            ],
            'img alt empty' => [
                static fn(): Img => Img::tag()->alt(''),
                'alt=""',
            ],
            'img loading case' => [
                static fn(): Img => Img::tag()->loading('Eager'),
                'loading="Eager"',
            ],
            'img referrerpolicy case' => [
                static fn(): Img => Img::tag()->referrerpolicy('Origin'),
                'referrerpolicy="Origin"',
            ],
            'img width leading zero' => [
                static fn(): Img => Img::tag()->width('010'),
                'width="010"',
            ],
            'img width zero' => [
                static fn(): Img => Img::tag()->width(0),
                'width="0"',
            ],
            'input color colorspace case' => [
                static fn(): InputColor => InputColor::tag()->colorspace('Display-P3'),
                'colorspace="Display-P3"',
            ],
            'input date step any' => [
                static fn(): InputDate => InputDate::tag()->step('ANY'),
                'step="ANY"',
            ],
            'input file capture case' => [
                static fn(): InputFile => InputFile::tag()->capture('User'),
                'capture="User"',
            ],
            'input file capture without mode' => [
                static fn(): InputFile => InputFile::tag()->capture(true),
                'capture',
            ],
            'input number max exponent' => [
                static fn(): InputNumber => InputNumber::tag()->max('1e3'),
                'max="1e3"',
            ],
            'input number min fraction' => [
                static fn(): InputNumber => InputNumber::tag()->min('-.5'),
                'min="-.5"',
            ],
            'input number step any' => [
                static fn(): InputNumber => InputNumber::tag()->step('Any'),
                'step="Any"',
            ],
            'input number step fraction' => [
                static fn(): InputNumber => InputNumber::tag()->step(0.01),
                'step="0.01"',
            ],
            'input text size' => [
                static fn(): InputText => InputText::tag()->size(1),
                'size="1"',
            ],
            'input text value empty' => [
                static fn(): InputText => InputText::tag()->value(''),
                'value=""',
            ],
            'li value negative' => [
                static fn(): Li => Li::tag()->value('-3'),
                'value="-3"',
            ],
            'meter low negative' => [
                static fn(): Meter => Meter::tag()->low(-10),
                'low="-10"',
            ],
            'meter value' => [
                static fn(): Meter => Meter::tag()->value('6.02E-23'),
                'value="6.02E-23"',
            ],
            'option value empty' => [
                static fn(): Option => Option::tag()->value(''),
                'value=""',
            ],
            'progress max fraction' => [
                static fn(): Progress => Progress::tag()->max(0.5),
                'max="0.5"',
            ],
            'progress value zero' => [
                static fn(): Progress => Progress::tag()->value(0),
                'value="0"',
            ],
            'td headers empty' => [
                static fn(): Td => Td::tag()->headers(''),
                'headers=""',
            ],
            'td headers list' => [
                static fn(): Td => Td::tag()->headers('name price'),
                'headers="name price"',
            ],
            'template shadowrootmode case' => [
                static fn(): Template => Template::tag()->shadowRootMode('Open'),
                'shadowrootmode="Open"',
            ],
            'textarea wrap case' => [
                static fn(): TextArea => TextArea::tag()->wrap('Hard'),
                'wrap="Hard"',
            ],
            'th scope case' => [
                static fn(): Th => Th::tag()->scope('Col'),
                'scope="Col"',
            ],
            'track kind case' => [
                static fn(): Track => Track::tag()->kind('Captions'),
                'kind="Captions"',
            ],
            'track srclang region' => [
                static fn(): Track => Track::tag()->srclang('es-419'),
                'srclang="es-419"',
            ],
            'video controlslist case' => [
                static fn(): Video => Video::tag()->controlslist('nodownload NoFullscreen'),
                'controlslist="nodownload NoFullscreen"',
            ],
            'video preload case' => [
                static fn(): Video => Video::tag()->preload('None'),
                'preload="None"',
            ],
        ];
    }
}
