# api-auth Development Plan

## Project Overview

The goal of the `api-auth` project is to create a standalone authentication service responsible for user identity management and JWT token generation.

The service should be generic enough to be reused by multiple applications, allowing any new system to integrate authentication by simply consuming the API instead of recreating authentication logic.

The project will act as a centralized Identity Provider (IdP), similar in concept to services like Auth0, Keycloak, or AWS Cognito, but focused on a custom Laravel-based implementation.

---

# Main Goals

The `api-auth` service should provide:

- User registration
- User authentication
- JWT token generation
- JWT token validation
- Token refresh
- Logout and token revocation
- User management
- Role management
- Permission management
- Client/application management
- Password recovery
- Authentication auditing

---

# Architecture Principles

External applications should never access the authentication database directly.

Correct flow:

```
Application
      |
      v
api-auth service
      |
      v
JWT Token
      |
      v
Application continues normally
```

The authentication service becomes the single source of identity.

---

# Technology Stack

Recommended stack:

- Laravel
- PHP 8.3+
- MySQL/PostgreSQL
- Redis
- JWT Authentication
- Docker

---

# Development Phases

## Phase 1 - Foundation

Create Laravel project:

```
api-auth
```

Implement:

- Base architecture
- Domain separation
- Authentication module
- User module
- Token module

---

## Phase 2 - Database Design

Main entities:

## Users

```
users

id
uuid
name
email
password
status
created_at
updated_at
```

---

## Clients

Represents applications consuming the authentication service.

Examples:

- ERP
- Mobile App
- HR System
- Portal

Structure:

```
clients

id
uuid
name
client_id
client_secret
redirect_url
active
```

---

## Tokens

```
tokens

id
user_id
client_id
access_token
refresh_token
expires_at
revoked_at
created_at
```

---

## Roles

```
roles

id
name
```

Examples:

- admin
- manager
- user

---

## Permissions

```
permissions

id
name
```

Examples:

- user.create
- user.delete
- report.view

---

# Phase 3 - JWT Service

Create an isolated JWT service responsible for:

- Creating tokens
- Validating tokens
- Refreshing tokens
- Revoking tokens

JWT logic should never be duplicated across controllers.

Example:

```php
interface TokenService
{
    public function create(
        User $user,
        Client $client
    );

    public function validate(
        string $token
    );

    public function refresh(
        string $refreshToken
    );

    public function revoke(
        string $token
    );
}
```

---

# Phase 4 - Public API

## User Registration

Endpoint:

```
POST /api/v1/register
```

Creates users.

---

## Login

Endpoint:

```
POST /api/v1/login
```

Request:

```json
{
    "email": "user@email.com",
    "password": "password",
    "client_id": "erp"
}
```

Response:

```json
{
    "access_token": "jwt-token",
    "refresh_token": "refresh-token",
    "expires_in": 3600
}
```

---

## Token Validation

Endpoint:

```
POST /api/v1/token/verify
```

Header:

```
Authorization: Bearer TOKEN
```

Response:

```json
{
    "valid": true,
    "user": {
        "id": 1,
        "email": "user@email.com",
        "roles": [
            "admin"
        ]
    }
}
```

---

## Refresh Token

Endpoint:

```
POST /api/v1/token/refresh
```

Creates a new access token.

---

## Logout

Endpoint:

```
POST /api/v1/logout
```

Revokes active tokens.

---

# Phase 5 - Client Integration

Create reusable package:

```
api-auth-client
```

Responsibilities:

- Extract JWT token
- Validate with api-auth
- Inject authenticated user
- Protect routes

Example:

```php
Route::middleware('auth.jwt')
    ->get('/users');
```

---

# Phase 6 - Security

Implement:

## Password Hashing

Use:

- bcrypt
- argon2

Never use:

- md5
- sha1

---

## Token Policy

Access token:

```
15 minutes
```

Refresh token:

```
7 days
```

---

## Security Features

Implement:

- Rate limiting
- Refresh token rotation
- Audit logs

---

# Phase 7 - Administration Panel

Features:

- User management
- Client management
- Roles
- Permissions
- Sessions
- Authentication logs

---

# Phase 8 - Deployment

Docker environment:

```
api-auth
database
redis
nginx
```

Environments:

- development
- staging
- production

---

# Roadmap

## MVP 1

Features:

- Laravel setup
- Users
- Login
- JWT generation
- Token validation
- Refresh token
- Docker

---

## MVP 2

Features:

- Clients
- Roles
- Permissions
- Audit logs

---

## MVP 3

Advanced features:

- OAuth2
- OpenID Connect
- Multi-factor authentication
- Social login

---

# Future Evolution

The project can evolve into a complete identity platform similar to Keycloak, supporting:

- Multiple tenants
- OAuth2
- OpenID Connect
- Enterprise authentication
- Advanced security policies