<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionInfo\Test\Unit\Model;

use FeWeDev\Base\Arrays;
use FeWeDev\Base\Json;
use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionInfo\Model\Info;
use Infrangible\Core\Helper\Database;
use Infrangible\Core\Helper\MediaImage;
use Infrangible\Core\Helper\Stores;
use Magento\Framework\DB\Adapter\AdapterInterface;
use Magento\Framework\DB\Select;
use Magento\Framework\DataObject;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\TestCase;

/**
 * Tests which info boxes are stored.
 */
class InfoTest extends TestCase
{
    /**
     * Store views only keep what differs from the default info box.
     *
     * @dataProvider getInfoBoxes
     *
     * @param int $storeId
     * @param array $data
     * @param array|null $default
     * @param array|null $expectedData
     *
     * @phpstan-param array<string, mixed> $data
     * @phpstan-param array<string, string|null>|null $default
     * @phpstan-param array<string, string>|null $expectedData
     *
     * @return void
     */
    #[DataProvider('getInfoBoxes')]
    public function testSave(int $storeId, array $data, ?array $default, ?array $expectedData): void
    {
        $connection = $this->createMock(AdapterInterface::class);
        $connection->expects($this->once())->method('delete')->with(
            'prefix_catalog_product_option_info',
            ['option_id = ?' => 5, 'store_id = ?' => $storeId]
        );
        $connection->expects($expectedData === null ? $this->never() : $this->once())->method('insert')->with(
            'prefix_catalog_product_option_info',
            ['option_id' => 5, 'store_id' => $storeId] + ($expectedData ?? [])
        );

        $databaseHelper = $this->createDatabaseHelper($connection);
        $databaseHelper->method('fetchRow')->willReturn($default);

        $this->createInfo($databaseHelper)->saveOption(new DataObject($data), 5, $storeId);
    }

    /**
     * Returns info boxes with the stored data.
     *
     * @return array
     * @phpstan-return array<
     *     string, array{int, array<string, mixed>, array<string, string|null>|null, array<string, string>|null}
     * >
     */
    public static function getInfoBoxes(): array
    {
        $image = '{"full_path":"wysiwyg\/a.png"}';
        $formImage = [['full_path' => 'wysiwyg/a.png', 'url' => 'https://shop.example/media/wysiwyg/a.png']];
        $default = ['headline' => 'Default', 'description' => null, 'image' => $image];

        return [
            'default'                  => [
                0,
                ['headline' => 'New', 'description' => '', 'image' => $formImage],
                null,
                ['headline' => 'New', 'image' => $image]
            ],
            'empty'                    => [0, ['headline' => ''], null, null],
            'store view like default'  => [2, ['headline' => 'Default', 'image' => $formImage], $default, null],
            'store view with own text' => [
                2,
                ['headline' => 'Default', 'description' => 'New', 'image' => $formImage],
                $default,
                ['description' => 'New']
            ],
            'store view hides default' => [
                2,
                ['headline' => ''],
                $default,
                ['headline' => '', 'image' => '']
            ],
            'store view only'          => [2, ['headline' => 'New'], null, ['headline' => 'New']]
        ];
    }

    /**
     * The info box is kept if other code saves the option value without it.
     *
     * @return void
     */
    public function testSaveWithoutData(): void
    {
        $connection = $this->createMock(AdapterInterface::class);
        $connection->expects($this->never())->method('delete');
        $connection->expects($this->never())->method('insert');

        $this->createInfo($this->createDatabaseHelper($connection))->saveValue(new DataObject(['title' => 'A']), 7, 0);
    }

    /**
     * The info boxes of the option and its values are copied for all store views.
     *
     * @return void
     */
    public function testDuplicate(): void
    {
        $rows = [];

        $connection = $this->createStub(AdapterInterface::class);
        $connection->method('insert')->willReturnCallback(
            static function (string $tableName, array $row) use (&$rows): int {
                $rows[] = [$tableName => $row];

                return 1;
            }
        );

        $databaseHelper = $this->createDatabaseHelper($connection);
        $databaseHelper->method('fetchAll')->willReturnOnConsecutiveCalls(
            [['store_id' => '0', 'headline' => 'A'], ['store_id' => '2', 'headline' => 'B']],
            [['option_type_id' => '7']],
            [['option_type_id' => '11']],
            [['store_id' => '0', 'headline' => 'C']]
        );

        $this->createInfo($databaseHelper)->duplicate(5, 9);

        $this->assertEquals(
            [
                ['prefix_catalog_product_option_info' => ['option_id' => 9, 'store_id' => '0', 'headline' => 'A']],
                ['prefix_catalog_product_option_info' => ['option_id' => 9, 'store_id' => '2', 'headline' => 'B']],
                [
                    'prefix_catalog_product_option_type_info' =>
                        ['option_type_id' => 11, 'store_id' => '0', 'headline' => 'C']
                ]
            ],
            $rows
        );
    }

    /**
     * Creates the tested object.
     *
     * @param Database $databaseHelper
     *
     * @return Info
     */
    private function createInfo(Database $databaseHelper): Info
    {
        $storeHelper = $this->createStub(Stores::class);
        $storeHelper->method('getMediaUrl')->willReturn('https://shop.example/media/');

        $variables = new Variables();

        return new Info(
            $databaseHelper,
            new MediaImage(new Arrays($variables), new Json($variables), $variables, $storeHelper),
            $variables
        );
    }

    /**
     * Creates the database helper.
     *
     * @param AdapterInterface $connection
     *
     * @return Database&Stub
     */
    private function createDatabaseHelper(AdapterInterface $connection): Database
    {
        $databaseHelper = $this->createStub(Database::class);
        $databaseHelper->method('getDefaultConnection')->willReturn($connection);
        $databaseHelper->method('getTableName')->willReturnCallback(
            static fn(string $tableName): string => 'prefix_' . $tableName
        );
        $databaseHelper->method('select')->willReturn($this->createStub(Select::class));

        return $databaseHelper;
    }
}
