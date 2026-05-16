$(function () {
    CKEDITOR.replaceClass = 'ckeditor';
    CKEDITOR.config.extraAllowedContent = 'a span';
    CKEDITOR.config.enterMode = CKEDITOR.ENTER_P;
    CKEDITOR.config.shiftEnterMode = CKEDITOR.ENTER_P;
    CKEDITOR.dtd.$removeEmpty.span = false;
    CKEDITOR.dtd.$removeEmpty.i = false;
    CKEDITOR.config.allowedContent = true;
    CKEDITOR.config.extraPlugins = 'youtube, html5video, templates';
    CKEDITOR.config.language = 'ru';
    CKEDITOR.config.filebrowserBrowseUrl = $('#filemanager-cke-url').val();
    CKEDITOR.config.toolbarGroups = [
        { name: 'document', groups: [ 'mode', 'document', 'doctools' ] },
        { name: 'clipboard', groups: [ 'clipboard', 'undo' ] },
        { name: 'editing', groups: [ 'find', 'selection', 'spellchecker', 'editing' ] },
        { name: 'forms', groups: [ 'forms' ] },
        '/',
        { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
        { name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi', 'paragraph' ] },
        { name: 'links', groups: [ 'links' ] },
        { name: 'insert', groups: [ 'insert' ] },
        { name: 'styles', groups: [ 'styles' ] },
        { name: 'colors', groups: [ 'colors' ] },
        { name: 'tools', groups: [ 'tools' ] },
        { name: 'others', groups: [ 'others' ] },
        { name: 'about', groups: [ 'about' ] }
    ];

    CKEDITOR.config.removeButtons = 'Styles,Font,FontSize,Form,Checkbox,Radio,TextField,Textarea,Select,Button,ImageButton,HiddenField,Flash,Smiley';
    CKEDITOR.config.contentsCss = [ CKEDITOR.getUrl( 'contents.css' ), '/assets/site/common.css' ];
    CKEDITOR.config.templates = 'my_templates';
    CKEDITOR.config.templates_replaceContent = false;
    CKEDITOR.addTemplates('my_templates', {
        imagesPath: CKEDITOR.getUrl(CKEDITOR.plugins.getPath('templates') + 'templates/images/'), templates: [
            {
                title: 'Заголовок',
                // image: 'template1.gif',
                // description: 'One main image with a title and text that surround the image.',
                html: '<h2 class="h2 text-center mb-12 mb-26_sm">Заголовок</h2><p></p>',
            },
            {
                title: 'Подзаголовок',
                html: '<p class="p p_large text-center mb-19 mb-29_sm">Подзаголовок</p><p></p>',
            },
        ],
    })
});
