
<div class="profile-image">
    <img
        src="<?php echo e(asset('images/profile.jpg')); ?>"
        alt="Foto Profil Samsul"
        class="my-photo"
    >
</div>

<style>
    .profile-image {
        width: 100%;
        height: 320px;
        overflow: hidden;
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.2);
    }

    .my-photo {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        transition: transform 0.5s ease;
    }

    .profile-image:hover .my-photo {
        transform: scale(1.08);
    }
</style>
<?php /**PATH C:\xampp\htdocs\samsul12\resources\views/biodata.blade.php ENDPATH**/ ?>