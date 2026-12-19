<?php

namespace dokuwiki\test\Search\Query;

use dokuwiki\Search\Query\QueryParser;

/**
 * Test cases for the QueryParser
 *
 * @author Michael Große <grosse@cosmocode.de>
 */
class QueryParserTest extends \DokuWikiTest
{
    public function testConvert()
    {
        $inputQuery = 'test -baz "foo bar" @abc ^def';

        $actualParsedQuery = (new QueryParser)->convert($inputQuery);

        $expectedParsedQuery = [
            'query' => 'test -baz "foo bar" @abc ^def',
            'parsed_str' => '(W+:test)ANDNOT((W-:baz))AND((W_:foo)AND(W_:bar)AND(P+:foo bar))AND(N+:abc)ANDNOT(N-:def)',
            'parsed_ary' => [
                'W+:test',
                'W-:baz',
                'NOT',
                'AND',
                'W_:foo',
                'W_:bar',
                'AND',
                'P+:foo bar',
                'AND',
                'AND',
                'N+:abc',
                'AND',
                'N-:def',
                'NOT',
                'AND',
            ],
            'words' => [
                'test',
                'baz',
                'foo',
                'bar',
            ],
            'highlight' => [
                'test',
                'foo bar',
            ],
            'and' => [
                'test',
            ],
            'phrases' => [
                'foo bar',
            ],
            'ns' => [
                'abc',
            ],
            'notns' => [
                'def',
            ],
            'not' => [
                'baz',
            ],
        ];
        $this->assertEquals($expectedParsedQuery, $actualParsedQuery);
    }

    public function testRevert()
    {
        $actualQuery = (new QueryParser)->revert(
            ['test'],
            ['baz'],
            ['foo bar'],
            ['abc'],
            ['def']
        );

        $this->assertEquals('test -baz "foo bar" @abc ^def', $actualQuery);
    }

    public function testConvertDropsTooShortWildcardTerms()
    {
        $actualParsedQuery = (new QueryParser)->convert('wiki a*');

        $this->assertEquals(['W+:wiki'], $actualParsedQuery['parsed_ary']);
        $this->assertEquals(['wiki'], $actualParsedQuery['words']);
        $this->assertEquals(['wiki'], $actualParsedQuery['highlight']);
    }

    /**
     * Convert a query, ignoring the warning that convert() raises for queries with OR
     * (it reads a third character of the two character "OR" token).
     *
     * @return array<string, mixed>
     */
    private function convertQuery(string $query): array
    {
        set_error_handler(
            static fn($errno, $errstr) => str_starts_with($errstr, 'Uninitialized string offset'),
            E_WARNING
        );
        try {
            return (new QueryParser())->convert($query);
        } finally {
            restore_error_handler();
        }
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function provideQueries(): array
    {
        return [
            'and' => ['foo bar', '(W+:foo)AND(W+:bar)', 'W+:foo W+:bar AND'],
            'pipe' => ['foo|bar', '(W+:foo)OR(W+:bar)', 'W+:foo W+:bar OR'],
            'or' => ['foo or bar', '(W+:foo)OR(W+:bar)', 'W+:foo W+:bar OR'],
            'group' => ['(foo bar) baz', '((W+:foo)AND(W+:bar))AND(W+:baz)', 'W+:foo W+:bar AND W+:baz AND'],
            'nested groups' => ['(foo (bar baz))', '((W+:foo)AND((W+:bar)AND(W+:baz)))',
                'W+:foo W+:bar W+:baz AND AND'],
            'negated group' => ['-(foo bar)', 'NOT((W-:foo)AND(W-:bar))', 'W-:foo W-:bar AND NOT'],
            'negation inside a negated group' => ['-(foo -bar)', 'NOT((W-:foo)ANDNOT((W+:bar)))',
                'W-:foo W+:bar NOT AND NOT'],
            'negated or group' => ['foo -(bar|baz)', '(W+:foo)ANDNOT((W-:bar)OR(W-:baz))',
                'W+:foo W-:bar W-:baz OR NOT AND'],
            'namespaces' => ['ns:wiki -ns:int foo', '(N+:wiki)ANDNOT(N-:int)AND(W+:foo)',
                'N+:wiki N-:int NOT AND W+:foo AND'],
            'phrases' => ['"foo bar" -"baz qux"',
                '((W_:foo)AND(W_:bar)AND(P+:foo bar))ANDNOT((W_:baz)AND(W_:qux)AND(P-:baz qux))',
                'W_:foo W_:bar AND P+:foo bar AND W_:baz W_:qux AND P-:baz qux AND NOT AND'],
            'hyphenated word' => ['foo-bar', '((W+:foo)AND(W+:bar))', 'W+:foo W+:bar AND'],
            'asian words become a phrase' => ['日本語', '((W_:日)AND(W_:本)AND(W_:語)AND(P+:日本語))',
                'W_:日 W_:本 AND W_:語 AND P+:日本語 AND'],
            'unclosed group' => ['foo (bar', '(W+:foo)AND((W+:bar))', 'W+:foo W+:bar AND'],
            'wildcards' => ['a* *bc*', '(W+:*bc*)', 'W+:*bc*'],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('provideQueries')]
    public function testParsedQuery(string $query, string $parsed, string $rpn): void
    {
        $result = $this->convertQuery($query);
        $this->assertSame($query, $result['query']);
        $this->assertSame($parsed, $result['parsed_str']);
        /** @var string[] $rpnTokens */
        $rpnTokens = $result['parsed_ary'];
        $this->assertSame($rpn, implode(' ', $rpnTokens));
    }

    public function testListsOfTheParsedQuery(): void
    {
        $result = $this->convertQuery('foo -(bar|baz) "qux quux" @ns1 @ns1 ^ns2 foo');

        $this->assertSame(['foo', 'bar', 'baz', 'qux', 'quux'], $result['words']);
        $this->assertSame(['foo', 'qux quux'], $result['highlight']);
        $this->assertSame(['foo'], $result['and']);
        $this->assertSame(['bar', 'baz'], $result['not']);
        $this->assertSame(['qux quux'], $result['phrases']);
        $this->assertSame(['ns1'], $result['ns']);
        $this->assertSame(['ns2'], $result['notns']);
    }

    public function testEmptyListsForAnEmptyQuery(): void
    {
        $result = $this->convertQuery('');
        foreach (['words', 'phrases', 'highlight', 'ns', 'notns', 'and', 'not'] as $key) {
            $this->assertSame([], $result[$key], $key);
        }
        $this->assertSame([], $result['parsed_ary']);
    }
}
