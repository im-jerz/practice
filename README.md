# Task Management

Simple task management website built with Laravel, Tailwind CSS, and MySQL, running in Docker.

## Prerequisites

- Docker
- Docker Compose

## Setup

1. Clone or copy this project
2. Run the containers:

```bash
docker-compose up -d --build
```

3. Open your browser and go to: http://localhost:8080

## Features

- Create, read, update, and delete tasks
- Task status management (Pending, In Progress, Completed)
- Priority levels (Low, Medium, High)
- Due date tracking
- Dashboard with statistics
- Overdue task highlighting

## Tech Stack

- **Backend**: Laravel 10
- **Frontend**: Tailwind CSS (via CDN)
- **Database**: MySQL 8.0
- **Server**: Nginx + PHP-FPM
- **Container**: Docker Compose

## Database

- Database: task_management
- Username: taskuser
- Password: taskpassword
- Root Password: rootpassword
- Port: 3306

## Stopping

```bash
docker-compose down
```

To remove volumes (delete data):
```bash
docker-compose down -v
```
