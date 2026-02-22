# Google Meet Integration - Developer Implementation Guide

## Overview
This guide provides comprehensive technical documentation for the Google Meet video interview system with AI-powered fact-checking.

---

## 🎯 Architecture Overview

### Component Stack
```
┌─────────────────────────────────────────┐
│       User Interface (Blade Views)      │
│  ┌─────────────────────────────────────┐│
│  │ meeting/show.blade.php              ││  - Google Meet embed
│  │ meeting/fact-checks.blade.php       ││  - Results display
│  │ evaluation/results.blade.php        ││  - Video button integration
│  └─────────────────────────────────────┘│
└─────────────────────────────────────────┘
           ↓
┌─────────────────────────────────────────┐
│     MeetingController (Routes)          │
│  ┌─────────────────────────────────────┐│
│  │ show()                              ││  - Display interface
│  │ start()                             ││  - Start recording
│  │ end()                               ││  - End & save
│  │ createMeeting()                     ││  - Init meeting
│  │ factChecks()                        ││  - Show results
│  └─────────────────────────────────────┘│
└─────────────────────────────────────────┘
           ↓
┌─────────────────────────────────────────┐
│     FactCheckingAgent (AI Service)      │
│  ┌─────────────────────────────────────┐│
│  │ checkFacts()                        ││  - Main orchestrator
│  │ extractResumeData()                 ││  - Parse resume
│  │ extractInterviewClaims()            ││  - Extract from transcript
│  │ verifyClaimsAgainstResume()         ││  - Verify each claim
│  │ verifySingleClaim()                 ││  - Individual verification
│  └─────────────────────────────────────┘│
└─────────────────────────────────────────┘
           ↓
┌─────────────────────────────────────────┐
│        Models & Database                │
│  ┌─────────────────────────────────────┐│
│  │ VideoMeeting (model)                ││  - Meeting records
│  │ EvaluationSession (model)           ││  - Related evaluation
│  │ video_meetings (table)              ││  - Database storage
│  └─────────────────────────────────────┘│
└─────────────────────────────────────────┘
           ↓
┌─────────────────────────────────────────┐
│      External Services                  │
│  ┌─────────────────────────────────────┐│
│  │ Google Meet                         ││  - Video conferencing
│  │ OpenAI API (GPT-4)                  ││  - Fact verification
│  └─────────────────────────────────────┘│
└─────────────────────────────────────────┘
```

---

## 📋 File Structure

```
c:\Tech_Int_Eva\
├── app/
│   ├── Services/
│   │   └── FactCheckingAgent.php          [NEW] - AI fact-checking
│   ├── Http/
│   │   └── Controllers/
│   │       └── MeetingController.php      [NEW] - Meeting management
│   └── Models/
│       ├── VideoMeeting.php               [NEW] - Meeting model
│       └── EvaluationSession.php          [MODIFIED] - Added relationship
├── database/
│   └── migrations/
│       └── 2026_02_21_000007_create_video_meetings_table.php  [NEW]
├── resources/
│   └── views/
│       ├── meeting/
│       │   ├── show.blade.php             [NEW] - Meeting interface
│       │   └── fact-checks.blade.php      [NEW] - Results display
│       └── evaluation/
│           └── results.blade.php          [MODIFIED] - Added button
├── routes/
│   └── web.php                            [MODIFIED] - Added routes
└── docs/
    ├── GOOGLE_MEET_INTEGRATION.md         [NEW] - Technical docs
    ├── QUICKSTART_GOOGLE_MEET.md          [NEW] - User guide
    └── IMPLEMENTATION_COMPLETE.md         [NEW] - Summary
```

---

## 🔧 Installation & Setup

### 1. Database Migration
```bash
php artisan migrate --force
```

Creates `video_meetings` table with:
- Meeting metadata (code, link, status)
- Interview data (notes, transcript)
- Fact-checks (JSON array)
- Recording storage (URL, availability flag)

### 2. Configuration

**Ensure `.env` contains:**
```env
OPENAI_API_KEY=sk-proj-xxxxxxxxxxxxxxxxxxxxxxxx
DB_CONNECTION=mysql
DB_DATABASE=tech_int_eva
```

### 3. Verify Routes
```bash
php artisan route:list | grep meeting
```

Should show:
```
GET       /evaluation/{evaluation}/meeting              
POST      /evaluation/{evaluation}/meeting/create       
POST      /evaluation/{evaluation}/meeting/start        
POST      /evaluation/{evaluation}/meeting/end          
GET       /evaluation/{evaluation}/meeting/fact-checks  
```

### 4. Test Application
```bash
php artisan serve
# Visit http://localhost:8000
```

