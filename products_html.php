
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Bienvenido</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="products.php">Products</a>
    </nav>

    <ul id="products">

    </ul>

    <script src="https://code.jquery.com/jquery-4.0.0.js" integrity="sha256-9fsHeVnKBvqh3FB2HYu7g2xseAZ5MlN6Kz/qnkASV8U=" crossorigin="anonymous"></script>
    <script>
        $('#test').html('test')
        $.ajax({
            type: "GET",
            url: "./products.php",
            contentType: "application/json; charset=utf-8",
            dataType: "json",
            success: function(result){
                result.forEach(data => {
                    $('#products').append(`<li>${data}</li>`)
                });
            }, error: function(res){
                let result = JSON.parse(res.responseText)
                result.forEach(data => {
                    $('#products').append(`<li>${data}</li>`)
                });
            }
        });
    </script>
</body>
</html>




<!-- navbar

home(h1.bienvenido) -> seccion productos, solo prouctos y navbar persistente -->