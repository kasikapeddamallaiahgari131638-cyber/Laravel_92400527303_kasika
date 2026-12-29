<h2>Student Result</h2>
@if($marks >= 35)
    <p>Student is Pass</p>
@else
    <p>Student is Fail</p>
@endif

<h2>Grade</h2>
@switch($grade)
    @case('A')
        <p>Excellent</p>
        @break
    @case('B')
        <p>Very Good</p>
        @break
    @default
        <p>Average</p>
@endswitch
