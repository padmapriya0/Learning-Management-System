@php
$options = json_decode($question->options, true) ?? [];
$answers = json_decode($question->answer, true) ?? [];
@endphp

<div id="options-container">

    @foreach($options as $index => $option)
    <div class="option-item mb-2">

        <div class="option-editor form-control"
            contenteditable="true"
            style="min-height:80px">
            {!! $option !!}
        </div>

        <input type="hidden"
            name="options[]"
            class="option-hidden"
            value="{{ $option }}">
    </div>
    @endforeach

</div>

<button type="button" onclick="addOption()">
    Add Option
</button>

<div class="row mt-3">
    <div class="col-sm-12">
        <div class="mb-3">

            <label class="form-label ol-form-label">
                {{ get_phrase('Answer') }}
                <span class="text-danger">*</span>
            </label>

            <select class="form-control ol-select2"
                name="answer[]"
                id="answer-select2"
                multiple>

                @foreach($options as $index => $option)

                @php
                $label = 'Option '.($index + 1);

                if(strpos($option, '<img') !==false){
                    $label .=' [Image]' ;
                    }else{
                    $plainText=trim(strip_tags($option));

                    if($plainText){
                    $label .=' - ' .substr($plainText,0,30);
                    }
                    }
                    @endphp

                    <option value="{{ $index }}"
                    {{ in_array((string)$index,array_map('strval',$answers)) ? 'selected' : '' }}>
                    {{ $label }}
                    </option>

                    @endforeach

            </select>

            <small>
                {{ get_phrase('You can select multiple answers.') }}
            </small>

        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-12">
        <div class="mb-3">

            <label class="form-label ol-form-label">
                {{ get_phrase('Explanation') }}
            </label>

            <textarea
                name="explanation"
                id="explanation-editor"
                class="form-control text_editor">{!! $question->explanation !!}</textarea>

        </div>
    </div>
</div>

<script>
    $(document).ready(function() {

        updateAnswerDropdown();

        if ($.fn.summernote) {

            $('#explanation-editor').summernote({
                height: 250
            });

        }
    });

    $(document).on('paste', '.option-editor', function(e) {

        const editor = this;
        const items = e.originalEvent.clipboardData.items;

        for (let i = 0; i < items.length; i++) {

            if (items[i].type.indexOf('image') !== -1) {

                const file = items[i].getAsFile();
                const reader = new FileReader();

                reader.onload = function(event) {

                    document.execCommand(
                        'insertHTML',
                        false,
                        `<img src="${event.target.result}" style="max-width:150px;">`
                    );

                    syncEditor(editor);
                }

                reader.readAsDataURL(file);
                e.preventDefault();
            }
        }
    });

    $(document).on('keyup blur', '.option-editor', function() {
        syncEditor(this);
    });

    function syncEditor(editor) {

        $(editor)
            .siblings('.option-hidden')
            .val(editor.innerHTML);

        updateAnswerDropdown();
    }

    function updateAnswerDropdown() {

        let answerSelect = document.getElementById('answer-select2');

        let selectedValues = $(answerSelect).val() || [];

        answerSelect.innerHTML = '';

        $('.option-editor').each(function(index) {

            let label = 'Option ' + (index + 1);

            if ($(this).find('img').length > 0) {

                label += ' [Image]';

            } else {

                let text = $(this).text().trim();

                if (text) {
                    label += ' - ' + text.substring(0, 30);
                }
            }

            let option = document.createElement('option');

            option.value = index;
            option.text = label;

            if (selectedValues.includes(index.toString())) {
                option.selected = true;
            }

            answerSelect.appendChild(option);
        });

        $('#answer-select2').trigger('change');
    }

    function addOption() {

        $('#options-container').append(`
        <div class="option-item mb-2">

            <div class="option-editor form-control"
                 contenteditable="true"
                 style="min-height:80px">
            </div>

            <input type="hidden"
                   name="options[]"
                   class="option-hidden">

        </div>
    `);

        updateAnswerDropdown();
    }
</script>