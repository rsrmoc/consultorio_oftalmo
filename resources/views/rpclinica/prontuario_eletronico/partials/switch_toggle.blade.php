<label class="prontuario-switch-row">
    <button type="button" role="switch"
        :aria-checked="({{ $model }}) ? 'true' : 'false'"
        :data-state="({{ $model }}) ? 'checked' : 'unchecked'"
        data-slot="switch"
        class="prontuario-switch"
        @click="{{ $model }} = !{{ $model }}; {{ $onClick ?? '' }}">
        <span class="prontuario-switch-thumb" data-slot="switch-thumb"></span>
    </button>
    <span>{{ $label }}</span>
</label>
