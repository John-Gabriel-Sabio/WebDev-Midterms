
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        /* NEW DESIGN STYLES */

        /* 1. Email and Login */
        .login-panel {
            background-color: #f0f0f0;
            border: 2px solid #222;
            padding: 30px 20px;
            margin-top: 20px;
        }

        .login-panel .form-control {
            border: 2px solid #222;
            border-radius: 0;
        }

        .login-panel .btn {
            border: 2px solid #222;
            border-radius: 0;
            background-color: white;
            color: black;
            box-shadow: 3px 3px #222;
        }

        .forgot-link {
            color: #0d6efd;
            text-decoration: underline;
        }

        /* 2. Pricing with Images */
        .pricing-section {
            text-align: center;
            padding: 10px 15px;
        }

        .pricing-section h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }

        .pricing-description {
            max-width: 600px;
            margin: 0 auto 45px;
        }

        .pricing-image {
            width: 100%;
            height: 140px;
            object-fit: cover;
            border: 2px solid #222;
        }

        .pricing-card {
            margin-bottom: 16px;
        }

        /* 3. Compare Plans */
        .comparison-section {
            max-width: 650px;
            margin: 25px auto;
            padding: 10px;
        }

        .comparison-section h5 {
            font-weight: bold;
            text-align: center;
            margin-bottom: 25px;
        }

        .comparison-table {
            width: 100%;
            text-align: center;
        }

        .comparison-table th,
        .comparison-table td {
            padding: 16px 8px;
            border-bottom: 1px solid #bbb;
        }

        .comparison-table th:first-child,
        .comparison-table td:first-child {
            text-align: left;
        }

        .comparison-table th {
            font-weight: bold;
        }

        .check {
            font-weight: bold;
        }

        @media (max-width: 767px) {
            .login-panel {
                margin-bottom: 30px;
            }

            .pricing-description {
                margin-bottom: 25px;
            }

            .pricing-image {
                height: 120px;
            }
        }
    </style>
</head>

