<?php


namespace Test\Unit\Appto\Common\Domain\Url;

use Appto\Common\Domain\Url\InvalidUrlException;
use Appto\Common\Domain\Url\Url;
use Appto\Common\Infrastructure\PHPUnit\UnitTest;

class UrlTest extends UnitTest
{
    /**
     * @dataProvider validUrlProvider
     */
    public function testCreateUrlSuccess($validYear) : void
    {
        $url = new Url($validYear);
        self::assertEquals($validYear, $url->value());
    }

    /**
     * @dataProvider invalidUrlProvider
     */
    public function testCreateUrlFailWithInvalidUrl($invalidUrl) : void
    {
        $this->expectException(InvalidUrlException::class);
        $url = new Url($invalidUrl);
    }

    public function validUrlProvider() : array
    {
        return [
            ['http://'],
            ['https://']
        ];
    }

    public function invalidUrlProvider() : array
    {
        return [
            ['www.'],
            ['.com']
        ];
    }

}