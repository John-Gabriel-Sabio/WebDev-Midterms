
@extends('common.main')

@section('content')
    <div class="container">
        <form method="POST" action="{{ route('calculate.submit') }}">
            @csrf

            <div class="mb-3">
                <label for="firstnumber" class="form-label">
                    First Input
                </label>

                <input
                    type="number"
                    class="form-control"
                    id="firstnumber"
                    name="firstnumber"
                    required
                >
            </div>

            <div class="mb-3">
                <label for="secondnumber" class="form-label">
                    Second Input
                </label>

                <input
                    type="number"
                    class="form-control"
                    id="secondnumber"
                    name="secondnumber"
                    required
                >
            </div>

            <div class="d-flex justify-content-center align-items-center gap-3">
                <button type="submit" class="btn btn-primary">
                    Submit
                </button>
            </div>
        </form>
    </div>
@endsection
