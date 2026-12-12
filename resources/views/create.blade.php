
@extends('common.main')

@section('content')
    <div class="container">
        <h1>Create</h1>

        <h3 class="mt-4">Email Addresses</h3>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Email Address</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>student@example.com</td>
                </tr>
            </tbody>
        </table>

        <h3 class="mt-4">Student Information</h3>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Grade</th>
                    <th>Score</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>John Reyes</td>
                    <td>20</td>
                    <td>BSIT 3</td>
                    <td>92</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Maria Santos</td>
                    <td>21</td>
                    <td>BSIT 3</td>
                    <td>88</td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Mark Dela Cruz</td>
                    <td>19</td>
                    <td>BSIT 3</td>
                    <td>95</td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Angela Garcia</td>
                    <td>20</td>
                    <td>BSIT 3</td>
                    <td>85</td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>Kevin Mendoza</td>
                    <td>22</td>
                    <td>BSIT 3</td>
                    <td>90</td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection
