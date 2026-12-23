<select name="societe" class="form-select w-auto" aria-label="Société">
    <option value="">Toutes les sociétés</option>
    @foreach (\App\Models\Societe::orderBy('id')->get() as $s)
        <option value="{{ $s->id }}" @selected(request('societe') == $s->id)>{{ $s->nom }}</option>
    @endforeach
</select>
