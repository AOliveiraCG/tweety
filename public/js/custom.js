(function () {
    var avatarInput = document.getElementById('avatar');
    var avatarPreview = document.querySelector('.update-field-user-avatar');
    var removeAvatarButton = document.querySelector('.remove-selected-avatar');
    var avatarPreviewUrl = null;

    if (!avatarInput || !avatarPreview || !removeAvatarButton) {
        return;
    }

    var originalAvatarSrc = avatarPreview.src;

    avatarInput.addEventListener('change', function () {
        var file = this.files && this.files[0];

        if (!file || !file.type.startsWith('image/')) {
            return;
        }

        var nextPreviewUrl = URL.createObjectURL(file);
        avatarPreview.src = nextPreviewUrl;

        if (avatarPreviewUrl) {
            URL.revokeObjectURL(avatarPreviewUrl);
        }

        avatarPreviewUrl = nextPreviewUrl;
        removeAvatarButton.hidden = false;
    });

    removeAvatarButton.addEventListener('click', function () {
        avatarInput.value = '';
        avatarPreview.src = originalAvatarSrc;
        removeAvatarButton.hidden = true;

        if (avatarPreviewUrl) {
            URL.revokeObjectURL(avatarPreviewUrl);
            avatarPreviewUrl = null;
        }
    });
})();