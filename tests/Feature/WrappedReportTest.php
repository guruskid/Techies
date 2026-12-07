<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Chapter;
use App\Models\LoungePost;
use App\Models\User;
use App\Services\Wrapped\WrappedReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WrappedReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_years_run_from_the_members_join_year_to_the_current_year(): void
    {
        $member = User::factory()->create(['created_at' => now()->subYears(2)]);

        $years = app(WrappedReport::class)->years($member);

        $this->assertSame([now()->year, now()->year - 1, now()->year - 2], $years);
    }

    public function test_a_new_members_wrapped_only_covers_the_current_year(): void
    {
        $member = User::factory()->create(['created_at' => now()]);

        $this->assertSame([now()->year], app(WrappedReport::class)->years($member));
    }

    public function test_the_report_counts_the_members_activity_for_the_year(): void
    {
        $member = User::factory()->create(['created_at' => now()->subYear()]);
        $chapter = Chapter::create([
            'name' => 'Lagos Builders',
            'slug' => 'lagos-builders',
            'status' => 'active',
        ]);

        $chapter->members()->attach($member->id, [
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        LoungePost::create([
            'user_id' => $member->id,
            'title' => 'Hello community',
            'body' => 'Introducing myself.',
            'category' => 'general',
        ]);

        Article::create([
            'user_id' => $member->id,
            'title' => 'Shipping accessible interfaces',
            'topic' => 'engineering',
            'body' => 'A practical guide to accessible interfaces.',
            'status' => Article::STATUS_APPROVED,
            'published_at' => now(),
        ]);

        $report = app(WrappedReport::class)->build($member, now()->year);

        $this->assertSame(1, $report['stats']['chapters']);
        $this->assertSame(1, $report['stats']['posts']);
        $this->assertSame(1, $report['stats']['articles']);
        $this->assertSame(now()->month, $report['busiest_month']['number']);
        $this->assertCount(12, $report['months']);
    }

    public function test_activity_from_another_year_is_not_counted(): void
    {
        $member = User::factory()->create(['created_at' => now()->subYears(2)]);

        LoungePost::create([
            'user_id' => $member->id,
            'title' => 'Last year',
            'body' => 'Old news.',
            'category' => 'general',
        ])->forceFill([
            'created_at' => now()->subYear(),
            'updated_at' => now()->subYear(),
        ])->save();

        $report = app(WrappedReport::class)->build($member, now()->year);

        $this->assertSame(0, $report['stats']['posts']);
    }

    public function test_a_member_without_activity_gets_the_explorer_persona(): void
    {
        $member = User::factory()->create();

        $report = app(WrappedReport::class)->build($member, now()->year);

        $this->assertSame('explorer', $report['persona']['key']);
        $this->assertSame('The Explorer', $report['persona']['title']);
    }

    public function test_an_article_writer_gets_the_storyteller_persona(): void
    {
        $member = User::factory()->create();

        Article::create([
            'user_id' => $member->id,
            'title' => 'One article',
            'topic' => 'engineering',
            'body' => 'The article body.',
            'status' => Article::STATUS_APPROVED,
            'published_at' => now(),
        ]);

        $report = app(WrappedReport::class)->build($member, now()->year);

        $this->assertSame('storyteller', $report['persona']['key']);
    }

    public function test_the_public_share_url_requires_a_public_profile_and_an_active_membership(): void
    {
        $member = User::factory()->create(['membership_status' => 'pending']);
        $member->ensureProfile()->update(['username' => 'ada', 'is_public' => true]);

        $report = app(WrappedReport::class);

        $this->assertNull($report->shareUrl($member, now()->year));

        $member->forceFill(['membership_status' => 'active'])->save();
        $member->profile->forceFill(['is_public' => false])->save();

        $this->assertNull($report->shareUrl($member->fresh(), now()->year));

        $member->profile->forceFill(['is_public' => true])->save();

        $this->assertSame(
            route('wrapped.public', ['username' => 'ada', 'year' => now()->year]),
            $report->shareUrl($member->fresh(), now()->year),
        );
    }
}
