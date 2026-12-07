<?php

namespace Tests\Feature;

use App\Models\EmailAccount;
use App\Models\User;
use App\Notifications\MembershipActivated;
use Tests\TestCase;

class MailBrandingTest extends TestCase
{
    public function test_notification_emails_use_the_branded_template(): void
    {
        $user = User::factory()->make(['name' => 'Ada Lovelace']);

        $html = (string) (new MembershipActivated($user))->toMail($user)->render();

        $this->assertStringContainsString('Meet with the Techies', $html);
        $this->assertStringContainsString('background-color: #FF5C3D', $html);
        $this->assertStringContainsString('#101E33', $html);
        $this->assertStringContainsString('Open your dashboard', $html);
        $this->assertStringContainsString('privacy-policy', $html);
        $this->assertStringContainsString('All rights reserved', $html);
        $this->assertStringNotContainsString('@endif', $html);
    }

    public function test_admin_mail_layout_shows_the_brand_and_sending_account(): void
    {
        $account = new EmailAccount([
            'name' => 'Support Team',
            'email' => 'support@meettechies.ng',
            'from_name' => 'Meet with the Techies',
        ]);

        $html = view('emails.mail-layout', [
            'content' => '<p>Hello there.</p>',
            'account' => $account,
        ])->render();

        $this->assertStringContainsString('Meet with the Techies', $html);
        $this->assertStringContainsString('Sent from Support Team', $html);
        $this->assertStringContainsString('support@meettechies.ng', $html);
        $this->assertStringContainsString('#FF5C3D', $html);
        $this->assertStringContainsString('privacy-policy', $html);
        $this->assertStringContainsString('All rights reserved', $html);
    }

    public function test_weekly_digest_uses_the_branded_template(): void
    {
        $member = User::factory()->make(['name' => 'Ada Lovelace']);

        $html = view('emails.weekly-digest', [
            'member' => $member,
            'events' => collect(),
            'articles' => collect(),
            'opportunities' => collect(),
        ])->render();

        $this->assertStringContainsString('Weekly digest', $html);
        $this->assertStringContainsString('Hello Ada Lovelace', $html);
        $this->assertStringContainsString('Visit the community', $html);
        $this->assertStringContainsString('#FF5C3D', $html);
        $this->assertStringContainsString('privacy-policy', $html);
    }
}