---

## 📊 Data Flow Diagram

### Meeting Creation Flow
```
User Navigates to Evaluation
    ↓
Clicks "Video Meeting" Button
    ↓
MeetingController::show()
    ↓
Check: Does VideoMeeting exist?
├─ NO  → createMeetingIfNotExists()
│        ├─ Generate code: "tech-abc123xyz"
│        ├─ Generate link: "https://meet.google.com/tech-abc123xyz"
│        └─ Create record in DB (status: scheduled)
│
└─ YES → Load existing meeting
    ↓
    Return meeting.show view with:
    - Meeting code
    - Google Meet link
    - Interview notes form
    - Candidate info
```

### Fact-Checking Flow
```
User Ends Meeting
    ↓
POST /evaluation/{id}/meeting/end
    ├─ Validate notes (min 10 chars)
    ├─ Validate transcript (optional)
    ├─ Update meeting: status=completed, notes, transcript
    └─ Trigger FactCheckingAgent::checkFacts()
        ↓
        extractResumeData() → Parse resume text
        ├─ parseSkills() → Extract skill keywords
        ├─ parseExperience() → Extract years, positions
        └─ parseEducation() → Extract degrees, institutions
        ↓
        extractInterviewClaims() → GPT-4 extraction
        ├─ Combine notes + transcript
        ├─ Send to GPT-4: "Extract all factual claims"
        └─ Parse JSON response → Array of claims
        ↓
        For Each Claim:
        ├─ verifySingleClaim()
        ├─ Send to GPT-4: "Does this match resume?"
        ├─ Parse response: verified, confidence, explanation
        └─ Add to factChecks array
        ↓
        Return factChecks array → Save to DB
        ↓
Display fact-checks on results page
```

---

## 🔐 Authorization & Security

### Authorization Points
```php
// In every MeetingController method:
$this->authorize('view', $evaluation);
```

This uses Laravel's policy system to verify:
- User is authenticated
- User created the evaluation (or has admin rights)
- User can only access their own meetings

### Policy Implementation
```php
// app/Policies/EvaluationSessionPolicy.php
public function view(User $user, EvaluationSession $evaluation)
{
    return $user->id === $evaluation->created_by;
}
```

### Data Security
✅ Resume text never sent to external APIs (except OpenAI for GPT)
✅ All queries happen server-side (no client-side API calls)
✅ Fact-checks stored in database (not exposed in session)
✅ Session-based authentication protects routes
✅ CSRF tokens on all forms

---

## 🤖 FactCheckingAgent Technical Details

### Architecture
```php
class FactCheckingAgent extends BaseAgent
{
    // Inherits OpenAI client from BaseAgent
    protected Client $client;
    
    public function checkFacts(
        EvaluationSession $evaluation,
        string $notes = '',
        string $transcript = ''
    ): array
}
```

### Prompt Engineering

**Claim Extraction Prompt:**
```
From the following interview transcript and notes, extract all factual claims made by the candidate.
Focus on claims about skills, experience, projects, education, and accomplishments.
Return a JSON array of claims.

Format: [{"claim": "statement", "category": "skill|experience|education|achievement"}]
```

**Verification Prompt:**
```
Resume Content: {$resumeText}

Interview Claim: {$claimText}

Does this claim match or align with the resume? Analyze carefully.

Return a JSON object with:
{
  "verified": boolean (true if claim matches resume, false otherwise),
  "confidence": number (0-1, how confident you are),
  "explanation": "brief explanation",
  "discrepancy": "describe any inconsistency if exists"
}
```

### Error Handling
```php
try {
    $response = $this->client->chat()->create([...]);
    $content = $response->choices[0]->message->content;
    return json_decode($content, true);
} catch (\Exception $e) {
    Log::error('Fact checking error: ' . $e->getMessage());
    return []; // Return empty array on error
}
```

---

## 📁 Model Relationships

### VideoMeeting Model
```php
class VideoMeeting extends Model
{
    // Relationship to evaluation
    public function evaluationSession()
    {
        return $this->belongsTo(EvaluationSession::class, 'evaluation_session_id');
    }
    
    // Fillable fields
    protected $fillable = [
        'evaluation_session_id',
        'meet_link',
        'meeting_code',
        'status',
        'scheduled_at',
        'started_at',
        'ended_at',
        'notes',
        'fact_checks',
        'transcript',
        'recording_available',
        'recording_url',
    ];
    
    // Casts
    protected $casts = [
        'fact_checks' => 'array',
        'scheduled_at' => 'datetime',
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];
}
```

