<?php

use PHPUnit\Framework\TestCase;
require_once 'utils/index.php';

class UtilsTest extends TestCase
{
    final public function testExistFiles(): void
    {
        $this->assertFileExists('utils/index.php');
        $this->assertFileExists('utils/debug.php');
        $this->assertFileExists('utils/redirect.php');
    }

    final public function testRemoveQueryParams(): void
    {
        $this->assertSame('', remove_query_params('?role=admin'));
        $this->assertSame('path', remove_query_params('path?role=admin'));
        $this->assertSame('path/to/page', remove_query_params('path/to/page?role=admin&name=Denis'));
    }
}
