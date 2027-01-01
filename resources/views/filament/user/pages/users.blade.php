<div class="user-users-page">
    <style>
        .user-users-page {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
            padding-block: 0.75rem;
        }

        .user-users-page > .fi-header-heading {
            margin: 0;
            padding-block: 0.25rem;
            line-height: 1.3;
        }
    </style>

    <h1 class="fi-header-heading">Pengguna</h1>

    {{ $this->table }}
</div>
