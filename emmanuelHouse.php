<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Hello, world!</title>
    <style>
    .buhari {
        width: 400px;
        height: 300px;
        border-radius: 300px;
    }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark mb-5 bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Normal</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">U no sabi Book</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Go school</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Read your book</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">And Get employed</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <form action="MyHandlers/emmanuelHouseHandler.php" method="post" enctype="multipart/form-data">
        <label class="mb-3" for="file">Chose The Exact File U Want</label> <br>
        <input type="file" style="display: none;" name="fileToUpload" id="fileToUpload">
        <button name="button" type="button" onclick="
        document.getElementById('fileToUpload').click();
        ">jingle</button>
        <button name="submit">submit</button>
    </form>

    <!-- <div class="king"> -->
    <img class="buhari" src="<?php echo $obioma ?>">
    <!-- </div> -->

    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    -->
</body>

</html>