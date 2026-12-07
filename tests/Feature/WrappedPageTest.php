<?php

namespace Tests\Feature;

use App\Models\Chapter;
use App\Models\User;
use App\Services\Wrapped\WrappedReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WrappedPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_member_can_view_their_wrapped_page(): void
    {
        $member = $this->member();

        $this->actingAs($member)
            ->get(route('wrapped.show'))
            ->assertOk()
            ->assertSee(now()->year.' Wrapped')
            ->assertSee('The Explorer')
            ->assertSee('The numbers');
    }

    public function test_a_member_can_switch_to_an_earlier_year_they_were_part_of(): void
    {
        $member = $this->member(['created_at' => now()->subYears(2)]);

        $this->actingAs($member)
            ->get(route('wrapped.show', now()->year - 1))
            ->assertOk()
            ->assertSee((now()->year - 1).' Wrapped');
    }

    public function test_a_year_before_the_member_joined_is_not_found(): void
    {
        $member = $this->member();

        $this->actingAs($member)
            ->get(route('wrapped.show', now()->year - 1))
            ->assertNotFound();
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get(route('wrapped.show'))->assertRedirect(route('login'));
    }

    public function test_wrapped_shows_the_members_highlights(): void
    {
        $member = $this->member();
        $chapter = Chapter::create([
            'name' => 'Abuja Innovators',
            'slug' => 'abuja-innovators',
            'location' => 'Abuja',
            'status' => 'active',
        ]);
        $chapter->members()->attach($member->id, ['created_at' => now(), 'updated_at' => now()]);

        $this->actingAs($member)
            ->get(route('wrapped.show'))
            ->assertOk()
            ->assertSee('Abuja Innovators')
            ->assertSee('Chapters you joined');
    }

    public function test_a_public_member_wrapped_page_is_visible(): void
    {
        $member = $this->member();
        $profile = $member->ensureProfile();
        $profile->update(['username' => 'ada', 'is_public' => true]);

        $this->get(route('wrapped.public', ['username' => 'ada', 'year' => now()->year]))
            ->assertOk()
            ->assertSee($member->name)
            ->assertSee('Wrapped')
            ->assertSee('Join the community');
    }

    public function test_a_private_profile_does_not_have_a_public_wrapped_page(): void
    {
        $member = $this->member();
        $member->ensureProfile()->update(['username' => 'ada', 'is_public' => false]);

        $this->get(route('wrapped.public', ['username' => 'ada']))->assertNotFound();
    }

    public function test_a_member_without_an_active_membership_does_not_have_a_public_wrapped_page(): void
    {
        $member = $this->member(['membership_status' => 'pending']);
        $member->ensureProfile()->update(['username' => 'ada', 'is_public' => true]);

        $this->get(route('wrapped.public', ['username' => 'ada']))->assertNotFound();
    }

    public function test_the_wrapped_email_uses_the_branded_template(): void
    {
        $member = $this->member(['name' => 'Ada Lovelace']);
        $report = app(WrappedReport::class)->build($member, now()->year);

        $html = view('emails.wrapped', [
            'member' => $member,
            'report' => $report,
            'shareUrl' => 'https://meettechies.ng/wrapped/ada',
        ])->render();

        $this->assertStringContainsString('Meet with the Techies', $html);
        $this->assertStringContainsString((string) now()->year, $html);
        $this->assertStringContainsString('The Explorer', $html);
        $this->assertStringContainsString('#FF5C3D', $html);
        $this->assertStringContainsString('View your', $html);
        $this->assertStringContainsString('privacy-policy', $html);

        $text = view('emails.wrapped-text', [
            'member' => $member,
            'report' => $report,
            'shareUrl' => null,
        ])->render();

        $this->assertStringContainsString('YOUR '.now()->year.' WRAPPED', $text);
        $this->assertStringContainsString('Ada', $text);
        $this->assertStringContainsString('Manage your email preferences', $text);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function member(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'role' => 'member',
            'status' => 'active',
            'membership_status' => 'active',
        ], $attributes));
    }
}
