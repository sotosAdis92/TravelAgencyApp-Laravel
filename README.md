# Travel Agency Website

A backend web application for a travel agency (Ταξιδιωτικό Πρακτορείο) where clients can browse trips around the world, book them, and cancel them.

## Project Idea and Inspiration

The goal of this project was to build a simple API while learning user authentication through Laravel. As someone who loves travelling and geography, I chose to build a travel app instead of a geography quiz app. Inspired by popular travel websites and apps, I wanted to see what I could create while trying out new technologies and getting a better grasp of the Laravel framework and MySQL database management. The core idea behind the API design was that a user should get the countries based on a continent they choose, then after seeing where the travel agency has travel plans to, choose a trip based on that country.

## Prerequisites

To run the project locally, you will need:

- PHP 8.5
- Composer
- Laravel 13 
- MySQL mariaDB

## Running the Backend

### Opening the Backend in PHPStorm

1. `File` → `Open...` → select `travel-app` → **"Open as Project"**
---

### Running via Terminal

```shell
cd travel-app
php artisan serve
```

# API Endpoints

| Method | URL | Description |Request Parameters|Payload|
|--------|-----|-------------|------------------|-------|
|POST    |/api/v1/register  |Register a new user into the database| - |{"username":,"password":}
|POST    |/api/v1/login  |Login into account and start session| - |{"username":,"password":}
|POST    |/api/v1/logout  |Stop session and destroy session data| - |{""}
|POST    |/api/v1/booking  |Create a new booking| - |{"tripId":,"userId":,"bookedAt":}
|DELETE    |/api/v1/booking/my-bookings/{id}  |Delete a users booking| - |{""}
|GET    |/api/v1/booking/my-bookings  |Get a users bookings| - |{""}
|GET    |/api/v1/continents  |Get all continents from the database| - |{""}
|GET    |/api/v1/continents/{id}  |Get continent based on the id| - |{""}
|GET    |/api/v1/countries  |Get all countries by continent |(required)continentName|{""}
|GET    |/api/v1/countries/{id}  |Get country with id | - |{""}
|GET    |/api/v1/trips |Get all trips by country| countryName, costMin, costMax, category, durationMin, durationMax, pageNo, pageSize|{""}
|GET    |/api/v1/trips/{id}  |Get trip with id| - |{""}
|POST    |/api/v1/favorites  |Add a trip to favorites| - |{"user_id":, trip_id":}
|DELETE    |/api/v1/favorites/my-favorites/{id}  |Remove a trip from favorites| - |{""}
|GET    |/api/v1/favorites/my-favorites  |Get all the users favored trips| - |{""}

### Robust Security with Laravel Sanctum
Built on **Spring Security**, the API enforces authentication and authorization at every layer. It supports secure credential handling, role-based access control, and protection against common vulnerabilities such as CSRF and authorization token fixation — ensuring only authorized users can access protected resources.

### Rate Limiting/Anti-Spam Mechanism
A configurable **rate limiter** protects the API from abuse and traffic spikes by controlling how many requests a client can make within a given time window. This safeguards service availability, prevents denial-of-service attempts, and ensures fair resource usage across all consumers.

### API Security
A unauthorized user is not allowed to access the application endpoints specified in the spring security filter chain config, the return of unathorized is handled by a global exception handler class
Example of such a response is the following
```
{
    "timestamp": "2026-12-17T16:13:08.318Z",
    "status": 401,
    "error": "Unauthorized",
    "path": "/api/v1/continents"
}
```
---

# ERD
![alt text](https://github.com/sotosAdis92/TravelAgencyWebsite/blob/main/screenshots/ERDTourismWebAPI.JPG?raw=true)

# License

This project is licensed under the MIT License. See the [LICENSE](LICENSE)
