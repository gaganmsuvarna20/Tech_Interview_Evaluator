# Google Meet Integration - Video Interview with AI Fact-Checking

## Overview
This feature enables video interviews with Google Meet and AI-powered fact-checking that verifies candidate claims against their resume in real-time.

## Components Created

### 1. **FactCheckingAgent Service** 
📁 Location: `/app/Services/FactCheckingAgent.php`

**Purpose**: Analyzes interview statements and cross-references them with resume data using GPT-4.

**Key Methods**:
- `checkFacts(EvaluationSession, notes, transcript)` - Main fact-checking orchestrator
- `extractResumeData()` - Parses resume for skills, experience, education
- `extractInterviewClaims()` - Uses GPT-4 to extract claims from interview
- `verifyClaimsAgainstResume()` - Compares claims with resume data
- `verifySingleClaim()` - Validates individual claims with confidence scoring

**How It Works**:
1. Extracts key claims from interview transcript/notes using GPT-4
2. Identifies skills, experience, education from resume
3. For each claim, queries GPT-4 to verify against resume
4. Returns array of verified claims with confidence scores (0-1)

**Output Format**:
```json
[
  {
    "claim": "I have 5 years of Python experience",
    "category": "experience",
    "verified": true,
    "confidence": 0.95,
    "explanation": "Resume lists 5+ years Python",
    "source": "resume_verification",
    "checked_at": "2026-02-21T16:30:00Z"
  }
]
```

### 2. **Meeting Views**

#### `/resources/views/meeting/show.blade.php`
Main interface for conducting video meetings:
- **Google Meet Embed**: Shows meeting code and join link
- **Interview Notes**: Textarea to record observations during meeting
- **Transcript Input**: Optional field to paste meeting transcript
- **Meeting Status**: Displays current meeting state (scheduled/in_progress/completed)
- **Candidate Info**: Shows resume summary and job position
- **Back Navigation**: Links back to evaluation results

**Key Features**:
- Start/End meeting buttons based on status
- Real-time note taking
- Transcript capture
- Fact-check results link

#### `/resources/views/meeting/fact-checks.blade.php`
Displays fact-checking results with detailed analysis:
- **Summary Statistics**: 
  - Number of verified claims
  - Number of unverified claims
  - Total claims analyzed
  - Average confidence level
- **Detailed Results**: Each claim shows:
  - Verification status (✓ Verified / ✗ Unverified)
  - Confidence score with progress bar
  - Claim category (skill/experience/education/achievement)
  - Explanation and discrepancies
  - Color-coded by confidence level (green >75%, orange >50%, red <50%)
- **Back Navigation**: Easy return to meeting page

### 3. **Database Schema**

#### Migration: `2026_02_21_000007_create_video_meetings_table.php`
```sql
Table: video_meetings
- id (PRIMARY KEY)
- evaluation_session_id (FOREIGN KEY → evaluation_sessions)
- meet_link (VARCHAR) - Google Meet URL
- meeting_code (VARCHAR UNIQUE) - Unique code like "tech-abc123xyz"
- status (ENUM: scheduled, in_progress, completed, cancelled)
- scheduled_at, started_at, ended_at (TIMESTAMPS)
- notes (TEXT) - Interview observations
- fact_checks (JSON) - Array of fact-check results
- transcript (TEXT) - Full meeting transcript
- recording_available (BOOLEAN)
- recording_url (VARCHAR)
- created_at, updated_at (TIMESTAMPS)
```

### 4. **Models & Relationships**

#### `VideoMeeting` Model
```php
// Relationships
$meeting->evaluationSession() // HasOne relationship
$meeting->evaluationSession()->final_verdict // Access parent evaluation

// Attributes (fillable)
meet_link, meeting_code, status, notes, fact_checks, transcript, recording_url

// Casts
'fact_checks' => 'array' // JSON to array
'scheduled_at' => 'datetime'
'started_at' => 'datetime'
'ended_at' => 'datetime'
```

#### `EvaluationSession` Model Enhancement
Added relationship:
```php
public function videoMeeting(): HasOne
{
    return $this->hasOne(VideoMeeting::class, 'evaluation_session_id');
}
```

### 5. **Controller - MeetingController**

📁 Location: `/app/Http/Controllers/MeetingController.php`

**Methods**:

| Method | Route | Purpose |
|--------|-------|---------|
| `show()` | GET /evaluation/{id}/meeting | Display meeting interface |
| `start()` | POST /evaluation/{id}/meeting/start | Start recording, set to in_progress |
| `end()` | POST /evaluation/{id}/meeting/end | End meeting, save notes, trigger fact-checking |
| `factChecks()` | GET /evaluation/{id}/meeting/fact-checks | Display fact-check results |
| `createMeeting()` | POST /evaluation/{id}/meeting/create | Initialize new meeting with Google Meet link |
| `generateGoogleMeetLink()` | - | Generate meet.google.com URL from code |

**Authorization**: All routes protected with `$this->authorize('view', $evaluation)` policy

### 6. **Routes**

Added to `routes/web.php`:
```php
Route::prefix('evaluation/{evaluation}/meeting')->middleware('auth')->group(function () {
    Route::get('/', [MeetingController::class, 'show'])->name('meeting.show');
    Route::post('create', [MeetingController::class, 'createMeeting'])->name('meeting.create');
    Route::post('start', [MeetingController::class, 'start'])->name('meeting.start');
    Route::post('end', [MeetingController::class, 'end'])->name('meeting.end');
    Route::get('fact-checks', [MeetingController::class, 'factChecks'])->name('meeting.fact-checks');
});
```

