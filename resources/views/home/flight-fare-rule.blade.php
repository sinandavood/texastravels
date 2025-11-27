<!DOCTYPE html>
<html lang="en">
@include('home.head')
<body>
    @include('home.header')

    <section class="container my-5">
        <h2>Fare Rules</h2>

        @if(isset($fareRule))
            @foreach($fareRule as $rule)
                <div class="border p-3 rounded mb-3">
                    <h5>{{ $rule['RuleType'] ?? 'Fare Rule' }}</h5>
                    <p>{!! nl2br(e($rule['RuleText'] ?? 'No details available')) !!}</p>
                </div>
            @endforeach
        @else
            <p>No fare rules available for this flight.</p>
        @endif
    </section>

    @include('home.footer')
</body>
</html>
