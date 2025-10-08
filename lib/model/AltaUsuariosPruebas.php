<?php
// Genera contraseña y salt para insertar en la BD.
        $usuario = 'administrador@seseaslp.org';
        $usuario_data = '{"base": "usuario", "action": "upd", "nombre": "Administrador", "apellidos": "SESEA SLP", "usuario": "administrador@seseaslp.org", "contrasena_un_uso": {"v": [], "e": []}, "correo_electronico": "danicervanteslimon@gmail.com", "u_perfil": {"v": ["1"], "e": []}, "actor": null, "institucion": null, "actor_municipio": null, "institucion_municipio": null, "actor_catalogo": null, "actor_elemento": null, "perfil": "1", "creo": "1", "modifico": [{"usuario": "1", "fecha": "2024-04-02 09:31:00"}, {"usuario": "1", "fecha": "2024-04-16 18:57:01"}, {"usuario": "2", "fecha": "2024-06-11 09:35:21"}], "fecha": "2024-04-02 00:00:00", "modificacion": "2024-06-11 09:35:21", "activo": "1", "ip": "189.156.232.195", "token": "555ec8aee93f30d50cdefd026abfe18f89bcea051af8d036bf755d8d3243edc75f284cad0c778688d319d7989959949bd3dbebd48956122771c01f733c78c6fd", "activo_correo": false}';
        $perfil = 1;
        $contrasena = '12345678';

			$contrasena = hash('sha512', $contrasena);
			$salt = hash('sha512', uniqid(mt_rand(), true));
			// $stmt = $this->conectDB->conn->prepare('
            echo $query = '
				INSERT INTO usuario (
					usuario,
					usuario_data,
					perfil,
					contrasena,
					salt,
					fecha,
					activo 
				)
				VALUES (
					'.$usuario.',
					'.$usuario_data.',
					'.$perfil.',
					'.$contrasena.',
					'.$salt.',
					NOW(),
					1
				)';
?>