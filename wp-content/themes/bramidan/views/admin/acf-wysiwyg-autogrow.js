(function ($) {
  // Target specific field key, bind auto grow
  var TARGET_FIELD_KEYS = ['field_xxxxxxxx'];

  function debounce(callback, delay) {
    var timeoutId;

    return function () {
      clearTimeout(timeoutId);
      timeoutId = setTimeout(callback, delay);
    };
  }

  function resizeEditor(editor) {
    var isEditorHidden =
      editor && typeof editor.isHidden === 'function' ? editor.isHidden() : false;

    if (!editor || !editor.getBody || isEditorHidden) {
      return;
    }

    var body = editor.getBody();
    if (!body) {
      return;
    }

    var minimumHeight = 260;
    var bodyHeight = body.scrollHeight || 0;
    var targetHeight = Math.max(minimumHeight, bodyHeight + 20);

    editor.theme.resizeTo(null, targetHeight);
  }

  function bindAutoGrow(editor) {
    if (!editor) {
      return;
    }

    var debouncedResize = debounce(function () {
      resizeEditor(editor);
    }, 80);

    editor.on('init', debouncedResize);
    editor.on('keyup', debouncedResize);
    editor.on('change', debouncedResize);
    editor.on('SetContent', debouncedResize);
    editor.on('NodeChange', debouncedResize);
    editor.on('Undo', debouncedResize);
    editor.on('Redo', debouncedResize);

    setTimeout(function () {
      resizeEditor(editor);
    }, 0);
  }

  if (typeof acf !== 'undefined') {
    acf.addAction('wysiwyg_tinymce_init', function (editor, editorId, mceInit, field) {
      if (!field || TARGET_FIELD_KEYS.indexOf(field.get('key')) === -1) {
        return;
      }
      bindAutoGrow(editor);
    });
  }
})(jQuery);
