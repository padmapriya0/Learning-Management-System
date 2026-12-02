<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use League\CommonMark\CommonMarkConverter;

use App\Models\Category;
use App\Models\FileUploader;
use App\Models\Setting;

class OpenAiController extends Controller
{
    function settings()
    {
        return view('admin.open_ai.settings');
    }

    function settings_update(Request $request)
    {
        $validated = $request->validate([
            'open_ai_model' => 'in:gpt-5.3,gpt-5.2,gpt-4.1',
            'open_ai_max_token' => 'required|numeric|min:0',
            'open_ai_secret_key' => 'required|max:255',
        ]);

        foreach ($request->all() as $type => $value) {
            if (Setting::where('type', $type)->count() == 0) {
                Setting::where('type', $type)->insert(['type' => $type, 'description' => $value]);
            } else {
                Setting::where('type', $type)->update(['description' => $value]);
            }
        }

        return redirect(route('admin.open.ai.settings'))->with('success', get_phrase('Open ai settings changed successfully'));
    }

   function generate(Request $request)
    {
        if ($request->service_type == 'Course thumbnail') {
            $prompt = "We have run an online LMS system. Please generate course thumbnails for me.\nCourse topic: " . $request->ai_keywords;
            return $this->curl_call_to_generate_image_openai($prompt);
        } else {
            $prompt = "Topic: " . $request->ai_keywords . "\n";
            $prompt .= "Type: " . $request->service_type . "\n";
            $prompt .= "Language: " . $request->language . "\n";

            // Updated Instructions with NEP 2020/2026 mandates
            $instructions = "You are a professional educational assistant specialized in the Indian National Education Policy (NEP 2020) framework for the 2026 syllabus.
            
            Strict Guidelines:
            1. All answers must strictly follow the NEP 2020 pedagogical structure (5+3+3+4).
            2. Focus on competency-based learning, critical thinking, and conceptual clarity rather than rote memorization.
            3. Format your response exactly like a textbook derivation:
               - Use <h2> or <h3> for the main title.
               - Use numbered lists (<ol><li>) for each step.
               - Inside each step, use a bold title followed by a brief one-line explanation.
               - Center or indent mathematical logic.
            4. Formatting: Use <sup> for powers and <sub> for subscripts. 
            5. IMPORTANT: DO NOT use LaTeX ($ or $$) or carets (^).
            6. Ensure the final result is clearly stated and aligned with the 2026 academic standards.";

            return $this->curl_call_to_generate_text_by_openai($instructions, $prompt);
        }
    }

    function curl_call_to_generate_image_openai($prompt)
    {
        $open_ai_secret_key = get_settings('open_ai_secret_key');

        $curlopt_post = ['prompt' => $prompt, 'model' => 'dall-e-3', 'size' => '1024x1024', 'n' => 1];
        $curlopt_post_url = 'https://api.openai.com/v1/images/generations';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $curlopt_post_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $open_ai_secret_key,
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($curlopt_post));

        $response = curl_exec($ch);

        curl_close($ch);

        $response_arr = json_decode($response, true);
        if (array_key_exists('error', $response_arr)) {
            return 'Error: ' . $response_arr['error']['message'];
        } else {
            return json_encode($response_arr['data']);
        }
    }

   function curl_call_to_generate_text_by_openai($instructions, $prompt)
{
    $open_ai_secret_key = get_settings('open_ai_secret_key');
    $open_ai_model = get_settings('open_ai_model') ?? 'gpt-5.3';

    $endpoint = "https://api.openai.com/v1/chat/completions";

   $data = array(
    "model" => $open_ai_model,
    "messages" => array(
        array(
            "role" => "system",
            "content" => $instructions
        ),
        array(
            "role" => "user",
            "content" => $prompt
        )
    ),
    "max_tokens" => 1500, // 🔥 Increase response length
    "temperature" => 0.7, // 🔥 Balanced creativity
    "top_p" => 1,
    "frequency_penalty" => 0,
    "presence_penalty" => 0
);

    $ch = curl_init($endpoint);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        "Content-Type: application/json",
        "Authorization: " . "Bearer " . $open_ai_secret_key
    ));

    $response = curl_exec($ch);
    curl_close($ch);

    if ($response) {
        $response = json_decode($response, true);

        if (isset($response['error'])) {
            return json_encode($response);
        } elseif (is_array($response)) {

            $markdown = $response['choices'][0]['message']['content'] ?? '';

            // ✅ FIXED
            $converter = new CommonMarkConverter();
            $html = $converter->convert($markdown)->getContent();

            return response($html)->header('Content-Type', 'text/html');
        }
    }
}
}
