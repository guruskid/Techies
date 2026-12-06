<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Chapter;
use App\Models\Event;
use App\Models\Hub;
use App\Models\Opportunity;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_home_page_shows_guided_empty_states_before_content_exists(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('The community is just getting started.')
            ->assertSee('The network is just getting started.')
            ->assertSee('The first profiles are on the way')
            ->assertSee('No open roles just yet')
            ->assertSee('No upcoming events just yet')
            ->assertSee('The first stories are being written')
            ->assertSee('Hubs are being mapped')
            ->assertSee('Chapters are forming in cities across Nigeria.')
            ->assertSee('Browse events')
            ->assertSee('Browse opportunities')
            ->assertSee('See open calls')
            ->assertSee('Be one of the first members building across Nigeria.')
            ->assertSee(route('membership.show'), false)
            ->assertSee(route('hubs.register'), false)
            ->assertSee(route('speaker-calls.index'), false);
    }

    public function test_signed_in_members_see_profile_actions_in_place_of_join_prompts(): void
    {
        $member = User::factory()->create([
            'status' => 'active',
            'membership_status' => 'active',
        ]);

        $this->actingAs($member)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Complete your profile');
    }

    public function test_the_home_page_swaps_empty_states_for_real_content_once_it_exists(): void
    {
        $member = User::factory()->create([
            'name' => 'Ada Okafor',
            'status' => 'active',
            'membership_status' => 'active',
        ]);

        UserProfile::create([
            'user_id' => $member->id,
            'username' => 'ada-okafor',
            'is_public' => true,
        ]);

        Event::create([
            'title' => 'Lagos Frontend Meetup',
            'slug' => 'lagos-frontend-meetup',
            'start_date' => now()->addWeek()->toDateString(),
            'status' => 'published',
            'registration_type' => 'free',
        ]);

        Opportunity::create([
            'title' => 'Frontend Engineer',
            'slug' => 'frontend-engineer',
            'status' => 'published',
            'submitted_by' => $member->id,
        ]);

        Article::create([
            'user_id' => $member->id,
            'title' => 'My first production release',
            'topic' => 'engineering',
            'body' => str_repeat('A practical lesson from shipping software. ', 12),
            'status' => Article::STATUS_APPROVED,
            'published_at' => now(),
        ]);

        Hub::create([
            'user_id' => $member->id,
            'name' => 'Yaba Tech Hub',
            'slug' => 'yaba-tech-hub',
            'status' => 'approved',
            'is_verified' => true,
            'is_public' => true,
            'city' => 'Lagos',
            'state' => 'Lagos',
        ]);

        Chapter::create([
            'name' => 'Lagos Chapter',
            'slug' => 'lagos-chapter',
            'status' => 'active',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Ada Okafor')
            ->assertSee('Lagos Frontend Meetup')
            ->assertSee('Frontend Engineer')
            ->assertSee('My first production release')
            ->assertSee('Yaba Tech Hub')
            ->assertSee('Lagos Chapter')
            ->assertDontSee('The community is just getting started.')
            ->assertDontSee('The network is just getting started.')
            ->assertDontSee('The first profiles are on the way')
            ->assertDontSee('No open roles just yet')
            ->assertDontSee('No upcoming events just yet')
            ->assertDontSee('The first stories are being written')
            ->assertDontSee('Hubs are being mapped')
            ->assertDontSee('Chapters are forming in cities across Nigeria.')
            ->assertDontSee('Be one of the first members building across Nigeria.');
    }
}
