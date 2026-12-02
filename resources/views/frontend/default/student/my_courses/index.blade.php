@extends('layouts.default')
@push('title', get_phrase('My courses'))
@push('meta')@endpush
@push('css')@endpush
@section('content')
<section class="my-course-content">
    <div class="profile-banner-area"></div>
    <div class="container profile-banner-area-container">
        <div class="row">
            @include('frontend.default.student.left_sidebar')

            <div class="col-lg-9 px-4">
                <h4 class="g-title">{{ get_phrase('My Courses') }}</h4>
                <div class="card mt-4 p-4">
                    <h5>🤖 AI Study Assistant</h5>

                    <input type="text"
                        id="ai_keywords"
                        class="form-control mt-3"
                        placeholder="Ask something about your course">

                    <input type="hidden" id="service_type" value="Course explanation">
                    <input type="hidden" id="language" value="English">

                    <button class="btn btn-primary mt-3"
                        onclick="generateAI()">
                        Ask AI
                    </button>

                    <div id="ai_chat" class="mt-3 p-3 border rounded"></div>
                </div>
                <div class="row mt-5">
                    @foreach ($my_courses as $course)
                    @php
                    $course_progress = progress_bar($course->course_id);
                    @endphp
                    <div class="col-lg-4 col-md-4 col-sm-6 mb-30">
                        <div class="card Ecard g-card c-card">
                            <div class="card-head">
                                <img src="{{ get_image($course->thumbnail) }}" alt="course-thumbnail">
                            </div>
                            <div class="card-body entry-details">
                                <div class="info-card mb-15">
                                    <div class="creator">
                                        <img src="{{ get_image($course->user_photo) }}" alt="author-image">
                                        <h5>{{ $course->user_name }}</h5>
                                    </div>
                                </div>
                                <div class="entry-title">
                                    <a href="{{ route('course.details', $course->slug) }}">
                                        <h3 class="w-100 ellipsis-line-2">{{ ucfirst($course->title) }}</h3>
                                    </a>
                                </div>
                                <div class="single-progress">
                                    <div class="d-flex justify-content-between align-items-center mb-10">
                                        <h5>{{ get_phrase('Progress') }}</h5>
                                        <p>{{ $course_progress }}%</p>
                                    </div>
                                    <div class="progress" role="progressbar" aria-label="Basic example" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-bar" style="width: {{ $course_progress }}%"></div>
                                    </div>
                                </div>

                                <div class="class-details pt-3">
                                    <div class="d-flex gap-3 justify-content-between">
                                        @if($course->expiry_date > 0 && $course->expiry_date < time())
                                            <div class="class-status">
                                            <span class="text-capitalize">
                                                {{ get_phrase('Expired') }}:
                                            </span>
                                    </div>
                                    <div class="class-status">
                                        <span class="badge bg-danger text-capitalize">
                                            {{ date('d M Y, H:i A', $course->expiry_date) }}
                                        </span>
                                    </div>
                                    @else
                                    @if($course->expiry_date == 0)
                                    <div class="class-status">
                                        <span class="text-capitalize">
                                            {{ get_phrase('Expiry period') }}:
                                        </span>
                                    </div>
                                    <div class="class-status">
                                        <span class="badge bg-success text-capitalize">
                                            {{ get_phrase('Lifetime Access') }}
                                        </span>
                                    </div>
                                    @else
                                    <div class="class-status">
                                        <span class="text-capitalize">
                                            {{ get_phrase('Expiration On') }}:
                                        </span>
                                    </div>
                                    <div class="class-status">
                                        <span class="badge bg-success text-capitalize">
                                            {{ date('d M Y, H:i A', $course->expiry_date) }}
                                        </span>
                                    </div>
                                    @endif
                                    @endif
                                </div>
                            </div>

                            @php
                            $watch_history = App\Models\Watch_history::where('course_id', $course->course_id)
                            ->where('student_id', auth()->user()->id)
                            ->first();

                            $lesson = App\Models\Lesson::where('course_id', $course->course_id)
                            ->orderBy('section_id', 'asc')
                            ->orderBy('sort', 'asc')
                            ->first();

                            if (!$watch_history && !$lesson) {
                            $url = route('course.player', ['slug' => $course->slug]);
                            } else {
                            if ($watch_history) {
                            $lesson_id = $watch_history->watching_lesson_id;
                            } elseif ($lesson) {
                            $lesson_id = $lesson->id;
                            }
                            $url = route('course.player', ['slug' => $course->slug, 'id' => $lesson_id]);
                            }

                            @endphp

                            @if($course->expiry_date > 0 && $course->expiry_date < time())
                                <a href="{{ route('purchase.course', ['course_id' => $course->course_id]) }}" class="eBtn learn-btn w-100 text-center mt-20 f-500">
                                {{ get_phrase('Renew') }}
                                </a>
                                @else
                                @if ($course_progress > 0 && $course_progress < 100.00)
                                    <a href="{{ $url }}" class="eBtn learn-btn w-100 text-center mt-20 f-500">
                                    {{ get_phrase('Continue') }}
                                    </a>
                                    @elseif ($course_progress == 100.00)
                                    <a href="{{ $url }}" class="eBtn learn-btn w-100 text-center mt-20 f-500">
                                        {{ get_phrase('Watch again') }}
                                    </a>
                                    @else
                                    <a href="{{ $url }}" class="eBtn learn-btn w-100 text-center mt-20 f-500">
                                        {{ get_phrase('Start Now') }}
                                    </a>
                                    @endif
                                    @endif

                        </div>
                    </div>
                </div>
                @endforeach
                @if ($my_courses->count() == 0)
                <div class="row bg-white radius-10">
                    <div class="com-md-12">
                        @include('frontend.default.empty')
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Pagination -->
    @if (count($my_courses) > 0)
    <div class="entry-pagination">
        <nav aria-label="Page navigation example">
            {{ $my_courses->links() }}
        </nav>
    </div>
    @endif
    <!-- Pagination -->
    </div>
