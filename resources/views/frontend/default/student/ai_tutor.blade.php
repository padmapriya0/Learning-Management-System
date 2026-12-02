@extends('layouts.default')

@section('content')

<div class="container mt-5">
    <h3>🤖 AI Tutor</h3>

    <input type="text" id="ai_keyword" class="form-control mt-3" placeholder="Ask anything">

    <button class="btn btn-primary mt-3" onclick="generateAI()">Ask AI</button>

    <div id="ai_result" class="mt-4"></div>
</div>

<script>
    function generateAI() {

        let keyword = document.getElementById("ai_keyword").value

        fetch("{{ route('student.ai.generate') }}", {

                method: "POST",

                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },

                body: JSON.stringify({
                    keyword: keyword,
                    language: "English"
                })

            })
            .then(res => res.text())
            .then(data => {
                document.getElementById("ai_result").innerHTML = data
            })

    }
</script>

@endsection