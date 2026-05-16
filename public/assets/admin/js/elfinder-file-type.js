var input = '';

$('.js-open-elfinder').on('click', function () {
    input = $(this).closest('.input-group').find('input');
    const url = $('#elfinder-modal-url').val();
    window.open(url, 'Файлы',
        'status=0, toolbar=0, location=0, menubar=0, directories=0, ' +
        'resizable=1, scrollbars=0, width=800, height=600'
    );
});

$('.js-elfinder-file-clear').on('click', function () {
    input = $(this).closest('.input-group').find('input');
    input.val('');
});

function setFilePathValue(file)
{
    input.val(file);
}
