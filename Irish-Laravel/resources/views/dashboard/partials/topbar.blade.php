<div class="topbar">
    <h1>{{ $title }}</h1>
    <div class="topbar-actions">
        <a href="{{ route('home') }}" class="profile-edit topbar-home-link">Lihat Website</a>
    </div>
    <div class="topbar-profile">
        <div>
            <span id="nama_admin">{{ $adminProfile->nama_admin }}</span>
            <small id="email_admin">{{ $adminProfile->email_admin }}</small>
        </div>
        <button type="button" id="edit-profile" class="profile-edit js-open-profile">Ubah profil</button>
    </div>
</div>
