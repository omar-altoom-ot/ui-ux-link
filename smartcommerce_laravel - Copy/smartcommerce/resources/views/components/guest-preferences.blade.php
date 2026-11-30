<details class="account-menu guest-preferences">
    <summary class="icon-link">
        @include('components.icon', ['name' => 'settings', 'size' => 20])
        <span class="sr-only">Language and appearance</span>
    </summary>
    <div class="account-dropdown">
        @include('components.site-preferences')
    </div>
</details>
