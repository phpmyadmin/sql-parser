<?php

declare(strict_types=1);

namespace PhpMyAdmin\SqlParser\Tests\Parser;

use PhpMyAdmin\SqlParser\Context;
use PhpMyAdmin\SqlParser\Parser;
use PhpMyAdmin\SqlParser\Statements\CreateStatement;
use PhpMyAdmin\SqlParser\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class CreateStatementTest extends TestCase
{
    #[DataProvider('createProvider')]
    public function testCreate(string $test): void
    {
        $this->runParserTest($test);
    }

    public function testXmlTypeInMariaDb(): void
    {
        $sql = 'CREATE TABLE t1(id INT, x xmltype);';
        $sqlWithCharset = 'CREATE TABLE t1(id INT, x XMLTYPE CHARACTER SET utf8mb3);';

        $contexts = [
            'MariaDb120300',
            'MariaDb130000',
            'MariaDb130100',
            'MariaDb130200',
            'MariaDb130300',
        ];

        try {
            foreach ($contexts as $context) {
                Context::load($context);
                foreach ([$sql, $sqlWithCharset] as $query) {
                    $parser = new Parser($query);
                    self::assertSame([], $parser->errors, $context);
                    self::assertCount(1, $parser->statements);
                    $statement = $parser->statements[0];
                    self::assertInstanceOf(CreateStatement::class, $statement);
                    self::assertIsArray($statement->fields);
                    self::assertSame('XMLTYPE', $statement->fields[1]->type?->name);
                }
            }

            foreach (['MariaDb120200', 'MySql50700'] as $context) {
                Context::load($context);
                $parser = new Parser($sql);
                self::assertNotEmpty($parser->errors, $context);
            }
        } finally {
            Context::load();
        }
    }

    /** @return string[][] */
    public static function createProvider(): array
    {
        return [
            ['parser/parseCreateDatabase'],
            ['parser/parseCreateDatabaseErr'],
            ['parser/parseCreateFunction'],
            ['parser/parseCreateFunctionErr1'],
            ['parser/parseCreateFunctionErr2'],
            ['parser/parseCreateFunctionErr3'],
            ['parser/parseCreateProcedure'],
            ['parser/parseCreateProcedure1'],
            ['parser/parseCreateProcedure2'],
            ['parser/parseCreateProcedure3'],
            ['parser/parseCreateProcedure4'],
            ['parser/parseCreateSchema'],
            ['parser/parseCreateSchemaErr'],
            ['parser/parseCreateTable'],
            ['parser/parseCreateTable2'],
            ['parser/parseCreateTable3'],
            ['parser/parseCreateTable4'],
            ['parser/parseCreateTable5'],
            ['parser/parseCreateTable6'],
            ['parser/parseCreateTable7'],
            ['parser/parseCreateTable8'],
            ['parser/parseCreateTable9'],
            ['parser/parseCreateTable10'],
            ['parser/parseCreateTable11'],
            ['parser/parseCreateTable12'],
            ['parser/parseCreateTable13'],
            ['parser/parseCreateTable14'],
            ['parser/parseCreateTable15'],
            ['parser/parseCreateTable16'],
            ['parser/parseCreateTable17'],
            ['parser/parseCreateTable18'],
            ['parser/parseCreateTable19_mariadb_100500'],
            ['parser/parseCreateTable20_mariadb_101000'],
            ['parser/parseCreateTableErr1'],
            ['parser/parseCreateTableErr2'],
            ['parser/parseCreateTableErr3'],
            ['parser/parseCreateTableErr4'],
            ['parser/parseCreateTableErr5'],
            ['parser/parseCreateTableSelect'],
            ['parser/parseCreateTableAsSelect'],
            ['parser/parseCreateTableColumnCompressed'],
            ['parser/parseCreateTableLike'],
            ['parser/parseCreateTableSpatial'],
            ['parser/parseCreateTableSRID'],
            ['parser/parseCreateTableTimestampWithPrecision'],
            ['parser/parseCreateTableEnforcedCheck'],
            ['parser/parseCreateTableNotEnforcedCheck'],
            ['parser/parseCreateTableWithInvisibleKey'],
            ['parser/parseCreateTableWithParser'],
            ['parser/parseCreateTableUuidColumn_mariadb_100700'],
            ['parser/parseCreateTrigger'],
            ['parser/parseCreateUser1'],
            ['parser/parseCreateUser2'],
            ['parser/parseCreateView'],
            ['parser/parseCreateView2'],
            ['parser/parseCreateView3'],
            ['parser/parseCreateView4'],
            ['parser/parseCreateView5'],
            ['parser/parseCreateViewMultiple'],
            ['parser/parseCreateViewWithoutQuotes'],
            ['parser/parseCreateViewWithQuotes'],
            ['parser/parseCreateViewWithWrongSyntax'],
            ['parser/parseCreateViewWithUnion'],
            ['parser/parseCreateViewAsWithAs'],
            ['parser/parseCreateOrReplaceView1'],
        ];
    }
}
