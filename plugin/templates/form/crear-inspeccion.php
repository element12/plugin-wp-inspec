<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Formulario Bootstrap con Mapa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        #map {
            height: 300px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
    </style>
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow-lg">
            <div class="card-body">
                <h2 class="text-center mb-4">Formulario solicitud inspección</h2>
                <form id="miFormulario" class="row g-3" enctype="multipart/form-data" novalidate>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Razón social *</label>
                            <input type="text" class="form-control" name="razon_social" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Representante legal *</label>
                            <input type="text" class="form-control" name="representante_legal" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nombre Comercial</label>
                            <input type="text" class="form-control" name="nombre_comercial">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nit *</label>
                            <input type="text" class="form-control" name="nit" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Dirección *</label>
                            <input type="text" class="form-control" name="direccion" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Barrio o Vereda *</label>
                            <input list="barrios" class="form-control" name="barrios" id="barrios-input" required>
                            <datalist id="barrios">
                                <?php foreach ($barrios as $nombre): ?>
                                    <option value="<?php echo esc_attr($nombre); ?>">
                                    <?php endforeach; ?>
                            </datalist>
                        </div>
                        <!-- Mapa -->
                        <div class="col-12">
                            <label class="form-label">Ubicación en el mapa</label>
                            <div id="map"></div>
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <input type="text" id="lat" name="lat" hidden class="form-control" placeholder="Latitud"
                                        readonly>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" id="lng" name="lng" hidden class="form-control" placeholder="Longitud"
                                        readonly>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Teléfono del contacto *</label>
                            <input type="tel" class="form-control" name="telefono_contacto" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nombre del contacto *</label>
                            <input type="text" class="form-control" name="nombre_contacto" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Correo electrónico *</label>
                            <input type="email" class="form-control" name="correo_contacto" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Confirmación de correo electrónico *</label>
                            <input type="email" class="form-control" name="correo_confirmacion" required>
                        </div>

                        <!-- Campos adicionales -->
                        <div class="col-md-6">
                            <label class="form-label">Número de empleados</label>
                            <input type="number" class="form-control" name="numero_empleados" min="0">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">CIIU actividad económica *</label>
                            <input type="number" class="form-control" name="actividad_economica">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Área del establecimiento *</label>
                            <input type="text" class="form-control" name="area_establecimiento" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">¿Cuenta con concepto de uso de suelos? *</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="uso_suelos" value="si" required>
                                <label class="form-check-label">Sí</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="uso_suelos" value="no" required>
                                <label class="form-check-label">No</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">¿Cuenta con certificado de Cámara de Comercio de Facatativá?
                                *</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="camara_comercio" value="si" required>
                                <label class="form-check-label">Sí</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="camara_comercio" value="no" required>
                                <label class="form-check-label">No</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">¿Transforman o comercian con Materiales Peligrosos?</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="materiales_peligrosos" value="si">
                                <label class="form-check-label">Sí</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="materiales_peligrosos" value="no">
                                <label class="form-check-label">No</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">¿Cuenta con plan de emergencias (Decreto 1072 de
                                2015)?</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="plan_emergencias" value="si">
                                <label class="form-check-label">Sí</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="plan_emergencias" value="no">
                                <label class="form-check-label">No</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">¿Cuenta con brigada de emergencias?</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="brigada_emergencias" value="si">
                                <label class="form-check-label">Sí</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="brigada_emergencias" value="no">
                                <label class="form-check-label">No</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="rut" class="form-label">RUT *</label>
                            <input type="file" class="form-control" id="rut" name="rut" accept=".pdf,.jpg,.png"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label for="pago_der" class="form-label">Comprobante de pago de derechos de inspecciones
                                *</label>
                            <input type="file" class="form-control" id="pago_der" name="pago_der" accept=".pdf,.jpg,.png"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label for="camara" class="form-label">Certificado de Cámara de Comercio de Facatativá
                                *</label>
                            <input type="file" class="form-control" id="camara" name="camara" accept=".pdf,.jpg,.png"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label for="uso_suelos_doc" class="form-label">Concepto de Uso de Suelos</label>
                            <input type="file" class="form-control" id="uso_suelos_doc" name="uso_suelos_doc"
                                accept=".pdf,.jpg,.png">
                        </div>
                    </div>
                    <button id="abrirModalBtn" type="button" class="btn btn-success w-100 mt-4">Enviar</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Confirmación -->
    <div class="modal fade" id="modalConfirmacion" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmar datos ingresados</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="resumenFormulario"></div> <!-- Aquí se cargan todos los inputs -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Modificar</button>
                    <button type="button" class="btn btn-primary" id="btnContinuar">Continuar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalDatos" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tratamiento de datos personales</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p><span>Cuerpo de Bomberos Voluntarios de Madrid</span></p>
                    <p><span>Mediante la presente, <strong>AUTORIZO</strong> de manera previa, expresa e informada al
                            Cuerpo de Bomberos Voluntarios de Madrid para que consulte, recolecte, almacene, use,
                            circule y trate los datos personales que suministro a trav&eacute;s de la radicaci&oacute;n
                            de mi solicitud.</span></p>
                    <p><span>Esta autorizaci&oacute;n se otorga en cumplimiento de <strong>la Ley 1581 de 2012</strong>
                            &quot;Por la cual se dictan disposiciones generales para la protecci&oacute;n de datos
                            personales&quot; y el Decreto 1377 de 2013 que la reglamenta, con el fin de que la entidad,
                            como responsable del tratamiento, gestione mis datos &uacute;nicamente para:</span></p>
                    <p><span>Tramitar la solicitud de inspecci&oacute;n t&eacute;cnica ocular presentada</span></p>
                    <p><span>Realizar las <strong>inspecciones t&eacute;cnicas</strong> y verificaciones de seguridad
                            solicitadas</span></p>
                    <p><span>Expedir conceptos t&eacute;cnicos y certificaciones correspondientes</span></p>
                    <p><span>Comunicar decisiones y requerimientos relacionados con mi solicitud</span></p>
                    <p><span>Cumplir obligaciones legales y normativas aplicables</span></p>
                    <p><span>La entidad se compromete a observar los principios de <strong>legalidad, finalidad,
                                veracidad, transparencia, acceso restringido, seguridad y confidencialidad</strong>
                            establecidos en la normativa de protecci&oacute;n de datos personales.</span></p>
                    <p><strong><span>PERSONA DE CONTACTO AUTORIZADA</span></strong></p>
                    <p><span>As&iacute; mismo, <strong>AUTORIZO</strong> expresamente al Cuerpo de Bomberos Voluntarios
                            de Madrid para que se comunique y comparta informaci&oacute;n relacionada con mi solicitud
                            con la persona de contacto referenciada en el formulario de solicitud, quien podr&aacute;
                            actuar en mi representaci&oacute;n para efectos de:</span><span>&nbsp;</span></p>
                    <p><span>Recibir comunicaciones oficiales</span></p>
                    <p><span>Coordinar inspecciones y visitas t&eacute;cnicas</span></p>
                    <p><span>Recibir requerimientos y observaciones</span></p>
                    <p><span>Realizar seguimiento al tr&aacute;mite</span></p>
                    <p><strong><span>DERECHOS DEL TITULAR</span></strong></p>
                    <p><span>Manifiesto haber sido informado(a) sobre mis derechos como titular de datos
                            personales:</span></p>
                    <p><span>Conocer, actualizar y rectificar mis datos personales</span></p>
                    <p><span>Solicitar prueba de esta autorizaci&oacute;n</span></p>
                    <p><span>Ser informado(a) sobre el uso dado a mis datos</span></p>
                    <p><span>Revocar esta autorizaci&oacute;n cuando no sea obligatorio el tratamiento</span></p>
                    <p><span>Presentar quejas ante la Superintendencia de Industria y Comercio</span></p>
                    <p><strong><span>ADVERTENCIA LEGAL SOBRE VERACIDAD DE LA INFORMACI&Oacute;N</span></strong></p>
                    <p><span>IMPORTANTE: El suministro de informaci&oacute;n falsa o la suplantaci&oacute;n de identidad
                            <strong>constituye delitos</strong> sancionados por la legislaci&oacute;n colombiana:</span>
                    </p>
                    <p><strong><span>Falsedad Personal</span></strong></p>
                    <p><span>Seg&uacute;n el art&iacute;culo 296 del C&oacute;digo Penal, modificado por la Ley 2502 de
                            2025, quien suplante la identidad de otra persona o se atribuya datos falsos con el
                            prop&oacute;sito de obtener un provecho indebido o causar perjuicio, ser&aacute; sancionado
                            con multa, la cual podr&aacute; incrementarse hasta en una tercera parte cuando se utilicen
                            medios tecnol&oacute;gicos o de inteligencia artificial para la suplantaci&oacute;n.</span>
                    </p>
                    <p><strong><span>Violaci&oacute;n de Datos Personales</span></strong></p>
                    <p><span>La Ley 1273 de 2009 sanciona el manejo indebido de datos personales con prisi&oacute;n de
                            48 a 96 meses y multa de 100 a 1.000 salarios m&iacute;nimos legales mensuales
                            vigentes.</span></p>
                    <p><strong><span>Falsa Denuncia</span></strong></p>
                    <p><span>El suministro de informaci&oacute;n falsa a autoridades puede configurar falsa denuncia,
                            sancionada con prisi&oacute;n de 16 a 36 meses y multa de 2.66 a 15 salarios m&iacute;nimos
                            legales mensuales vigentes.</span></p>
                    <p><span>Teniendo en cuenta lo anterior en calidad de representante legal o de la marca:</span></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="btnRechazar" data-bs-dismiss="modal">No
                        acepto</button>
                    <button type="button" class="btn btn-primary" id="btnAceptar">Acepto</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de éxito -->
    <div class="modal fade" id="modalExito" tabindex="-1" aria-labelledby="modalExitoLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-success">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="modalExitoLabel">Registro Exitoso</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="modalExitoBody"></div>
                <div class="modal-footer">
                    <button type="button" id="btnExitoAceptar" class="btn btn-success" data-bs-dismiss="modal">Aceptar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de error -->
    <div class="modal fade" id="modalError" tabindex="-1" aria-labelledby="modalErrorLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-danger">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="modalErrorLabel">Error</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="modalErrorBody"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Cargando -->
    <div class="modal fade" id="modalCargando" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center p-4">
                <div class="spinner-border text-danger mb-3" role="status" style="width: 3rem; height: 3rem;">
                    <span class="visually-hidden">Cargando...</span>
                </div>
                <h5>Procesando tu solicitud...</h5>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        var map = L.map('map').setView([4.711, -74.072], 12); // Bogotá
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);

        var marker = L.marker([4.711, -74.072], {
            draggable: true
        }).addTo(map);

        function updateCoords(latlng) {
            document.getElementById("lat").value = latlng.lat.toFixed(6);
            document.getElementById("lng").value = latlng.lng.toFixed(6);
        }

        marker.on("dragend", function(e) {
            updateCoords(e.target.getLatLng());
        });

        map.on("click", function(e) {
            marker.setLatLng(e.latlng);
            updateCoords(e.latlng);
        });
    </script>
    <script>
        const form = document.getElementById('miFormulario');
        const modalConfirmacion = new bootstrap.Modal(document.getElementById('modalConfirmacion'));
        const modalDatos = new bootstrap.Modal(document.getElementById('modalDatos'));
        const abrirModalBtn = document.getElementById("abrirModalBtn");


        abrirModalBtn.addEventListener("click", function(event) {
            event.preventDefault();
            //Forzar validación de Bootstrap
            if (!form.checkValidity()) {
                 event.stopPropagation();
                 form.classList.add('was-validated');
                 return; // Si hay errores no continúa
            }
            // Construir lista de campos y valores
            let resumenHTML = "<ul class='list-group'>";
            Array.from(form.elements).forEach(el => {
                if (!el.name || el.type === "button" || el.type === "submit") return;

                let label = el.closest(".col-md-6, .col-12")?.querySelector("label")?.innerText || el.name;
                let value = "";

                if (el.type === "radio") {
                    if (form.elements[el.name].value === el.value) {
                        value = el.value;
                    } else {
                        return; // evitar duplicados
                    }
                } else if (el.type === "file") {
                    value = el.files.length > 0 ? el.files[0].name : "No adjuntado";
                } else {
                    value = el.value || "No especificado";
                }

                resumenHTML += `<li class="list-group-item"><strong>${label}:</strong> ${value}</li>`;
            });
            resumenHTML += "</ul>";

            document.getElementById("resumenFormulario").innerHTML = resumenHTML;

            modalConfirmacion.show();
        });

        // Si el usuario confirma → mostrar tratamiento de datos
        document.getElementById('btnContinuar').addEventListener('click', () => {
            modalConfirmacion.hide();
            modalDatos.show();
        });

        // Aceptar tratamiento de datos → enviar formulario
        document.getElementById('btnAceptar').addEventListener('click', async function(e) {
            modalDatos.hide();
            e.preventDefault();

            const formData = new FormData(form);

            const now = new Date();
			const opciones = { 
				year: 'numeric', month: '2-digit', day: '2-digit',
				hour: '2-digit', minute: '2-digit', second: '2-digit',
				hour12: false,
				timeZone: 'America/Bogota'
			};
			const fechaHora = now.toLocaleString('es-CO', opciones);
			formData.append('fechaHora', fechaHora);

            var modalCargando = new bootstrap.Modal(document.getElementById("modalCargando"));
            modalCargando.show();

            const respuesta = await fetch("https://bomberosmadridb31.com/wp-json/formulario/v1/enviar", {
				method: "POST",
				body: formData
			});

            const result = await respuesta.json();
            if (result.success) {
                document.getElementById("modalExitoBody").innerText = "¡Hemos recibido su solicitud de inspección bajo el número de radicado " + result.id + "!";
                var modalExito = new bootstrap.Modal(document.getElementById("modalExito"));
                modalCargando.hide();
                modalExito.show();
                document.getElementById("btnExitoAceptar").onclick = function() {
                    location.reload();
                };
            } else {
                document.getElementById("modalErrorBody").innerText = "Error: " + JSON.stringify(result.error);
                modalCargando.hide();
                var modalError = new bootstrap.Modal(document.getElementById("modalError"));
                modalError.show();
            }
        });

        // Rechazar tratamiento de datos → solo cerrar modal
        document.getElementById('btnRechazar').addEventListener('click', () => {
            modalDatos.hide();
            document.getElementById("modalErrorBody").innerText = "El Cuerpo de Bomberos Voluntario de Madrid para la ejecución de sus funciones en relación a su solicitud requiere de la aceptación de tratamiento de datos personales, si desea obtener mayor información de la razón puede comunicarse enviando un correo a:bomberosmadridb31@gmail.com; Su solicitud NO fue radicada.";
            var modalError = new bootstrap.Modal(document.getElementById("modalError"));
            modalError.show();
        });
    </script>

</body>

</html>