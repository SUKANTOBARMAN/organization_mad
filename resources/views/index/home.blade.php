@extends('layouts.app')

@section('title', 'Home')

@section('content')

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-container">
        <h1>Movement Against Dowry</h1>
        <p>একসাথে কাজ করি, যৌতুকমুক্ত সমাজ গড়ি।</p>
        <a href="#about" class="btn-primary">Learn More</a>
    </div>
</section>

<!-- About Section -->
<section id="about" class="about-section">
    <div class="about-container">
        <div class="about-image">
            <img src="{{ asset('assets/images/kumuria.jpg') }}" alt="Movement Image">
        </div>
        <div class="about-text">
            <h2>About Our Mission</h2>
            <p>আমরা যৌতুকের বিরুদ্ধে সচেতনতা বৃদ্ধি ও সামাজিক পরিবর্তনের লক্ষ্যে কাজ করি। 
            তরুণদের নেতৃত্বে একটি নিরাপদ ও ন্যায়ভিত্তিক সমাজ গড়াই আমাদের উদ্দেশ্য।</p>
            <ul>
                <li>সচেতনতা ক্যাম্পেইন</li>
                <li>ওয়ার্কশপ ও ট্রেনিং</li>
                <li>ছাত্র-ছাত্রীদের নেতৃত্ব গঠন</li>
            </ul>
        </div>
    </div>
</section>

<!-- Activities Section -->
<section class="activities-section">
    <div class="activities-container">
        <h2>Our Activities</h2>
        <div class="activity-cards">
            <div class="card">
                <h3>Campaigns</h3>
                <p>বিভিন্ন স্কুল-কলেজে যৌতুকবিরোধী ক্যাম্পেইন পরিচালনা।</p>
            </div>

            <div class="card">
                <h3>Workshops</h3>
                <p>তরুণদের সচেতনতাবৃদ্ধির জন্য বিশেষ ওয়ার্কশপ।</p>
            </div>

            <div class="card">
                <h3>Support</h3>
                <p>অর্থনৈতিক বা সামাজিক সহায়তার প্রয়োজন হলে পাশে থাকা।</p>
            </div>
        </div>
    </div>
</section>

@endsection
