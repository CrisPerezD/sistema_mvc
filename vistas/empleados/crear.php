<div class="card">
    <div class="card-header">Agregar empleado</div>
    <div class="card-body">
       
        <form action="" method="post">

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre:</label>
            <input
                type="text"
                class="form-control"
                name="nombre"
                id="nombre"
                aria-describedby="helpId"
                placeholder="Nombre del empleado"
            />            
        </div>
        
        <div class="mb-3">
            <label for="correo" class="form-label">Correo:</label>
            <input
                type="email"
                class="form-control"
                name="correo"
                id="correo"
                aria-describedby="emailHelpId"
                placeholder="correo del empleado"
            />            
        </div>

        <input name="submit" id="submit" class="btn btn-success" type="submit" value="Agregar empleado">
        <a href="?controlador=empleados&accion=inicio" class="btn btn-primary">Cancelar </a>
        </form>

    </div>
    <!-- <div class="card-footer text-muted">Footer</div> -->
</div>