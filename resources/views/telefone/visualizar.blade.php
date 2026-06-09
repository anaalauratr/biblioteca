@extends('leiaute')

@section('titulo')
    Visualizar telefone<br>
    <a class="btn btn-dark" href="{{ route('telefone.index') }}">Voltar</a>
@endsection

@section('conteudo')
    <form action="{{ route('telefone.update', ['id' => $telefone->id]) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="descricao" class="form-label">Descricao</label>
            <input type="text" class="form-control" id="descricao" name="descricao" value="{{ old('descricao', $telefone->descricao) }}" required>
        </div>
        <div class="mb-3">
            <label for="numero" class="form-label">Numero</label>
            <input type="text" class="form-control" id="numero" name="numero" value="{{ old('numero', $telefone->numero) }}" required>
        </div>
         <div class="mb-3">
     <select name="aluno_id" class="form-control" required>
    <option value="">Selecione um aluno</option>

    @foreach($alunos as $aluno)
        <option value="{{ $aluno->id }}"
            @if($aluno->id == old('aluno_id', $telefone->aluno_id))
                selected
            @endif
        >
            {{ $aluno->nome }}
        </option>
    @endforeach
</select>
        </div>
        <button type="submit" class="btn btn-primary">Atualiza telefone</button>
    </form>
@endsection