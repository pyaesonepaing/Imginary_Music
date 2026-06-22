<div id="app-alert-container">

    @if(session('success'))
        <div class="app-alert app-alert--success">
            <span>✔ {{ session('success') }}</span>
            <button onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    @if(session('error'))
        <div class="app-alert app-alert--error">
            <span>✖ {{ session('error') }}</span>
            <button onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    @if($errors->any())
        <div class="app-alert app-alert--error">
            <span>
                @foreach($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </span>
            <button onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

</div>