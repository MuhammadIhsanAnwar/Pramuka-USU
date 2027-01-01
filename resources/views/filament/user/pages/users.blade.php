<div class="user-users-page">
    <style>
        .user-users-page {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .user-users-page > .fi-header-heading {
            margin: 0;
        }
    </style>

    <h1 class="fi-header-heading">Pengguna</h1>

    {{ $this->table }}
</div>
