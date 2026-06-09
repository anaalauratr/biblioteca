@extends('leiaute')

@section('titulo')
    Cria novo telefone<br>
    <a class="btn btn-dark" href="{{ route('telefone.index') }}">Voltar</a>
@endsection

@section('conteudo')
    <form action="{{ route('telefone.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="descricao" class="form-label">Descicao</label>
            <input type="text" class="form-control" id="descricao" name="descricao" required>
        </div>
        <div class="mb-3">
            <label for="numero" class="form-label">Numero de telefone</label>
            <input type="text" class="form-control" id="numero" name="numero" required>
        </div>
        <div class="mb-3">
              <select name="aluno_id" class="form-control" required>
    <option value="">Selecione um aluno</option>

    @foreach($alunos as $aluno)
        <option value="{{ $aluno->id }}">
            {{ $aluno->nome }}
        </option>
    @endforeach
</select>
        </div>
        <button type="submit" class="btn btn-primary">Criar telefone</button>
    </form>
@endsection