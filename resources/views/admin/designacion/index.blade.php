@extends('adminlte::page')

@section('title', 'Super Aula | Listado de Designaciones')

@section('content_header')
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href=" {{ url('/home') }} ">Inicio</a></li>
         <li class="breadcrumb-item active" aria-current="page"><a>Lista de Designaciones</a></li>
      </ol>
   </nav>
@stop

@section('content')
   <div class="row">
      <div class="col-md-12">
         <div class="card card-outline card-primary">
            <div class="card-header">
               <h3 class="card-title">Maestros Designados</h3>
               <div class="card-tools">
                  <!-- Button trigger modal -->
                  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                     Primera Designacion
                  </button>
               </div>

               <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="custom-control custom-switch" id="datatable-switch">
               <input type="checkbox" class="custom-control-input" id="switchMdLabel">
               <label class="custom-control-label" for="switchMdLabel">Inactivos</label>
            </div>

            <div class="card-body" style="display: block;">
               <table id="example1" class="table table-bordered table-striped table-sm nowrap">
                  <thead>
                        <tr>
                           <th>Maestro/a</th>
                           <th>Ciclo Lectivo</th>
                           <th>Turno</th>
                           <th>Estado</th>
                           <th>Fecha de Designacion</th>                           
                           <th>Mostrar</th>
                        </tr>
                  </thead>
                  <!--inicio activos-->
                  <tbody>
                     @php
                        $personasRepetidas= collect();
                     @endphp
                     <!--concat agrega al final las designaciones inactivas. sortByDesc ordena de mayor a menor. fn ($item) => función corta que recibe cada designación.
                     $item->cohorte->CicloLectivo: obtiene el año desde la relación cohorte.
                     (int): convierte "2026" de texto a número para ordenarlo correctamente.
                     values(): reinicia las posiciones de la colección.-->
                     @foreach ($designaciones->concat($inactivo)
                              ->sortByDesc(fn ($item) => (int) $item->cohorte->CicloLectivo)->
                              values() as $item)

                        @continue($personasRepetidas->contains($item->personal->persona->id.'|'.$item->cohorte->CicloLectivo))
                        @php($personasRepetidas->push($item->personal->persona->id.'|'.$item->cohorte->CicloLectivo))

                        <tr>
                           <td> 
                              {{$item->personal->persona->nombre}} {{$item->personal->persona->apellido}}  
                           </td>
                           <td> {{ $item->cohorte->CicloLectivo }} </td>
                           <td> {{ $item->turno }} </td>
                           <td>
                              @if ($item->deleted_at==null && $item->personal->persona->estado == 'activo' )
                                 <span class="badge badge-success">Activo</span>
                              @else
                                 <span class="badge badge-danger">Inactivo</span>
                              @endif
                           </td>
                           <td> {{ $item->created_at->format('d/m/Y') }} </td>
                           <td>
                              <a href="{{ route('designaciones.show', ['id' => $item->id]) }}" class="btn btn-info btn-sm">
                                 <i class="fas fa-eye"></i>
                              </a>
                           </td>
                        </tr>
                     @endforeach
                  </tbody><!--Fin-->                  
               </table>
            </div>
            <!-- /.card-body -->
         </div>
         <!-- /.card -->
      </div>
   </div>
<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Personal sin designación</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div id="personales-mensaje" class="text-center">Cargando personal...</div>
        <table id="example2" class="table table-bordered table-striped table-sm">
          <thead>
            <tr>
               <th>#</th>
               <th>Nombre</th>
               <th>Apellido</th>
               <th>Email</th>
              <th>Designar</th>
            </tr>
          </thead>
          <tbody id="personales-sin-designacion"></tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
@stop

