// Posts each password field as the hex of its UTF-8 bytes under <name>_hex
// and leaves <name> out of the request. The host's firewall refuses some
// generated passwords as attack patterns; hex is only 0-9a-f. Not encryption.
//
// Done in the form's formdata event so the field on the page is untouched:
// a password manager still sees the password as typed, under its own name.
// PHP reads it with Input\PasswordField::read().
(function () {
    'use strict';
    if (typeof TextEncoder === 'undefined' || typeof FormDataEvent === 'undefined') {
        return;
    }
    document.addEventListener('formdata', function (event) {
        var form = event.target;
        var fields = form.querySelectorAll('input[data-send-as-hex][name]');
        fields.forEach(function (field) {
            if (!event.formData.has(field.name)) {
                return;
            }
            var bytes = new TextEncoder().encode(String(event.formData.get(field.name)));
            var hex = Array.prototype.map.call(bytes, function (b) {
                return b.toString(16).padStart(2, '0');
            }).join('');
            event.formData.set(field.name + '_hex', hex);
            event.formData.delete(field.name);
        });
    });
}());
