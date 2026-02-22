# TECHNICAL INTERVIEW EVALUATOR
## Autonomous Hiring Panel - Complete Implementation Guide

## 🎯 Project Overview

This is a production-ready Laravel 10 application that implements an autonomous multi-agent system for evaluating job candidates. Instead of simple keyword matching, the system uses 6 specialized AI agents that collaborate, debate, and reach consensus on hiring decisions.

---

## 📦 Project Structure

```
Tech_Int_Eva/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── EvaluationController.php      # Handles web routes and API
│   ├── Models/                               # Eloquent models
│   │   ├── EvaluationSession.php
│   │   ├── AgentReport.php
│   │   ├── Discrepancy.php
│   │   └── DebateEntry.php
│   ├── Providers/                            # Service providers
│   │   ├── AppServiceProvider.php
│   │   ├── AuthServiceProvider.php
│   │   ├── EventServiceProvider.php
│   │   └── RouteServiceProvider.php
│   └── Services/
│       ├── EvaluationPanelOrchestrator.php   # Main orchestration engine
│       └── Agents/                           # AI Agent implementations
│           ├── AgentInterface.php            # Agent contract
│           ├── BaseAgent.php                 # Shared agent logic
│           ├── ResumeAnalyst.php
│           ├── InterviewEvaluator.php
│           ├── JobFitAnalyst.php
│           ├── ContradictionDetector.php
│           ├── DebateModerator.php
│           └── HiringChair.php
├── config/
│   ├── app.php                               # Application config
│   └── database.php                          # Database config
├── database/
│   ├── migrations/                           # Database schema
│   │   ├── 2026_02_21_000001_create_evaluation_sessions_table.php
│   │   ├── 2026_02_21_000002_create_agent_reports_table.php
│   │   ├── 2026_02_21_000003_create_discrepancies_table.php
│   │   └── 2026_02_21_000004_create_debate_entries_table.php
│   └── seeders/
│       └── SampleEvaluationSeeder.php
├── resources/views/                          # Blade templates
│   ├── layout.blade.php                      # Main layout
│   ├── welcome.blade.php                     # Home page
│   └── evaluation/
│       ├── create.blade.php                  # Evaluation form
│       ├── results.blade.php                 # Results display
│       └── index.blade.php                   # Evaluation list
├── routes/
│   └── web.php                               # Web routes
├── public/                                   # Public assets
├── composer.json                             # PHP dependencies
├── .env.example                              # Environment template
└── README.md                                 # User documentation
```

---

## 🔧 Installation & Setup

### Step 1: Prerequisites
- **PHP 8.1+** with PDO MySQL driver
- **MySQL 8.0+** (or equivalent)
- **Composer** for PHP dependency management
- **OpenAI API Key** (for LLM integration)

### Step 2: Install PHP Dependencies
```bash
cd c:\Tech_Int_Eva
composer install
```

### Step 3: Configure Environment
```bash
# Copy environment file
copy .env.example .env

# Edit .env with your settings:
APP_NAME="Technical Interview Evaluator"
APP_KEY=                    # Will be set in next step
APP_DEBUG=true             # Set to false in production
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tech_int_eva
DB_USERNAME=root
DB_PASSWORD=               # Your MySQL password

OPENAI_API_KEY=sk-...      # Your OpenAI API key
```

### Step 4: Generate Application Key
```bash
php artisan key:generate
```

### Step 5: Create Database
```bash
# Create MySQL database
mysql -u root -p
CREATE DATABASE tech_int_eva CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;

# Run migrations
php artisan migrate
```

### Step 6: Load Sample Data (Optional)
```bash
php artisan db:seed --class=SampleEvaluationSeeder
```

### Step 7: Start Development Server
```bash
php artisan serve
# Server runs at http://localhost:8000
```

---

## 📊 Database Schema

### evaluation_sessions
Stores candidate evaluation records

