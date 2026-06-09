@extends('leiaute')

@section('titulo')
    Cria novo emprestimo<br>
    <a class="btn btn-dark" href="{{ route('emprestimo.index') }}">Voltar</a>
@endsection

@section('conteudo')
    <form action="{{ route('emprestimo.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="datahora" class="form-label">Data hora</label>
            <input type="datetime-local" class="form-control" id="datahora" name="datahora" required>
        </div>
        <div class="mb-3">
            <label for="datahora_devolucao" class="form-label">Data hora de devolucao</label>
            <input type= "datetime-local" class="form-control" id="datahora_devolucao" name="datahora_devolucao">
        </div>
        <div class="mb-3">
            <label for="aluno" class="form-label">Aluno nome</label>
              <select name="aluno_id" class="form-control" required>
    <option value="">Selecione um aluno</option>

    @foreach($alunos as $aluno)
        <option value="{{ $aluno->id }}">
            {{ $aluno->nome }}
        </option>
    @endforeach
</select>
        </div>

         <div class="mb-3">
            <label for="livro" class="form-label">Livro nome</label>
              <select name="livro_id" class="form-control" required>
    <option value="">Selecione um livro</option>

    @foreach($livros as $livro)
        <option value="{{ $livro->id }}">
            {{ $livro->nome }}
        </option>
    @endforeach
</select>
        </div>
        <button type="submit" class="btn btn-primary">Criar emprestimo</button>
    </form>
@endsection