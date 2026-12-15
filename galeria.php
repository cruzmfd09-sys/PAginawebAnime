<?php
// galeria.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Estructura detallada con sinopsis ampliadas
$animes = [
    [
        "img" => "One_ Piece.jpg",
        "genero" => "Acción, Aventura, Fantasía",
        "demografia" => "Shōnen (Jóvenes)",
        "personaje" => "Monkey D. Luffy - Un joven pirata alegre y elástico que sueña con encontrar el tesoro legendario y convertirse en el Rey de los Piratas.",
        "descripcion" => "La historia sigue a Monkey D. Luffy, un chico inspirad por su ídolo de la infancia a convertirse en pirata. Tras comer la fruta del diablo Gomu Gomu, obtiene un cuerpo de goma pero pierde la capacidad de nadar. Luffy se embarca en un viaje épico a través del impredecible océano Grand Line con su diversa tripulación, los Piratas de Sombrero de Paja. Juntos enfrentan a poderosos marines, temibles piratas rivales y antiguos gobiernos oscuros mientras desentrañan los misterios del siglo vacío y buscan el legendario tesoro escondido por Gol D. Roger."
    ],
    [
        "img" => "Naruto.jpg",
        "genero" => "Acción, Artes Marciales, Fantasía",
        "demografia" => "Shōnen (Jóvenes)",
        "personaje" => "Naruto Uzumaki - Un hiperactivo ninja marginado que alberga en su interior al demonio Zorro de Nueve Colas.",
        "descripcion" => "Naruto Uzumaki es un joven ninja huérfano de la Aldea Oculta de la Hoja que sufre el rechazo de su comunidad debido a que lleva sellado en su interior a Kurama, la temible Bestia con Cola que atacó su hogar años atrás. Decidido a demostrar su valía y ganarse el respeto de todos, lucha incansablemente junto a su equipo para superar brutales exámenes ninjas, misiones de alto riesgo y la amenaza inminente de la organización Akatsuki. En su trayecto, buscará rescatar a su mejor amigo Sasuke Uchiha de la oscuridad mientras persigue su sueño de convertirse en Hokage."
    ],
    [
        "img" => "Dragon_Ball_Z.jpg",
        "genero" => "Acción, Ciencia Ficción, Fantasía",
        "demografia" => "Shōnen (Jóvenes)",
        "personaje" => "Goku (Kakarotto) - Un guerrero Saiyajin criado en la Tierra con un insaciable deseo de superarse a sí mismo.",
        "descripcion" => "Continuando años después de los eventos del Dragon Ball original, Goku lleva una vida pacífica en la Tierra junto a su esposa e hijo. Sin embargo, la llegada de su hermano alienígena Raditz revela la verdadera identidad de Goku como un Saiyajin. A partir de ese momento, la Tierra se convierte en el blanco constante de tiranos intergalácticos como Freezer, letales construcciones biológicas como Cell y la pura maldad cósmica de Majin Buu. Goku y los Guerreros Z deberán superar constantemente sus propios límites para proteger el universo mediante batallas épicas."
    ],
    [
        "img" => "Attack_On_Titan.jpg",
        "genero" => "Acción, Drama, Misterio, Fantasía Oscura",
        "demografia" => "Shōnen / Seinen (Jóvenes y Adultos)",
        "personaje" => "Eren Yeager - Un joven apasionado e impulsivo que jura exterminar a todos los Titanes tras la destrucción de su hogar.",
        "descripcion" => "Durante más de cien años, los sobrevivientes de la raza humana han vivido dentro de tres colosales muros concéntricos que los resguardan de los Titanes, gigantes devoradores de hombres sin razón aparente. Tras un ataque devastador que abre una brecha en la muralla exterior y cobra la vida de su madre, Eren Yeager se enrola en la Legión de Reconocimiento. A medida que avanza la lucha, Eren y sus compañeros descubren oscuras conspiraciones políticas y la impactante verdad detrás del verdadero origen de los Titanes y la historia de su mundo."
    ],
    [
        "img" => "Bleach.jpg",
        "genero" => "Acción, Sobrenatural, Aventura",
        "demografia" => "Shōnen (Jóvenes)",
        "personaje" => "Ichigo Kurosaki - Un adolescente capaz de ver fantasmas que se convierte accidentalmente en un Shinigami (Segador de Almas).",
        "descripcion" => "Ichigo Kurosaki es un estudiante de secundaria con la peculiar habilidad de ver espíritus. Su vida da un giro radical cuando conoce a Rukia Kuchiki, una Shinigami enviada a la Tierra para purificar 'Hollows' (almas corruptas). Cuando Rukia resulta gravemente herida en combate, le transfiere sus poderes a Ichigo. Ahora obligadamente convertido en un sustituto de Shinigami, Ichigo se adentra en el ámbito espiritual para defender la Tierra y viajar a la Sociedad de Almas y el Hueco Mundo para rescatar a sus aliados y desmantelar complots de traición divina."
    ],
    [
        "img" => "Demon_Slayer.jpg",
        "genero" => "Acción, Sobrenatural, Histórico",
        "demografia" => "Shōnen (Jóvenes)",
        "personaje" => "Tanjiro Kamado - Un bondadoso joven vendedor de carbón que se une al Cuerpo de Cazadores de Demonios.",
        "descripcion" => "Ambientada en la era Taisho de Japón, la tranquila vida de Tanjiro Kamado se destruye por completo cuando regresa a su hogar en la montaña y descubre que su familia fue masacrada por un demonio. La única sobreviviente es su hermana menor, Nezuko, quien se ha transformado en un demonio pero mantiene vestigios de su humanidad. Guiado por el deseo de venganza y el amor fraternal, Tanjiro se somete a un riguroso entrenamiento para dominar las respiraciones con la espada y unirse al Cuerpo de Cazadores de Demonios en busca de Muzan Kibutsuji."
    ],
    [
        "img" => "Jujutsu_Kaisen.jpg",
        "genero" => "Acción, Fantasía Oscura, Sobrenatural",
        "demografia" => "Shōnen (Jóvenes)",
        "personaje" => "Yuji Itadori - Un estudiante con extraordinaria fuerza física que termina albergando al Rey de las Maldiciones, Ryomen Sukuna.",
        "descripcion" => "Las emociones negativas de la humanidad engendran 'Maldiciones', espíritus grotescos que acechan al mundo real provocando desgracias. Yuji Itadori es un estudiante de secundaria con una condición física sobrehumana que, tras salvar a sus amigos de un ataque, ingiere un objeto maldito de grado especial: un dedo marchito de Ryomen Sukuna. Milagrosamente, Yuji sobrevive al veneno y logra retener su conciencia. Tras este evento, es reclutado por el hechicero Satoru Gojo en la Academia Técnica de Hechicería de Tokio para recolectar el resto de los dedos de Sukuna antes de ser ejecutado."
    ],
    [
        "img" => "Chainsaw_Man.jpg",
        "genero" => "Acción, Comedia Negra, Fantasía Oscura",
        "demografia" => "Shōnen / Seinen (Jóvenes y Adultos)",
        "personaje" => "Denji - Un joven paupérrimo que se fusiona con Pochita, el Demonio de la Motosierra.",
        "descripcion" => "Denji es un chico desdichado que vive aplastado por las cuantiosas deudas heredadas de su fallecido padre. Sobrevive cazando demonios de bajo nivel para la Yakuza junto a Pochita, un pequeño demonio con forma de perro y motosierra. Traicionado y asesinado por sus contratantes, Pochita entrega su corazón para revivir a Denji como un híbrido capaz de transformar sus extremidades en sierras mecánicas. Tras la masacre, es reclutado por Makima para unirse a los cazadores de demonios de la Seguridad Pública bajo la promesa de una vida decente."
    ],
    [
        "img" => "My_Hero_Academia.jpg",
        "genero" => "Acción, Escolar, Superhéroes",
        "demografia" => "Shōnen (Jóvenes)",
        "personaje" => "Izuku Midoriya (Deku) - Un chico tímido pero apasionado que nace sin superpoderes en un mundo dominado por dones extraordinarios.",
        "descripcion" => "En una sociedad donde el 80% de la población posee habilidades especiales llamadas 'Quirks' o 'Dones', Izuku Midoriya nació dentro de la minoría sin poderes. A pesar del acoso y las desilusiones, Deku estudia incansablemente la táctica de los héroes con el sueño de ingresar a la prestigiada academia U.A. Su destino cambia drásticamente al cruzar caminos con All Might, el símbolo de la paz, quien al presenciar la valentía de Deku decide otorgarle su legendario don acumulativo, el One For All, iniciando su formación hacia el héroe definitivo."
    ],
    [
        "img" => "Hunter_X_Hunter.jpg",
        "genero" => "Acción, Aventura, Fantasía",
        "demografia" => "Shōnen (Jóvenes)",
        "personaje" => "Gon Freecss - Un chico alegre y optimista que emprende un viaje para obtener su licencia de Cazador.",
        "descripcion" => "Gon Freecss descubre que el padre que creía muerto está vivo y es un mundialmente famoso 'Cazador', un individuo con credenciales especiales para rastrear tesoros, bestias místicas y criminales de élite. Para entender las razones de su padre, Gon abandona su hogar para realizar el peligroso Examen de Cazador. En el camino entabla una sólida amistad con Killua, Kurapika y Leorio, enfrentándose juntos a brutales pruebas de supervivencia, organizaciones criminales letales como el Phantom Troupe y las temibles Hormigas Quimera."
    ],
    [
        "img" => "Fullmetal_Alchemist.jpg",
        "genero" => "Acción, Aventura, Fantasía Oscura, Steampunk",
        "demografia" => "Shōnen (Jóvenes)",
        "personaje" => "Edward Elric - Un prodigioso alquimista estatal que perdió su brazo y su pierna intentando resucitar a su madre.",
        "descripcion" => "En un mundo donde la alquimia está regulada por la regla científica del 'Intercambio Equivalente', los hermanos Edward y Alphonse Elric violan el mayor tabú: la transmutación humana para revivir a su madre. El experimento fracasa trágicamente, costándole a Edward una pierna y a Alphonse su cuerpo completo. Edward sacrifica también su brazo derecho para alojar el alma de Alphonse dentro de una armadura. Convertido en Alquimista Estatal, Ed viaja con su hermano por toda la nación en busca de la Piedra Filosofal para restaurar sus cuerpos."
    ],
    [
        "img" => "Death_Note.jpg",
        "genero" => "Misterio, Suspenso Psicológico, Sobrenatural",
        "demografia" => "Shōnen / Seinen (Jóvenes y Adultos)",
        "personaje" => "Light Yagami - Un sobresaliente estudiante de preparatoria que descubre un cuaderno con el poder de causar la muerte a quien desee.",
        "descripcion" => "Light Yagami es un prometedor y sumamente brillante estudiante de secundaria que encuentra por casualidad un cuaderno negro caído del cielo llamado 'Death Note', propiedad del Shinigami Ryuk. Al descubrir que cualquier persona cuyo nombre sea escrito en sus páginas muere de un ataque al corazón, Light decide erradicar la criminalidad del planeta para erigirse como el dios de un nuevo mundo justo. Sin embargo, sus acciones despiertan las alarmas de las agencias globales, desatando un combate psicológico mortal contra 'L', un excéntrico detective privado sin derrotas."
    ],
    [
        "img" => "Tokyo_Ghoul.jpg",
        "genero" => "Acción, Drama, Terror, Fantasía Oscura",
        "demografia" => "Seinen (Hombres Adultos)",
        "personaje" => "Ken Kaneki - Un estudiante universitario amante de los libros que se transforma en un híbrido mitad humano y mitad Ghoul.",
        "descripcion" => "En la ciudad de Tokio coexisten en secreto los 'Ghouls', criaturas con apariencia humana que solo pueden alimentarse de carne humana para sobrevivir. Ken Kaneki, un tímido estudiante universitario, sufre un devastador ataque por parte de su cita, una ghoul llamada Rize. Kaneki sobrevive al incidente gracias a un trasplante de órganos de la misma Rize, convirtiéndose en un híbrido. Incapaz de ingerir comida normal, Kaneki debe ser acogido por la cafetería Anteiku para lidiar con sus voraces instintos y el conflicto armado entre los ghouls y la CCG."
    ],
    [
        "img" => "Vinland_Saga.jpg",
        "genero" => "Acción, Aventura, Histórico, Drama",
        "demografia" => "Seinen (Hombres Adultos)",
        "personaje" => "Thorfinn Karlsefni - Un joven e implacable guerrero vikingo obsesionado con batirse en duelo contra el asesino de su padre.",
        "descripcion" => "A inicios del siglo XI en Europa, Thorfinn crece escuchando los relatos de un marinero sobre Vinland, una cálida tierra fértil libre de guerras. Sin embargo, su infancia termina abruptamente cuando su padre Thors, el legendario 'Jomsviking', es traicionado y asesinado por el mercenario Askeladd. Consumido por el odio, Thorfinn se une a la banda mercenaria de Askeladd para ganarse el derecho a batirse en duelos de honor contra él, sirviendo involuntariamente como peón en medio del Sangriento conflicto entre Dinamarca e Inglaterra."
    ],
    [
        "img" => "Spy_Family.jpg",
        "genero" => "Comedia, Acción, Vida Cotidiana",
        "demografia" => "Shōnen (Jóvenes)",
        "personaje" => "Loid Forger (Twilight) - Un espía de élite que debe formar una familia encubierta para evitar una guerra civil.",
        "descripcion" => "Para mantener la frágil paz entre las naciones rivales de Westalis y Ostania, el superespía 'Twilight' recibe la misión de infiltrarse en una prestigiada escuela privada para investigar a una figura política ermitaña. Con este propósito, adopta la identidad del psiquiatra Loid Forger y apresuradamente adopta a Anya, una niña huérfana, y se casa con Yor Briar. Sin embargo, Loid desconoce que Anya es una telépata fruto de experimentos científicos y que Yor es una despiadada asesina a sueldo conocida como 'Thorn Princess'."
    ],
    [
        "img" => "Blue_Lock.jpg",
        "genero" => "Deportes, Suspenso, Escolar",
        "demografia" => "Shōnen (Jóvenes)",
        "personaje" => "Yoichi Isagi - Un delantero poco conocido que sueña con jugar para la selección nacional de fútbol de Japón.",
        "descripcion" => "Tras la vergonzosa eliminación de Japón en la Copa Mundial de Fútbol 2018, la Unión de Fútbol de Japón contrata al excéntrico entrenador Jinpachi Ego. Su plan para llevar al país a ganar el mundial consiste en encerrar a los 300 delanteros juveniles más talentosos en la instalación de alta tecnología 'Blue Lock'. Allí, mediante desafíos de eliminación directa, sacrificarán el trabajo en equipo con la intención de destruir la mentalidad tradicional e incubar al delantero más egoísta, hambriento de goles y determinante de la historia."
    ],
    [
        "img" => "Dr.stone.jpg",
        "genero" => "Ciencia Ficción, Aventura, Comedia",
        "demografia" => "Shōnen (Jóvenes)",
        "personaje" => "Senku Ishigami - Un genio de la ciencia con una mente analítica capaz de resolver cualquier dilema técnico.",
        "descripcion" => "Un misterioso destello de luz verde golpea repentinamente la Tierra, convirtiendo a la totalidad de la raza humana en piedra durante más de 3700 años. Al despertar en un mundo donde la naturaleza ha reclamado toda la infraestructura moderna, el genio científico Senku Ishigami decide utilizar el método científico para revertir la petrificación. Junto a sus aliados, Senku funda el 'Reino de la Ciencia' para redescubrir la química, la medicina y la tecnología, enfrentándose a facciones rivales que desean instaurar un orden tribal primitivo."
    ],
    [
        "img" => "Solo_Leveling.jpg",
        "genero" => "Acción, Fantasía Urbana, Aventura",
        "demografia" => "Shōnen / Webtoon (Público Joven y Adulto)",
        "personaje" => "Sung Jinwoo - Reconocido como el cazador más débil de la humanidad en un mundo conectado con mazmorras llenas de monstruos.",
        "descripcion" => "Hace una década, portales interdimensionales conocidos como 'Portones' comenzaron a conectar el mundo real con mazmorras llenas de monstruos. Para enfrentarlos, ciertos humanos despertaron poderes mágicos convirtiéndose en 'Cazadores'. Sung Jinwoo es conocido como el cazador más débil de rango E, arriesgando constantemente su vida para pagar las facturas médicas de su madre. Tras ser abandonado a la muerte en una aterradora mazmorra doble, Jinwoo despierta en un hospital habiendo obtenido la facultad única de interactuar con una interfaz tipo videojuego que le permite subir de nivel sin límites."
    ],
    [
        "img" => "Tokyo_Revengers.jpg",
        "genero" => "Acción, Drama, Viajes en el tiempo, Pandillas",
        "demografia" => "Shōnen (Jóvenes)",
        "personaje" => "Takemichi Hanagaki - Un joven frustrado que descubre la habilidad de viajar 12 años al pasado a sus días de secundaria.",
        "descripcion" => "Takemichi Hanagaki es un adulto de 26 años desencantado con la vida que descubre por las noticias que su única novia de la secundaria, Hinata Tachibana, fue asesinada por la temible pandilla Tokyo Manji. Al día siguiente, Takemichi es empujado a las vías del tren, pero en lugar de morir, retrocede exactamente 12 años en el tiempo hasta sus días de secundaria. Al darse cuenta de que puede alterar el futuro, Takemichi se propone escalar en la jerarquía de la pandilla criminal para evitar las tragedias y proteger a las personas que ama."
    ],
    [
        "img" => "Black_Clover.jpg",
        "genero" => "Acción, Fantasía, Escolar",
        "demografia" => "Shōnen (Jóvenes)",
        "personaje" => "Asta - Un huerfanito enérgico nacido sin la más mínima gota de poder mágico en un reino impulsado por la magia.",
        "descripcion" => "En el Reino de Trébol, la magia lo es todo en la vida diaria de sus ciudadanos. Asta y Yuno son dos huérfanos criados juntos en una modesta iglesia rural. Mientras que Yuno es un prodigio dotado de un maná desbordante y recibe el legendario Grimoire del Trébol de Cuatro Hojas, Asta nació inusualmente sin gota alguna de magia. Sin embargo, durante un ataque de villanos, Asta despierta el extraño Grimoire del Trébol de Cinco Hojas que alberga espadas cargadas de Anti-Magia. Ambos rivales juran competir encarnizadamente para convertirse en el próximo Rey Mago."
    ],
    [
        "img" => "Haikyu!!.jpg",
        "genero" => "Deportes, Escolar, Comedia",
        "demografia" => "Shōnen (Jóvenes)",
        "personaje" => "Shoyo Hinata - Un atlético y alegre estudiante de baja estatura fascinado con el voleibol competitivo.",
        "descripcion" => "Shoyo Hinata queda maravillado con el voleibol tras presenciar un partido del 'Pequeño Gigante', un rematador de baja estatura de la Preparatoria Karasuno. A pesar de la falta de un equipo en su secundaria, Hinata entrena incansablemente hasta jugar su primer torneo, donde es aplastado por el prodigioso armador Tobio Kageyama. Al ingresar a la preparatoria Karasuno para vengarse, Hinata descubre con sorpresa que Kageyama es su nuevo compañero de equipo. Ambos deben combinar la agilidad de Hinata con la precisión de Kageyama para llevar a su escuela de regreso al Torneo Nacional."
    ],
    [
        "img" => "My_Hero_Academia_Pelicula.jpg",
        "genero" => "Acción, Superhéroes, Aventura",
        "demografia" => "Shōnen (Jóvenes)",
        "personaje" => "Izuku Midoriya y la Clase 1-A - Los aspirantes a héroes de la Academia U.A.",
        "descripcion" => "Esta ambiciosa adaptación cinematográfica traslada a los jóvenes héroes de la Academia U.A. fuera de su zona de confort escolar hacia una amenaza de escala internacional. Izuku Midoriya y sus compañeros de la Clase 1-A son puestos a prueba al enfrentarse a un poderoso sindicato de villanos que posee artefactos capaces de potenciar o destruir Dones a gran escala. La película amplía el universo de la franquicia ofreciendo secuencias de acción desenfrenadas y profundizando en el legado que All Might dejó sobre las nuevas generaciones."
    ],
    [
        "img" => "Berserk.jpg",
        "genero" => "Fantasía Oscura, Acción, Terror, Drama",
        "demografia" => "Seinen (Hombres Adultos)",
        "personaje" => "Guts - Un mercenario errante con una fuerza sobrehumana y portador de la inmensa espada 'Matadragones'.",
        "descripcion" => "Guts es un espadachín errante conocido como el Espadachín Negro. Marcado por un símbolo demoníaco que atrae a criaturas nocturnas, recorre un mundo medieval decadente sediento de venganza contra Griffith, su antiguo líder y amigo que sacrificó a toda la 'Banda del Halcón' durante el apocalíptico ritual del Eclipse a cambio de convertirse en una entidad divina. Armado con una espada gigantesca, un brazo de hierro con cañón y una armadura maldita, Guts libra una desesperada lucha existencial contra el destino y los monstruos de la noche."
    ],
    [
        "img" => "Chobits.jpg",
        "genero" => "Comedia Romántica, Sci-Fi, Recuentos de la vida",
        "demografia" => "Seinen (Hombres Adultos)",
        "personaje" => "Hideki Motosuwa y Chii - Un joven campesino que se mudo a Tokio y la androide (Persocom) abandonada que encuentra en la basura.",
        "descripcion" => "Hideki Motosuwa es un joven de campo repetidor de exámenes que se traslada a Tokio para ir a la academia. En esa época, las 'Persocom' (computadoras personales con forma humana) son extremadamente populares pero costosas. De regreso a su departamento, Hideki encuentra en la basura una hermosa Persocom abandonada. Al encenderla, nota que solo puede pronunciar la palabra 'Chii'. Mientras intenta enseñarle el idioma y las costumbres humanas, Hideki descubre que Chii podría ser un 'Chobits', un prototipo legendario con libre albedrío y emociones verdaderas."
    ],
    [
        "img" => "Sailor_Moon.jpg",
        "genero" => "Mahō Shōjo (Chicas Mágicas), Romance, Fantasía",
        "demografia" => "Shōjo (Chicas Jóvenes)",
        "personaje" => "Usagi Tsukino (Serena) - Una adolescente distraída y llorona que obtiene la capacidad de transformarse en la guerrera de la Luna.",
        "descripcion" => "Usagi Tsukino es una chica de catorce años algo torpe y sentimental cuya vida cambia radicalmente cuando salva a una gata negra parlante con una marca de luna creciente llamada Luna. La gata le revela a Usagi que está destinada a convertirse en Sailor Moon, una guerrera mística encargada de proteger la Tierra y encontrar a la legendaria Princesa de la Luna. Junto con otras jóvenes guerreras Sailor (Mercurio, Marte, Júpiter y Venus), luchará contra las fuerzas malignas del Reino Oscuro mientras descubre los recuerdos de su vida pasada."
    ]
];
?>

