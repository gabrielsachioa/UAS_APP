<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PERALATAN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/3.1.5/css/dataTables.dataTables.min.css">
</head>
<body>
    
    <div class="container-fluid">
        <h1>PERALATAN</h1>
        
        <table id="example" class="display">
            <thead>
                <tr>
                    <th>Nama Peralatan</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Kondisi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($peralatan as $alat)
                <tr>
                    <td>{{ $alat->nama_peralatan }}</td>
                    <td>{{ $alat->kategori }}</td>
                    <td>{{ $alat->stok }}</td>
                    <td>{{ $alat->kondisi }}</td>
                </tr>
                @endforeach
            </tbody>

    </div>


    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>

    <script type="text/javascript" src="https://cdn.datatables.net/3.1.5/js/dataTables.min.js" crossorigin="anonymous"></script>

    <script>
        new DataTable('#example');
    </script>
</body>
</html>