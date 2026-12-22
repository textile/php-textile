<?php

/**
 * Textile - A Humane Web Text Generator.
 *
 * @link https://github.com/textile/php-textile
 */

namespace Netcarver\Textile\Test;

use PHPUnit\Framework\TestCase;
use Netcarver\Textile\Parser;

class ParserTest extends TestCase
{
    /**
     * @var Parser
     */
    private $parser;

    protected function setUp(): void
    {
        $this->parser = new Parser();
    }

    public function testGetVersion()
    {
        $this->assertIsString(
            $this->parser->getVersion()
        );
    }

    public function testInvalidSymbol()
    {
        $this->expectException('\InvalidArgumentException');
        $this->parser->getSymbol('invalidSymbolName');
    }

    public function testSetGetSymbol()
    {
        $value = 'TestValue';

        $this->parser->setSymbol('test', $value);

        $this->assertSame(
            $value,
            $this->parser->getSymbol('test')
        );

        $result = $this->parser->getSymbol();

        $this->assertArrayHasKey(
            'test',
            $result
        );

        $this->assertSame(
            $value,
            $result['test']
        );
    }

    public function testSetGetDimensionlessImage()
    {
        $this->assertFalse(
            $this->parser->getDimensionlessImages()
        );

        $this->parser->setDimensionlessImages(true);

        $this->assertTrue(
            $this->parser->getDimensionlessImages()
        );
    }

    public function testEncode()
    {
        $result = $this->parser->textileEncode('& &amp; &#124; &#x0022 &#x0022;');

        $this->assertSame(
            '&amp; &amp; &#124; &amp;#x0022 &#x0022;',
            $result
        );
    }

    public function testInvalidDocumentType()
    {
        $this->expectException('\InvalidArgumentException');

        new Parser('InvalidDocumentType');
    }

    public function testInstanceSharingAndFootnoteIndex()
    {
        $previous = array('', '<p><strong>strong</strong></p>');

        for ($i = 1; $i <= 100; $i++) {
            $content = "Note[1]\n\nfn1. Footnote";
            $parsed[0] = $this->parser->parse($content);
            $parsed[1] = $this->parser->parse('*strong*');
            $this->assertNotSame($parsed[0], $previous[0]);
            $this->assertSame($previous[1], $parsed[1]);
            $previous[0] = $parsed[0];
            $previous[1] = $parsed[1];
        }
    }

    public function testLineSpaceEscaping()
    {
        $this->assertSame(
            ' <strong>line</strong>',
            $this->parser->parse(' *line*')
        );
    }

    public function testDocumentRoot()
    {
        $this->parser->setDocumentRootDirectory(__DIR__);

        $this->assertSame(
            __DIR__,
            rtrim($this->parser->getDocumentRootDirectory(), '\\/')
        );
    }

    public function testDisallowImages()
    {
        $this->parser->setImages(false);

        $this->assertFalse(
            $this->parser->isImageTagEnabled()
        );

        $this->parser->setImages(true);

        $this->assertTrue(
            $this->parser->isImageTagEnabled()
        );
    }

    public function testLinkRelationShip()
    {
        $this->parser->setLinkRelationShip('test');

        $this->assertSame(
            'test',
            $this->parser->getLinkRelationShip()
        );
    }

    public function testEnableRestrictedMode()
    {
        $this->parser->setRestricted(true);

        $this->assertTrue(
            $this->parser->isRestrictedModeEnabled()
        );

        $this->parser->setRestricted(false);

        $this->assertFalse(
            $this->parser->isRestrictedModeEnabled()
        );
    }

    public function testImagePrefix()
    {
        $this->parser->setLinkPrefix('test');

        $this->assertSame(
            'test',
            $this->parser->getLinkPrefix()
        );
    }

    public function testLinkPrefix()
    {
        $this->parser->setImagePrefix('test');

        $this->assertSame(
            'test',
            $this->parser->getImagePrefix()
        );
    }

    public function testAlignClasses()
    {
        $this->assertFalse(
            $this->parser->isAlignClassesEnabled()
        );

        $this->parser->setDocumentType(Parser::DOCTYPE_HTML5);

        $this->assertTrue(
            $this->parser->isAlignClassesEnabled()
        );

        $this->parser->setAlignClasses(false);

        $this->assertFalse(
            $this->parser->isAlignClassesEnabled()
        );

        $this->parser->setDocumentType(Parser::DOCTYPE_XHTML);

        $this->assertFalse(
            $this->parser->isAlignClassesEnabled()
        );

        $this->parser->setAlignClasses(true);

        $this->assertTrue(
            $this->parser->isAlignClassesEnabled()
        );

        $this->parser->setAlignClasses(false);

        $this->assertFalse(
            $this->parser->isAlignClassesEnabled()
        );
    }

    public function testParsingMultipleOpenParagraphs()
    {
        $input = str_repeat('<p>', 32000);

        $this->assertSame(
            $input,
            $this->parser->parse($input)
        );
    }