<style>
.galeria-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 15px;
    margin-top: 20px;
}
.galeria-card {
    background-color: #1f2232;
    border: 1px solid #ff2a85;
    border-radius: 8px;
    overflow: hidden;
    text-align: center;
    transition: transform 0.3s, box-shadow 0.3s;
    cursor: pointer;
}
.galeria-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(255, 42, 133, 0.5);
}
.galeria-card img {
    width: 100%;
    height: 240px;
    object-fit: cover;
    display: block;
}
.galeria-card p {
    margin: 8px 0;
    font-size: 0.85rem;
    font-weight: bold;
    color: #f1f1f1;
}

/* Modal Emergente */
.modal-anime {
    display: none; 
    position: fixed; 
    z-index: 9999; 
    left: 0;
    top: 0;
    width: 100%; 
    height: 100%; 
    background-color: rgba(0, 0, 0, 0.85); 
    backdrop-filter: blur(5px);
}
.modal-contenido {
    background-color: #161824;
    border: 2px solid #ff2a85;
    border-radius: 12px;
    margin: 2% auto;
    padding: 20px 25px;
    width: 90%;
    max-width: 650px;
    max-height: 88vh;
    overflow-y: auto;
    box-shadow: 0 0 25px rgba(255, 42, 133, 0.7);
    color: #f1f1f1;
    position: relative;
    text-align: left;
}
.modal-contenido::-webkit-scrollbar {
    width: 7px;
}
.modal-contenido::-webkit-scrollbar-thumb {
    background: #ff2a85;
    border-radius: 4px;
}
.modal-cerrar {
    position: absolute;
    top: 10px;
    right: 15px;
    color: #ff2a85;
    font-size: 32px;
    font-weight: bold;
    cursor: pointer;
    line-height: 1;
}
.modal-cerrar:hover {
    color: #ffffff;
}
.modal-imagen {
    max-width: 230px;
    width: 100%;
    max-height: 310px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid #7597de;
    margin: 10px auto;
    display: block;
}
.modal-titulo {
    color: #ff2a85;
    margin-top: 5px;
    margin-bottom: 15px;
    font-size: 1.6rem;
    text-align: center;
}
.modal-info-box {
    background-color: #1f2232;
    padding: 12px 15px;
    border-radius: 8px;
    margin-bottom: 12px;
    font-size: 0.95rem;
    border-left: 3px solid #7597de;
}
.modal-info-box strong {
    color: #ff2a85;
}
.modal-descripcion {
    font-size: 0.95rem;
    line-height: 1.6;
    color: #b8c1ec;
    background-color: #1f2232;
    padding: 15px;
    border-radius: 8px;
    border-left: 3px solid #ff2a85;
}
</style>

