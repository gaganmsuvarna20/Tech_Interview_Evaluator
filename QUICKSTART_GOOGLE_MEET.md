# Quick Start: Google Meet Video Interviews

## What's New
Your evaluation system now includes **Google Meet video interviews** with **AI-powered fact-checking** that verifies candidate claims against their resume.

## How to Use

### Step 1: Navigate to an Evaluation
1. Go to **Evaluations** from the main menu
2. Click on any evaluation to view results
3. You'll see the results with a new **"Video Meeting"** button

### Step 2: Start a Video Meeting
1. Click the **"Video Meeting"** button
2. A new page opens with:
   - A **meeting code** (e.g., "tech-xyz123abc")
   - A **"Join Meeting"** button linking to Google Meet
   - Interview notes section
3. Click **"Join Meeting"** to open Google Meet in a new tab

### Step 3: Conduct the Interview
- Have your video call with the candidate on Google Meet
- Take notes in the **Interview Notes** textarea:
  - Write what skills they demonstrated
  - Note any claims they made
  - Record questions and responses
- Optionally paste the **transcript** if you have one

### Step 4: End and Analyze
1. When the interview is done, click **"End Meeting & Analyze"**
2. The system will:
   - Extract claims from your notes
   - Verify each claim against the resume
   - Assign confidence scores
3. Takes about 30 seconds

### Step 5: View Fact-Check Results
1. You'll see a **Fact-Check Results** link
2. Click it to see:
   - ✅ **Verified Claims** - Statements that match the resume
   - ❌ **Unverified Claims** - Statements that don't match or need clarification
   - **Confidence Scores** - How confident the AI is (0-100%)
   - **Discrepancies** - Where interview claims conflict with resume

## Example

### Interview Notes:
```
Candidate claimed:
- 5 years of Python experience
- Led a team of 8 developers
- Built a machine learning pipeline
- Expert in AWS and Docker
```

### Fact-Check Results:
| Claim | Verified | Confidence | Notes |
|-------|----------|------------|-------|
| 5 years Python | ✅ | 95% | Resume confirms 5+ years |
| Led 8 developers | ✅ | 88% | Resume lists team lead experience |
| ML pipeline | ❌ | 45% | Not mentioned in resume |
| AWS/Docker | ✅ | 92% | Resume lists both skills |

## Dashboard Flow

```
Evaluation Results
       ↓
   [Video Meeting]
       ↓
Join Google Meet + Take Notes
       ↓
   [End Meeting]
       ↓
FactCheck Analysis (AI powered)
       ↓
View Results
```

## Key Features

🎥 **Live Video**: Uses Google Meet - no installation needed
📝 **Interview Notes**: Record observations as you interview
✨ **AI Verification**: GPT-4 checks claims against resume
📊 **Confidence Scores**: See how confident the verification is
🔍 **Discrepancy Detection**: Automatically flags contradictions
💾 **Full Records**: All meetings and facts stored securely

## Tips & Tricks

1. **Better Results**: More detailed notes = better fact-checking
   - Instead of: "Talked about Python"
   - Write: "Discussed 5 years of Python, mainly Django and Flask"

2. **Transcript Helps**: If you can paste the meeting transcript, the AI will analyze it more thoroughly

3. **Check Discrepancies**: Red flags (❌ Unverified claims) might indicate:
   - Candidate embellished their resume
   - Not enough detail in notes to verify
   - Skills outside their main experience area

4. **Confidence Scores**:
   - Green (>75%): Highly confident
   - Yellow (50-75%): Moderate confidence
   - Red (<50%): Uncertain verification

## Troubleshooting

**Q: The meeting page won't load**
- A: Try refreshing the page or clearing browser cache

**Q: Fact-checks aren't showing**
- A: Make sure you added notes and clicked "End Meeting"
- The analysis takes 30-60 seconds to complete

**Q: Confidence scores seem wrong**
- A: More detailed interview notes lead to better accuracy

**Q: Can I redo the fact-check?**
- A: Create a new meeting or edit notes and save again

## Support

For issues with:
- **Video Meeting**: Check Google Meet is accessible
- **Notes/Transcript**: Make sure text is being saved
- **Fact-Checks**: Verify database is running and API key is set

---

**System Requirements**:
- Modern web browser (Chrome, Firefox, Safari, Edge)
- Google Meet access (browser-based, no app needed)
- Stable internet connection
- Candidate also needs Google Meet access

**Data Privacy**:
- All interview notes and fact-checks stored securely
- Only visible to authenticated users
- Resume data never shared with external services
