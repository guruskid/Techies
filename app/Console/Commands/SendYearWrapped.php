<?php

namespace App\Console\Commands;

use App\Mail\YearWrapped;
use App\Models\User;
use App\Models\YearWrappedDelivery;
use App\Services\Wrapped\WrappedReport;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendYearWrapped extends Command
{
    protected $signature = 'wrapped:send
        {--year= : The recap year to send (defaults to the current year)}
        {--test= : Send a single recap to this email address instead of the campaign}
        {--dry-run : Count recipients without sending emails}
        {--all : Include members with no activity for the year}
        {--force : Re-send to members who already received this year}
        {--limit= : Only process the first N recipients}';

    protected $description = 'Email members their year-end Wrapped recap';

    public function handle(WrappedReport $report): int
    {
        $year = (int) ($this->option('year') ?: now()->year);

        if ($year < 2000 || $year > (int) now()->year) {
            $this->error('Choose a valid year between 2000 and '.now()->year.'.');

            return self::FAILURE;
        }

        if ($test = $this->option('test')) {
            return $this->sendTest($report, $year, (string) $test);
        }

        $query = User::query()
            ->where('status', 'active')
            ->where('role', 'member')
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->orderBy('id');

        if ($limit = (int) $this->option('limit')) {
            $query->limit($limit);
        }

        $candidates = $query->get();

        if ($candidates->isEmpty()) {
            $this->info('No active members were found.');

            return self::SUCCESS;
        }

        $deliveredUserIds = YearWrappedDelivery::where('year', $year)
            ->pluck('user_id')
            ->all();

        $sent = 0;
        $skipped = 0;
        $failed = 0;

        foreach ($candidates as $member) {
            if (! $this->option('force') && in_array($member->id, $deliveredUserIds, true)) {
                $skipped++;

                continue;
            }

            try {
                $recap = $report->build($member, $year);

                if (! $this->option('all') && ($recap['stats']['total'] ?? 0) === 0) {
                    $skipped++;

                    continue;
                }

                if ($this->option('dry-run')) {
                    $this->line("Would send {$year} Wrapped to {$member->email} ({$recap['persona']['title']}).");
                    $sent++;

                    continue;
                }

                Mail::to($member->email)->send(new YearWrapped(
                    $member,
                    $recap,
                    $report->shareUrl($member, $year),
                ));

                YearWrappedDelivery::updateOrCreate(
                    ['user_id' => $member->id, 'year' => $year],
                    ['sent_at' => now()],
                );

                $sent++;
            } catch (Throwable $exception) {
                report($exception);
                $this->warn("Failed for {$member->email}: {$exception->getMessage()}");
                $failed++;
            }
        }

        if ($this->option('dry-run')) {
            $this->info("{$sent} member(s) would receive {$year} Wrapped; {$skipped} skipped.");
        } else {
            $this->info("Sent {$year} Wrapped to {$sent} member(s); {$skipped} skipped, {$failed} failed.");
        }

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }

    /**
     * Send a single recap to a member or a supplied test address.
     */
    private function sendTest(WrappedReport $report, int $year, string $email): int
    {
        $member = User::where('email', $email)->first();

        if (! $member) {
            $this->error("No member was found with the email {$email}.");
            $this->line('Use the email address of an existing member so the recap has real activity to show.');

            return self::FAILURE;
        }

        $recap = $report->build($member, $year);

        if ($this->option('dry-run')) {
            $this->info("Would send the {$year} Wrapped test email to {$member->email}.");
            $this->line('Persona: '.$recap['persona']['title']);
            $this->line('Activity: '.$recap['stats']['total']);

            return self::SUCCESS;
        }

        Mail::to($member->email)->send(new YearWrapped(
            $member,
            $recap,
            $report->shareUrl($member, $year),
        ));

        $this->info("Sent the {$year} Wrapped test email to {$member->email}.");

        return self::SUCCESS;
    }
}
