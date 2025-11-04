<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <title>Document</title>
    <style>
        .is-invalid{
            border: 1px solid red;
        }
    </style>
</head>
<body>
   <div class="container mt-5">
    <h1>Add User</h1>
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>    
                @endforeach
            </ul>
        </div>
    @endif
        <form action="{{ route('form.submitvalidate') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="exampleInputEmail1">Name</label>
                <input type="text" class="form-control {{$errors->first('name') ? 'is-invalid' : ''}}" name="name">
                @error('name')
                 <div>{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label for="exampleInputPassword1">Email</label>
                <input type="email" class="form-control {{$errors->has('email') ? 'is-invalid' : ''}}" name="email">
            </div>
            <div class="form-group">
                <label for="exampleInputPassword1">Phone</label>
                <input type="text" class="form-control {{$errors->first('phone') ? 'is-invalid' : ''}}" name="phone">
            </div>
            <div class="form-group">
                <label for="exampleInputPassword1">City</label>
                <input type="text" class="form-control {{$errors->first('city') ? 'is-invalid' : ''}}" name="city">
            </div>
            <div class="form-group">
                <label for="exampleInputPassword1">Interest</label>
                    <div class="form-check">
                        <input class="form-check-input {{$errors->first('skill') ? 'is-invalid' : ''}}" name="skill[]" type="checkbox" value="php" id="php">
                        <label class="form-check-label" for="php">
                            PHP
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" name="skill[]" type="checkbox" value="node.js" id="nodejs">
                        <label class="form-check-label" for="nodejs">
                            NODE.JS
                        </label>
                    </div>
            </div>
            <div class="form-group">
                <label for="exampleInputPassword1">Gender</label>
                    <div class="form-check">
                    <input class="form-check-input" type="radio" name="gender" id="exampleRadios1" value="male" checked>
                    <label class="form-check-label" for="exampleRadios1">
                        Male
                    </label>
                    </div>
                    <div class="form-check">
                    <input class="form-check-input" type="radio" name="gender" id="exampleRadios2" value="female">
                    <label class="form-check-label" for="exampleRadios2">
                        Female
                    </label>
                    </div>       
            </div>
                <div class="form-group">
                    <label for="exampleFormControlSelect1">State</label>
                     <select class="form-control" name="state" id="exampleFormControlSelect1">
                    <option value="delhi">Delhi</option>
                    <option value="mumbai">Mumbai</option>
                    <option value="himachal">Himachal</option>
                    <option value="sikkim">Sikkim</option>
                    </select>
                </div>
            <div class="form-group">
                <label for="formControlRange">Range input</label>
                <input type="range" name="age" min="18" max="100" class="form-control-range" id="formControlRange">
            </div>    
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
   </div>
   
    

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js" integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+" crossorigin="anonymous"></script>
</body>
</html>