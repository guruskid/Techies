<?php

namespace Tests\Feature;

use App\Mail\YearWrapped;
use App\Models\Chapter;
use App\Models\User;
use App\Models\YearWrappedDelivery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SendYearWrappedTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_emails_members_who_have_activity_for_the_year(): void
    {
        Mail::fake();

        $member = $this->memberWithActivity();
        $year = now()->year;

        $this->artisan('wrapped:send', ['--year' => $year])
            ->assertExitCode(0);

        Mail::assertSent(YearWrapped::class, fn (YearWrapped $mail) => $mail->hasTo($member->email));

        $this->assertDatabaseHas('year_wrapped_deliveries', [
            'user_id' => $member->id,
            'year' => $year,
        ]);
    }

    public function test_it_skips_members_without_activity_unless_all_is_passed(): void
    {
        Mail::fake();

        $member = $this->member();

        $this->artisan('wrapped:send')->assertExitCode(0);

        Mail::assertNotSent(YearWrapped::class);

        $this->artisan('wrapped:send', ['--all' => true])->assertExitCode(0);

        Mail::assertSent(YearWrapped::class, fn (YearWrapped $mail) => $mail->hasTo($member->email));
    }

    public function test_it_does_not_email_a_member_twice_for_the_same_year(): void
    {
        Mail::fake();

        $member = $this->memberWithActivity();
        YearWrappedDelivery::create([
            'user_id' => $member->id,
            'year' => now()->year,
            'sent_at' => now(),
        ]);

        $this->artisan('wrapped:send')->assertExitCode(0);

        Mail::assertNotSent(YearWrapped::class);
    }

    public function test_force_resends_to_members_who_already_received_their_wrapped(): void
    {
        Mail::fake();

        $member = $this->memberWithActivity();
        YearWrappedDelivery::create([
            'user_id' => $member->id,
            'year' => now()->year,
            'sent_at' => now()->subDay(),
        ]);

        $this->artisan('wrapped:send', ['--force' => true])->assertExitCode(0);

        Mail::assertSent(YearWrapped::class, fn (YearWrapped $mail) => $mail->hasTo($member->email));
    }

    public function test_a_dry_run_sends_nothing_and_records_no_delivery(): void
    {
        Mail::fake();

        $member = $this->memberWithActivity();

        $this->artisan('wrapped:send', ['--dry-run' => true])
            ->expectsOutputToContain('would receive')
            ->assertExitCode(0);

        Mail::assertNothingSent();
        $this->assertDatabaseMissing('year_wrapped_deliveries', ['user_id' => $member->id]);
    }

    public function test_a_test_email_can_be_sent_to_a_specific_member(): void
    {
        Mail::fake();

        $member = $this->memberWithActivity();

        $this->artisan('wrapped:send', ['--test' => $member->email])->assertExitCode(0);

        Mail::assertSent(YearWrapped::class, fn (YearWrapped $mail) => $mail->hasTo($member->email));
        $this->assertDatabaseMissing('year_wrapped_deliveries', ['user_id' => $member->id]);
    }

    public function test_a_test_email_for_an_unknown_address_fails(): void
    {
        Mail::fake();

        $this->artisan('wrapped:send', ['--test' => 'nobody@example.com'])
            ->assertExitCode(1);

        Mail::assertNothingSent();
    }

    public function test_an_impossible_year_is_rejected(): void
    {
        Mail::fake();

        $this->artisan('wrapped:send', ['--year' => now()->year + 1])
            ->assertExitCode(1);

        Mail::assertNothingSent();
    }

    private function member(): User
    {
        return User::factory()->create([
            'role' => 'member',
            'status' => 'active',
            'membership_status' => 'active',
        ]);
    }

    private function memberWithActivity(): User
    {
        $member = $this->member();
        $chapter = Chapter::create([
            'name' => 'Lagos Builders',
            'slug' => 'lagos-builders',
            'status' => 'active',
        ]);
        $chapter->members()->attach($member->id, ['created_at' => now(), 'updated_at' => now()]);

        return $member;
    }
}