```sql
CREATE TABLE evaluation_sessions (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    candidate_name VARCHAR(255) NOT NULL,
    candidate_email VARCHAR(255) UNIQUE NOT NULL,
    job_title VARCHAR(255) NOT NULL,
    resume LONGTEXT NOT NULL,
    interview_transcript LONGTEXT NOT NULL,
    job_description LONGTEXT NOT NULL,
    status ENUM('pending', 'evaluating', 'completed', 'failed'),
    final_verdict ENUM('hire', 'no_hire', 'maybe'),
    final_reasoning LONGTEXT,
    created_by VARCHAR(255),
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### agent_reports
Individual agent analysis results

```sql
CREATE TABLE agent_reports (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    evaluation_session_id BIGINT,
    agent_type VARCHAR(255),
    agent_name VARCHAR(255),
    analysis LONGTEXT,
    recommendations LONGTEXT,
    confidence_score FLOAT,
    flags LONGTEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (evaluation_session_id) REFERENCES evaluation_sessions(id)
);
```

### discrepancies
Identified inconsistencies

```sql
CREATE TABLE discrepancies (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    evaluation_session_id BIGINT,
    category VARCHAR(255),
    claim TEXT,
    demonstrated_knowledge TEXT,
    severity ENUM('low', 'medium', 'high', 'critical'),
    description LONGTEXT,
    agent_source VARCHAR(255),
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (evaluation_session_id) REFERENCES evaluation_sessions(id)
);
```

### debate_entries
Agent discussion trace

```sql
CREATE TABLE debate_entries (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    evaluation_session_id BIGINT,
    agent_name VARCHAR(255),
    agent_role VARCHAR(255),
    stance ENUM('support_hire', 'oppose_hire', 'clarification', 'challenge'),
    reasoning LONGTEXT,
    targets LONGTEXT,
    sequence_number INT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (evaluation_session_id) REFERENCES evaluation_sessions(id)
);
```

---

## 🤖 Agent Architecture

### 1. Resume Analyst
**Role**: Technical credentials evaluator
**Analyzes**:
- Technical skills claimed
- Project accomplishments
- Experience depth assessment
- Red flags and inconsistencies
**Output**: Skill inventory, credibility score

### 2. Interview Evaluator
**Role**: Technical knowledge assessor
**Evaluates**:
- Problem-solving ability
- Technical depth vs theoretical knowledge
- Communication clarity
- Knowledge gaps
**Output**: Performance score, technical level assessment

### 3. Job Fit Analyst
**Role**: Requirements matcher
**Compares**:
- Job requirements vs candidate capabilities
- Critical skill gaps
- Growth potential
- Team fit indicators
**Output**: Fit score, training needs analysis

### 4. Contradiction Detector
**Role**: Consistency auditor
**Identifies**:
- Resume claims vs interview evidence
- Unexplained knowledge gaps
- Overstatements/exaggerations
- Confidence level mismatches
**Output**: Discrepancy list with severity ratings

### 5. Debate Moderator
**Role**: Discussion facilitator
**Synthesizes**:
- Agent report summaries
- Agreements and disagreements
- Critical questions needing answers
- Emerging consensus patterns
**Output**: Moderated discussion frame

### 6. Hiring Chair
**Role**: Final decision maker
**Reviews**:
- All agent reports and debates
- Evidence and reasoning quality
- Complete candidate profile
- Decision confidence assessment
**Output**: HIRE/NO_HIRE/MAYBE with reasoning

---

## 🔄 Evaluation Workflow

### Phase 1: Individual Analysis (Parallel)
```
Input: Resume, Interview, Job Description
│
├─→ Resume Analyst (analyze resume)
├─→ Interview Evaluator (analyze interview)
├─→ Job Fit Analyst (compare to job)
└─→ Contradiction Detector (find inconsistencies)
│
Output: 4 Agent Reports + Discrepancy Log
```

### Phase 2: Synthesis & Debate
```
Input: All agent reports + discrepancies
│
└─→ Debate Moderator (identify key issues)
│   
Output: Moderated discussion points
```

### Phase 3: Final Decision
```
Input: All reports, discrepancies, debate summary
│
└─→ Hiring Chair (make final verdict)
│
Output: HIRE/NO_HIRE/MAYBE + Reasoning
```

---

## 📡 API Endpoints

### Web Routes
```
GET  /                              # Home page
GET  /evaluation                    # List all evaluations
GET  /evaluation/create             # New evaluation form
POST /evaluation                    # Submit evaluation
GET  /evaluation/{id}               # View results
```

### API Routes
```
POST /api/evaluation/evaluate       # Start evaluation (JSON)
GET  /api/evaluation/{id}           # Get results (JSON)
```

### Example API Call
```bash
curl -X POST http://localhost:8000/api/evaluation/evaluate \
  -H "Content-Type: application/json" \
  -d '{
    "candidate_name": "John Doe",
    "candidate_email": "john@example.com",
    "job_title": "Senior Backend Engineer",
    "resume": "...",
    "interview_transcript": "...",
    "job_description": "..."
  }'

