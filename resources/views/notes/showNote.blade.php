<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DEMO</title>
    <style>
        body{
            background-color: #8edee0;
            align-items:center;
            justify-content:center;
            display: flex;
        }
        
        .backbtn .btn{
            background-color: #1c99ff;
            padding-top: 8px;
            padding-bottom: 8px;
            padding-left: 8px;
            padding-right: 8px;
            border-radius: 10px;
            text-decoration: none;
        }

        .backbtn .h1{
            font-size: 30px;
        }

    </style>
</head>
<body>
    <div class="backbtn">
        <h3>Jeremy Remedios</h3>
        <a class="btn" href="{{route('back')}}">BACK</a>
    </div>
    
</body>
</html>


