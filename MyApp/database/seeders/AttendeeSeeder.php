<?php

namespace Database\Seeders;

use App\Models\Attendee;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AttendeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Create attendees for the event
        $users = User::all();
        $events = Event::all(); 

        foreach ($users as $user) {
                $eventsToAttend = $events->random(rand(1, 3)); // Each user attends 1 to 3 random events
                foreach ($eventsToAttend as $event) {
                    Attendee::create([
                        'user_id' => $user->id,
                        'event_id' => $event->id,
                    ]); 
                }
        }
    }
}
