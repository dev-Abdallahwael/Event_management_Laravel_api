<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AtendeeResource;
use App\Models\Attendee;
use App\Models\Event;
use Illuminate\Http\Request;

class AttendeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index( Event $event )
    {
        //
        $attendees = $event->attendees()->latest();
        return AtendeeResource::collection($attendees->paginate()); // Paginate the results, adjust the number as needed
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request , Event $event)
    {
        //
        $attendee = $event->attendees()->create([
            ...$request->validate([
                'user_id' => 1,
            ]),
        ]);
        return new AtendeeResource($attendee);


    }

    /**
     * Display the specified resource.
     */
    public function show( Event $event, Attendee $attendee)
    {
        //
        return new AtendeeResource($attendee);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( string $event ,  Attendee $attendee)
    {
        //
        $attendee->delete();
        return response(status: 204);
    }
}