    public function testLeadingSpaces()
    {
        $this->assertSame(
            ' <strong>strong</strong>',
            $this->parser->parse(' *strong*')
        );

        $this->assertSame(
            " <strong>line1</strong>\nline2\n<em>line3</em>",
            $this->parser->parse(" *line1*\nline2\n_line3_\n")
        );
    }

    public function testParsingDeeplyNestedSpans()
    {
        $input = str_repeat('*_@[]"', 15400);
        $expect = '<p>' . str_repeat('*_@[]&#8221;', 15400) . '</p>';

        $this->assertSame(
            $expect,
            $this->parser->parse($input)
        );
    }

    public function testLongUppercaseWordLine()
    {
        $input = str_repeat('ABCD ', 32000);
        $expect = '<p>' . str_repeat('<span class="caps">ABCD</span> ', 32000) . '</p>';

        $this->assertSame(
            $expect,
            $this->parser->parse($input)
        );
    }

    public function testSingleLongUppercaseWord()
    {
        $input = str_repeat('A', 32000);
        $expect = '<p><span class="caps">' . str_repeat('A', 32000) . '</span></p>';

        $this->assertSame(
            $expect,
            $this->parser->parse($input)
        );
    }

    public function testOpenSpanWithLongGlyphString()
    {
        $input = '_' . str_repeat(',', 60000);
        $expect = '<p>_' . str_repeat(',', 60000) . '</p>';

        $this->assertSame(
            $expect,
            $this->parser->parse($input)
        );
    }

    public function testLongParagraphWithManySpans()
    {
        $input = str_repeat('*strong* ', 5000) . '_emphasis_';
        $expect = '<p>' . str_repeat('<strong>strong</strong> ', 5000) . '<em>emphasis</em></p>';

        $this->assertSame(
            $expect,
            $this->parser->parse($input)
        );
    }

    public function testLongParagraphWithManyLines()
    {
        $input = str_repeat("line\n", 5000) . '*strong*';
        $expect = '<p>' . str_repeat("line<br />\n", 5000) . '<strong>strong</strong></p>';

        $this->assertSame(
            $expect,
            $this->parser->parse($input)
        );
    }

    public function testSpanWithLongStyles()
    {
        $input = '_{animation: '. str_repeat('a', 3000) . ' 0.5s}Content_';
        $expect = '<p><em style="animation: '. str_repeat('a', 3000) . ' 0.5s;">Content</em></p>';

        $this->assertSame(
            $expect,
            $this->parser->parse($input)
        );

        $this->assertSame(
            '<p><em>Content</em></p>',
            $this->parser->setRestricted(true)->parse($input)
        );
    }

    public function testLongParagraphWithManyRawBrTags()
    {
        $input = '_emphasis_' . str_repeat('<br>', 5000) . '*strong*';
        $expect = '<p><em>emphasis</em>' . str_repeat("<br />\n", 5000) . '<strong>strong</strong></p>';

        $this->assertSame(
            $expect,
            $this->parser->parse($input)
        );
    }

    public function testParseEmptyInput()
    {
        $this->assertSame(
            '',
            $this->parser->parse('')
        );
    }

    public function testDisableCaps()
    {
        $input = 'ABC';

        $this->assertSame(
            '<p><span class="caps">ABC</span></p>',
            $this->parser->parse($input)
        );

        $this->assertSame(
            '<p>ABC</p>',
            $this->parser->setSymbol('caps', false)->parse($input)
        );
    }

    public function testLongInvalidNoteRefLink()
    {
        $input = str_repeat('[', 256000) . ']';
        $expect = '<p>' . str_repeat('[', 256000) . ']</p>';
        $this->assertSame(
            $expect,
            $this->parser->parse($input)
        );
    }

    public function testRepeatingNoteRefLinkLanguage()
    {
        $input = '[' . str_repeat('[en]', 256000) . '#test]';
        $expect = '<p>[' . str_repeat('[en]', 256000) . '#test]</p>';
        $this->assertSame(
            $expect,
            $this->parser->parse($input)
        );
    }

    public function testParagraphStartsWithALongRepeatingHyphen()
    {
        $input = str_repeat('-', 60000);
        $expect = '<p>' . str_repeat('&#8212;', 30000) . '</p>';
        $this->assertSame(
            $expect,
            $this->parser->parse($input)
        );
    }

    public function testOverlyDeeplyNestedUnorderedList()
    {
        $input = "* line 1\n" . str_repeat('*', 6000).' line 2';
        $expect = "<ul>\n\t<li>line 1<br />\n" . str_repeat('*', 6000) . " line 2</li>\n</ul>";
        $this->assertSame(
            $expect,
            $this->parser->parse($input)
        );
    }

    public function testLongLineMiddleOfParagraph()
    {
        $input = str_repeat('word ', 250000)."\nline 2";
        $expect = '<p>' . str_repeat('word ', 250000) . "<br />\nline 2</p>";
        $this->assertSame(
            $expect,
            $this->parser->parse($input)
        );
    }
}
