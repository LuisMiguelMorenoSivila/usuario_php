<?php
    // 1° Cargamos archivo con configuración
    include 'conf.php';

    // 2° Analizamos módulo solicitado por $_GET['id']
    // si se solicitó módulo ? lo toma : sino carga el módulo por defecto
    $modulo = (isset($_GET['id'])) ? $_GET['id'] : MODULO_DEFECTO;
    // si el módulo que acabamos de tomar no existe en el array ? toma el por defecto
    if (empty($conf[$modulo])) $modulo = MODULO_DEFECTO;
    
    // 3° Buscamos su layout en el array: si no se declaró le asignamos el por defecto
    if (empty($conf[$modulo]['layout'])) $conf[$modulo]['layout'] = LAYOUT_DEFECTO;	
    
    // 4° Ahora obtenemos ruta de los archivos a cargar
    $path_layout = LAYOUT_PATH.'/'.$conf[$modulo]['layout'];	// ruta del Layout
    $path_modulo = MODULO_PATH.'/'.$conf[$modulo]['archivo'];	// ruta del Módulo
    
    // 5° Cargamos otras variable somo por ejemplo el título
    $titulo = $conf[$modulo]['titulo'];
    // y tooooodas las otras variables que necesite
    
    if (file_exists($path_layout)){			// Si existe el archivo de layout
        include( $path_layout );			// lo carga (..Y SE CARGA LA PÁGINA )
    }else{									// sino, si falla, intenta cargar el módulo
        if (file_exists( $path_modulo )){	// si lo encuentra
            include( $path_modulo );		// lo carga.
        }else{								// sino, avisa que no existe, muestra mensaje
            die('Error al cargar el módulo <b>'.$modulo.'</b> inténtelo más tarde');
        }
    }

?>