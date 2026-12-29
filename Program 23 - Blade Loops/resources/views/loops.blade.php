<h2>For Loop</h2>
@for($i = 1; $i <= 5; $i++)
    {{ $i }}<br>
@endfor

<h2>Foreach Loop</h2>
@foreach($names as $name)
    {{ $name }}<br>
@endforeach

<h2>While Loop</h2>
@php($i = 1)
@while($i <= 3)
    {{ $i }}<br>
    @php($i++)
@endwhile

<h2>Forelse Loop</h2>
@forelse($names as $name)
    {{ $name }}<br>
@empty
    No names available
@endforelse
