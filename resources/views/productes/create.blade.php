{{-- PLANTILLA DE FORMULARI: crear o editar --}}
{{-- Per editar: canvia l'action i posa el valor actual a old('camp', $element->camp) --}}
@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">Nou producte</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('productes.store') }}" class="card card-body">
        @csrf

        <div class="mb-3">
            <label class="form-label">SKU</label>
            <input type="text" name="sku" class="form-control" value="{{ old('sku') }}" maxlength="12" required>
            @error('sku') <span>{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ old('nom') }}" maxlength="100" required>
            @error('nom') <span>{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Plataforma</label>
            <select name="plataforma" class="form-select" required>
                <option value="">-- Selecciona una plataforma --</option>
                @foreach ($plataformes as $plataforma)
                    <option value="{{ $plataforma->value }}" @selected(old('plataforma') == $plataforma->value)>
                        {{ $plataforma->value }}
                    </option>
                @endforeach
            </select>
            @error('plataforma') <span>{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Categoria</label>
            <select name="categoria_id" class="form-select" required>
                <option value="">-- Selecciona una categoria --</option>
                @foreach ($categories as $categoria)
                    <option value="{{ $categoria->id }}" @selected(old('categoria_id') == $categoria->id)>
                        {{ $categoria->nom }}
                    </option>
                @endforeach
            </select>
            @error('categoria_id') <span>{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Preu de venda</label>
            <input type="number" name="preu_venda" class="form-control" value="{{ old('preu_venda') }}" step="0.01" min="0" required>
            @error('preu_venda') <span>{{ $message }}</span> @enderror
        </div>

        <div>
            <button type="submit" class="btn btn-success">Desar</button>
            <a href="{{ route('productes.index') }}" class="btn btn-outline-secondary">Cancel·lar</a>
        </div>
    </form>
@endsection
