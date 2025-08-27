# ToddlerLearn API Documentation

## Base URL
```
http://localhost:8000/api
```

## Authentication
The API uses Laravel Sanctum for authentication. Include the Bearer token in the Authorization header:
```
Authorization: Bearer {your-token}
```

## Demo Accounts
- **Admin**: admin@demo.com / admin
- **Teacher**: teacher@demo.com / teacher  
- **Student**: demo@demo.com / demo

## Public Endpoints

### Authentication
- `POST /auth/register` - Register new user
- `POST /auth/login` - Login user
- `POST /auth/demo-login` - Demo login (type: student|admin)

### Public Content (No Auth Required)
- `GET /public/letters` - Get all letters
- `GET /public/letters/{id}` - Get specific letter
- `GET /public/numbers` - Get all numbers
- `GET /public/numbers/{id}` - Get specific number
- `GET /public/shapes` - Get all shapes
- `GET /public/shapes/{id}` - Get specific shape
- `GET /public/colors` - Get all colors
- `GET /public/colors/{id}` - Get specific color

## Protected Endpoints (Require Authentication)

### User Authentication
- `GET /auth/me` - Get current user
- `POST /auth/logout` - Logout current session
- `POST /auth/logout-all` - Logout all sessions

### User Dashboard
- `GET /dashboard/stats` - Get user statistics

### Progress & Activities
- `GET /progress` - Get user progress
- `POST /progress` - Create/update progress
- `GET /progress/{id}` - Get specific progress
- `PUT /progress/{id}` - Update progress

- `GET /activities` - Get user activities
- `POST /activities/start` - Start activity
- `POST /activities/{id}/complete` - Complete activity
- `GET /activities/{id}` - Get specific activity

## Admin Endpoints (Require Admin Role)

### Admin Dashboard
- `GET /admin/dashboard/stats` - Get admin statistics
- `GET /admin/dashboard/charts` - Get chart data
- `GET /admin/dashboard/recent-activities` - Get recent activities

### User Management
- `GET /admin/users` - List all users
- `POST /admin/users` - Create new user
- `GET /admin/users/{id}` - Get user details
- `PUT /admin/users/{id}` - Update user
- `DELETE /admin/users/{id}` - Delete user
- `PATCH /admin/users/{id}/toggle-status` - Toggle user status
- `GET /admin/users/{id}/progress` - Get user progress
- `GET /admin/users/export` - Export users data

### Content Management
#### Letters
- `GET /admin/letters` - List letters
- `POST /admin/letters` - Create letter
- `GET /admin/letters/statistics` - Get letter statistics
- `GET /admin/letters/{id}` - Get letter details
- `PUT /admin/letters/{id}` - Update letter
- `DELETE /admin/letters/{id}` - Delete letter
- `PATCH /admin/letters/{id}/toggle-status` - Toggle letter status
- `POST /admin/letters/update-order` - Update letter order

#### Numbers, Shapes, Colors
Similar endpoints available for `/admin/numbers`, `/admin/shapes`, `/admin/colors`

### Activity Management
- `GET /admin/activities` - List activities
- `POST /admin/activities` - Create activity
- `GET /admin/activities/{id}` - Get activity details
- `PUT /admin/activities/{id}` - Update activity
- `DELETE /admin/activities/{id}` - Delete activity
- `PATCH /admin/activities/{id}/toggle-status` - Toggle activity status

## Request/Response Examples

### Demo Login
```bash
curl -X POST http://localhost:8000/api/auth/demo-login \
  -H "Content-Type: application/json" \
  -d '{"type": "admin"}'
```

### Get Letters (Public)
```bash
curl -X GET http://localhost:8000/api/public/letters
```

### Get Admin Stats (Protected)
```bash
curl -X GET http://localhost:8000/api/admin/dashboard/stats \
  -H "Authorization: Bearer {your-token}"
```

## Response Format
All API responses follow this format:
```json
{
  "success": true|false,
  "message": "Response message",
  "data": {...},
  "errors": {...}
}
```

## Error Codes
- `200` - Success
- `201` - Created
- `401` - Unauthorized
- `403` - Forbidden
- `404` - Not Found
- `422` - Validation Error
- `500` - Server Error

## Features Implemented
✅ Complete authentication system with roles & permissions
✅ User management with CRUD operations
✅ Learning content management (Letters, Numbers, Shapes, Colors)
✅ Progress tracking system
✅ Activity management
✅ Admin dashboard with statistics
✅ File upload support for images and audio
✅ Role-based access control (Admin, Teacher, Student)
✅ Comprehensive API documentation
✅ Database seeders with demo data
✅ Middleware for authentication and authorization