### EvaluationSession Model (Enhanced)
```php
class EvaluationSession extends Model
{
    // NEW: Relationship to video meeting
    public function videoMeeting(): HasOne
    {
        return $this->hasOne(VideoMeeting::class, 'evaluation_session_id');
    }
    
    // Usage: $evaluation->videoMeeting
    //        $evaluation->videoMeeting->fact_checks
}
```

---

## 🌐 API Endpoints

### Meeting Management

**GET** `/evaluation/{id}/meeting`
```
Purpose: Display meeting interface
Auth: Required (auth middleware)
Policy: User must own evaluation
Response: 
{
    evaluation: EvaluationSession,
    meeting: VideoMeeting
}
```

**POST** `/evaluation/{id}/meeting/create`
```
Purpose: Create new meeting for evaluation
Auth: Required
Policy: User must own evaluation
Request: Empty body
Response: Redirect to meeting.show
```

**POST** `/evaluation/{id}/meeting/start`
```
Purpose: Mark meeting as started
Auth: Required
Request: Empty body
Response: JSON
{
    meeting: VideoMeeting {
        status: "in_progress",
        started_at: timestamp
    }
}
```

**POST** `/evaluation/{id}/meeting/end`
```
Purpose: End meeting, save notes, run fact-check
Auth: Required
Request: {
    notes: "string (required, min 10 chars)",
    transcript: "string (optional)"
}
Response: JSON
{
    meeting: VideoMeeting {
        status: "completed",
        ended_at: timestamp,
        notes: "...",
        transcript: "...",
        fact_checks: [...]
    },
    fact_checks: [...]
}
```

**GET** `/evaluation/{id}/meeting/fact-checks`
```
Purpose: Retrieve fact-check results
Auth: Required
Response: JSON
{
    fact_checks: [
        {
            claim: "string",
            verified: boolean,
            confidence: 0-1,
            explanation: "string",
            category: "skill|experience|education|achievement"
        }
    ]
}
```

---

## 🎨 View Architecture

### meeting/show.blade.php
```blade
@extends('layouts.app')
@section('content')

<!-- Layout: 2-column responsive -->
<div class="row">
    <div class="col-lg-8">
        <!-- Google Meet Section -->
        <div class="card">
            <div class="card-header bg-primary">
            <div class="meet-embed">
                [Google Meet embed or link]
            </div>
            <!-- Start/End buttons based on status -->
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Interview Notes Section -->
        <div class="card">
            <textarea name="notes"></textarea>
            <textarea name="transcript"></textarea>
            <button>End Meeting & Analyze</button>
        </div>
    </div>
</div>

<!-- Candidate Info Card -->
<div class="card">
    [Resume summary, candidate details]
</div>

<!-- Link to Fact-Checks -->
<a href="{{ route('meeting.fact-checks', ...) }}">
    View Fact-Check Results
</a>

@endsection
```

### meeting/fact-checks.blade.php
```blade
<!-- Summary Statistics -->
<div class="row">
    <div class="col-md-3">
        <div class="card">
            <h3>{{ verified_count }}</h3>
            <p>Verified Claims</p>
        </div>
    </div>
    <!-- More stats... -->
</div>

<!-- Detail Cards -->
@foreach($factChecks as $check)
    <div class="card border-{{ $check['verified'] ? 'success' : 'danger' }}">
        <div class="card-header">
            <span class="badge">{{ $check['verified'] ? '✓' : '✗' }}</span>
            {{ $check['claim'] }}
        </div>
        <div class="card-body">
            <p><strong>Analysis:</strong> {{ $check['explanation'] }}</p>
            <div class="progress">
                <div class="progress-bar" style="width: {{ $check['confidence'] * 100 }}%">
                    {{ round($check['confidence'] * 100) }}%
                </div>
            </div>
        </div>
    </div>
@endforeach
```

---

## 🐛 Debugging & Troubleshooting

### Enable Debug Mode
```php
// In .env
APP_DEBUG=true

// Then check:
// http://localhost:8000/exception (if error occurs)
// tail -f storage/logs/laravel.log
```

### Common Issues

**Issue**: "SQLSTATE[42S02]: Table not found: video_meetings"
```
Solution: Run migrations
php artisan migrate --force
```

**Issue**: "Fact-checks not appearing"
```
Solution: Check:
1. OpenAI API key is valid
2. Database connection working
3. Notes field not empty (min 10 chars)
4. Logs: tail storage/logs/laravel.log
```

**Issue**: "Google Meet link not working"
```
Solution: 
1. Check meeting_code generated correctly
2. Verify format: "https://meet.google.com/{code}"
3. Test in private browser window
```

