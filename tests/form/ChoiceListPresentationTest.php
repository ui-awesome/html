<?php

declare(strict_types=1);

namespace uiawesome\html\tests\form;

use PHPForge\Support\Stub\BackedString;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use TypeError;
use uiawesome\html\core\interop\{Block, Inline, Lists, MetadataBlock, Root, Table, Voids};
use uiawesome\html\form\{CheckboxList, ChoiceItem, InputRadio};
use uiawesome\html\form\values\SelectTag;

/**
 * Unit tests for shared checkbox and radio list item presentation.
 */
#[Group('form')]
final class ChoiceListPresentationTest extends TestCase
{
    private const string ITEM_CONTAINER_TAG_TYPE_ERROR = 'uiawesome\html\form\AbstractChoiceList::itemContainerTag(): '
        . 'Argument #1 ($value) must be of type ' . Block::class . '|' . Inline::class . '|' . Lists::class . '|'
        . MetadataBlock::class . '|' . Root::class . '|' . SelectTag::class . '|' . Table::class . '|false, ';

    public function testMergesAttributesOfEachPart(): void
    {
        $list = CheckboxList::tag()
            ->itemAttributes(['class' => 'own', 'aria-label' => 'first', 'title' => 'x'])
            ->itemAttributes(['class' => 'theme', 'aria' => ['label' => 'last'], 'title' => null])
            ->itemContainerAttributes(['class' => 'own', 'data-role' => 'first'])
            ->itemContainerAttributes(['class' => ['theme'], 'data' => ['role' => 'last']])
            ->itemLabelAttributes(['class' => 'own'])
            ->itemLabelAttributes(['class' => 'theme', 'title' => 'last']);

        self::assertSame(
            ['class' => 'own theme', 'aria-label' => 'last'],
            $list->getItemAttributes(),
            'Input must keep its classes and have the last value of any other attribute.',
        );
        self::assertSame(
            ['class' => 'own theme', 'data-role' => 'last'],
            $list->getItemContainerAttributes(),
            'Container must keep its classes and have the last value of any other attribute.',
        );
        self::assertSame(
            ['class' => 'own theme', 'title' => 'last'],
            $list->getItemLabelAttributes(),
            'Label must keep its classes and have the last value of any other attribute.',
        );
    }

    public function testMergesDefaultAndItemLabelAttributes(): void
    {
        self::assertSame(
            <<<HTML
            <input id="choice" name="choice" type="radio" value="yes">
            <label class="theme-label item-label" for="choice" data-source="item" data-theme="dark">Yes</label>
            HTML,
            ChoiceItem::tag()
                ->label('Yes')
                ->labelAttributes(['data-source' => 'item'])
                ->labelClass('item-label')
                ->value('yes')
                ->render(
                    InputRadio::tag(),
                    [],
                    'choice',
                    'choice',
                    null,
                    false,
                    [
                        'class' => 'theme-label',
                        'data-source' => 'theme',
                        'data-theme' => 'dark',
                    ],
                ),
            'Item label attributes must override defaults while appending their CSS classes.',
        );
    }

    public function testRejectsNonTagItemContainerEnum(): void
    {
        $this->expectException(TypeError::class);
        $this->expectExceptionMessage(self::ITEM_CONTAINER_TAG_TYPE_ERROR . BackedString::class . ' given');

        /**
         * @phpstan-ignore argument.type
         */
        CheckboxList::tag()->itemContainerTag(BackedString::VALUE);
    }

    public function testRejectsVoidItemContainerTag(): void
    {
        $this->expectException(TypeError::class);
        $this->expectExceptionMessage(self::ITEM_CONTAINER_TAG_TYPE_ERROR . Voids::class . ' given');

        /**
         * @phpstan-ignore argument.type
         */
        CheckboxList::tag()->itemContainerTag(Voids::INPUT);
    }

    public function testReturnsNewInstanceForItemPresentation(): void
    {
        $list = CheckboxList::tag();

        self::assertNotSame(
            $list,
            $list->itemContainerAttributes([]),
            'Item container attributes must preserve immutability.',
        );
        self::assertNotSame(
            $list,
            $list->itemContainerClass(''),
            'Item container classes must preserve immutability.',
        );
        self::assertNotSame(
            $list,
            $list->itemContainerTag(false),
            'Item container tags must preserve immutability.',
        );
        self::assertNotSame(
            $list,
            $list->itemLabelAttributes([]),
            'Item label attributes must preserve immutability.',
        );
        self::assertNotSame(
            $list,
            $list->itemLabelClass(''),
            'Item label classes must preserve immutability.',
        );
    }

    public function testWrapsEachItemWithSharedPresentation(): void
    {
        self::assertSame(
            <<<HTML
            <div id="choices">
            <div class="form-check mb-2" data-role="choice">
            <input class="form-check-input" id="choices-0" name="choice[]" type="checkbox" value="1">
            <label class="form-check-label text-body custom-label" for="choices-0" data-role="label">One</label>
            </div>
            <div class="form-check mb-2" data-role="choice">
            <input class="form-check-input" id="choices-1" name="choice[]" type="checkbox" value="2">
            <label class="form-check-label text-body" for="choices-1" data-role="label">Two</label>
            </div>
            </div>
            HTML,
            CheckboxList::tag()
                ->id('choices')
                ->itemAttributes(['class' => 'form-check-input'])
                ->itemContainerAttributes(['data-role' => 'choice'])
                ->itemContainerClass('form-check')
                ->itemContainerClass('mb-2')
                ->itemContainerTag(Block::DIV)
                ->itemLabelAttributes(['data-role' => 'label'])
                ->itemLabelClass('form-check-label')
                ->itemLabelClass('text-body')
                ->items(
                    ChoiceItem::tag()->label('One')->labelClass('custom-label')->value(1),
                    ChoiceItem::tag()->label('Two')->value(2),
                )
                ->name('choice')
                ->render(),
            'Every choice must receive the shared input, wrapper, and label presentation.',
        );
    }
}