</section>
<style>
    #ai_chat {
        height: 400px;
        overflow-y: auto;
        padding: 15px;
        background: #f4f6f9;
        border-radius: 10px;
    }

    /* Chat row */
    .chat-row {
        display: flex;
        margin-bottom: 12px;
    }

    /* Alignments */
    .chat-row.user {
        justify-content: flex-end;
    }

    .chat-row.ai {
        justify-content: flex-start;
    }

    /* Common bubble */
    .chat-bubble {
        max-width: 75%;
        padding: 12px 16px;
        border-radius: 12px;
        font-size: 14px;
        line-height: 1.6;
        word-wrap: break-word;
    }

    /* User bubble */
    .user-bubble {
        background: #007bff;
        color: #fff;
        border-bottom-right-radius: 2px;
    }

    /* AI bubble */
    .ai-bubble {
        background: #ffffff;
        color: #333;
        border-bottom-left-radius: 2px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

    /* 🔥 PERFECT CONTENT FORMATTING */
    .ai-bubble h2 {
        font-size: 18px;
        margin-bottom: 10px;
    }

    .ai-bubble h3 {
        font-size: 16px;
        margin-top: 15px;
        margin-bottom: 8px;
    }

    .ai-bubble p {
        margin-bottom: 10px;
    }

    .ai-bubble ol {
        padding-left: 20px;
    }

    .ai-bubble li {
        margin-bottom: 8px;
    }

    /* Fix weird center alignment */
    .ai-bubble * {
        text-align: left !important;
    }
</style>
<!------------ My wishlist area End  ------------>
@endsection
@push('js')
<script>
    let chatHistory = [];

    function generateAI() {
        let input = document.getElementById("ai_keywords");
        let message = input.value.trim();

        if (message === "") return;

        let chatBox = document.getElementById("ai_chat");

        // ✅ USER MESSAGE
        chatBox.innerHTML += `
        <div class="chat-row user">
            <div class="chat-bubble user-bubble">${escapeHTML(message)}</div>
        </div>
    `;

        chatHistory.push({
            role: "user",
            content: message
        });

        input.value = "";

        // ✅ CLEAN LOADING UI
        let loadingId = "loading_" + Date.now();
        chatBox.innerHTML += `
        <div class="chat-row ai" id="${loadingId}">
            <div class="chat-bubble ai-bubble">
                ⏳ Thinking...
            </div>
        </div>
    `;

        scrollToBottom();

        fetch("{{ route('student.ai.generate') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    ai_keywords: message,
                    history: chatHistory
                })
            })
            .then(res => res.text())
            .then(data => {

                // Remove loading
                document.getElementById(loadingId).remove();

                // ✅ AI RESPONSE (proper container)
                let aiHtml = `
            <div class="chat-row ai">
                <div class="chat-bubble ai-bubble">
                    ${data}
                </div>
            </div>
        `;

                chatBox.innerHTML += aiHtml;

                chatHistory.push({
                    role: "assistant",
                    content: data
                });

                scrollToBottom();
            })
            .catch(error => {
                document.getElementById(loadingId).remove();

                chatBox.innerHTML += `
            <div class="chat-row ai">
                <div class="chat-bubble ai-bubble text-danger">
                    ❌ Something went wrong
                </div>
            </div>
        `;
            });
    }

    /* ✅ Auto scroll */
    function scrollToBottom() {
        let chatBox = document.getElementById("ai_chat");
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    /* ✅ Prevent HTML injection in user message */
    function escapeHTML(str) {
        return str.replace(/[&<>"']/g, function(tag) {
            const chars = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            };
            return chars[tag] || tag;
        });
    }

    /* ✅ Press ENTER to send */
    document.getElementById("ai_keywords").addEventListener("keypress", function(e) {
        if (e.key === "Enter") {
            generateAI();
        }
    });
</script>
<!--<script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>-->

@endpush