<?php

require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth_guard.php';

require_user();

$old_field = isset($old_field) ? $old_field : [];
$errors = isset($errors) ? $errors : [];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="assets/img/ar-logo.png">
    <title>Sociograma DAW</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body>
    <header>
        <h1>Sociograma</h1>
    </header>

    <main class="sg">
        <?php if (!empty($errors)) {
            echo '<p class="alerta">Corrige los errores e inténtalo de nuevo.</p>';
        } ?>
        <form method="POST" novalidate>
            <fieldset>
                <legend>Identificación</legend>
                <div class="grid-2">
                    <div class="form-group">
                        <label for="nombre">Nombre completo</label>
                        <input type="text" id="nombre" name="nombre" value="<?= e(old_field('nombre', $old_field)) ?>" required />
                        <?= field_error('nombre', $errors) ?>
                    </div>

                    <div class="form-group">
                        <label for="grupo">Selecciona tu grupo</label>
                        <select name="grupo" id="grupo">
                            <option value="DAW1" <?= old_field('grupo', $old_field) === 'DAW1' ? 'selected' : '' ?>>DAW1</option>
                            <option value="DAW2" <?= old_field('grupo', $old_field) === 'DAW2' ? 'selected' : '' ?>>DAW2</option>
                        </select>
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="company_email">Correo electrónico institucional (opcional)</label>
                        <input type="email" name="company_email" id="company_email" value="<?= e(old_field('company_email', $old_field)) ?>" />
                        <?= field_error('company_email', $errors) ?>
                    </div>

                    <div class="form-group">
                        <label for="edad">Edad</label>
                        <input type="number" id="edad" name="edad" min="16" max="70" value="<?= e(old_field('edad', $old_field)) ?>" required>
                        <?= field_error('edad', $errors) ?>
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>Preferencias de colaboración</legend>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="preferido_1">¿Con quién te gusta trabajar?</label>
                        <input type="text" id="preferido_1" name="preferido_1" value="<?= e(old_field('preferido_1', $old_field)) ?>" required>
                        <?= field_error('preferido_1', $errors) ?>
                    </div>

                    <div class="form-group">
                        <label for="evitar_1">¿Con quién prefieres no trabajar?</label>
                        <input type="text" id="evitar_1" name="evitar_1" value="<?= e(old_field('evitar_1', $old_field)) ?>" required>
                        <?= field_error('evitar_1', $errors) ?>
                    </div>
                </div>

                <div class="grid-1">
                    <div class="form-group">
                        <label for="motivo_preferencia">Motivo principal (máx. 300)</label>
                        <textarea id="motivo_preferencia" name="motivo_preferencia" maxlength="300"><?= e(old_field('motivo_preferencia', $old_field)) ?></textarea>
                        <?= field_error('motivo_preferencia', $errors) ?>
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="afinidad_grupo">Afinidad con el grupo (1–10)</label>
                        <input type="number" id="afinidad_grupo" name="afinidad_grupo" min="1" max="10" value="<?= e(old_field('afinidad_grupo', $old_field)) ?>" required>
                        <?= field_error('afinidad_grupo', $errors) ?>
                    </div>

                    <div class="form-group">
                        <label for="confianza_grupo">Confianza en el equipo (1–10)</label>
                        <input type="number" id="confianza_grupo" name="confianza_grupo" min="1" max="10" value="<?= e(old_field('confianza_grupo', $old_field)) ?>" required>
                        <?= field_error('confianza_grupo', $errors) ?>
                    </div>
                </div>

                <div class="grid-1">
                    <div class="form-group">
                        <p>Tipo de colaboración preferida</p>
                        <label><input type="radio" name="tipo_colaboracion" value="individual" <?= old_field('tipo_colaboracion', $old_field) === 'individual' ? 'checked' : '' ?> /> Individual</label>
                        <label><input type="radio" name="tipo_colaboracion" value="grupo_pequeno" <?= old_field('tipo_colaboracion', $old_field) === 'grupo_pequeno' ? 'checked' : '' ?> /> Grupo pequeño</label>
                        <label><input type="radio" name="tipo_colaboracion" value="grupo_grande" <?= old_field('tipo_colaboracion', $old_field) === 'grupo_grande' ? 'checked' : '' ?> /> Grupo grande</label>
                        <?= field_error('tipo_colaboracion', $errors) ?>
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>Rol y habilidades</legend>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="lenguaje_fuerte">Lenguaje que dominas más</label>
                        <select id="lenguaje_fuerte" name="lenguaje_fuerte">
                            <option value="PHP" <?= old_field('lenguaje_fuerte', $old_field) === 'PHP' ? 'selected' : '' ?>>PHP</option>
                            <option value="JS" <?= old_field('lenguaje_fuerte', $old_field) === 'JS' ? 'selected' : '' ?>>JS</option>
                            <option value="PYTHON" <?= old_field('lenguaje_fuerte', $old_field) === 'PYTHON' ? 'selected' : '' ?>>PYTHON</option>
                            <option value="JAVA" <?= old_field('lenguaje_fuerte', $old_field) === 'JAVA' ? 'selected' : '' ?>>JAVA</option>
                            <option value="OTRO" <?= old_field('lenguaje_fuerte', $old_field) === 'OTRO' ? 'selected' : '' ?>>OTRO</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="experiencia_proyectos">Años de experiencia</label>
                        <input type="number" id="experiencia_proyectos" name="experiencia_proyectos" value="<?= e(old_field('experiencia_proyectos', $old_field)) ?>" min="0" max="50">
                        <?= field_error('experiencia_proyectos', $errors) ?>
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <p>Rol habitual</p>
                        <label><input type="radio" name="rol_habitual" value="frontend" <?= old_field('rol_habitual', $old_field) === 'frontend' ? 'checked' : '' ?> /> Frontend</label>
                        <label><input type="radio" name="rol_habitual" value="backend" <?= old_field('rol_habitual', $old_field) === 'backend' ? 'checked' : '' ?> /> Backend</label>
                        <label><input type="radio" name="rol_habitual" value="fullstack" <?= old_field('rol_habitual', $old_field) === 'fullstack' ? 'checked' : '' ?> /> Fullstack</label>
                        <label><input type="radio" name="rol_habitual" value="devops" <?= old_field('rol_habitual', $old_field) === 'devops' ? 'checked' : '' ?> /> DevOps</label>
                        <?= field_error('rol_habitual', $errors) ?>
                    </div>

                    <div class="form-group">
                        <p>Forma de aprendizaje</p>
                        <label><input type="radio" name="aprendizaje_preferido" value="autodidacta" <?= old_field('aprendizaje_preferido', $old_field) === 'autodidacta' ? 'checked' : '' ?> /> Autodidacta</label>
                        <label><input type="radio" name="aprendizaje_preferido" value="guiado" <?= old_field('aprendizaje_preferido', $old_field) === 'guiado' ? 'checked' : '' ?> /> Guiado</label>
                        <label><input type="radio" name="aprendizaje_preferido" value="colaborativo" <?= old_field('aprendizaje_preferido', $old_field) === 'colaborativo' ? 'checked' : '' ?> /> Colaborativo</label>
                        <?= field_error('aprendizaje_preferido', $errors) ?>
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>Dinámica y comunicación</legend>

                <div class="grid-2">
                    <div class="form-group">
                        <p>Disponibilidad (hora inicio–fin)</p>
                        <div class="horario">
                            De <input type="time" id="hora_inicio" name="hora_inicio" value="<?= e(old_field('hora_inicio', $old_field)) ?>">
                            a <input type="time" id="hora_fin" name="hora_fin" value="<?= e(old_field('hora_fin', $old_field)) ?>">
                        </div>
                        <?= field_error('hora_fin', $errors) ?>
                    </div>

                    <div class="form-group">
                        <label for="frecuencia_reuniones">Frecuencia ideal de reuniones</label>
                        <select id="frecuencia_reuniones" name="frecuencia_reuniones">
                            <option value="DIARIA" <?= old_field('frecuencia_reuniones', $old_field) === 'DIARIA' ? 'selected' : '' ?>>DIARIA</option>
                            <option value="SEMANAL" <?= old_field('frecuencia_reuniones', $old_field) === 'SEMANAL' ? 'selected' : '' ?>>SEMANAL</option>
                            <option value="QUINCENAL" <?= old_field('frecuencia_reuniones', $old_field) === 'QUINCENAL' ? 'selected' : '' ?>>QUINCENAL</option>
                            <option value="NECESARIO" <?= old_field('frecuencia_reuniones', $old_field) === 'NECESARIO' ? 'selected' : '' ?>>SOLO CUANDO SEA NECESARIO</option>
                        </select>
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <p>Tipo de comunicación preferida</p>
                        <label><input type="radio" name="comunicacion" value="sincrona" <?= old_field('comunicacion', $old_field) === 'sincrona' ? 'checked' : '' ?> /> Síncrona</label>
                        <label><input type="radio" name="comunicacion" value="asincrona" <?= old_field('comunicacion', $old_field) === 'asincrona' ? 'checked' : '' ?> /> Asíncrona</label>
                        <label><input type="radio" name="comunicacion" value="mixta" <?= old_field('comunicacion', $old_field) === 'mixta' ? 'checked' : '' ?> /> Mixta</label>
                        <?= field_error('comunicacion', $errors) ?>
                    </div>

                    <?php
                    $old_herramientas = old_field('herramientas', $old_field) ?: [];
                    ?>

                    <div class="form-group">
                        <p>Herramientas que usas</p>
                        <label><input type="checkbox" name="herramientas[]" value="GitHub" <?= in_array('GitHub', $old_herramientas) ? 'checked' : '' ?> /> GitHub</label>
                        <label><input type="checkbox" name="herramientas[]" value="Discord" <?= in_array('Discord', $old_herramientas) ? 'checked' : '' ?> /> Discord</label>
                        <label><input type="checkbox" name="herramientas[]" value="Slack" <?= in_array('Slack', $old_herramientas) ? 'checked' : '' ?> /> Slack</label>
                        <label><input type="checkbox" name="herramientas[]" value="Trello" <?= in_array('Trello', $old_herramientas) ? 'checked' : '' ?> /> Trello</label>
                        <label><input type="checkbox" name="herramientas[]" value="Otras" <?= in_array('Otras', $old_herramientas) ? 'checked' : '' ?> /> Otras</label>
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>Organización y bienestar</legend>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="gestion_tiempo">Gestión del tiempo</label>
                        <select id="gestion_tiempo" name="gestion_tiempo">
                            <option value="BAJA" <?= old_field('gestion_tiempo', $old_field) === 'BAJA' ? 'selected' : '' ?>>BAJA</option>
                            <option value="MEDIA" <?= old_field('gestion_tiempo', $old_field) === 'MEDIA' ? 'selected' : '' ?>>MEDIA</option>
                            <option value="ALTA" <?= old_field('gestion_tiempo', $old_field) === 'ALTA' ? 'selected' : '' ?>>ALTA</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="estres_proyecto">Estrés en proyectos (1–5)</label>
                        <input type="range" id="estres_proyecto" name="estres_proyecto" min="1" value="<?= e(old_field('estres_proyecto', $old_field)) ?>" max="5">
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <p>Ambiente preferido</p>
                        <label><input type="radio" name="preferencia_espacio" value="silencio" <?= old_field('preferencia_espacio', $old_field) === 'silencio' ? 'checked' : '' ?> /> Silencio</label>
                        <label><input type="radio" name="preferencia_espacio" value="ruido_blanco" <?= old_field('preferencia_espacio', $old_field) === 'ruido_blanco' ? 'checked' : '' ?> /> Ruido blanco</label>
                        <label><input type="radio" name="preferencia_espacio" value="musica" <?= old_field('preferencia_espacio', $old_field) === 'musica' ? 'checked' : '' ?> /> Música</label>
                        <?= field_error('preferencia_espacio', $errors) ?>
                    </div>

                    <div class="form-group">
                        <label for="estrategia_manejo_estres">Cómo manejas el estrés (máx. 200)</label>
                        <textarea id="estrategia_manejo_estres" name="estrategia_manejo_estres" maxlength="200" rows="5"><?= e(old_field('estrategia_manejo_estres', $old_field)) ?></textarea>
                        <?= field_error('estrategia_manejo_estres', $errors) ?>
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>Logística</legend>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="dispositivo">Dispositivo principal</label>
                        <select id="dispositivo" name="dispositivo">
                            <option value="PORTATIL" <?= old_field('dispositivo', $old_field) === 'PORTATIL' ? 'selected' : '' ?>>PORTÁTIL</option>
                            <option value="SOBREMESA" <?= old_field('dispositivo', $old_field) === 'SOBREMESA' ? 'selected' : '' ?>>SOBREMESA</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="color_equipo">Color del equipo</label>
                        <input type="color" id="color_equipo" name="color_equipo" value="<?= e(old_field('color_equipo', $old_field)) ?>" style="height: 35px;">
                    </div>
                </div>

                <div class="grid-1">
                    <div class="form-group">
                        <p>Sistema operativo</p>
                        <label><input type="radio" name="so_preferido" value="Windows" <?= old_field('so_preferido', $old_field) === 'Windows' ? 'checked' : '' ?> /> Windows</label>
                        <label><input type="radio" name="so_preferido" value="macOS" <?= old_field('so_preferido', $old_field) === 'macOS' ? 'checked' : '' ?> /> macOS</label>
                        <label><input type="radio" name="so_preferido" value="Linux" <?= old_field('so_preferido', $old_field) === 'Linux' ? 'checked' : '' ?> /> Linux</label>
                        <?= field_error('so_preferido', $errors) ?>
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>Observaciones</legend>

                <div class="grid-1">
                    <div class="form-group">
                        <label for="comentarios">Comentarios (máx. 300)</label>
                        <textarea id="comentarios" name="comentarios" maxlength="300"><?= e(old_field('comentarios', $old_field)) ?></textarea>
                        <?= field_error('comentarios', $errors) ?>
                    </div>
                </div>
            </fieldset>

            <button type="submit">Enviar</button>
        </form>
        <p><a href="/index.php">Ir a Parte 1 (clásica sin AJAX)</a></p>
        <p><a href="logout.php">Cerrar sesión</a></p>
    </main>

    <footer>
        <p>&copy; 2025 - Proyecto Mini CRUD Ajax II | Alizon Rosales 2 DAW</p>
    </footer>

</body>

</html>