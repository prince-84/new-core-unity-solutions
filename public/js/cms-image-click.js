// Click the preview image itself to replace it.
// Single-file fields reject a second file while the old one is still
// there, so: click remove first, then open the file picker.
// The cross/remove button itself is never intercepted.
document.addEventListener('click', function (e) {
    if (e.target.closest('.filepond--action-remove-item, .filepond--action-revert-item-processing, button')) return;
    var item = e.target.closest('.filepond--item');
    if (!item) return;
    var root = item.closest('.filepond--root');
    if (!root) return;
    var input = root.querySelector('input[type="file"]');
    if (!input) return;
    e.preventDefault();
    e.stopPropagation();
    var remove = item.querySelector('.filepond--action-remove-item');
    if (remove) {
        remove.click();
        setTimeout(function () { input.click(); }, 350);
    } else {
        input.click();
    }
}, true);
