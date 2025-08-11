# Hotel Search API

A multi-supplier hotel search API built with Laravel that aggregates results from multiple mock suppliers.

## Features

- Query hotels from 4 different mock suppliers
- Filter by location, dates, price range, and guests
- Merge and deduplicate results
- Return best deals (lowest price for duplicate hotels)
- Parallel requests to suppliers for fast response times

## Setup Instructions

1. **Clone the repository**:
```bash
git clone https://github.com/yourusername/hotel-search-api.git
cd hotel-search-api

2.Install dependencies:

composer install
cp .env.example .env
php artisan key:generate

3.Configure mock suppliers
Edit config/services.php

4.Run the development server:
php artisan serve

API Endpoint
GET /api/hotels/search

Parameters:
location (string, required)
check_in (date, required)
check_out (date, required)
guests (integer, optional)
min_price and max_price (optional)
sort_by (e.g., price , rating , optional)

Example Request

"http://localhost:8000/api/hotels/search?location=New+York&check_in=2023-12-01&check_out=2023-12-05&guests=2&min_price=100&max_price=300&sort_by=price"


Example Response:

[
    {
        "name": "Grand Hotel",
        "location": "New York, USA",
        "price_per_night": 120,
        "available_rooms": 5,
        "rating": 4.5,
        "source": "supplier_a"
    },
    {
        "name": "Central Plaza",
        "location": "New York, USA",
        "price_per_night": 180,
        "available_rooms": 3,
        "rating": 4.2,
        "source": "supplier_b"
    }
]


Design Decisions

    Architecture

        Service Layer Pattern: Separated concerns with:

        HotelSearchController: Handles HTTP requests/responses

        HotelSearchService: Orchestrates the search flow

        SupplierIntegrationService: Manages supplier API calls

        HotelMergerService: Handles normalization and deduplication

    Performance Optimizations
    
    Parallel Requests: Used Guzzle's async requests to fetch from all suppliers simultaneously

    Early Filtering: Applied filters during merging to reduce memory usage

    Lightweight DTOs: Used simple Data Transfer Objects for hotel data
