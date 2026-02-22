<?php

namespace Database\Seeders;

use App\Models\EvaluationSession;
use Illuminate\Database\Seeder;

class SampleEvaluationSeeder extends Seeder
{
    public function run(): void
    {
        // Sample candidate evaluation data
        $sampleData = [
            [
                'candidate_name' => 'Alice Johnson',
                'candidate_email' => 'alice.johnson@example.com',
                'job_title' => 'Senior Backend Engineer',
                'resume' => $this->getSampleResume(),
                'interview_transcript' => $this->getSampleInterviewTranscript(),
                'job_description' => $this->getSampleJobDescription(),
            ],
        ];

        foreach ($sampleData as $data) {
            EvaluationSession::create($data);
        }
    }

    private function getSampleResume(): string
    {
        return <<<RESUME
ALICE JOHNSON
alice.johnson@example.com | LinkedIn.com/in/alicejohnson | GitHub.com/alicejohnson

PROFESSIONAL SUMMARY
Experienced Backend Engineer with 8 years of expertise in designing and implementing scalable distributed systems. 
Proficient in microservices architecture, API design, and cloud infrastructure. Strong track record of leading 
technical initiatives and mentoring junior engineers.

TECHNICAL SKILLS
Languages: Python, Java, Go, JavaScript, SQL
Databases: PostgreSQL, MongoDB, Redis, Cassandra
Cloud Platforms: AWS (EC2, S3, Lambda, RDS), Google Cloud Platform, Azure
Tools & Frameworks: Django, Spring Boot, gRPC, Kafka, Docker, Kubernetes
Methodologies: Microservices, RESTful APIs, TDD, CI/CD, Agile

PROFESSIONAL EXPERIENCE

Senior Backend Engineer | TechCorp Inc. | Jan 2021 - Present
• Led redesign of payment processing system, reducing latency by 40% and handling 10x traffic
• Designed and implemented event-driven architecture using Kafka, handling 1M+ events/day
• Mentored team of 4 junior engineers, conducting code reviews and technical training
• Implemented comprehensive monitoring and alerting using Prometheus and Grafana

Backend Engineer | CloudServices Ltd. | Jun 2018 - Dec 2020
• Developed microservices using Go and gRPC, serving 5M+ daily active users
• Built automated testing framework reducing deployment issues by 60%
• Optimized database queries, improving query performance by 35%
• Implemented CI/CD pipelines using Jenkins and Docker

Junior Developer | StartupXYZ | Jan 2017 - May 2018
• Built RESTful APIs using Django and Python
• Maintained MySQL databases, performed data migrations
• Participated in 2-week sprints with full agile development lifecycle

EDUCATION
B.S. in Computer Science | State University | 2016
GPA: 3.8/4.0

CERTIFICATIONS
AWS Certified Solutions Architect - Associate (2020)
Kubernetes Application Developer (2021)

NOTABLE PROJECTS
• Real-time Analytics Platform: Designed distributed system processing 100k events/second using Kafka and Cassandra
• Payment Gateway Integration: Built secure payment processing system handling $10M+ annual transactions
RESUME;
    }

