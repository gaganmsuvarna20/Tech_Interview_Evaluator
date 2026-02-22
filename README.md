<<<<<<< HEAD
# Technical Interview Evaluator - Autonomous Hiring Panel

A multi-agent AI system that evaluates job candidates autonomously by analyzing resumes, interview transcripts, and job descriptions. The system identifies discrepancies, contradictions, and reaches a hiring consensus through a simulated panel discussion.

## 🎯 Key Features

- **Multi-Agent Analysis**: 6 specialized agents evaluate different aspects of candidacy
- **Contradiction Detection**: Identifies gaps between resume claims and demonstrated knowledge
- **Agent Debate**: Agents challenge each other's findings for accuracy
- **Consensus Verdict**: Final hiring decision with detailed reasoning and confidence scores
- **Full Audit Trail**: Complete trace of agent analysis and decision-making process

## 🧩 The Panel

1. **Resume Analyst** - Evaluates technical claims, experience depth, and red flags
2. **Interview Evaluator** - Assesses technical knowledge and problem-solving during interview
3. **Job Fit Analyst** - Compares candidate capabilities against job requirements
4. **Contradiction Detector** - Identifies inconsistencies between resume and interview
5. **Debate Moderator** - Synthesizes findings and facilitates agent consensus
6. **Hiring Chair** - Makes final verdict based on complete panel assessment

## 🏗️ Architecture

```
Tech_Int_Eva/
├── app/
│   ├── Http/Controllers/
│   │   └── EvaluationController.php
│   ├── Models/
│   │   ├── EvaluationSession.php
│   │   ├── AgentReport.php
│   │   ├── Discrepancy.php
│   │   └── DebateEntry.php
│   └── Services/
│       ├── EvaluationPanelOrchestrator.php
│       └── Agents/
│           ├── AgentInterface.php
│           ├── BaseAgent.php
│           ├── ResumeAnalyst.php
│           ├── InterviewEvaluator.php
│           ├── JobFitAnalyst.php
│           ├── ContradictionDetector.php
│           ├── DebateModerator.php
│           └── HiringChair.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/views/
│   ├── layout.blade.php
│   ├── welcome.blade.php
│   └── evaluation/
│       ├── create.blade.php
│       ├── results.blade.php
│       └── index.blade.php
├── routes/
│   └── web.php
└── config/

```

## 📋 Database Schema

### evaluation_sessions
- id, candidate_name, candidate_email, job_title
- resume, interview_transcript, job_description
- status (pending/evaluating/completed/failed)
- final_verdict (hire/no_hire/maybe)
- final_reasoning

### agent_reports
- id, evaluation_session_id, agent_type, agent_name
- analysis, recommendations, confidence_score, flags

### discrepancies
- id, evaluation_session_id, category, claim, demonstrated_knowledge
- severity (low/medium/high/critical)
- description, agent_source

### debate_entries
- id, evaluation_session_id, agent_name, agent_role, stance
- reasoning, targets, sequence_number

## 🚀 Getting Started

### Prerequisites
- PHP 8.1+
- Laravel 10+
- MySQL 8.0+
- Composer
- OpenAI API key

### Installation

1. Clone the repository
```bash
cd c:\Tech_Int_Eva
```

2. Install dependencies
```bash
composer install
```

3. Configure environment
```bash
cp .env.example .env
# Edit .env with your database and OpenAI API credentials
php artisan key:generate
```

4. Set up database
```bash
php artisan migrate
php artisan db:seed --class=SampleEvaluationSeeder
```

5. Start the server
```bash
php artisan serve
```

6. Access the application
```
http://localhost:8000
```

## 📖 Usage

### Web Interface

1. **New Evaluation**: Click "New Evaluation" and fill in:
   - Candidate information
   - Resume (paste from file)
   - Interview transcript (Q&A format)
   - Job description

2. **Results**: View comprehensive panel assessment including:
   - Final verdict with reasoning
   - Individual agent reports
   - Identified discrepancies
   - Debate trace showing agent interactions

### API Usage

```bash
# Start evaluation
curl -X POST http://localhost:8000/api/evaluation/evaluate \
  -H "Content-Type: application/json" \
  -d '{
    "candidate_name": "John Doe",
    "candidate_email": "john@example.com",
    "job_title": "Senior Engineer",
    "resume": "...",
    "interview_transcript": "...",
    "job_description": "..."
  }'

# Get results
curl http://localhost:8000/api/evaluation/{session_id}
```

## 🔄 Evaluation Flow

```
1. Input Submission
   ↓
2. Parallel Agent Analysis
   ├── Resume Analyst
   ├── Interview Evaluator
   ├── Job Fit Analyst
   └── Contradiction Detector
   ↓
3. Debate Moderator (synthesizes findings)
   ↓
4. Agent Discussion Round
   ↓
5. Hiring Chair (final decision)
   ↓
6. Results & Report Generation
```

## 📊 Sample Output

A complete evaluation generates:

- **Candidate Assessment**: Overall qualifications and suitability
- **Discrepancy Log**: Specific gaps between claims and demonstrated knowledge
- **Agent Debate Trace**: Full conversation among agents challenging each other
- **Hire/No-Hire Verdict**: Final decision with:
  - Primary reasons
  - Confidence level
  - Key concerns
  - Next steps recommendation

## 🧪 Testing

### Sample Data

A sample evaluation is included with the seeders:
- Candidate: Alice Johnson
- Position: Senior Backend Engineer
- Includes realistic resume, interview transcript, and job description

To load sample data:
```bash
php artisan db:seed --class=SampleEvaluationSeeder
```

## 🔧 Configuration

Edit `.env` to customize:

```env
OPENAI_API_KEY=your-key
OPENAI_MODEL=gpt-4
PANEL_MODERATOR_MODEL=gpt-4
PANEL_ANALYST_MODEL=gpt-4
```

## 📝 Agent Prompts

Each agent has a specialized system prompt defining its role:

- **Resume Analyst**: Evaluates technical depth and red flags
- **Interview Evaluator**: Assesses practical knowledge and communication
- **Job Fit Analyst**: Matches skills to job requirements
- **Contradiction Detector**: Finds inconsistencies
- **Debate Moderator**: Facilitates discussion
- **Hiring Chair**: Makes final decision

Prompts are optimized to encourage constructive disagreement and evidence-based reasoning.

## 🛠️ Customization

### Adding New Agents

1. Create a new agent class extending `BaseAgent`
2. Implement `analyze()` method
3. Add to `EvaluationPanelOrchestrator::$agents` array

### Modifying Evaluation Criteria

Edit agent system prompts in respective agent classes to adjust evaluation focus.

### Changing LLM Provider

Replace OpenAI calls in `BaseAgent::callLLM()` with your preferred provider.

## 📄 License

This project is open-source and available under the MIT License.

## 📞 Support

For issues or questions about the implementation, review the code comments or create an issue.

---

**Built with Laravel 10 + OpenAI + Multi-Agent Architecture**
=======
# Interview_Evaluator
hackthon vexstrom26
>>>>>>> ba63fe6d53fea9e3358f3333a4e8c32303b57750
