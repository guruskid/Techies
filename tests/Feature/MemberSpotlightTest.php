<?php

namespace Tests\Feature;

use App\Models\Chapter;
use App\Models\MemberSpotlight;
use App\Models\User;
use App\Models\UserProfile;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberSpotlightTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_an_eligible_member_can_submit_their_spotlight_for_review(): void
    {
        $member = $this->eligibleMember();

        $this->actingAs($member)
            ->get(route('spotlight.show'))
            ->assertOk()
            ->assertSee('Your story, in your words')
            ->assertSee('Submit my spotlight');

        $this->actingAs($member)
            ->post(route('spotlight.store'), [
                'quote' => 'The community gave me the push I needed.',
                'achievement' => 'I shipped my first production app.',
            ])
            ->assertRedirect(route('spotlight.show'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('member_spotlights', [
            'user_id' => $member->id,
            'quote' => 'The community gave me the push I needed.',
            'achievement' => 'I shipped my first production app.',
            'is_published' => false,
        ]);
    }

    public function test_a_member_without_a_complete_profile_sees_the_requirements_and_cannot_submit(): void
    {
        $member = $this->member();
        $member->chapters()->attach($this->chapter());

        $this->actingAs($member)
            ->get(route('spotlight.show'))
            ->assertOk()
            ->assertSee('Unlock your spotlight')
            ->assertDontSee('Submit my spotlight');

        $this->actingAs($member)
            ->post(route('spotlight.store'), [
                'quote' => 'Too early.',
                'achievement' => 'Nothing yet.',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('member_spotlights', 0);
    }

    public function test_a_member_needs_community_activity_as_well_as_a_complete_profile(): void
    {
        $member = $this->member($this->completedProfile());

        $this->actingAs($member)
            ->get(route('spotlight.show'))
            ->assertOk()
            ->assertSee('Unlock your spotlight');

        $this->actingAs($member)
            ->post(route('spotlight.store'), [
                'quote' => 'No activity yet.',
                'achievement' => 'Nothing yet.',
            ])
            ->assertForbidden();
    }

    public function test_each_member_is_entitled_to_only_one_spotlight(): void
    {
        $member = $this->eligibleMember();

        $this->actingAs($member)->post(route('spotlight.store'), [
            'quote' => 'My first spotlight.',
            'achievement' => 'My first achievement.',
        ]);

        $this->actingAs($member)
            ->post(route('spotlight.store'), [
                'quote' => 'A second spotlight.',
                'achievement' => 'A second achievement.',
            ])
            ->assertSessionHas('error');

        $this->assertSame(1, MemberSpotlight::where('user_id', $member->id)->count());
    }

    public function test_a_member_can_edit_while_unpublished_but_not_after_publication(): void
    {
        $member = $this->eligibleMember();

        $this->actingAs($member)->post(route('spotlight.store'), [
            'quote' => 'Draft quote.',
            'achievement' => 'Draft achievement.',
        ]);

        $this->actingAs($member)
            ->patch(route('spotlight.update'), [
                'quote' => 'Edited quote.',
                'achievement' => 'Edited achievement.',
            ])
            ->assertRedirect(route('spotlight.show'));

        $spotlight = $member->spotlight()->firstOrFail();
        $this->assertSame('Edited quote.', $spotlight->quote);

        $spotlight->update(['is_published' => true]);

        $this->actingAs($member)
            ->patch(route('spotlight.update'), [
                'quote' => 'Changing a live spotlight.',
                'achievement' => 'Should be blocked.',
            ])
            ->assertForbidden();
    }

    public function test_only_published_spotlights_scroll_on_the_homepage(): void
    {
        $publishedMember = $this->eligibleMember('published@example.com');
        $pendingMember = $this->eligibleMember('pending@example.com');

        MemberSpotlight::create([
            'user_id' => $publishedMember->id,
            'month' => now()->format('Y-m'),
            'quote' => 'A story that is ready for the homepage.',
            'achievement' => 'Shipped a platform.',
            'is_published' => true,
        ]);

        MemberSpotlight::create([
            'user_id' => $pendingMember->id,
            'month' => now()->format('Y-m'),
            'quote' => 'A story still waiting for review.',
            'achievement' => 'Still in review.',
            'is_published' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Stories from the community')
            ->assertSee('A story that is ready for the homepage.')
            ->assertDontSee('A story still waiting for review.');
    }

    public function test_an_admin_can_publish_a_member_submission_and_cannot_duplicate_a_spotlight(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $member = $this->eligibleMember();

        $spotlight = MemberSpotlight::create([
            'user_id' => $member->id,
            'month' => now()->format('Y-m'),
            'quote' => 'Waiting to be published.',
            'achievement' => 'Built something useful.',
            'is_published' => false,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.spotlights.update', $spotlight), [
                'user_id' => $member->id,
                'month' => now()->format('Y-m'),
                'quote' => 'Waiting to be published.',
                'achievement' => 'Built something useful.',
                'is_published' => 1,
            ])
            ->assertRedirect(route('admin.spotlights.index'));

        $this->assertTrue($spotlight->fresh()->is_published);

        $this->actingAs($admin)
            ->post(route('admin.spotlights.store'), [
                'user_id' => $member->id,
                'month' => now()->format('Y-m'),
                'quote' => 'A duplicate spotlight.',
                'achievement' => 'Should be rejected.',
                'is_published' => 1,
            ])
            ->assertSessionHasErrors('user_id');

        $this->assertSame(1, MemberSpotlight::where('user_id', $member->id)->count());
    }

    private function eligibleMember(string $email = 'member@example.com'): User
    {
        $member = $this->member($this->completedProfile(), $email);
        $member->chapters()->attach($this->chapter());

        return $member;
    }

    /**
     * @param  array<string, mixed>  $profile
     */
    private function member(array $profile = [], string $email = 'member@example.com'): User
    {
        $member = User::factory()->create([
            'email' => $email,
            'role' => 'member',
            'status' => 'active',
            'membership_status' => 'active',
            'membership_paid_at' => now()->subMonth(),
        ]);

        UserProfile::create(array_merge([
            'user_id' => $member->id,
            'username' => str()->slug(str()->before($email, '@')),
            'is_public' => true,
            'weekly_digest' => true,
        ], $profile));

        return $member->fresh('profile');
    }

    /**
     * @return array<string, string>
     */
    private function completedProfile(): array
    {
        return [
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'phone' => '08012345678',
            'headline' => 'Backend engineer building community tools.',
            'professional_title' => 'Software Engineer',
            'technology_category' => 'Engineering',
            'experience_level' => 'Mid-level',
            'current_organization' => 'Techies',
            'education' => 'BSc Computer Science',
            'bio' => 'I build things for the web and help others learn.',
            'country' => 'Nigeria',
            'state' => 'Lagos',
            'city' => 'Lagos',
            'linkedin' => 'https://www.linkedin.com/in/ada',
            'github' => 'https://github.com/ada',
            'facebook' => 'https://facebook.com/ada',
            'twitter' => 'https://x.com/ada',
            'tiktok' => 'https://tiktok.com/@ada',
            'certifications' => 'AWS Certified Cloud Practitioner',
            'languages' => 'English',
            'availability' => 'Open to opportunities',
        ];
    }

    private function chapter(): Chapter
    {
        return Chapter::create([
            'name' => 'Lagos Chapter',
            'slug' => 'lagos-chapter-'.str()->lower(str()->random(8)),
            'status' => 'active',
        ]);
    }
}
