<?php
// Vista parcial para mostrar el resultado de la finalización automática
?>
<div class="alert alert-info" style="font-size:1.2em;">
    <?= isset($mensaje) ? $mensaje : 'Sin resultado.' ?>
</div>
<?php if (!empty($finalizadas)): ?>
    <div class="table-responsive">
        <table class="table table-bordered table-sm table-hover">
            <thead class="thead-light">
                <tr>
                    <th>ID Trámite</th>
                    <th>ID Persona</th>
                    <th>Fecha Salida</th>
                    <th>Hora Salida</th>
                    <th>Hora Retorno</th>
                    <th>Observaciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($finalizadas as $p): ?>
                <tr>
                    <td><?= $p['IdTramite'] ?></td>
                    <td><?= $p['IdPersona'] ?></td>
                    <td><?= $p['FechaSalida'] ?></td>
                    <td><?= $p['HoraSalida'] ?></td>
                    <td><?= $p['HoraRetorno'] ?></td>
                    <td><?= $p['Observaciones'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php if (!empty($noFinalizadas)): ?>
    <div class="table-responsive">
        <table class="table table-bordered table-sm table-hover">
            <thead class="thead-light">
                <tr>
                    <th>ID Trámite</th>
                    <th>ID Persona</th>
                    <th>Fecha Salida</th>
                    <th>Hora Salida</th>
                    <th>Hora Retorno</th>
                    <th>Observaciones</th>
                    <th>Motivo</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($noFinalizadas as $p): ?>
                <tr>
                    <td><?= $p['IdTramite'] ?></td>
                    <td><?= $p['IdPersona'] ?></td>
                    <td><?= $p['FechaSalida'] ?></td>
                    <td><?= $p['HoraSalida'] ?></td>
                    <td><?= $p['HoraRetorno'] ?></td>
                    <td><?= $p['Observaciones'] ?></td>
                    <td><?= isset($p['motivo']) ? $p['motivo'] : '' ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
