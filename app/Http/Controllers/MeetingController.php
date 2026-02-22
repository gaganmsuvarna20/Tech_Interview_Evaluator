<?php

namespace App\Http\Controllers;

use App\Models\EvaluationSession;
use App\Models\VideoMeeting;
use App\Services\FactCheckingAgent;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MeetingController extends Controller
{
    protected FactCheckingAgent $factChecker;

    public function __construct(FactCheckingAgent $factChecker)
    {
        $this->factChecker = $factChecker;
    }

    /**
     * Show meeting page for evaluation
     */
    public function show(EvaluationSession $evaluation)
    {
        $this->authorize('view', $evaluation);

        $meeting = $evaluation->videoMeeting;
        
        if (!$meeting) {
            $meeting = $this->createMeetingIfNotExists($evaluation);
        }

        return view('meeting.show', [
            'evaluation' => $evaluation,
            'meeting' => $meeting,
        ]);
    }

    /**
     * Create a new meeting for evaluation
     */
    public function createMeeting(EvaluationSession $evaluation)
    {
        $this->authorize('view', $evaluation);
        
        $meetingCode = 'tech-' . Str::random(10);
        
        $meeting = VideoMeeting::create([
            'evaluation_session_id' => $evaluation->id,
            'meeting_code' => $meetingCode,
            'meet_link' => $this->generateGoogleMeetLink($meetingCode),
            'status' => 'scheduled',
        ]);
        
        return redirect()->route('meeting.show', $evaluation->id);
    }

    /**
     * Create a new meeting (private helper)
     */
    private function createMeetingIfNotExists(EvaluationSession $evaluation)
    {
        $meetingCode = 'tech-' . Str::random(10);
        
        return VideoMeeting::create([
            'evaluation_session_id' => $evaluation->id,
            'meeting_code' => $meetingCode,
            'meet_link' => $this->generateGoogleMeetLink($meetingCode),
            'status' => 'scheduled',
        ]);
    }

    /**
     * Generate Google Meet link
     */
    private function generateGoogleMeetLink($code)
    {
        return "https://meet.google.com/{$code}";
    }

    /**
     * Start meeting
     */
    public function start(Request $request, EvaluationSession $evaluation)
    {
        $this->authorize('view', $evaluation);

        $meeting = $evaluation->videoMeeting;
        $meeting->update([
            'status' => 'in_progress',
            'started_at' => now(),
        ]);

        return response()->json(['meeting' => $meeting]);
    }

    /**
     * End meeting and save notes
     */
    public function end(Request $request, EvaluationSession $evaluation)
    {
        $this->authorize('view', $evaluation);

        $validated = $request->validate([
            'notes' => 'required|string|min:10',
            'transcript' => 'nullable|string',
        ]);

        $meeting = $evaluation->videoMeeting;
        $meeting->update([
            'status' => 'completed',
            'ended_at' => now(),
            'notes' => $validated['notes'],
            'transcript' => $validated['transcript'],
        ]);

        // Run fact checking
        $factChecks = $this->factChecker->checkFacts(
            $evaluation,
            $validated['notes'],
            $validated['transcript'] ?? ''
        );

        $meeting->update(['fact_checks' => $factChecks]);

        return response()->json([
            'meeting' => $meeting,
            'fact_checks' => $factChecks,
        ]);
    }

    /**
     * Get fact check results
     */
    public function factChecks(EvaluationSession $evaluation)
    {
        $this->authorize('view', $evaluation);

        $meeting = $evaluation->videoMeeting;
        
        if (!$meeting || !$meeting->fact_checks) {
            return response()->json(['fact_checks' => []]);
        }

        return response()->json(['fact_checks' => $meeting->fact_checks]);
    }
}
