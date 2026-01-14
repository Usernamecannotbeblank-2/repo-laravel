@extends("layouts.main")

@section("title")
Dashboard
@endsection

@section("content")

<div class="container my-5">
    <h1 class="d-flex justify-content-center pt-5">Dobro došli</h1>
    <div class="d-flex justify-content-center">
        <a class="btn btn-primary" href="{{route('parkets.index')}}" style="width: 15%">Poruči</a>
    </div>
    
</div>



@endsection