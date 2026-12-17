<div class="row d-flex justify-content-between">
   <h5> Documentos de: <b> {{ ucwords($datosAlumno->persona->nombre . ' ' . $datosAlumno->persona->apellido) }} </b> </h5>
   <div class="form-group">
         <button type="button" class="btn btn-success mr-2" data-toggle="modal"
            data-target="#informeMedico">
            <i class="fas fa-plus mr-2"></i>
            Agregar Informe
         </button>
   </div>
</div>
<div class="row">
   <div class="card-body" style="display: block;">
      <table id="tablaInformes" class="table table-bordered table-striped table-sm nowrap">
         <thead>
               <tr>
                  <th>#</th>
                  <th>Fecha Informe</th>
                  <th>Tipo Archivo</th>
                  <th>Descripcion</th>
                  <th>Archivo</th>
               </tr>
         </thead>
         <tbody class="text-center">
            @forelse ($datosAlumno->registrosMedicos as $registro)
               <tr>
                  <td class="align-middle"> {{ $loop->iteration}} </td>
                  <td class="align-middle"> {{ $registro->fechaAlta}} </td>
                  <td class="align-middle"> {{ Str::headline($registro->tipoArchivo) }} </td>
                  <td class="align-middle">
                  @if ($registro->descripcion)
                     {{ $registro->descripcion }} 
                  @else
                      <span class="text-muted"><i class="fas fa-times mr-1"></i> Sin descripcion</span>
                  @endif
                   </td>
                  <td class="align-middle">
                     @if ($registro->archivo)
                        {{-- cambios de iconos y colores dependiendo de la extencion --}}
                        @php
                           $extension = strtolower(pathinfo($registro->archivo, PATHINFO_EXTENSION));
                           
                           switch ($extension) {
                              case 'pdf':
                                 $color = 'btn-danger'; // Rojo
                                 $icono = 'fa-file-pdf';
                                 $texto = 'Ver PDF';
                                 break;
                              case 'doc':
                              case 'docx':
                                 $color = 'btn-primary'; // Azul
                                 $icono = 'fa-file-word';
                                 $texto = 'Descargar Word';
                                 break;
                              case 'jpg':
                              case 'jpeg':
                              case 'png':
                                 $color = 'btn-success'; // Verde
                                 $icono = 'fa-file-image';
                                 $texto = 'Ver Imagen';
                                 break;
                              default:
                                 $color = 'btn-secondary'; // Gris para otros formatos
                                 $icono = 'fa-file-alt';
                                 $texto = 'Ver Archivo';
                                 break;
                           }                            
                        @endphp
                        <a href="{{ Storage::url($registro->archivo)}}" 
                        target="_blank" 
                        class="btn btn-sm {{ $color }}"
                        title="Abrir Documento">
                           <i class="fas {{ $icono }} mr-2"></i> {{ $texto }}
                        </a>
                     @else
                        <span class="text-muted"><i class="fas fa-times mr-2"></i> Sin archivo</span>
                     @endif
                  </td>
               </tr>
            @empty
            <tr>
               <td class="text-center" colspan = "8">
                  <h4 class="text-muted"> Este alumno no tiene Documentos Médicos asignados.</h4>
               </td>
            </tr>
            @endforelse

         </tbody>
      </table>
   </div>
</div>

   {{-- Modal agregar informe médico --}}
   @include('admin.partials._modal_anadir_informe_medico')
