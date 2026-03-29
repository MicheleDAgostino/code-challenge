<?php

namespace App\Events;

use App\Models\Workshop;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EnrollmentChanged implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $workshopId;
    public int $enrolledCount;
    public int $waitlistedCount;

    /**
     * Create a new event instance.
     */
    public function __construct(Workshop $workshop)
    {
        $this->workshopId = $workshop->id;
        $this->enrolledCount = $workshop->users()->wherePivot('status', 'enrolled')->count();
        $this->waitlistedCount = $workshop->users()->wherePivot('status', 'waitlisted')->count();
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('admin.stats'),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'enrollment.changed';
    }
}