@section('css')
   <style>
      /* Fondo transparente y sin borde en el contenedor */
      #example1_wrapper .dt-buttons {
         background-color: transparent;
         box-shadow: none;
         border: none;
         display: flex;
         justify-content: center; /* Centrar los botones */
         gap: 10px; /* Espaciado entre botones */
         margin-bottom: 15px; /* Separar botones de la tabla */
      }

      /* Estilo personalizado para los botones */
      #example1_wrapper .btn {
         color: #fff; /* Color del texto en blanco */
         border-radius: 4px; /* Bordes redondeados */
         padding: 5px 15px; /* Espaciado interno */
         font-size: 14px; /* TamaÃ±o de fuente */
      }

      /* Colores por tipo de botÃ³n */
      .btn-danger { background-color: #dc3545; border: none; }
      .btn-success { background-color: #28a745; border: none; }
      .btn-info { background-color: #17a2b8; border: none; }
      .btn-warning { background-color: #ffc107; color: #212529; border: none; }
      .btn-default { background-color: #6e7176; color: #212529; border: none; }

      #datatable-switch .custom-control-input:checked ~ .custom-control-label::before {
         background-color: #dc3545;
         border-color: #dc3545;
      }
      

      #example1_wrapper .dataTables_filter {
         display: flex;
         align-items: center;
         justify-content: center;
         flex-wrap: wrap;
         gap: 12px;
         float: none;
         text-align: center;
         width: 100%;
         margin: 10px 0;
      }

      #example1_wrapper .dataTables_filter label {
         margin-bottom: 0;
      }

      #example1_wrapper .dataTables_filter input[type="search"] {
         width: 300px;
         margin-left: 5px;
      }
   </style>
@stop

@section('js')
   <script>
      $(function () {
    let cargandoPersonales = false;
    let table2;

   //escucha el evento de Bootstrap show.bs.modal. Este evento ocurre justo cuando el modal está por abrirse.
    $("#exampleModal").on("show.bs.modal", function () {

        if (cargandoPersonales) {
            return;
        }

        cargandoPersonales = true;
        $("#personales-mensaje")
            .removeClass("text-danger")
            .text("Cargando personal...")
            .show();

        $.ajax({
            url: "{{ route('designaciones.mostrarSinDesignacion') }}",
            method: "GET",
            dataType: "json"
        }).done(function (personales) {
            const filas = [];

            $.each(personales, function (_, personal) {
                const persona = personal.persona || {};
                const url = `{{ url('/admin/designaciones/${encodeURIComponent(personal.id)}/primera') }}`;
                filas.push(
                    $("<tr>").append(
                        $("<td>").text(personal.id),
                        $("<td>").text(persona.nombre || ""),
                        $("<td>").text(persona.apellido || ""),
                        $("<td>").text(personal.email || ""),
                        $("<td>").append(
                           $("<a>", { href: url, class: "btn btn-success btn-sm" })
                              .append($("<i>", { class: "fas fa-plus" }))
)
                    )[0]
                );
            });

            table2.clear();
            if (filas.length > 0) {
                table2.rows.add(filas);
            }
            table2.draw();
            $("#personales-mensaje").hide();
        }).fail(function () {
            table2.clear().draw();
            $("#personales-mensaje")
                .addClass("text-danger")
                .text("No se pudo cargar el personal. Cierra y vuelve a abrir el modal para intentar nuevamente.")
                .show();
        }).always(function () {
            cargandoPersonales = false;
        });
    });

    const table = $("#example1").DataTable({
        "order": [[1, "desc"]],
        "pageLength": 5,
        "lengthMenu": [5, 10, 25, 50],
        "language": {
            "emptyTable": "No hay información",
            "info": "Mostrando _START_ a _END_ de _TOTAL_ Personas",
            "infoEmpty": "Mostrando 0 a 0 de 0 Personas",
            "infoFiltered": "(Filtrado de _MAX_ total Personas)",
            "lengthMenu": "Mostrar _MENU_ Personas",
            "loadingRecords": "Cargando...",
            "processing": "Procesando...",
            "search": "Buscar:",
            "zeroRecords": "Sin resultados encontrados",
            "paginate": {
                "first": "Primero",
                "last": "Último",
                "next": "Siguiente",
                "previous": "Anterior"
            }
        },
        "responsive": true,
        "scrollX": true,
        "lengthChange": true,
        "autoWidth": false,
        buttons: [
            { text: '<i class="fas fa-copy"></i> COPIAR', extend: 'copy', className: 'btn btn-sm btn-default' },
            { text: '<i class="fas fa-file-pdf"></i> PDF', extend: 'pdf', className: 'btn btn-sm btn-danger' },
            { text: '<i class="fas fa-file-csv"></i> CSV', extend: 'csv', className: 'btn btn-sm btn-info' },
            { text: '<i class="fas fa-file-excel"></i> EXCEL', extend: 'excel', className: 'btn btn-sm btn-success' },
            { text: '<i class="fas fa-print"></i> IMPRIMIR', extend: 'print', className: 'btn btn-sm btn-warning' }
        ]
        
    });

    $("#datatable-switch").appendTo("#example1_filter");
    

    function filtrarEstado(estado) {
        const mostrarInactivos = estado === "Inactivo";

        table.column(3).search("^" + estado + "$", true, false).draw();
        $("#switchMdLabel").prop("checked", mostrarInactivos);
    }

    filtrarEstado("Activo");

    $("#switchMdLabel").on("change", function () {
        filtrarEstado(this.checked ? "Inactivo" : "Activo");
    });


   table2 = $("#example2").DataTable({
      "searching": true,
    "dom": "lfrtip",
        "pageLength": 5,
    "lengthMenu": [5, 10, 25, 50],
        "language": {
            "emptyTable": "No hay información",
            "info": "Mostrando _START_ a _END_ de _TOTAL_ Personas",
            "infoEmpty": "Mostrando 0 a 0 de 0 Personas",
            "infoFiltered": "(Filtrado de _MAX_ total Personas)",
            "lengthMenu": "Mostrar _MENU_ Personas",
            "loadingRecords": "Cargando...",
            "processing": "Procesando...",
            "search": "Buscar Maestro/a:",
            "zeroRecords": "Sin resultados encontrados",
            "paginate": {
                "first": "Primero",
                "last": "Último",
                "next": "Siguiente",
                "previous": "Anterior"
            }
        },
        "responsive": true,
        "scrollX": true,
        "lengthChange": true,
        "autoWidth": false,
        
    });


});
      
   </script>   
@stop
