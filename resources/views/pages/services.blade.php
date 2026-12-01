@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Afterglow offers Learner Intake Screen, STEM Activity Block, Literacy Club, After-School Homework Studio, After-School Cohort, and Family Progress Huddle across Minneapolis, St. Paul, Bloomington, Eden Prairie & Twin Cities.</p>
        <div class="grid-3">
            @foreach([
                ['learner-intake-screen','Learner Intake Screen','https://images.unsplash.com/photo-1523805009345-7448845a9e53?auto=format&fit=crop&w=1600&q=80'],
                ['stem-activity-block','STEM Activity Block','https://images.unsplash.com/photo-1547970810-dc1eac37d174?auto=format&fit=crop&w=1600&q=80'],
                ['literacy-club','Literacy Club','https://images.unsplash.com/photo-1472214103451-9374bd1c798e?auto=format&fit=crop&w=1600&q=80'],
                ['homework-studio','After-School Homework Studio','https://images.unsplash.com/photo-1552832230-c0197dd311b5?auto=format&fit=crop&w=1600&q=80'],
                ['after-school-cohort','After-School Cohort','https://images.unsplash.com/photo-1499856871958-5b9627545d1a?auto=format&fit=crop&w=1600&q=80'],
                ['family-progress-huddle','Family Progress Huddle','https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
