<?php
UserData::verificaSession();
?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold text-success">
            Gestión de Usuarios
        </h2>

        <button class="btn text-white"
                style="background:#2E7D32;">

            <i class="bi bi-person-plus-fill"></i>

            Nuevo Usuario

        </button>

    </div>


    <div class="card shadow">

        <div class="card-header text-white"
            style="background:#2E7D32;">

            Listado de Usuarios

        </div>

        <div class="card-body">

            <table class="table table-hover table-bordered align-middle text-center">

                <thead class="table-light text-center">

                    <tr>

                        <th>Cédula</th>
                        <th>Nombre</th>
                        <th>Usuario</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th width="170">Acciones</th>

                    </tr>

                </thead>

                <tbody>

                    <tr>

                        <td>1723456789</td>

                        <td>VALLEJO GUILLERMO</td>

                        <td>guillermo</td>

                        <td>

                            <span class="badge bg-primary">

                                Administrador

                            </span>

                        </td>

                        <td>

                            <span class="badge bg-success">

                                Activo

                            </span>

                        </td>

                        <td class="text-center">

                            <button class="btn btn-warning btn-sm me-1">

                                <i class="bi bi-pencil-square"></i>

                            </button>

                            <button class="btn btn-danger btn-sm">

                                <i class="bi bi-trash"></i>

                            </button>

                        </td>

                    </tr>

                    <tr>

                        <td>1714567890</td>

                        <td>CARLOS SERRANO</td>

                        <td>carlos</td>

                        <td>

                            <span class="badge bg-info">

                                Docente

                            </span>

                        </td>

                        <td>

                            <span class="badge bg-success">

                                Activo

                            </span>

                        </td>

                        <td class="text-center">

                            <button class="btn btn-warning btn-sm me-1">

                                <i class="bi bi-pencil-square"></i>

                            </button>

                            <button class="btn btn-danger btn-sm">

                                <i class="bi bi-trash"></i>

                            </button>

                        </td>

                    </tr>

                    <tr>

                        <td>1756789012</td>

                        <td>MARCO FUERTES</td>

                        <td>marco</td>

                        <td>

                            <span class="badge bg-secondary">

                                Secretario

                            </span>

                        </td>

                        <td>

                            <span class="badge bg-danger">

                                Inactivo

                            </span>

                        </td>

                        <td class="text-center">

                            <button class="btn btn-warning btn-sm me-1">

                                <i class="bi bi-pencil-square"></i>

                            </button>

                            <button class="btn btn-danger btn-sm">

                                <i class="bi bi-trash"></i>

                            </button>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</div>