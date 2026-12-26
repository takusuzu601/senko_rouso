<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Topic;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShareButtonsTest extends TestCase
{
    use RefreshDatabase;

    public function test_detail_pages_have_working_share_links(): void
    {
        $data = ['title' => '交渉 & "経過" #1', 'body' => '本文', 'is_published' => true];

        foreach (['announcements' => Announcement::create($data), 'topics' => Topic::create($data)] as $name => $post) {
            $url = route("$name.show", $post);
            $encoded = rawurlencode($url);

            $this->get($url)
                ->assertOk()
                ->assertSee('https://twitter.com/intent/tweet?url='.$encoded.'&amp;text='.rawurlencode($post->title), false)
                ->assertSee('https://www.facebook.com/sharer/sharer.php?u='.$encoded, false)
                ->assertSee('https://social-plugins.line.me/lineit/share?url='.$encoded, false)
                ->assertDontSee('設定予定');
        }
    }
}
