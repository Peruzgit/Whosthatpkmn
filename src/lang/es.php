<?php
// Spanish texts: same keys as it.php.
return [
    'site.tagline' => 'Minijuegos Pokémon · Generaciones I–V',
    'site.footer'  => 'Juego no oficial hecho por fans · Datos de PokeAPI · Pokémon es una marca registrada de Nintendo, Game Freak y The Pokémon Company',
    'site.kofi'    => 'Invítame a un café en Ko-fi',
    'nav.home'     => 'Inicio',
    'nav.aria'     => 'Minijuegos',
    'header.language' => 'Idioma',
    'header.kofi'     => 'Apóyame',

    'settings.button'    => 'Ajustes',
    'settings.title'     => 'Ajustes',
    'settings.music'     => 'Música de fondo',
    'settings.music_vol' => 'Volumen de la música',
    'settings.sfx'       => 'Efectos de sonido',
    'settings.sfx_vol'   => 'Volumen de los efectos',
    'settings.anim'      => 'Animaciones',
    'settings.cb'        => 'Colores para daltónicos',
    'settings.cb_note'   => '(azul y naranja en lugar de verde y rojo)',
    'settings.stats'     => 'Estadísticas',
    'settings.reset'     => 'Restablecer estadísticas',
    'settings.note'      => 'La música es una pieza original de estilo 8 bits. Los ajustes se guardan en este navegador.',
    'settings.close'     => 'Cerrar',

    'games.classic.title'    => 'Clásico',
    'games.classic.desc'     => 'Adivina el Pokémon a partir de pistas: tipos, generación, color, fase, altura y peso.',
    'games.silhouette.title' => 'Silueta',
    'games.silhouette.desc'  => '¿Quién se esconde tras la sombra?',
    'games.anagram.title'    => 'Anagrama',
    'games.anagram.desc'     => 'Ordena las letras del nombre.',
    'games.effective.title'  => 'Supereficaz',
    'games.effective.desc'   => '¿Cuánto daño hace ese movimiento? Pon a prueba tu tabla de tipos.',
    'games.grid.title'       => 'Cuadrícula',
    'games.grid.desc'        => 'Rellena la cuadrícula de 3×3 con Pokémon que cumplan la fila y la columna.',
    'games.groups.title'     => 'Grupos',
    'games.groups.desc'      => '16 Pokémon, 4 grupos ocultos: descubre qué tienen en común.',

    'game.daily'     => 'Diario',
    'game.practice'  => 'Práctica',
    'game.help_aria' => 'Cómo jugar',
    'game.new_round' => 'Nueva partida',
    'game.give_up'   => 'Rendirse',
    'game.hints'     => 'Pistas',
    'game.got_it'    => 'Entendido',
    'game.name_aria' => 'Nombre del Pokémon',

    'home.today'        => 'Retos de hoy',
    'home.done'         => '{done} de {total} completados',
    'home.all_done'     => ' — ¡bien hecho!',
    'home.soon'         => 'Próximamente',
    'home.badge_won_1'  => 'Hoy: resuelto en 1 intento',
    'home.badge_won_n'  => 'Hoy: resuelto en {n} intentos',
    'home.badge_lost'   => 'Hoy: no resuelto',
    'home.badge_doing'  => 'Hoy: en curso',
    'home.badge_todo'   => 'Hoy: por jugar',
    'home.streak'       => 'Racha',
    'home.best_streak'  => 'Mejor racha',
    'home.average'      => 'Media',
    'home.record'       => 'Récord',

    'classic.placeholder' => 'Escribe el nombre de un Pokémon…',
    'classic.col.pokemon' => 'Pokémon', 'classic.col.type1' => 'Tipo 1', 'classic.col.type2' => 'Tipo 2', 'classic.col.gen' => 'Gen.',
    'classic.col.color' => 'Color', 'classic.col.stage' => 'Fase', 'classic.col.height' => 'Altura', 'classic.col.weight' => 'Peso',
    'silhouette.placeholder' => '¿Quién es ese Pokémon?',
    'silhouette.alt'         => 'Silueta del Pokémon misterioso',
    'anagram.placeholder'    => 'Escribe el nombre…',
    'anagram.try'            => 'Probar',
    'anagram.shuffle'        => 'Mezclar',
    'anagram.letters_aria'   => 'Letras para ordenar',
    'effective.move'         => 'Un movimiento de tipo',
    'effective.versus'       => 'contra',
    'effective.answers_aria' => 'Eficacia',
    'grid.aria'              => 'Cuadrícula de 3 por 3',
    'grid.cancel'            => 'Cancelar',
    'groups.aria'            => 'Pokémon para agrupar',
    'groups.mix'             => 'Mezclar',
    'groups.clear'           => 'Deseleccionar',
    'groups.send'            => 'Enviar',

    'help.title' => 'Cómo jugar',
    'help.classic' => <<<'HTML'
        <p>Adivina el Pokémon secreto (del n.º 1 al n.º 649). Tras cada intento, cada casilla se colorea:</p>
        <ul>
          <li><b class="chip ok">Verde</b> valor correcto</li>
          <li><b class="chip part">Amarillo</b> el tipo está, pero en la otra posición</li>
          <li><b class="chip no">Rojo</b> valor incorrecto</li>
          <li>▲ / ▼ el valor del Pokémon secreto es mayor / menor</li>
        </ul>
        <p>Tras 3, 6 y 9 fallos se desbloquean algunas pistas: solo las verás si haces clic en ellas.</p>
        <p>Los tipos son los de Pokémon Negro y Blanco (sin tipo Hada). La fase evolutiva también cuenta las formas bebé (p. ej., Clefairy = fase 2).</p>
        <p><b>Diario</b>: el mismo Pokémon para todos, cambia a medianoche (hora italiana). <b>Práctica</b>: partidas ilimitadas, puedes elegir las generaciones.</p>
        HTML,
    'help.silhouette' => <<<'HTML'
        <p>Adivina el Pokémon por su silueta (del n.º 1 al n.º 649). Empieza con el zoom en un detalle: tras cada fallo la vista se amplía. Los intentos son ilimitados.</p>
        <p>Tras 3, 5 y 7 fallos se desbloquean algunas pistas: tipo, generación y primera letra. Solo las verás si haces clic en ellas.</p>
        <p><b>Diario</b>: la misma silueta para todos, cambia a medianoche (hora italiana). <b>Práctica</b>: partidas ilimitadas, puedes elegir las generaciones.</p>
        HTML,
    'help.anagram' => <<<'HTML'
        <p>Las letras del nombre de un Pokémon (del n.º 1 al n.º 649) se han mezclado: ordénalas y escribe el nombre. Mientras escribes, las letras que usas se apagan.</p>
        <p>Los espacios, puntos y guiones no cuentan: <b>Mr. Mime</b> se convierte en MRMIME. No hay Pokémon con números ni símbolos en el nombre.</p>
        <p>Tras 2, 4 y 6 fallos se desbloquean algunas pistas: tipo, primera letra y silueta. Solo las verás si haces clic en ellas.</p>
        <p><b>Diario</b>: el mismo anagrama para todos, cambia a medianoche (hora italiana). <b>Práctica</b>: partidas ilimitadas, puedes elegir las generaciones.</p>
        HTML,
    'help.effective' => <<<'HTML'
        <p>En cada pregunta elige lo eficaz que es el movimiento contra el Pokémon: <b>×0</b> (no le afecta), <b>×¼</b>, <b>×½</b> (no es muy eficaz), <b>×1</b>, <b>×2</b> o <b>×4</b> (supereficaz).</p>
        <p>Si el Pokémon tiene dos tipos, los multiplicadores se multiplican: Fuego contra Planta/Acero = ×2 × ×2 = ×4.</p>
        <p>Tienes 3 intentos por pregunta: <b>3 puntos</b> si aciertas a la primera, 2 a la segunda y 1 a la tercera. Tras cada fallo se desbloquea una pista sobre la pregunta.</p>
        <p>La tabla de tipos es la de la Generación V: sin tipo Hada, y Acero también resiste Fantasma y Siniestro.</p>
        <p><b>Diario</b>: 10 preguntas, las mismas para todos (30 puntos como máximo). <b>Práctica</b>: preguntas sin fin, hasta que falles una pregunta 3 veces.</p>
        HTML,
    'help.grid' => <<<'HTML'
        <p>Rellena las 9 casillas: cada una pide un Pokémon (del n.º 1 al n.º 649) que cumpla tanto su <b>fila</b> como su <b>columna</b>. Por ejemplo <i>tipo Fuego</i> × <i>Generación I</i>: Charmander, Vulpix, Ponyta…</p>
        <p>Cada Pokémon solo se puede usar una vez. Los intentos son ilimitados: la puntuación es cuántos usas (9 = perfecto).</p>
        <p>Algunos criterios: <b>Forma básica</b> = primera fase de una línea que evoluciona; <b>Evolución final</b> = ha evolucionado y no evoluciona más; <b>No evoluciona</b> = sin ninguna evolución. Las formas bebé cuentan como formas básicas. Los tipos, pesos y alturas son los de la Generación V.</p>
        <p>Tras 2, 4 y 6 fallos se desbloquean algunas pistas: cuántas respuestas tiene cada casilla, primeras letras y una respuesta.</p>
        <p><b>Diario</b>: la misma cuadrícula para todos, cambia a medianoche (hora italiana). <b>Práctica</b>: cuadrículas ilimitadas.</p>
        HTML,
    'help.groups' => <<<'HTML'
        <p>Hay 16 Pokémon repartidos en <b>4 grupos ocultos</b> de 4: descubre qué tienen en común. Selecciona 4 Pokémon y pulsa <b>Enviar</b>; si forman un grupo, aparece su nombre.</p>
        <p>Los grupos van del más fácil al más difícil:
          <span class="lv lv1">amarillo</span> <span class="lv lv2">verde</span> <span class="lv lv3">azul</span> <span class="lv lv4">morado</span>.
          Algunos son sencillos (mismo tipo, misma generación), otros son más rebuscados: evolucionan con una piedra o por intercambio, son iniciales, fósiles, bebés, solo hembras…</p>
        <p>Cada Pokémon pertenece a un solo grupo. Si aciertas 3 de 4, te lo decimos. Tienes <b>4 fallos</b>: tras cada uno se desbloquea el nombre de un grupo, empezando por el más difícil.</p>
        <p>Datos de la Generación V. <b>Diario</b>: el mismo puzle para todos. <b>Práctica</b>: puzles ilimitados.</p>
        HTML,

    'err.unknown_game'   => 'Juego o modo desconocido.',
    'err.round_over'     => 'La partida ha terminado.',
    'err.practice_only'  => 'Solo en modo práctica.',
    'err.unknown_action' => 'Acción desconocida.',
    'err.hint_missing'   => 'Esta pista no existe.',
    'err.hint_locked'    => 'Esta pista aún está bloqueada.',
    'err.not_found'      => 'Pokémon no encontrado.',
    'err.already_tried'  => 'Ya lo has probado.',
    'err.type_name'      => 'Escribe el nombre del Pokémon.',
    'err.invalid_answer' => 'Respuesta no válida.',
    'err.answer_tried'   => 'Ya has probado esta respuesta.',
    'err.pick_cell'      => 'Elige una casilla.',
    'err.cell_full'      => 'Esta casilla ya está ocupada.',
    'err.in_grid'        => '{name} ya está en la cuadrícula: cada Pokémon solo se puede usar una vez.',
    'err.select4'        => 'Selecciona 4 Pokémon.',
    'err.only_free'      => 'Selecciona solo Pokémon que sigan en juego.',
    'err.combo_tried'    => 'Ya has probado esta combinación.',

    'hint.initial'        => 'Primera letra',
    'hint.name_length'    => 'Longitud del nombre',
    'hint.silhouette'     => 'Silueta',
    'hint.type'           => 'Tipo',
    'hint.generation'     => 'Generación',
    'hint.pokemon_types'  => 'Tipos del Pokémon',
    'hint.per_type'       => 'Efecto en cada tipo',
    'hint.counts'         => 'Cuántas respuestas',
    'hint.initials'       => 'Primeras letras',
    'hint.one_solution'   => 'Una respuesta',
    'hint.group1'         => 'Un grupo',
    'hint.group2'         => 'Otro grupo',
    'hint.group3'         => 'Un tercer grupo',
    'hint.starts_with'    => 'El nombre empieza por «{letter}»',
    'hint.letters'        => 'El nombre tiene {n} letras',
    'hint.attack_on'      => '{attack} contra {type} {mult}',
    'hint.counts_text'    => 'Cada casilla vacía muestra cuántas respuestas válidas tiene',
    'hint.initials_text'  => 'Cada casilla vacía muestra la primera letra de una respuesta',
    'hint.goes_in'        => '«{name}» va en {row} × {col}',
    'hint.no_empty'       => 'No hay casillas vacías',

    'score.tries'  => 'intentos',
    'score.points' => 'puntos',
    'score.errors' => 'fallos',

    'type.normal' => 'Normal', 'type.fire' => 'Fuego', 'type.water' => 'Agua', 'type.grass' => 'Planta', 'type.electric' => 'Eléctrico',
    'type.ice' => 'Hielo', 'type.fighting' => 'Lucha', 'type.poison' => 'Veneno', 'type.ground' => 'Tierra', 'type.flying' => 'Volador',
    'type.psychic' => 'Psíquico', 'type.bug' => 'Bicho', 'type.rock' => 'Roca', 'type.ghost' => 'Fantasma', 'type.dragon' => 'Dragón',
    'type.dark' => 'Siniestro', 'type.steel' => 'Acero', 'type.none' => 'Ninguno',
    'color.black' => 'Negro', 'color.blue' => 'Azul', 'color.brown' => 'Marrón', 'color.gray' => 'Gris', 'color.green' => 'Verde',
    'color.pink' => 'Rosa', 'color.purple' => 'Morado', 'color.red' => 'Rojo', 'color.white' => 'Blanco', 'color.yellow' => 'Amarillo',

    'crit.type'       => 'Tipo {type}',
    'crit.gen'        => 'Generación {gen}',
    'crit.color'      => 'Color: {color}',
    'crit.initial'    => 'El nombre empieza por {letter}',
    'crit.stage1'     => 'Forma básica',
    'crit.stage2'     => 'Fase 2',
    'crit.stage3'     => 'Fase 3',
    'crit.final'      => 'Evolución final',
    'crit.noevo'      => 'No evoluciona',
    'crit.legendary'  => 'Legendario o singular',
    'crit.legendaries'=> 'Legendarios y singulares',
    'crit.mono'       => 'Un solo tipo',
    'crit.dual'       => 'Dos tipos',
    'crit.heavy100'   => 'Pesa 100 kg o más',
    'crit.light5'     => 'Pesa menos de 5 kg',
    'crit.tall2'      => 'Mide 2 m o más',
    'crit.small50'    => 'Mide menos de 50 cm',
    'crit.starter'    => 'Iniciales y sus evoluciones',
    'crit.eevee'      => 'Eevee y sus evoluciones',
    'crit.wings'      => 'Tienen alas',
    'crit.quadruped'  => 'Caminan a cuatro patas',
    'crit.nolimbs'    => 'Sin brazos ni piernas',
    'crit.baby'       => 'Pokémon bebé',
    'crit.fossil'     => 'Revividos a partir de un fósil',
    'crit.stone'      => 'Evolucionan con una piedra',
    'crit.heavy200'   => 'Pesan 200 kg o más',
    'crit.trade'      => 'Evolucionan por intercambio',
    'crit.friendship' => 'Evolucionan por amistad',
    'crit.genderless' => 'Sin género',
    'crit.female'     => 'Solo hembras',
    'crit.male'       => 'Solo machos',
    'crit.pseudo'     => 'Líneas pseudolegendarias',
    'crit.tiny'       => 'Miden 30 cm o menos',

    'js.connection_error' => 'Error de conexión.',
    'js.tries'            => 'Intentos: {n}',
    'js.errors'           => 'Fallos: {e}/{max}',
    'js.unlock_1'         => 'Se desbloquea tras 1 fallo',
    'js.unlock_n'         => 'Se desbloquea tras {n} fallos',
    'js.left_1'           => 'Falta 1',
    'js.left_n'           => 'Faltan {n}',
    'js.click_reveal'     => 'Haz clic para descubrirla',
    'js.was_won'          => '¡Era {name}!',
    'js.was_lost'         => 'Era {name}…',
    'js.won'              => '¡Lo has conseguido!',
    'js.lost'             => '¡Qué pena!',
    'js.solved_1'         => 'Resuelto en 1 intento.',
    'js.solved_n'         => 'Resuelto en {n} intentos.',
    'js.not_this_time'    => 'Esta vez no ha podido ser.',
    'js.copy_result'      => 'Copiar resultado',
    'js.play_again'       => 'Jugar otra vez',
    'js.next_in'          => 'Próximo reto en {time}',
    'js.streak'           => 'Racha',
    'js.best_streak'      => 'Mejor racha',
    'js.games'            => 'Partidas',
    'js.average'          => 'Media de {label}',
    'js.record'           => 'Récord',
    'js.chart_title'      => 'Partidas por número de {label}',
    'js.copied'           => '¡Copiado!',
    'js.copy_failed'      => 'No se ha podido copiar',
    'js.share_tries'      => '{n} intentos',
    'js.giveup_confirm'   => '¿Seguro que quieres rendirte? Se mostrará la respuesta.',
    'js.generations'      => 'Generaciones:',
    'js.reset_confirm'    => '¿Restablecer todas las estadísticas (rachas, medias, récords) de todos los juegos?',
    'js.kofi'             => '¿Te gusta la web? Invítame a un café',

    'js.eff.status_daily'    => 'Pregunta {n} de {total} · {points} puntos',
    'js.eff.status_practice' => 'Pregunta {n} · {points} puntos',
    'js.eff.right'           => '¡Correcto! {attack} contra {name}: {label} (+{points})',
    'js.eff.wrong'           => 'Era {label}: {attack} contra {name}',
    'js.eff.master'          => '¡Maestro de los tipos!',
    'js.eff.great'           => '¡Buen trabajo!',
    'js.eff.over'            => 'Fin de la partida',
    'js.eff.line_daily'      => 'Has conseguido {p} puntos de {max}.',
    'js.eff.line_practice_1' => '{p} puntos en 1 pregunta.',
    'js.eff.line_practice_n' => '{p} puntos en {n} preguntas.',
    'js.eff.share'           => '{p}/{max} puntos',
    'js.eff.question'        => 'Pregunta {n}',

    'js.grid.right'       => '{name}: ¡correcto!',
    'js.grid.wrong'       => '{name} no encaja: no es {fails}.',
    'js.grid.nor'         => ' ni ',
    'js.grid.perfect'     => '¡Cuadrícula perfecta!',
    'js.grid.completed'   => '¡Cuadrícula completada!',
    'js.grid.done_in'     => 'Completada en {n} intentos.',
    'js.grid.done_perfect'=> 'Completada en 9 intentos, sin fallos.',
    'js.grid.lost_line'   => 'Has rellenado {n} casillas de 9. Las demás muestran una respuesta de ejemplo.',
    'js.grid.possible'    => '{n} posibles',
    'js.grid.solutions_1' => '1 respuesta',
    'js.grid.solutions_n' => '{n} respuestas',
    'js.grid.cell_aria'   => '{row} y {col}',

    'js.groups.found'     => '¡Grupo encontrado!',
    'js.groups.one_away'  => '¡Te falta uno!',
    'js.groups.not_group' => 'No es un grupo.',
    'js.groups.lives'     => 'Fallos restantes:',
    'js.groups.perfect'   => '¡Perfecto!',
    'js.groups.all_found' => '¡Todos los grupos encontrados!',
    'js.groups.no_errors' => 'Sin fallos.',
    'js.groups.errors_1'  => 'Con 1 fallo.',
    'js.groups.errors_n'  => 'Con {n} fallos.',
    'js.groups.lost_line' => 'Has encontrado {n} grupos de 4.',
    'js.groups.share'     => '{n} fallos',

    // --- Link-preview description, privacy page, 404 page
    'site.description' => '¡Adivina el Pokémon del día! Seis minijuegos gratuitos sobre Pokémon de las generaciones I–V: clásico, silueta, anagrama, supereficaz, cuadrícula y grupos.',
    'footer.privacy'   => 'Privacidad y cookies',
    'privacy.title'    => 'Privacidad y cookies',
    'privacy.updated'  => 'Última actualización: {date}',
    'privacy.body'     => <<<'HTML'
      <p>Este sitio es un juego de fans no oficial y gratuito. Nunca te pedimos que te registres, ni tu nombre ni tu correo electrónico.
         Aquí te explicamos, con palabras sencillas, qué datos usa y por qué.</p>

      <h2>Cookies</h2>
      <p>Solo usamos <strong>cookies técnicas</strong>, necesarias para que el sitio funcione. No usamos cookies de perfilado, analítica
         ni publicidad, por eso no te pedimos el consentimiento.</p>
      <table>
        <tr><th>Nombre</th><th>Para qué sirve</th><th>Duración</th></tr>
        <tr><td><code>wtp</code></td><td>Un código aleatorio que vincula tu navegador con tus partidas y estadísticas. Solo se crea cuando juegas.</td><td>1 año</td></tr>
        <tr><td><code>lang</code></td><td>Recuerda el idioma que elegiste en el menú de banderas.</td><td>1 año</td></tr>
      </table>
      <p>Tus ajustes (música, volumen, animaciones, colores) se quedan en tu navegador (<em>localStorage</em>) y nunca se envían al servidor.</p>

      <h2>Datos guardados en el servidor</h2>
      <p>Para que funcionen los retos diarios, las rachas y los récords, el servidor guarda tus partidas y estadísticas en un archivo vinculado solo
         al código aleatorio de la cookie <code>wtp</code>. Este archivo no contiene nada que te identifique.
         Se borra automáticamente tras un año sin jugar.</p>
      <p>Como cualquier sitio web, el servicio de alojamiento registra la dirección IP, el navegador y las páginas visitadas en sus registros técnicos,
         por seguridad y para el funcionamiento del servidor. Estos registros los gestiona el proveedor según su propia política de privacidad.
         Algunos proveedores también pueden instalar su propia cookie técnica para protegerse de los bots.</p>

      <p>También contamos, de forma anónima, cuántas partidas se juegan cada día en cada juego, para saber qué juegos gustan más. Estos recuentos no contienen datos personales ni direcciones IP y no permiten reconocer a un jugador de un día para otro.</p>

      <h2>Servicios externos</h2>
      <p>Las páginas no cargan nada de otros sitios: ni fuentes, ni scripts, ni anuncios, ni analítica de terceros.
         El botón de <strong>Ko-fi</strong> es un simple enlace: solo si haces clic en él abres el sitio de Ko-fi, que tiene su propia política.</p>

      <h2>Tus derechos</h2>
      <ul>
        <li>Puedes restablecer tus estadísticas en cualquier momento desde <strong>Ajustes → Restablecer estadísticas</strong>.</li>
        <li>Puedes borrar las cookies desde la configuración de tu navegador: perderás tus partidas y estadísticas.</li>
        <li>Tienes los derechos que te reconoce el Reglamento General de Protección de Datos de la UE (RGPD) y puedes dirigirte a la autoridad
            de protección de datos de tu país.</li>
        <li>Para cualquier duda puedes escribirnos a través de nuestra página de <a href="https://ko-fi.com/peruz" target="_blank" rel="noopener">Ko-fi</a>.</li>
      </ul>

      <h2>Marcas</h2>
      <p>Pokémon y todos los nombres e imágenes relacionados son marcas de Nintendo, Game Freak y The Pokémon Company.
         Este sitio no está afiliado a ellas ni cuenta con su respaldo. Los datos de los Pokémon proceden de PokeAPI. La música es una pista original.</p>
      HTML,
    'notfound.title'   => 'Página no encontrada',
    'notfound.text'    => '¡Este Pokémon ha huido! La página que buscas no existe o se ha movido.',
    'notfound.home'    => 'Volver al inicio',
];
