<div id="options-container">

    <div class="option-item mb-2">
        <div class="option-editor form-control"
            contenteditable="true"
            style="min-height:80px">
        </div>

        <input type="hidden"
            name="options[]"
            class="option-hidden">
    </div>

</div>

<button type="button"
    onclick="addOption()">
    Add Option
</button>


<div class="row">
    <div class="col-sm-12">
        <div class="mb-3">
            <label class="form-label ol-form-label">
                {{ get_phrase('Answer') }}
                <span class="text-danger ms-1">*</span>
            </label>
            <select class="form-control ol-form-control ol-select2" name="answer[]" data-toggle="select2"
                id="answer-select2" multiple>
                <option value="">{{ get_phrase('Select an option') }}</option>
            </select>
            <small>{{ get_phrase('You can select multiple answers.') }}</small>
        </div>
    </div>
</div>

@include('admin.init')

<script>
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
                        `<img src="${event.target.result}"
                          style="max-width:150px;">`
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
    }

    function updateAnswerDropdown() {

        let answerSelect = document.getElementById('answer-select2');

        let selectedValues = [];

        if ($(answerSelect).val()) {
            selectedValues = $(answerSelect).val();
        }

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

    function syncEditor(editor) {

        $(editor)
            .siblings('.option-hidden')
            .val(editor.innerHTML);

        updateAnswerDropdown();
    }


    function addOption() {

        $('#options-container').append(`
        <div class="option-item mb-2">
            <div class="option-editor form-control"
                 contenteditable="true"
                 style="min-height:80px"></div>

            <input type="hidden"
                   name="options[]"
                   class="option-hidden">
        </div>
    `);

        updateAnswerDropdown();
    }
</script>