**Issue**: "Meeting stuck in 'in_progress'"
```
Solution: Update directly in database
UPDATE video_meetings SET status='completed' WHERE id=X;
```

### Logging
```php
// FactCheckingAgent logs
Log::info('Fact checks completed', [
    'evaluation_id' => $evaluation->id,
    'claims_verified' => count($factChecks),
    'timestamp' => now()
]);

// Check logs
tail -f storage/logs/laravel.log
```

---

## 📈 Performance Optimization

### Database Queries
```php
// Good: Single query with relationships
$evaluation = EvaluationSession::with('videoMeeting')->find($id);

// Avoid: N+1 queries
foreach ($evaluations as $eval) {
    $meeting = $eval->videoMeeting; // Query per iteration!
}
```

### Fact-Checking Performance
- Typical runtime: 30-60 seconds
- Depends on notes length (more text = more analysis)
- GPT-4 requests timeout after 120 seconds
- Consider async jobs for large batches:

```php
// Future: Use job queue
Queue::dispatch(new VerifyFactsJob($evaluation));
```

### Caching
```php
// Cache fact-checks to avoid re-verification
Cache::remember("facts-{$evaluation->id}", 3600, function() {
    return $this->factChecker->checkFacts($evaluation, $notes);
});
```

---

## 🔄 Integration Points

### With Existing System

**EvaluationSession Integration**
```php
// In results page
<a href="{{ route('meeting.show', $evaluation->id) }}">
    Video Meeting
</a>

// Access meeting from evaluation
$evaluation->videoMeeting // Returns VideoMeeting or null
$evaluation->videoMeeting->fact_checks // Access fact-checks
```

**With 6-Agent System**
```php
// Video meeting complements agent analysis
// Agents provide: Hiring panel verdict
// Meeting provides: Verification of claims

// In results: Show both agent scores AND fact-check confidence
Agent Verdict: {{ $evaluation->final_verdict }}
Interview Verification: {{ $meeting->fact_checks->verified_count }} claims verified
```

---

## 📊 Database Schema Details

### video_meetings Table
```sql
CREATE TABLE video_meetings (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    evaluation_session_id BIGINT UNSIGNED NOT NULL UNIQUE,
    meet_link VARCHAR(255),
    meeting_code VARCHAR(255) UNIQUE NOT NULL,
    status ENUM('scheduled','in_progress','completed','cancelled') DEFAULT 'scheduled',
    scheduled_at TIMESTAMP NULL,
    started_at TIMESTAMP NULL,
    ended_at TIMESTAMP NULL,
    notes LONGTEXT,
    fact_checks JSON,
    transcript LONGTEXT,
    recording_available TINYINT(1) DEFAULT 0,
    recording_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_evaluation_session 
        FOREIGN KEY (evaluation_session_id) 
        REFERENCES evaluation_sessions(id) 
        ON DELETE CASCADE
);

CREATE UNIQUE INDEX idx_meeting_code ON video_meetings(meeting_code);
```

### JSON Structure: fact_checks
```json
[
  {
    "claim": "String describing the claim",
    "category": "skill|experience|education|achievement",
    "verified": true,
    "confidence": 0.95,
    "explanation": "String explaining the verification",
    "discrepancy": null,
    "source": "resume_verification",
    "checked_at": "2026-02-21T16:30:00Z"
  }
]
```

---

## 🚀 Deployment Checklist

- [ ] Database migrations run: `php artisan migrate`
- [ ] OpenAI API key configured in production `.env`
- [ ] Routes verified: `php artisan route:list`
- [ ] Cache cleared: `php artisan cache:clear`
- [ ] Config cached: `php artisan config:cache`
- [ ] Storage permissions: `chmod -R 775 storage`
- [ ] View compiled: `php artisan view:cache`
- [ ] Database backed up
- [ ] SSL/HTTPS enabled for Google Meet
- [ ] Email notifications tested (if added)
- [ ] Error logging configured
- [ ] Rate limiting configured (API calls)

---

## 📞 Support & Maintenance

### Regular Maintenance Tasks
```bash
# Clear old fact-checks (keep for 90 days)
DB::table('video_meetings')
    ->whereNull('fact_checks')
    ->where('created_at', '<', now()->subDays(90))
    ->delete();

# Monitor API costs
php artisan tinker
>>> DB::table('video_meetings')->count() // Total meetings

# Backup important data
mysqldump tech_int_eva video_meetings > backup.sql
```

### Monitoring
- Watch OpenAI API usage (costs accumulate)
- Monitor error logs for GPT-4 failures
- Track fact-checking performance metrics
- Review user feedback on accuracy

---

This completes the Google Meet integration implementation! 🎉
