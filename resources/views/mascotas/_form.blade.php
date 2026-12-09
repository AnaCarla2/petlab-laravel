@csrf

<label>Nombre</label>
<input type="text" name="nombre" value="{{ old('nombre', $mascota->nombre ?? '') }}">
@error('nombre') <span class="error">{{ $message }}</span> @enderror

<label>Especie</label>
<input type="text" name="especie" value="{{ old('especie', $mascota->especie ?? '') }}">
@error('especie') <span class="error">{{ $message }}</span> @enderror

<label>Raza</label>
<input type="text" name="raza" value="{{ old('raza', $mascota->raza ?? '') }}">

<label>Sexo</label>
<select name="sexo">
    @foreach (['Macho', 'Hembra'] as $opcion)
        <option value="{{ $opcion }}" @selected(old('sexo', $mascota->sexo ?? '') == $opcion)>{{ $opcion }}</option>
    @endforeach
</select>

<label>Fecha de nacimiento</label>
<input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', $mascota->fecha_nacimiento ?? '') }}">

<label>Dueño</label>
<select name="id_usuario">
    @foreach ($usuarios as $usuario)
        <option value="{{ $usuario->id }}" @selected(old('id_usuario', $mascota->id_usuario ?? '') == $usuario->id)>{{ $usuario->name }}</option>
    @endforeach
</select>

<br><br>
<button class="btn">Guardar</button>
<a href="{{ route('mascotas.index') }}" class="btn btn-rojo">Cancelar</a>