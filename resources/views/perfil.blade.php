<x-layout :id="$id">
    <h1>Perfil</h1>
    <p> 
        @isset($id)
            Perfil del usuario {{ $id }}
        @else
            Mi perfil 
        @endisset
    </p>

    <p>Nombre: {{ $usuarioActual->name }}</p>
    
    @if ($usuarioActual !== null)
        <h3 class="font-semibold">{{ $usuarioActual->name }}</h3>    

        <ul>
            @forelse ($usuarioActual->modulosMatriculados as $modulo)
                <li>{{ $modulo->nombre }}</li>
            @empty
                <li>Todavía no tiene módulos matriculados.</li>
            @endforelse
        </ul>
    @endif
</x-layout>