# Response:
{
  "status": "success",
  "verdict": "hire",
  "session_id": 1,
  "details": { ... }
}
```

---

## 🎯 Key Features Explained

### Multi-Agent Consensus
Rather than a single evaluation, the system gets independent assessments from 6 different perspectives, then synthesizes them into a final verdict.

### Contradiction Detection
Automatically identifies gaps between what candidates claim (resume) and what they demonstrate (interview).

### Debate Trace
Complete audit trail showing how agents challenged each other's findings and arrived at consensus.

### Confidence Scoring
Each agent provides confidence in their analysis, allowing final decision to be weighted by certainty.

### Severity Classification
Discrepancies are ranked (critical/high/medium/low) to prioritize which issues matter most.

---

## 🧪 Testing with Sample Data

A complete sample evaluation is included:

**Candidate**: Alice Johnson  
**Position**: Senior Backend Engineer  
**Resume**: 8+ years experience, multiple technologies  
**Interview**: Full technical Q&A with some inconsistencies  
**Job Description**: Real senior engineer role requirements

To test:
```bash
php artisan db:seed --class=SampleEvaluationSeeder
# Then access evaluation #1 at http://localhost:8000/evaluation/1
```

---

## 🔐 LLM Integration

The system uses OpenAI GPT-4 by default. To use a different LLM:

1. Edit `BaseAgent::callLLM()` method
2. Replace OpenAI call with your provider's API
3. Adjust response parsing as needed

Example for different provider:
```php
protected function callLLM(string $prompt, string $model = 'gpt-4'): string
{
    // Replace with your LLM provider
    $response = YourLLMProvider::call([
        'model' => $model,
        'prompt' => $this->systemPrompt . "\n\n" . $prompt,
    ]);
    
    return $response['text'];
}
```

---

## 📈 Customization Guide

### Add a New Agent
```php
// 1. Create agent class
class MyCustomAgent extends BaseAgent
{
    protected string $name = 'My Agent';
    protected string $role = 'my_role';
    protected string $systemPrompt = "...";
    
    public function analyze(EvaluationSession $session): array
    {
        // Implementation
    }
}

