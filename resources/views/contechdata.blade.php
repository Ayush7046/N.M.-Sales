<meta name="csrf-token" content="{{ csrf_token() }}"> <head> <link
    href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet"> <link
    href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.0.1/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet"> <script
    src="https://code.jquery.com/jquery-3.5.1.js"> </script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script> <script
    src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
     <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
    crossorigin="anonymous"></script> --> 
    <!-- <script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script> -->
    <title>N.M. SALES:Contech Data</title>
</head> <body> <h1 align=center>
contech's product list
</h1>
<div class="btn btn-primary" style="margin:5px;margin-bottom:20px;"><a href="{{ route('acontech') }}" style="text-decoration:none;color:white;">Go back</a></div>
<table id="mytable" align=center class="table table-bordered" border="3" width=100%>
    <thead > 
        <tr>
            <th>id</th>
            <th>image</th>
            <th>name</th>
            <th>description</th>
            <th>created_at</th>
            <th>updated_at</th>
            <th>Action</th>
            <!-- <th colspan="3">changes</th> -->
        </tr>
    </thead>
    <tbody></tbody>
</table>
<?php
    $insert = App\Models\contech::get();
?>
</body>
<!-- <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script> -->
<!-- <script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script> -->
<script type="text/javascript">
    $(document).ready(function () {
        

        var table = $('#mytable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('as_contech') }}",
            columns: [
                { data: 'id', name: 'id' },
                { data: 'image', name: 'image' },
                { data: 'name', name: 'name' },
                { data: 'description', name: 'description' },
                { data: 'created_at', name: 'created_at' },
                { data: 'updated_at', name: 'updated_at' },
                { data: 'action', name: 'action', orderable: false, searchable: false },
            ]
        });

    });


</script>