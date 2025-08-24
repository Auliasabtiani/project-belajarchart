<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Chart | Putri Aulia Sabtiani</title>
    <link href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet">
    <h1>nama</h1>
</head>
<body class="h-screen bg-gray-100">

<div class="container px-4 mx-auto">

    <div class="p-6 m-20 bg-white rounded shadow">
        {!! $chart->container() !!}
    </div>

</div>

<script src="{{ $chart->cdn() }}"></script>

{{ $chart->script() }}

<body class="h-screen bg-gray-100">

    <div class="container px-4 mx-auto">
    
        <div class="p-6 m-20 bg-white rounded shadow">
            {!! $chartputri->container() !!}
        </div>
    
    </div>

    {{ $chartputri->script() }}
<body class="h-screen bg-gray-100">

        <div class="container px-4 mx-auto">
        
            <div class="p-6 m-20 bg-white rounded shadow">
                {!! $chartfarza->container() !!}
            </div>
        
        </div>
    
        {{ $chartfarza->script() }}
    
    
<body class="h-screen bg-gray-100">
            
            <div class="container px-4 mx-auto">
                
                <div class="p-6 m-20 bg-white rounded shadow">
                    {!! $chartpm->container() !!}
                </div>
                
            </div>
            
            {{ $chartpm->script() }}

            <body class="h-screen bg-gray-100">
            
                <div class="container px-4 mx-auto">
                    
                    <div class="p-6 m-20 bg-white rounded shadow">
                        {!! $chartpm2->container() !!}
                    </div>
                    
                </div>
                
                {{ $chartpm2->script() }}
                <body class="h-screen bg-gray-100">
            
                    <div class="container px-4 mx-auto">
                        
                        <div class="p-6 m-20 bg-white rounded shadow">
                            {!! $chartpm3->container() !!}
                        </div>
                        
                    </div>
                    
                    {{ $chartpm3->script() }}
            
 <body class="h-screen bg-gray-100">
            
            <div class="container px-4 mx-auto">
            
                <div class="p-6 m-20 bg-white rounded shadow">
                    {!! $chartpplg->container() !!}
                </div>
            
            </div>
            
            {{ $chartpplg->script() }}

            <body class="h-screen bg-gray-100">
            
                <div class="container px-4 mx-auto">
                
                    <div class="p-6 m-20 bg-white rounded shadow">
                        {!! $chartpplg2->container() !!}
                    </div>
                
                </div>
                
                {{ $chartpplg2->script() }}
                <body class="h-screen bg-gray-100">
            
                    <div class="container px-4 mx-auto">
                    
                        <div class="p-6 m-20 bg-white rounded shadow">
                            {!! $chartpplg3->container() !!}
                        </div>
                    
                    </div>
                    
                    {{ $chartpplg3->script() }}
            
<body class="h-screen bg-gray-100">

        <div class="container px-4 mx-auto">
        
            <div class="p-6 m-20 bg-white rounded shadow">
                {!! $chartpizza->container() !!}
            </div>
        
        </div>
        
        {{ $chartpizza->script() }}
    
</body>
</html>