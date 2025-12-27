<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href=" {{asset('CSS/bootstrap.css')}} ">
  <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"> -->

  <title>Abibos</title>
</head>

<body>
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">
        <img src=" {{asset('image/logo.png')}}  " alt="Logo" width="80" height="70" class="d-inline-block align-text-top">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Link</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Dropdown
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="#">Action</a></li>
              <li><a class="dropdown-item" href="#">Another action</a></li>
              <li>
                <hr class="dropdown-divider">
              </li>
              <li><a class="dropdown-item" href="#">Something else here</a></li>
            </ul>
          </li>
        </ul>
        <form class="d-flex" role="search">
          <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
          <button class="btn btn-dark" type="submit">Search</button>
        </form>
      </div>
    </div>
  </nav>

  <div class="bg-secondary-subtle">

    <h1 class="d-flex justify-content-center p-5">Everything You Want Is Here</h1>

    <div class="container py-5">
      <div class="row row-cols-1 row-cols-md-3 g-4">
        @foreach ($clothes as $clothe)
        <div class="col">
          <div class="card h-100">

            <img src="{{ asset($clothe->image) }}" class="card-img-top " alt="Product Image" style=" object-fit: cover;">


            <div class="card-body d-flex flex-column">
              <h5 class="card-title text-primary"> {{$clothe->title}} </h5>
              <p class="card-text text-muted"> {{ Str::limit($clothe->description, 100) }} </p>
              <h6 class="card-text py-2">Price: <span class="text-success">${{ number_format($clothe->price, 2) }}</span></h6>


              <a href="#" class="btn btn-dark mt-auto">View Details</a>
            </div>
          </div>
        </div>
        @endforeach
      </div>
    </div>

    <div>{{$clothes->links()}}</div>
  </div>
  <script src=" {{asset('JS/bootstrap.js')}} "></script>
  <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->

</body>

</html>