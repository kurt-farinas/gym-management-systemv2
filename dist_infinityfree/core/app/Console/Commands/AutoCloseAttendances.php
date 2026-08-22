<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Attendance;
use Illuminate\Console\Command;

class AutoCloseAttendances extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attendances:auto-close';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Closes open attendance records at the end of the day and calculates duration_minutes';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $openAttendances = Attendance::whereNull('checked_out_at')->get();

        $count = 0;
        foreach ($openAttendances as $attendance) {
            $checkedInAt = $attendance->checked_in_at;
            $checkedOutAt = now();
            $durationMinutes = (int) max(1, $checkedInAt->diffInMinutes($checkedOutAt));

            $attendance->update([
                'checked_out_at' => $checkedOutAt,
                'duration_minutes' => $durationMinutes,
            ]);

            $count++;
        }

        $this->info("Successfully auto-closed {$count} open attendance records.");

        return self::SUCCESS;
    }
}
