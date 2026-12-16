<?php

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Depends;

#[Group('integration')]
class InttestsResetTest extends DokuWikiTest {
    /**
     * It should be possible to have two test cases within one test class.
     */
    function testFirstRun() {
        $request = new TestRequest();
        $response = $request->execute();
        $this->assertTrue(
            strpos($response->getContent(), 'DokuWiki') >= 0,
            'DokuWiki was not a word in the output'
        );
    }

    #[Depends('testFirstRun')]
    function testSecondRun() {
        $request = new TestRequest();
        $response = $request->execute();
        $this->assertTrue(
            strpos($response->getContent(), 'DokuWiki') >= 0,
            'DokuWiki was not a word in the output'
        );
    }

    /**
     * two requests within the same test case should be possible
     */
    function testMultipleRequests() {
        $request = new TestRequest();
        $response = $request->execute();
        $this->assertTrue(
            strpos($response->getContent(), 'DokuWiki') >= 0,
            'DokuWiki was not a word in the output'
        );

        $request = new TestRequest();
        $response = $request->execute();
        $this->assertTrue(
            strpos($response->getContent(), 'DokuWiki') >= 0,
            'DokuWiki was not a word in the output'
        );
    }
}
