<form method="POST" action="{{route('contact')}}">
    @csrf
    <input type="text" placeholder="name" name="name"><br>
    <input type="email" placeholder="email" name="email"><br>
    <input type="text" placeholder="asunto" name="subject"><br>
    <textarea name="content" cols="30" rows="10" placeholder="mensaje..........."></textarea><br>
    <button>enviar</button>
</form>
@if(session('alert'))
    <script>
        alert("{{ session('alert') }}");
    </script>
@endif