@extends('leiaute')

@section('titulo')
    Visualizar emprestimo<br>
    <a class="btn btn-dark" href="{{ route('emprestimo.index') }}">Voltar</a>
@endsection

@section('conteudo')
    <form action="{{ route('emprestimo.update', ['id' => $emprestimo->id]) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="datahora" class="form-label">Data hora</label>
            <input type="datetime-local" class="form-control" id="datahora" name="datahora" value="{{ old('datahora', $emprestimo->datahora) }}" required>
        </div>
        <div class="mb-3">
            <label for="datahora_devolucao" class="form-label">Data hora devolucao</label>
            <input type="datetime-local" class="form-control" id="datahora_devolucao" name="datahora_devolucao" value="{{ old('datahora_devolucao', $emprestimo->datahora_devolucao) }}" required>
        </div>

         <div class="mb-3">
            <label for="aluno" class="form-label">Aluno nome</label>
     <select name="aluno_id" class="form-control" required>
    <option value="">Selecione um aluno</option>

    @foreach($alunos as $aluno)
        <option value="{{ $aluno->id }}"
            @if($aluno->id == old('aluno_id', $emprestimo->aluno_id))
                selected
            @endif
        >
            {{ $aluno->nome }}
        </option>
    @endforeach
</select>
        </div>

        <div class="mb-3">
            <label for="livro" class="form-label">Livro nome</label>
     <select name="livro_id" class="form-control" required>
    <option value="">Selecione um livro/option>

    @foreach($livros as $livro)
        <option value="{{ $livro->id }}"
            @if($livro->id == old('livro_id', $emprestimo->livro_id))
                selected
            @endif
        >
            {{ $livro->nome }}
        </option>
    @endforeach
</select>
        </div>
        <button type="submit" class="btn btn-primary">Atualiza emprestimo</button>
    </form>
@endsection