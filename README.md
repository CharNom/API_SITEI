# API_SITEI

Laravel backend API service for the Logbook / Attendance System.

## Features

- **Authentication**: Email/Password and biometric authentication via Laravel Sanctum.
- **Attendance Management**: Student check-in/check-out with location and scheduling verification.
- **Mentorship Tracking**: Assigning students to lecturers/consulents.
- **Medical Case Logbook**: Logging medical cases for students, with approval workflow for consulents.
- **Location & Area Management**: Administrative controls to assign and sync locations for users.
- **Schedule Templates**: Dynamic template system for student scheduling.
- **Face Detection Helper Service**: Integrates python-based face recognition helper (`face_detect_svc`).

## Project Structure

- `app/`: Main application logic, including models, controllers, and middleware.
- `routes/api.php`: API endpoints for student, lecturer, and administrative features.
- `face_detect_svc/`: Python helper service for face registration and biometric login matching.
- `database/`: Migrations, factories, and seeders.

## Getting Started

### Prerequisites

- PHP >= 8.2
- Composer
- Node.js & npm
- Python 3 (for biometric/face detection features)

### Setup & Installation

You can run the built-in Composer script to automate the setup process:

```bash
composer setup
```

This script will:
1. Install composer packages
2. Copy `.env.example` to `.env` (if not present)
3. Generate the Laravel application key
4. Run database migrations
5. Install npm packages
6. Build assets

### Running the Development Environment

To start the PHP server, queue listener, and Vite development server concurrently, run:

```bash
composer dev
```

The API will be served locally.