    private function getSampleInterviewTranscript(): string
    {
        return <<<TRANSCRIPT
TECHNICAL INTERVIEW - ALICE JOHNSON
Position: Senior Backend Engineer
Date: February 20, 2026
Duration: 60 minutes

INTERVIEWER: Hi Alice, thanks for taking the time today. Let's start with your experience with distributed systems.

ALICE: Thanks for having me! I'm excited about this opportunity. I've worked extensively with distributed systems 
over the past 8 years, particularly in building microservices architectures. My most recent project involved 
redesigning a payment system at TechCorp that needed to handle significantly higher throughput.

INTERVIEWER: Can you walk me through your approach to that redesign?

ALICE: Of course. The original system was monolithic and hitting scaling limits at around 500 requests per second. 
We needed to support 5000+ requests per second. I proposed breaking it into microservices using event-driven 
architecture with Kafka as the message broker. We decomposed the payment processing, fraud detection, and 
notification services into separate components that could scale independently.

INTERVIEWER: How did you handle data consistency across services?

ALICE: That was the trickiest part. We used eventual consistency patterns with compensating transactions. Each 
service maintained its own database, and we implemented the Saga pattern for distributed transactions. For critical 
operations, we used idempotency keys to handle retries safely.

INTERVIEWER: What about monitoring and observability in that system?

ALICE: We implemented comprehensive observability using distributed tracing with Jaeger, metrics collection with 
Prometheus, and centralized logging with ELK stack. This allowed us to track requests across services and quickly 
identify bottlenecks.

INTERVIEWER: Let me ask about Go and gRPC, which I see on your resume. How hands-on are you with those?

ALICE: (pauses) Well, I worked with a team that used Go and gRPC at CloudServices. I contributed to several 
features and performed code reviews. We used gRPC for internal service-to-service communication because of the 
performance benefits over REST.

INTERVIEWER: Can you describe the key differences between gRPC and REST APIs in detail?

ALICE: (somewhat hesitantly) Sure... gRPC uses Protocol Buffers for serialization, which is more efficient than 
JSON. It uses HTTP/2 which allows multiplexing. gRPC is faster and more suitable for internal services while REST 
is better for external APIs... I think there are also some differences in how they handle streaming, but I'd need 
to look up the specifics.

INTERVIEWER: What about Kubernetes? I see you have a certification.

ALICE: Yes, I have the CKAD certification. I've used Kubernetes in production environments for container orchestration. 
We use it to deploy our microservices, manage scaling, and handle rolling updates.

INTERVIEWER: How would you design a Kubernetes deployment for a service that needs to scale based on external API 
latency rather than CPU usage?

ALICE: (long pause) That's an interesting problem. You'd probably need custom metrics... I think you'd use 
Horizontal Pod Autoscaler with custom metrics, but honestly, I haven't implemented that specific scenario myself. 
Most of my experience has been with standard CPU and memory-based scaling.

INTERVIEWER: Let's talk about database optimization. Tell me about a complex query optimization you've done.

ALICE: At TechCorp, we had a reporting query that was scanning millions of rows and taking 45 seconds. I analyzed 
the execution plan and found we were missing indexes on the filter columns. Adding those indexes brought it down 
to 2 seconds. I also partitioned the data by date, which helped with maintenance and query performance.

INTERVIEWER: What about more advanced optimization techniques?

ALICE: We used materialized views for some of the commonly requested reports to avoid running expensive aggregations 
every time. We also implemented caching at the application level using Redis for frequently accessed data.

INTERVIEWER: Let me ask about your mentoring experience. You mentioned mentoring junior engineers?

ALICE: Yes, I've mentored 4 engineers over the past few years. I conduct weekly code reviews, help with system 
design discussions, and try to give them opportunities to lead small projects. I think it's important to share 
knowledge and help people grow.

INTERVIEWER: What's your approach to handling a disagreement with a peer on technical decisions?

ALICE: I try to focus on the technical merits of each approach. I'll present data and reasoning, and I'm open to 
being wrong. Usually, we can find a middle ground or agree to try one approach with a clear way to evaluate it.

INTERVIEWER: Any questions for me?

ALICE: Yes, I'm curious about the team structure and what the technical challenges are that I'd be working on if 
I joined.

INTERVIEWER: Great questions. I think we've covered a lot. Thanks again for your time.

ALICE: Thank you!
TRANSCRIPT;
    }

    private function getSampleJobDescription(): string
    {
        return <<<JD
JOB DESCRIPTION - SENIOR BACKEND ENGINEER

COMPANY: TechCorp Inc.
DEPARTMENT: Engineering
REPORTS TO: VP of Engineering

POSITION OVERVIEW
We are seeking an experienced Senior Backend Engineer to lead the design and development of our next-generation 
cloud infrastructure. You will be responsible for architecting scalable systems, mentoring engineers, and driving 
technical excellence across our platform.

REQUIRED QUALIFICATIONS
- 7+ years of professional backend engineering experience
- Expert-level proficiency in at least one modern programming language (Java, Go, Python, or similar)
- Deep expertise with relational databases (PostgreSQL or MySQL) and at least one NoSQL database
- Proven experience designing and implementing microservices architectures
- Strong understanding of distributed systems concepts and trade-offs
- Experience with message queues and event-driven systems (Kafka, RabbitMQ, etc.)
- Hands-on experience with Docker and Kubernetes in production environments
- Demonstrated ability to design for scalability, reliability, and maintainability
- Experience with cloud platforms (AWS, GCP, or Azure)
- Strong communication and mentoring skills

PREFERRED QUALIFICATIONS
- Experience with advanced database optimization and query tuning
- Knowledge of system design patterns and architectural best practices
- Experience with gRPC and Protocol Buffers
- Experience with Cassandra or other distributed databases
- Knowledge of serverless architecture and related services
- Experience with API gateway design and implementation
- Familiarity with compliance and security best practices
- Published articles, talks, or open-source contributions

KEY RESPONSIBILITIES
- Design and implement scalable backend systems and microservices
- Lead technical design reviews and architectural decisions
- Optimize system performance and reliability
- Mentor junior and mid-level engineers
- Conduct code reviews and ensure code quality
- Collaborate with product and infrastructure teams
- Participate in on-call rotation and incident response
- Drive continuous improvement of engineering practices

TECHNICAL REQUIREMENTS FOR SUCCESS
- Ability to handle systems serving millions of requests per day
- Experience troubleshooting complex distributed system issues
- Expertise in monitoring, logging, and observability
- Understanding of trade-offs between consistency, availability, and partition tolerance (CAP theorem)
- Experience with performance profiling and optimization

COMPENSATION & BENEFITS
- Competitive salary: $180k - $220k annually
- Stock options
- Comprehensive health benefits
- 401k matching
- Unlimited PTO
- Professional development budget

JD;
    }
}
