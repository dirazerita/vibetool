<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Form di dalam form membuat browser mengirim aksi yang salah. Pernah terjadi di
     * halaman edit template promo: "Simpan Perubahan" malah menghapus templatenya.
     */
    protected function assertNoNestedForms(string $html): void
    {
        $html = preg_replace('#<script\b.*?</script>#is', '', $html);
        preg_match_all('/<(\/?)form\b/i', $html, $tags);

        $open = 0;
        foreach ($tags[1] as $slash) {
            $open += $slash === '/' ? -1 : 1;
            $this->assertContains($open, [0, 1], 'Ada <form> di dalam <form>.');
        }

        $this->assertSame(0, $open, 'Ada <form> yang tidak ditutup.');
    }
}
