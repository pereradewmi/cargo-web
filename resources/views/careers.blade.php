@extends('components.layout')
@section('content')
        <!-- Page Hero Section -->
         <section class="page-hero get-in-touch-hero">
            <div class="wave-divider-hero bottom">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
                    <path class="shape-fill" d="M421.9,6.5c22.6-2.5,51.5,0.4,75.5,5.3c23.6,4.9,70.9,23.5,100.5,35.7c75.8,32.2,133.7,44.5,192.6,49.7c23.6,2.1,48.7,3.5,103.4-2.5c54.7-6,106.2-25.6,106.2-25.6V0H0v30.3c0,0,72,32.6,158.4,30.5c39.2-0.7,92.8-6.7,134-22.4c21.2-8.1,52.2-18.2,79.7-24.2C399.3,7.9,411.6,7.5,421.9,6.5z"/>
                </svg>
            </div>
            <div class="container">
                <h1 class="page-title">CAREERS</h1>
                <p class="page-subtitle">Join our EightD team and make your mark in the Air Cargo Industry!</p>
            </div>
        </section>
        
        <!-- Job Listings Section -->
        <section class="careers-section">
            <div class="container">
                <!-- Job Search & Filters -->
                <div class="job-filters animate-on-scroll animate-fadeIn">
                    <div class="search-box">
                        <input type="text" id="job-search" placeholder="Search jobs..." class="job-search-input">
                        <button type="button" class="search-btn"><i class="fas fa-search"></i></button>
                    </div>
                    <div class="filter-options">
                        <select id="category-filter" class="filter-select">
                            <option value="">All Categories</option>
                            @foreach($careers->pluck('category')->filter()->unique()->sort()->values() as $category)
                                <option value="{{ strtolower($category) }}">{{ $category }}</option>
                            @endforeach
                        </select>
                        <select id="type-filter" class="filter-select">
                            <option value="">All Job Types</option>
                            @foreach($careers->pluck('type')->filter()->unique()->sort()->values() as $type)
                                <option value="{{ strtolower($type) }}">{{ $type }}</option>
                            @endforeach
                        </select>
                        <select id="location-filter" class="filter-select">
                            <option value="">All Locations</option>
                            @foreach($careers->pluck('location')->filter()->unique()->sort()->values() as $location)
                                <option value="{{ strtolower($location) }}">{{ $location }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <!-- Job Listings -->
                <div class="job-listings animate-on-scroll animate-slideInUp">
                    @if($careers->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table" style="width: 100%; border-collapse: collapse; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 10px 24px rgba(0, 0, 0, 0.08);">
                            <thead style="background: #021e47; color: #fff;">
                                <tr>
                                    <th style="padding: 14px; text-align: left;">#</th>
                                    <th style="padding: 14px; text-align: left;">Category</th>
                                    <th style="padding: 14px; text-align: left;">Type</th>
                                    <th style="padding: 14px; text-align: left;">Location</th>
                                    <th style="padding: 14px; text-align: left;">Description</th>
                                </tr>
                            </thead>
                            <tbody id="careers-table-body" style="font-size: 13px;">
                                @foreach($careers as $career)
                                <tr class="career-row" style="border-bottom: 1px solid #edf0f4;">
                                    <td class="col-index" style="padding: 14px; vertical-align: top;">{{ $loop->iteration }}</td>
                                    <td class="col-category" style="padding: 14px; vertical-align: top;">{{ $career->category }}</td>
                                    <td class="col-type" style="padding: 14px; vertical-align: top;">{{ $career->type }}</td>
                                    <td class="col-location" style="padding: 14px; vertical-align: top;">{{ $career->location }}</td>
                                    <td class="col-description" style="padding: 14px; vertical-align: top;">{{ $career->description }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div id="no-filter-results" class="no-jobs-message" style="display: none; margin-top: 20px;">
                        <i class="fas fa-filter"></i>
                        <h3>No Matching Openings</h3>
                        <p>No careers match your current search/filter. Try adjusting the filters.</p>
                    </div>
                    @else
                    <div class="no-jobs-message">
                        <i class="fas fa-briefcase"></i>
                        <h3>No Current Openings</h3>
                        <p>There are no job openings at the moment. Please check back later or send us your resume for future opportunities.</p>
                        <!-- <a href="get-in-touch.html" class="btn btn-primary">Contact Us</a> -->
                    </div>
                    @endif
                </div>
            </div>
        </section>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const searchInput = document.getElementById('job-search');
                const searchButton = document.querySelector('.search-btn');
                const categoryFilter = document.getElementById('category-filter');
                const typeFilter = document.getElementById('type-filter');
                const locationFilter = document.getElementById('location-filter');
                const tableBody = document.getElementById('careers-table-body');
                const noResults = document.getElementById('no-filter-results');

                if (!tableBody) {
                    return;
                }

                const rows = Array.from(tableBody.querySelectorAll('tr.career-row'));

                const normalize = (value) => (value || '').toString().trim().toLowerCase();

                function applyCareerFilters() {
                    const searchValue = normalize(searchInput ? searchInput.value : '');
                    const categoryValue = normalize(categoryFilter ? categoryFilter.value : '');
                    const typeValue = normalize(typeFilter ? typeFilter.value : '');
                    const locationValue = normalize(locationFilter ? locationFilter.value : '');

                    let visibleCount = 0;

                    rows.forEach((row) => {
                        const categoryText = normalize(row.querySelector('.col-category')?.textContent);
                        const typeText = normalize(row.querySelector('.col-type')?.textContent);
                        const locationText = normalize(row.querySelector('.col-location')?.textContent);
                        const descriptionText = normalize(row.querySelector('.col-description')?.textContent);
                        const fullText = [categoryText, typeText, locationText, descriptionText].join(' ');

                        const matchSearch = !searchValue || fullText.includes(searchValue);
                        const matchCategory = !categoryValue || categoryText === categoryValue;
                        const matchType = !typeValue || typeText === typeValue;
                        const matchLocation = !locationValue || locationText === locationValue;

                        const isVisible = matchSearch && matchCategory && matchType && matchLocation;
                        row.style.display = isVisible ? '' : 'none';

                        if (isVisible) {
                            visibleCount += 1;
                            const indexCell = row.querySelector('.col-index');
                            if (indexCell) {
                                indexCell.textContent = String(visibleCount);
                            }
                        }
                    });

                    if (noResults) {
                        noResults.style.display = visibleCount === 0 ? '' : 'none';
                    }
                }

                [searchInput, categoryFilter, typeFilter, locationFilter].forEach((element) => {
                    if (!element) {
                        return;
                    }

                    const eventName = element.tagName === 'SELECT' ? 'change' : 'input';
                    element.addEventListener(eventName, applyCareerFilters);
                });

                if (searchButton) {
                    searchButton.addEventListener('click', applyCareerFilters);
                }

                applyCareerFilters();
            });
        </script>
@endsection