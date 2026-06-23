<?php
namespace App\Console\Commands;

use App\Models\Member;
use Illuminate\Console\Command;

class RefreshMemberStatuses extends Command {
    protected $signature   = 'members:refresh-statuses';
    protected $description = 'Refresh status dyal kull membres';

    public function handle(): int {
        $members = Member::all();
        $updated = 0;
        foreach ($members as $m) {
            $new = $m->calculateStatus();
            if ($m->status !== $new) { $m->update(['status' => $new]); $updated++; }
        }
        $this->info("Done! $updated updated.");
        return Command::SUCCESS;
    }
}