<h2>🖼️ Galería de Anime</h2>
<p>Haz clic en cualquier imagen para ver detalles completos de la obra:</p>

<div class="galeria-grid">
    <?php foreach ($animes as $item): ?>
        <?php 
            $titulo = str_replace(array('_', '.jpg', '.png'), array(' ', '', ''), $item['img']);
            $rutaImg = "IMAGENES/" . rawurlencode($item['img']);
        ?>
        <div class="galeria-card" 
             data-titulo="<?php echo htmlspecialchars($titulo); ?>" 
             data-imagen="<?php echo htmlspecialchars($rutaImg); ?>" 
             data-genero="<?php echo htmlspecialchars($item['genero']); ?>" 
             data-demografia="<?php echo htmlspecialchars($item['demografia']); ?>" 
             data-personaje="<?php echo htmlspecialchars($item['personaje']); ?>" 
             data-descripcion="<?php echo htmlspecialchars($item['descripcion']); ?>">
            <img src="<?php echo htmlspecialchars($rutaImg); ?>" alt="<?php echo htmlspecialchars($titulo); ?>">
            <p><?php echo htmlspecialchars($titulo); ?></p>
        </div>
    <?php endforeach; ?>
</div>

<!-- Ventana Modal -->
<div id="modalAnime" class="modal-anime">
    <div class="modal-contenido">
        <span class="modal-cerrar" id="btnCerrarModal">&times;</span>
        <h2 id="modalTitulo" class="modal-titulo"></h2>
        <img id="modalImagen" class="modal-imagen" src="" alt="Portada Anime">
        
        <div class="modal-info-box">
            <p style="margin:5px 0;"><strong>🎭 Género:</strong> <span id="modalGenero"></span></p>
            <p style="margin:5px 0;"><strong>👥 Audiencia (Demografía):</strong> <span id="modalDemografia"></span></p>
            <p style="margin:5px 0;"><strong>👤 Personaje Principal:</strong> <span id="modalPersonaje"></span></p>
        </div>

        <div class="modal-descripcion">
            <strong style="color: #ff2a85; display: block; margin-bottom: 5px;">📖 Sinopsis Completa:</strong>
            <p id="modalDescripcionText" style="margin: 0; text-align: justify;"></p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var modal = document.getElementById('modalAnime');
    var modalTitulo = document.getElementById('modalTitulo');
    var modalImagen = document.getElementById('modalImagen');
    var modalGenero = document.getElementById('modalGenero');
    var modalDemografia = document.getElementById('modalDemografia');
    var modalPersonaje = document.getElementById('modalPersonaje');
    var modalDescripcionText = document.getElementById('modalDescripcionText');
    var btnCerrar = document.getElementById('btnCerrarModal');

    // Escuchar clic en cada tarjeta de la galería
    document.querySelectorAll('.galeria-card').forEach(function(card) {
        card.addEventListener('click', function() {
            modalTitulo.textContent = this.getAttribute('data-titulo');
            modalImagen.src = this.getAttribute('data-imagen');
            modalGenero.textContent = this.getAttribute('data-genero');
            modalDemografia.textContent = this.getAttribute('data-demografia');
            modalPersonaje.textContent = this.getAttribute('data-personaje');
            modalDescripcionText.textContent = this.getAttribute('data-descripcion');
            
            modal.style.display = 'block';
        });
    });

    // Cerrar al pulsar el botón "X"
    btnCerrar.addEventListener('click', function() {
        modal.style.display = 'none';
    });

    // Cerrar al pulsar fuera del cuadro modal
    window.addEventListener('click', function(event) {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });
});
</script>