<body>

    <!-- ORIGINAL CODE: USER EDIT INFORMATION -->
    <h1>Edit user: </h1> {{ $studentid }}

    <button type="button" class="btn btn-primary">
        RAAAAAAAAAAAHHHHHHHHHHHHHHHHHHHHHHHHHHHHHHHH
    </button>

    <!-- ORIGINAL CODE: BREADCRUMB AND FORM -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Library</a></li>
            <li class="breadcrumb-item active" aria-current="page">
                Data
            </li>

            <form>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">
                        Email address
                    </label>
                    <input
                        type="email"
                        class="form-control"
                        id="exampleInputEmail1"
                        aria-describedby="emailHelp"
                    >
                    <div id="emailHelp" class="form-text">
                        We'll never share your email with anyone else.
                    </div>
                </div>

                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">
                        Password
                    </label>
                    <input
                        type="password"
                        class="form-control"
                        id="exampleInputPassword1"
                    >
                </div>

                <div class="mb-3 form-check">
                    <input
                        type="checkbox"
                        class="form-check-input"
                        id="exampleCheck1"
                    >
                    <label class="form-check-label" for="exampleCheck1">
                        Check me out
                    </label>
                </div>
            </form>
        </ol>
    </nav>

    <!-- ORIGINAL CODE: CONTAINER -->
    <div class="container">
        <div>
            <h1>Hello</h1>
        </div>

        <div>
            <label for="exampleInputEmail1" class="form-label">
                Email address
            </label>
            <input
                type="email"
                class="form-control"
                id="exampleInputEmail1"
                aria-describedby="emailHelp"
            >

            <div class="form-floating">
                <textarea
                    class="form-control"
                    placeholder="Leave a comment here"
                    id="floatingTextarea"
                ></textarea>
                <label for="floatingTextarea">Comments</label>
            </div>
        </div>

        <div>
            <button type="button" class="btn btn-primary">
                SUBMIT
            </button>
        </div>
    </div>

    <!-- ====================================== -->
    <!-- NEW CODE STARTS HERE -->
    <!-- ====================================== -->

    <hr>

    <div class="container-fluid">
        <div class="row">

            
            <div class="col-md-4">
                <div class="login-panel">
                    <form>
                        <!-- Email -->
                        <div class="row align-items-center mb-4">
                            <label for="newEmail" class="col-3 col-form-label">
                                Email:
                            </label>

                            <div class="col-9">
                                <input
                                    type="email"
                                    class="form-control"
                                    id="newEmail"
                                >
                            </div>
                        </div>

                       
                        <div class="row align-items-center mb-5">
                            <label for="newPassword" class="col-3 col-form-label">
                                Password:
                            </label>

                            <div class="col-9">
                                <input
                                    type="password"
                                    class="form-control"
                                    id="newPassword"
                                >
                            </div>
                        </div>

                        
                        <div class="d-flex justify-content-center align-items-center gap-3">
                            <button type="submit" class="btn">
                                Login
                            </button>

                            <a href="#" class="forgot-link">
                                Forgot password?
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            
            <div class="col-md-8">

                
                <div class="pricing-section">
                    <h1>Pricing</h1>

                    <p class="pricing-description">
                        Lorem Ipsum is simply dummy text of the printing and
                        typesetting industry. Lorem Ipsum has been the
                        industry's standard dummy text ever since the 1500s,
                        when an unknown printer took a galley of type and
                        scrambled it to make a type specimen book.
                    </p>

                    <div class="row">

                    
                        <div class="col-4 pricing-card">
                            <img
                                src="https://placehold.co/300x200/ffffff/555555?text=Image+1"
                                alt="Pricing image 1"
                                class="pricing-image"
                            >
                        </div>

                        
                        <div class="col-4 pricing-card">
                            <img
                                src="https://placehold.co/300x200/ffffff/555555?text=Image+2"
                                alt="Pricing image 2"
                                class="pricing-image"
                            >
                        </div>

                        
                        <div class="col-4 pricing-card">
                            <img
                                src="https://placehold.co/300x200/ffffff/555555?text=Image+3"
                                alt="Pricing image 3"
                                class="pricing-image"
                            >
                        </div>

                        
                        <div class="col-4 pricing-card">
                            <img
                                src="https://placehold.co/300x200/ffffff/555555?text=Image+4"
                                alt="Pricing image 4"
                                class="pricing-image"
                            >
                        </div>

                        
                        <div class="col-4 pricing-card">
                            <img
                                src="https://placehold.co/300x200/ffffff/555555?text=Image+5"
                                alt="Pricing image 5"
                                class="pricing-image"
                            >
                        </div>

                        
                        <div class="col-4 pricing-card">
                            <img
                                src="https://placehold.co/300x200/ffffff/555555?text=Image+6"
                                alt="Pricing image 6"
                                class="pricing-image"
                            >
                        </div>

                    </div>
                </div>

               
                <div class="comparison-section">
                    <h5>Compare Plans</h5>

                    <div class="table-responsive">
                        <table class="comparison-table">

                            
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>Free</th>
                                    <th>Pro</th>
                                    <th>Enterprise</th>
                                </tr>
                            </thead>

                            
                            <tbody>
                                <tr>
                                    <td>Public</td>
                                    <td class="check">✓</td>
                                    <td class="check">✓</td>
                                    <td class="check">✓</td>
                                </tr>

                                <tr>
                                    <td>Private</td>
                                    <td class="check">✓</td>
                                    <td class="check">✓</td>
                                    <td></td>
                                </tr>

                                <tr>
                                    <td>Permissions</td>
                                    <td></td>
                                    <td class="check">✓</td>
                                    <td class="check">✓</td>
                                </tr>
                            </tbody>

                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

            <button type="button" <i class="bi bi-alarm"></i>
                class="btn btn-primary">
                <i class="bi bi-alarm"></i> Alarm
    

</body>
</html>