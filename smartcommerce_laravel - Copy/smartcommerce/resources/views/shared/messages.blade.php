@if(session('success'))
    <div class="alert alert-success" role="status" data-alert>
        <span class="alert-icon">@include('components.icon', ['name' => 'check', 'size' => 18])</span>
        <div>{{ session('success') }}</div>
        <button type="button" class="alert-close" data-alert-close aria-label="Dismiss">@include('components.icon', ['name' => 'close', 'size' => 16])</button>
    </div>
@endif

@if(session('status'))
    <div class="alert alert-info" role="status" data-alert>
        <span class="alert-icon">@include('components.icon', ['name' => 'info', 'size' => 18])</span>
        <div>{{ session('status') }}</div>
        <button type="button" class="alert-close" data-alert-close aria-label="Dismiss">@include('components.icon', ['name' => 'close', 'size' => 16])</button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-error" role="alert" data-alert>
        <span class="alert-icon">@include('components.icon', ['name' => 'alert', 'size' => 18])</span>
        <div>
            <strong>Please check the following:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="alert-close" data-alert-close aria-label="Dismiss">@include('components.icon', ['name' => 'close', 'size' => 16])</button>
    </div>
@endif
