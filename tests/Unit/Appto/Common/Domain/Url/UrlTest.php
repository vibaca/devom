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
    public function testCreateUrlSuccess($validUrl) : void
    {
        $url = new Url($this->faker->url);
        self::assertEquals($validUrl, $url->value());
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
            ['http://www.appto.eu'],
            ['https://www.appto.eu']
        ];
    }

    public function invalidUrlProvider() : array
    {
        return [
            ['www.appto.eu'],
            ['appto.eu']
        ];
    }

}