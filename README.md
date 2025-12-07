##How to Run

   ```bash
   composer install
   ```
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   ```bash
   php artisan migrate --seed
   ```
   ```bash
   php artisan serve
   ```
##Design Choices

**Data Model:**
- `skills` table - stores all skills
- `skill_prerequisites` table - many-to-many relationship between skills (pivot table)
- `completed_skills` table - tracks which trainee completed which skill and when

**Why this structure?**
- Skills can have multiple prerequisites
- Prerequisites can be chained (A → B → C)
- Easy to query

**Services Pattern:**
I put the business logic in service classes instead of controllers. This keeps controllers thin and makes the code easier to test and reuse.

##How Dependency Resolution Works

When checking if a trainee is eligible for a skill:

1. **Ignore skills they've already finished** - No need to recommend something the trainee has completed before.
2. **Check prerequisites** - Get all prerequisites for the skill
3. **Verify completion** - Make sure the trainee has completed ALL prerequisites
4. **Handle empty prerequisites** - If a skill has no prerequisites, anyone can take it

**Example:**
- Trainee completed: HTML, CSS, JavaScript
- React requires: JavaScript(eligible)
- Laravel requires: PHP, SQL(not eligible, missing both)

##How We Detect Cycles

If A needs B, and B needs A, that's will create a cycle.

**Detection happens when adding prerequisites:**

1. **Self-check** - Can't be prerequisite of itself (obviously)
2. **Path check** - Before adding "A needs B", we check if "B already needs A" (directly or through a chain)
3. **DFS traversal** - We walk through the prerequisite graph to see if there's already a path from B to A

**Example cycle detection:**
- Current: A → B → C
- Try to add: C → A
- System checks: Can C reach A?→ Yes
- Result:Rejected with error message showing the cycle path

##API Endpoints

### Get All Skills
```http
GET /api/skills
```
**Response:**
```json
{
"data": [
        {
            "id": 2,
            "name": "CSS",
            "description": "CSS styling and layout techniques",
            "created_at": "2025-12-07T19:10:19.000000Z",
            "updated_at": "2025-12-07T19:10:19.000000Z",
            "prerequisites": [
                {
                    "id": 1,
                    "name": "HTML Basics",
                    "description": "Learn HTML structure and tags"
                }
            ],
            "required_by": []
        },
        {
            "id": 8,
            "name": "Git & Version Control",
            "description": "Git workflows and version control",
            "created_at": "2025-12-07T19:10:19.000000Z",
            "updated_at": "2025-12-07T19:10:19.000000Z",
            "prerequisites": [],
            "required_by": []
        },
    ]
}
```

### Create a Skill
```http
POST /api/skills
Content-Type: application/json

{
  "name": "docker",
  "description": "Learn docker"
}
```

**Response :**
```json

{
    "message": "Skill created successfully",
    "data": {
        "id": 9,
        "name": "docker",
        "description": null,
        "created_at": "2025-12-07T19:26:50.000000Z",
        "updated_at": "2025-12-07T19:26:50.000000Z"
    }
}

```

###Add Prerequisite
```http
POST /api/skills/9/prerequisites
Content-Type: application/json

{
  "prerequisite_id": 8
}
```

**Response (success):**
```json
{
    "message": "Prerequisite added successfully",
    "data": {
        "id": 9,
        "name": "docker",
        "description": null,
        "created_at": "2025-12-07T19:31:01.000000Z",
        "updated_at": "2025-12-07T19:31:01.000000Z",
        "prerequisites": [
            {
                "id": 8,
                "name": "Git & Version Control",
                "description": "Git workflows and version control"
            }
        ],
        "required_by": []
    }
}
```

**Response (cycle detected):**
```json
{
    "success": false,
    "error": "Circular dependency detected",
    "message": "Adding this prerequisite would create a cycle",
    "cycle_path": [
        9,
        8,
        8
    ]
}
```

###Get Recommendations
```http
GET /api/trainees/1/recommendations
```

**Response:**
```json
{
    "data": {
        "trainee_id": 1,
        "completed_skills_count": 5,
        "eligible_skills_count": 3,
        "recommendations": [
            {
                "id": 5,
                "name": "PHP",
                "description": "Learn PHP programming language",
                "prerequisites": []
            },
            {
                "id": 7,
                "name": "SQL Basics",
                "description": "Learn SQL queries ",
                "prerequisites": []
            },
            {
                "id": 9,
                "name": "docker",
                "description": null,
                "prerequisites": [
                    {
                        "id": 8,
                        "name": "Git & Version Control"
                    }
                ]
            }
        ]
    }
}
```

###Get Completed Skills
```http
GET /api/trainees/1/skills
```

**Response:**
```json
{
    "trainee_id": 1,
    "completed_count": 5,
    "skills": [
        {
            "id": 8,
            "name": "Git & Version Control",
            "description": "Git workflows and version control",
            "completed_at": "2025-11-23T19:30:53.000000Z"
        },
        {
            "id": 4,
            "name": "React Development",
            "description": "Build user interfaces with React components",
            "completed_at": "2025-11-07T19:30:53.000000Z"
        },
        {
            "id": 3,
            "name": "JavaScript Basics",
            "description": "JavaScript concepts",
            "completed_at": "2025-10-07T19:30:53.000000Z"
        },
        {
            "id": 2,
            "name": "CSS",
            "description": "CSS styling and layout techniques",
            "completed_at": "2025-09-16T19:30:53.000000Z"
        },
        {
            "id": 1,
            "name": "HTML Basics",
            "description": "Learn HTML structure and tags",
            "completed_at": "2025-09-07T19:30:53.000000Z"
        }
    ]
}
```


###Complete a Skill
```http
POST /api/trainees/1/skills
Content-Type: application/json

{
  "skillId": 7
}
```

**Response:**
```json
{
    "message": "Skill completed successfully",
    "data": {
        "id": 7,
        "name": "SQL Basics",
        "description": "Learn SQL queries ",
        "completed_at": "2025-12-07T19:34:13.000000Z"
    }
}
```

##Testing the Seeder

After running `php artisan migrate --seed`, you'll have:
- **Trainee 1**: Completed HTML, CSS, JavaScript, React, Git
- **Trainee 2**: Completed HTML, CSS, JavaScript, PHP, SQL
- **8 Skills**: HTML, CSS, JavaScript, React, PHP, Laravel, SQL, Git

Try getting recommendations for both trainees to see different results!

##Notes

- Trainee IDs are just integers (no user table needed for this exercise)
- The system handles long chains (tested with 5-10 levels)
- Missing prerequisites are handled gracefully (skill just won't be recommended)
- All timestamps are in ISO 8601 format
- Some controller are using a small business logic service just in case of scale
- There are many more things that could be used (Docker, tests,versioning, helpers, repositories, console commands, etc.) but were not included to keep the solution focused on the assessment requirements