// 2. Add to orchestrator
// In EvaluationPanelOrchestrator::__construct()
$this->agents[] = new MyCustomAgent();
```

### Modify Agent Prompts
Edit the `$systemPrompt` property in any agent class to change evaluation criteria.

### Adjust Discrepancy Severity
In `ContradictionDetector`, modify severity thresholds based on your needs.

### Change Report Format
Edit Blade templates in `resources/views/evaluation/` to customize output display.

---

## ⚠️ Common Issues & Solutions

### Issue: "OpenAI API key not found"
**Solution**: 
```bash
# Verify .env file has OPENAI_API_KEY set
echo "OPENAI_API_KEY=sk-..." >> .env
php artisan config:cache
```

### Issue: Database connection error
**Solution**:
```bash
# Check MySQL is running and credentials are correct
php artisan migrate:status
# If still failing, reset:
php artisan migrate:reset
php artisan migrate
```

### Issue: Evaluation hangs or takes very long
**Solution**: LLM calls can timeout. Increase timeout in `BaseAgent::callLLM()`:
```php
'timeout' => 60, // seconds
```

### Issue: Low confidence scores from agents
**Solution**: This may be correct if data is ambiguous. Consider:
- Clearer input data
- Adjusting agent prompts to be more specific
- Setting minimum confidence thresholds

---

## 📊 Monitoring & Logging

### View Logs
```bash
# Recent logs
tail -f storage/logs/laravel.log

# LLM API calls
grep "callLLM" storage/logs/laravel.log
```

### Debug Mode
In `.env`:
```env
APP_DEBUG=true   # Shows detailed error pages
```

### Database Queries
Enable query logging in `AppServiceProvider`:
```php
DB::listen(function ($query) {
    \Log::debug($query->sql, $query->bindings);
});
```

---

## 🚀 Production Deployment

### Before Going Live
1. Set `APP_DEBUG=false`
2. Set `APP_ENV=production`
3. Enable HTTPS/SSL
4. Use strong `APP_KEY`
5. Configure production database
6. Set up proper logging
7. Implement rate limiting
8. Add authentication if needed

### Environment Variables
```env
APP_ENV=production
APP_DEBUG=false
DB_HOST=prod-db.example.com
OPENAI_API_KEY=sk-...prod
```

### Performance Optimization
```bash
# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev
```

---

## 📝 Code Examples

### Programmatically Start Evaluation
```php
use App\Models\EvaluationSession;
use App\Services\EvaluationPanelOrchestrator;

$session = EvaluationSession::create([
    'candidate_name' => 'John Doe',
    'candidate_email' => 'john@example.com',
    'job_title' => 'Engineer',
    'resume' => '...',
    'interview_transcript' => '...',
    'job_description' => '...',
]);

$orchestrator = new EvaluationPanelOrchestrator();
$result = $orchestrator->evaluate($session);
```

### Retrieve Results
```php
$session = EvaluationSession::find(1);
$results = $orchestrator->getResults($session);

echo "Verdict: " . $results['verdict'];
echo "Discrepancies: " . count($results['summary']['discrepancies']);
```

---

## 🔗 Integration Points

### With External Systems
- **HRIS Integration**: Post verdicts to your applicant tracking system
- **Slack Notifications**: Alert hiring teams of results
- **Email Reports**: Send detailed assessments to managers
- **Analytics Dashboard**: Track hiring panel performance

Example webhook integration:
```php
// In HiringChair::analyze()
if ($result['verdict'] === 'hire') {
    Http::post('https://your-hris.com/api/hired', [
        'candidate_id' => $session->candidate_email,
        'verdict' => $result['verdict'],
        'confidence' => $result['confidence'],
    ]);
}
```

---

## 📚 Additional Resources

- [Laravel Documentation](https://laravel.com/docs)
- [OpenAI API Reference](https://platform.openai.com/docs/api-reference)
- [MySQL Documentation](https://dev.mysql.com/doc/)

---

## 💡 Tips for Best Results

1. **Clear Input Data**: More specific resume and interview transcripts yield better analysis
2. **Realistic Job Descriptions**: Detailed requirements help the panel make better matches
3. **Interview Format**: Q&A format works better than narrative transcripts
4. **Review Discrepancies**: Critical issues flag real concerns worth discussing
5. **Use Confidence Scores**: Weight agent reports by their confidence in findings

---

## 📄 License & Attribution

This implementation demonstrates advanced multi-agent AI architecture for practical applications. Use and modify as needed for your hiring process.

---

**Happy Hiring! 🚀**
