@extends('layouts.app')

    @section('content')
    <div class='container card'>
    <div class='card-header'>
    <h1>Crear Articulo</h1>
    </div>

    <div class='card-body'>
        <form method='POST'action="{{ route('article.store') }}">
        @csrf  

            @if ($errors->any())
                <div class='alert alert-danger'>
                        @foreach ($errors->all() as $error )
                        <li>{{ $error }}</li>
                        @endforeach
                </div>
            @endif

        <div class='mb-3'>  
            <label for="title" class='form-label'>Titulo</label>
            <input type="text" class='form-control' name='title' required>
        </div>      
           <div >  
                 <label for="content" class='form-label'>Contenido</label>
                 <textarea  class='form-control' name='content' rows='5' required></textarea >
          </div> 
                
             <div >  
                 <label for="author" class='form-label'>Autor</label>
                 <input type='text'  class='form-control' name='author' required>
             </div>

                <div >  
                 <label for="category_id" class='form-label'>Categoria</label>
                 <input type='text'  class='form-control' name='category_id' required>
                </div>  
                    <div class=mt-3>
                        <button type='submit' class='btn btn-primary'>Crear Articulo</button>
                    </div>

        </form>

    </div>
</div>
 
 @endsection   