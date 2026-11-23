@extends('layouts.instructor')

@push('style')
    <style>
        .ic-page {
            --ic-teal: #024a6a;
            --ic-teal-dark: #02384f;
            --ic-teal-soft: #e8f2f6;
            --ic-green: #89bd40;
            --ic-ink: #102a38;
            --ic-muted: #64748b;
            --ic-line: #e2e8f0;
            --ic-bg: #f4f7fa;
            min-height: 100vh;
            padding: 28px clamp(16px, 3vw, 40px) 48px;
            overflow-x: hidden;
            color: var(--ic-ink);
            background:
                radial-gradient(circle at 100% 0, rgba(137, 189, 64, .09), transparent 26%),
                radial-gradient(circle at 0 100%, rgba(2, 74, 106, .05), transparent 30%),
                var(--ic-bg);
            font-family: 'Jost', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        .ic-page *,
        .ic-page *::before,
        .ic-page *::after {
            box-sizing: border-box;
        }

        .ic-page a {
            text-decoration: none;
        }

        .ic-shell {
            width: 100%;
            max-width: 1240px;
            margin: 0 auto;
        }

        .ic-hero {
            position: relative;
            isolation: isolate;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            overflow: hidden;
            padding: clamp(22px, 3vw, 34px);
            border-radius: 22px;
            color: #fff;
            background: linear-gradient(135deg, #023d58 0%, var(--ic-teal) 48%, #087596 100%);
            box-shadow: 0 18px 42px rgba(2, 74, 106, .2);
        }

        .ic-hero::after {
            position: absolute;
            top: -120px;
            right: -70px;
            z-index: -1;
            width: 260px;
            height: 260px;
            content: "";
            border-radius: 50%;
            background: rgba(255, 255, 255, .06);
            box-shadow:
                0 0 0 34px rgba(255, 255, 255, .045),
                0 0 0 68px rgba(255, 255, 255, .025);
        }

        .ic-hero-content {
            max-width: 680px;
        }

        .ic-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .72);
        }

        .ic-eyebrow::before {
            width: 24px;
            height: 2px;
            content: "";
            border-radius: 999px;
            background: var(--ic-green);
        }

        .ic-hero h1 {
            margin: 10px 0 8px;
            font-size: clamp(1.7rem, 2.6vw, 2.25rem);
            font-weight: 600;
            line-height: 1.15;
            color: #fff;
        }

        .ic-hero p {
            max-width: 570px;
            margin: 0;
            font-size: .98rem;
            line-height: 1.6;
            color: rgba(255, 255, 255, .78);
        }

        .ic-hero-actions {
            display: flex;
            flex: 0 0 auto;
            flex-direction: column;
            align-items: flex-end;
            gap: 12px;
        }

        .ic-total-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 38px;
            padding: 0 15px;
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 999px;
            color: #fff;
            background: rgba(255, 255, 255, .11);
            font-size: .84rem;
            font-weight: 500;
            backdrop-filter: blur(7px);
        }

        .ic-total-pill strong {
            font-size: 1.05rem;
            font-weight: 700;
        }

        .ic-create-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 46px;
            padding: 0 19px;
            border: 1px solid rgba(255, 255, 255, .22);
            border-radius: 11px;
            color: var(--ic-teal);
            background: #fff;
            box-shadow: 0 8px 22px rgba(2, 26, 38, .16);
            font-size: .88rem;
            font-weight: 600;
            transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
        }

        .ic-create-btn:hover {
            color: var(--ic-teal);
            background: #f5fbfd;
            box-shadow: 0 12px 28px rgba(2, 26, 38, .22);
            transform: translateY(-2px);
        }

        .ic-create-btn svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        .ic-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px;
            margin-top: 26px;
        }

        .ic-card {
            display: flex;
            min-width: 0;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid rgba(226, 232, 240, .92);
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 8px 24px rgba(15, 47, 63, .05);
            transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
        }

        .ic-card:hover {
            border-color: rgba(2, 74, 106, .18);
            box-shadow: 0 18px 40px rgba(15, 47, 63, .12);
            transform: translateY(-3px);
        }

        .ic-cover {
            position: relative;
            overflow: hidden;
            aspect-ratio: 16 / 9;
            background: #e8eef3;
        }

        .ic-cover img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transition: transform .4s ease;
        }

        .ic-card:hover .ic-cover img {
            transform: scale(1.035);
        }

        .ic-cover::after {
            position: absolute;
            inset: 0;
            content: "";
            pointer-events: none;
            background: linear-gradient(180deg, rgba(2, 25, 36, .04) 42%, rgba(2, 25, 36, .3) 100%);
        }

        .ic-badges {
            position: absolute;
            top: 12px;
            right: 12px;
            left: 12px;
            z-index: 2;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
            pointer-events: none;
        }

        .ic-badge-group {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .ic-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border: 1px solid transparent;
            border-radius: 999px;
            font-size: .72rem;
            font-weight: 600;
            line-height: 1;
            letter-spacing: .02em;
            white-space: nowrap;
            backdrop-filter: blur(8px);
        }

        .ic-badge::before {
            width: 6px;
            height: 6px;
            content: "";
            flex-shrink: 0;
            border-radius: 50%;
            background: currentColor;
            opacity: .9;
        }

        .ic-badge-draft {
            color: #b45309;
            background: rgba(255, 247, 230, .96);
        }

        .ic-badge-published {
            color: #2e7d32;
            background: rgba(232, 245, 233, .96);
        }

        .ic-badge-pending {
            color: #1d4ed8;
            background: rgba(239, 246, 255, .96);
        }

        .ic-badge-hold {
            color: #be123c;
            background: rgba(255, 241, 242, .96);
        }

        .ic-badge-private {
            color: #fff;
            background: rgba(15, 23, 42, .78);
            border-color: rgba(255, 255, 255, .16);
        }

        .ic-price {
            color: var(--ic-teal);
            background: rgba(255, 255, 255, .95);
        }

        .ic-price::before {
            display: none;
        }

        .ic-card-body {
            display: flex;
            flex: 1;
            flex-direction: column;
            padding: 18px 20px 0;
        }

        .ic-card-title {
            margin: 0;
            font-size: 1.12rem;
            font-weight: 600;
            line-height: 1.35;
        }

        .ic-card-title a {
            display: -webkit-box;
            min-height: 2.7em;
            overflow: hidden;
            color: var(--ic-ink);
            text-overflow: ellipsis;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        .ic-card-title a:hover {
            color: var(--ic-teal);
        }

        .ic-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-top: 9px;
            color: var(--ic-muted);
            font-size: .82rem;
        }

        .ic-rating {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: #8a5a00;
            font-weight: 600;
        }

        .ic-rating svg {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
            fill: #f5a623;
        }

        .ic-review-count {
            color: var(--ic-muted);
            font-weight: 400;
        }

        .ic-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin: 16px 0 18px;
            padding: 14px 0;
            border-top: 1px solid var(--ic-line);
            border-bottom: 1px solid var(--ic-line);
        }

        .ic-stat {
            display: flex;
            min-width: 0;
            flex-direction: column;
            gap: 4px;
        }

        .ic-stat + .ic-stat {
            padding-left: 12px;
            border-left: 1px solid var(--ic-line);
        }

        .ic-stat-label {
            display: flex;
            align-items: center;
            gap: 6px;
            overflow: hidden;
            color: var(--ic-muted);
            font-size: .72rem;
            font-weight: 500;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .ic-stat-label svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
            color: var(--ic-teal);
        }

        .ic-stat-value {
            color: var(--ic-ink);
            font-size: 1rem;
            font-variant-numeric: tabular-nums;
            font-weight: 600;
        }

        .ic-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: auto;
            padding: 0 20px 20px;
        }

        .ic-btn {
            display: inline-flex;
            flex: 1 1 auto;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 44px;
            padding: 0 13px;
            border: 1px solid var(--ic-line);
            border-radius: 10px;
            color: var(--ic-teal);
            background: #fff;
            font-size: .82rem;
            font-weight: 600;
            line-height: 1.2;
            transition: color .18s ease, background .18s ease, border-color .18s ease, transform .18s ease;
        }

        .ic-btn:hover {
            border-color: rgba(2, 74, 106, .26);
            color: var(--ic-teal);
            background: #f3f9fb;
            transform: translateY(-1px);
        }

        .ic-btn-primary {
            border-color: var(--ic-teal);
            color: #fff;
            background: var(--ic-teal);
        }

        .ic-btn-primary:hover {
            border-color: var(--ic-teal-dark);
            color: #fff;
            background: var(--ic-teal-dark);
        }

        .ic-btn svg {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
        }

        .ic-empty {
            grid-column: 1 / -1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 58px 24px;
            border: 1px dashed #cbd5e1;
            border-radius: 18px;
            background: rgba(255, 255, 255, .78);
            text-align: center;
        }

        .ic-empty img {
            width: 150px;
            max-width: 100%;
            height: auto;
            margin-bottom: 18px;
            opacity: .9;
        }

        .ic-empty h2 {
            margin: 0 0 7px;
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--ic-ink);
        }

        .ic-empty p {
            max-width: 420px;
            margin: 0 0 20px;
            color: var(--ic-muted);
            font-size: .92rem;
            line-height: 1.6;
        }

        .ic-pagination {
            margin-top: 28px;
        }

        .ic-pagination .pagination {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 8px;
            margin: 0;
        }

        .ic-pagination .page-link {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 40px;
            height: 40px;
            padding: 0 10px;
            border: 1px solid var(--ic-line);
            border-radius: 10px;
            color: var(--ic-teal);
            background: #fff;
            font-size: .84rem;
            font-weight: 600;
        }

        .ic-pagination .page-item.active .page-link {
            border-color: var(--ic-teal);
            color: #fff;
            background: var(--ic-teal);
        }

        .ic-pagination .page-link:hover {
            border-color: rgba(2, 74, 106, .28);
            color: var(--ic-teal);
            background: #f3f9fb;
        }

        .ic-page a:focus-visible,
        .ic-page button:focus-visible {
            outline: 3px solid rgba(137, 189, 64, .75);
            outline-offset: 3px;
        }

        @media (max-width: 991.98px) {
            .ic-grid {
                grid-template-columns: 1fr;
            }

            .ic-hero {
                align-items: flex-start;
                flex-direction: column;
            }

            .ic-hero-actions {
                width: 100%;
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
            }
        }

        @media (max-width: 575.98px) {
            .ic-page {
                padding: 18px 14px 36px;
            }

            .ic-hero {
                padding: 22px 20px;
                border-radius: 16px;
            }

            .ic-hero-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .ic-total-pill {
                align-self: flex-start;
            }

            .ic-create-btn {
                width: 100%;
            }

            .ic-card-body {
                padding: 16px 16px 0;
            }

            .ic-stats {
                gap: 6px;
            }

            .ic-stat + .ic-stat {
                padding-left: 8px;
            }

            .ic-stat-label {
                gap: 4px;
                font-size: .68rem;
            }

            .ic-stat-value {
                font-size: .95rem;
            }

            .ic-actions {
                padding: 0 16px 16px;
            }

            .ic-btn {
                flex: 1 1 100%;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .ic-card,
            .ic-cover img,
            .ic-btn,
            .ic-create-btn {
                transition: none;
            }

            .ic-card:hover,
            .ic-btn:hover,
            .ic-create-btn:hover {
                transform: none;
            }

            .ic-card:hover .ic-cover img {
                transform: none;
            }
        }
    </style>
@endpush

@section('content3')
    @php
        $statusMap = [
            1 => ['label' => __('Published'), 'class' => 'ic-badge-published'],
            2 => ['label' => __('Waiting for Review'), 'class' => 'ic-badge-pending'],
            3 => ['label' => __('Hold'), 'class' => 'ic-badge-hold'],
            4 => ['label' => __('Draft'), 'class' => 'ic-badge-draft'],
            6 => ['label' => __('Upcoming Pending'), 'class' => 'ic-badge-pending'],
            7 => ['label' => __('Upcoming'), 'class' => 'ic-badge-published'],
        ];
    @endphp

    <div class="ic-page">
        <div class="ic-shell">
            <header class="ic-hero">
                <div class="ic-hero-content">
                    <span class="ic-eyebrow">{{ __('Instructor Workspace') }}</span>
                    <h1>{{ __(@$title ?: 'My Courses') }}</h1>
                    <p>{{ __('Manage your courses, content, quizzes, and resources in one place.') }}</p>
                </div>

                <div class="ic-hero-actions">
                    <span class="ic-total-pill">
                        <strong>{{ (int) $number_of_course }}</strong>
                        {{ \Illuminate\Support\Str::plural('course', (int) $number_of_course) }}
                    </span>

                    <a class="ic-create-btn" href="{{ route('instructor.course.create') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <path d="M12 5v14M5 12h14"/>
                        </svg>
                        {{ __('Create Course') }}
                    </a>
                </div>
            </header>

            <div class="ic-grid">
                @forelse($courses as $course)
                    @php
                        $status = $statusMap[$course->status] ?? ['label' => __('Pending'), 'class' => 'ic-badge-pending'];
                        $courseUrl = route('instructor-course-details', ['slug' => $course->slug, 'iframe' => 'true']);
                    @endphp

                    <article class="ic-card">
                        <div class="ic-cover">
                            <a href="{{ $courseUrl }}" aria-label="{{ __('View') }} {{ $course->title }}">
                                <img src="{{ getImageFile($course->image_path) }}"
                                     alt="{{ $course->title }}"
                                     loading="lazy"
                                     decoding="async">
                            </a>

                            <div class="ic-badges">
                                <div class="ic-badge-group">
                                    <span class="ic-badge {{ $status['class'] }}">{{ $status['label'] }}</span>
                                    @if($course->private_mode)
                                        <span class="ic-badge ic-badge-private">{{ __('Private') }}</span>
                                    @endif
                                </div>

                                @if($course->learner_accessibility == 'paid')
                                    <span class="ic-badge ic-price">
                                        @if(get_currency_placement() == 'after')
                                            {{ number_format((float) $course->price, 2) }} {{ get_currency_symbol() }}
                                        @else
                                            {{ get_currency_symbol() }} {{ number_format((float) $course->price, 2) }}
                                        @endif
                                    </span>
                                @elseif($course->learner_accessibility == 'free')
                                    <span class="ic-badge ic-price">{{ __('Free') }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="ic-card-body">
                            <h2 class="ic-card-title">
                                <a href="{{ $courseUrl }}" title="{{ $course->title }}">{{ $course->title }}</a>
                            </h2>

                            <div class="ic-meta">
                                <span class="ic-rating" aria-label="{{ __('Rating') }} {{ number_format($course->average_rating, 1) }} {{ __('out of 5') }}">
                                    <svg viewBox="0 0 20 20" aria-hidden="true" focusable="false">
                                        <path d="M10 1.5l2.6 5.3 5.9.9-4.2 4.1 1 5.8-5.3-2.8-5.3 2.8 1-5.8L1.5 7.7l5.9-.9L10 1.5z"/>
                                    </svg>
                                    {{ number_format($course->average_rating, 1) }}
                                </span>
                                <span class="ic-review-count">({{ $course->reviews->count() }} {{ \Illuminate\Support\Str::plural('review', $course->reviews->count()) }})</span>
                            </div>

                            <div class="ic-stats">
                                <div class="ic-stat">
                                    <span class="ic-stat-label">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                            <rect x="3" y="4" width="18" height="14" rx="2"/>
                                            <path d="M8 21h8M12 18v3"/>
                                        </svg>
                                        {{ __('Lectures') }}
                                    </span>
                                    <span class="ic-stat-value">{{ $course->lectures->count() }}</span>
                                </div>

                                <div class="ic-stat">
                                    <span class="ic-stat-label">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                            <path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z"/>
                                        </svg>
                                        {{ __('Resources') }}
                                    </span>
                                    <span class="ic-stat-value">{{ $course->resources->count() }}</span>
                                </div>

                                <div class="ic-stat">
                                    <span class="ic-stat-label">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                            <circle cx="9" cy="7" r="3"/>
                                            <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                                        </svg>
                                        {{ __('Enrolled') }}
                                    </span>
                                    <span class="ic-stat-value">{{ courseStudents($course->id) }}</span>
                                </div>
                            </div>
                        </div>

                        @if (is_null($course->organization))
                            <div class="ic-actions">
                                <a class="ic-btn ic-btn-primary" href="{{ route('resource.index', [$course->uuid]) }}"
                                   target="_blank" rel="noopener">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                        <path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z"/>
                                    </svg>
                                    {{ __('Resources') }}
                                </a>

                                @if ($course->course_type != 3)
                                    <a class="ic-btn" href="{{ route('exam.index', [$course->uuid]) }}">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                            <circle cx="12" cy="12" r="9"/>
                                            <path d="M9.1 9a3 3 0 1 1 5.3 1.9c-.8.8-1.4 1.3-1.4 2.6"/>
                                            <path d="M12 17h.01"/>
                                        </svg>
                                        {{ __('Quiz') }}
                                    </a>

                                    <a class="ic-btn" href="{{ route('assignment.index', [$course->uuid]) }}">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                            <rect x="8" y="3" width="8" height="4" rx="1"/>
                                            <path d="M16 5h2a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h2"/>
                                            <path d="M8 11h8M8 15h6"/>
                                        </svg>
                                        {{ __('Assignment') }}
                                    </a>
                                @endif
                            </div>
                        @endif
                    </article>
                @empty
                    <div class="ic-empty">
                        <img src="{{ asset('frontend/assets/img/empty-data-img.png') }}" alt="" loading="lazy">
                        <h2>{{ __('No courses yet') }}</h2>
                        <p>{{ __('Create your first course to start adding lessons, quizzes, and resources.') }}</p>
                        <a class="ic-create-btn" href="{{ route('instructor.course.create') }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                <path d="M12 5v14M5 12h14"/>
                            </svg>
                            {{ __('Create Course') }}
                        </a>
                    </div>
                @endforelse
            </div>

            @if($courses->hasPages())
                <div class="ic-pagination">
                    {{ $courses->links('frontend.paginate.paginate') }}
                </div>
            @endif
        </div>
    </div>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var links = document.querySelectorAll('.ic-page a');

        links.forEach(function (link) {
            link.addEventListener('contextmenu', function (event) {
                event.preventDefault();
            });
        });
    });
</script>