### 7. **UI Integration**

Updated `resources/views/evaluation/results.blade.php`:
- Added "Video Meeting" button in the evaluation results header
- Button links to `route('meeting.show', $session->id)`
- Allows quick access to video meeting from evaluation results

## Workflow

### Complete Interview Process:

1. **User navigates to Evaluation Results** → http://localhost:8000/evaluation/{id}
2. **Click "Video Meeting" button** → Creates VideoMeeting record if needed
3. **On Meeting Page**:
   - See meeting code and join link
   - Click "Open Google Meet" to join video call
   - Meeting status changes to "in_progress"
4. **During Interview**:
   - Take notes in the Interview Notes textarea
   - Optionally paste transcript if available
5. **After Interview**:
   - Click "End Meeting & Analyze"
   - System triggers FactCheckingAgent
   - GPT-4 extracts claims from notes/transcript
   - GPT-4 verifies each claim against resume
   - Fact-checks saved to database
6. **View Results**:
   - See fact-check results with confidence scores
   - Review verified vs unverified claims
   - Identify discrepancies between resume and interview statements

## Key Features

✅ **Real-time Video Integration**: Google Meet links generated dynamically
✅ **AI-Powered Fact-Checking**: GPT-4 verifies resume vs interview claims
✅ **Confidence Scoring**: Displays verification confidence (0-100%)
✅ **Claim Categorization**: Skills, Experience, Education, Achievements
✅ **Meeting Recording**: Structure for storing recording URLs
✅ **Transcript Storage**: Full interview transcript capture
✅ **User-Friendly UI**: Bootstrap 5 responsive design with progress bars
✅ **Data Persistence**: All meeting data and fact-checks saved to database

## Data Flow Diagram

```
Evaluation Results Page
    ↓
[Click Video Meeting Button]
    ↓
MeetingController::show() → Creates VideoMeeting if needed
    ↓
Meeting Interface (Google Meet + Notes)
    ↓
[End Meeting & Analyze Button]
    ↓
MeetingController::end() → Collects notes/transcript
    ↓
FactCheckingAgent::checkFacts()
    ├→ extractResumeData() → Parse resume
    ├→ extractInterviewClaims() → GPT-4 extract claims
    └→ verifyClaimsAgainstResume() → GPT-4 verify each
    ↓
Fact-checks saved to video_meetings.fact_checks (JSON)
    ↓
Fact-Checks Results Page displays verified/unverified with confidence
```

## Usage Example

### Starting a Meeting
```
GET /evaluation/1/meeting
→ Shows meeting interface with code "tech-xYz123abc"
→ Meet link: https://meet.google.com/tech-xYz123abc
```

### Ending and Analyzing
```
POST /evaluation/1/meeting/end
Body: {
  "notes": "Candidate demonstrated strong Python skills...",
  "transcript": "Q: Tell me about your Python experience\nA: I've used Python for 5 years..."
}
→ FactCheckingAgent extracts and verifies claims
→ Saves fact_checks array to database
```

### Viewing Results
```
GET /evaluation/1/meeting/fact-checks
→ Displays all verified/unverified claims
→ Shows confidence scores
→ Highlights discrepancies
```

## Configuration

### Prerequisites
- OpenAI API key configured in `.env` (for GPT-4 calls)
- Google Meet account access
- Laravel 10 installed and running
- MySQL database with migrations run

### Environment
```env
OPENAI_API_KEY=sk-...
```

## Future Enhancements

- [ ] Automatic transcript generation using Google Cloud Speech-to-Text
- [ ] Recording storage in cloud (Google Drive, AWS S3)
- [ ] Real-time AI suggestions during interview
- [ ] Candidate email notifications with meeting links
- [ ] Meeting replays and recordings
- [ ] Advanced analytics dashboard
- [ ] Custom fact-checking criteria per job role

## Files Modified

✏️ **Created**:
- `/app/Services/FactCheckingAgent.php`
- `/app/Http/Controllers/MeetingController.php`
- `/database/migrations/2026_02_21_000007_create_video_meetings_table.php`
- `/app/Models/VideoMeeting.php`
- `/resources/views/meeting/show.blade.php`
- `/resources/views/meeting/fact-checks.blade.php`

✏️ **Modified**:
- `/routes/web.php` - Added meeting routes
- `/app/Models/EvaluationSession.php` - Added videoMeeting relationship
- `/resources/views/evaluation/results.blade.php` - Added Video Meeting button

## Testing Checklist

- [ ] Can navigate to evaluation results
- [ ] "Video Meeting" button appears and is clickable
- [ ] Meeting page loads with Google Meet link
- [ ] Can input interview notes and transcript
- [ ] "End Meeting" button triggers fact-checking
- [ ] Fact-checks appear on results page
- [ ] Confidence scores display correctly
- [ ] Back buttons work throughout
- [ ] Mobile responsive design works
- [ ] Database tables created successfully

## Support

For questions or issues with the Google Meet integration, check:
1. OpenAI API key is valid
2. Database migrations have been run
3. Laravel cache is cleared: `php artisan cache:clear`
4. Session storage is configured correctly
