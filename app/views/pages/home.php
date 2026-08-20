    <?php


    $dataInicio = "2022-08-05 13:00:00";


    $anoAtual = date('Y');
    $dataAgostoEsteAno = strtotime("$anoAtual-08-05 00:00:00");
    $hoje = time();

    if ($hoje > $dataAgostoEsteAno) {
        // Se hoje já passou do dia 5 de Agosto, o próximo será no ano que vem
        $proximoAno = $anoAtual + 1;
        $nextD5 = "$proximoAno-08-05 00:00:00";
    } else {
        // Se ainda não chegou o dia 5 de Agosto deste ano
        $nextD5 = "$anoAtual-08-05 00:00:00";
    }
    ?>



    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title> Tempo de ♧♡ </title>
        <link rel="stylesheet" href="/assets/css/home.css">
        <script src="/assets/js/home.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    </head>

    <body>
        <!-- <div class="container_fundo1"></div> -->

        <div class="container_fundo2">
            <div id="stars"></div>
            <div id="stars2"></div>
            <div id="stars3"></div>
            <div></div>
        </div>


        <div class="audio-btn_div">

            <button id="controles-audio" class="audio-btn">
                <i id="icone-som" class="fas fa-volume-mute"></i>
            </button>
            <button id="alterar_data_btn" class="audio-btn_">
                E O PROXIMO DIA 5?
            </button>
        </div>
        <div class="container_main">
            <audio id="musica-fundo" src="/assets/audio/loveLikeYou.mp3" loop></audio>
            <h1 id="titulo">Tempo de ♧♡</h1>
            <div class="counter" id="counter-container">
                <div class="time-box">
                    <span class="number" id="years">00</span>
                    <span class="label">Anos</span>
                </div>
                <div class="time-box">
                    <span class="number" id="months">00</span>
                    <span class="label">Meses</span>
                </div>
                <div class="time-box">
                    <span class="number" id="days">00</span>
                    <span class="label">Dias</span>
                </div>
                <div class="time-box">
                    <span class="number" id="hours">00</span>
                    <span class="label">Horas</span>
                </div>
                <div class="time-box">
                    <span class="number" id="minutes">00</span>
                    <span class="label">Minutos</span>
                </div>
                <div class="time-box">
                    <span class="number" id="seconds">00</span>
                    <span class="label">Segundos</span>
                </div>


            </div>
        </div>
        <script>
            // Pega a data do PHP e converte para uma string do JS
            const dataInicioStr = "<?php echo $dataInicio; ?>";
            const dataProximoStr = "<?php echo $nextD5; ?>";

            let isContagemRegressiva = false;


            function updateCounter() {
                const now = new Date();
                let start, end;
                let diffMs;

                // Lógica Universal: Define quem é a data mais velha (start) e a mais nova (end)
                if (isContagemRegressiva) {
                    // Modo: Contagem para o futuro (Falta X tempo)
                    start = now;
                    end = new Date(dataProximoStr.replace(/-/g, '/'));
                } else {
                    // Modo: Contagem do passado (Passou X tempo)
                    start = new Date(dataInicioStr.replace(/-/g, '/'));
                    end = now;
                }

                // Calcula a diferença em milissegundos
                diffMs = end.getTime() - start.getTime();

                // 1. Cálculo de Calendário (Anos, Meses, Dias)
                let years = end.getFullYear() - start.getFullYear();
                let months = end.getMonth() - start.getMonth();
                let days = end.getDate() - start.getDate();

                if (days < 0) {
                    months--;
                    const daysInLastMonth = new Date(end.getFullYear(), end.getMonth(), 0).getDate();
                    days += daysInLastMonth;
                }

                if (months < 0) {
                    years--;
                    months += 12;
                }

                // 2. Cálculo de Relógio (Horas, Minutos, Segundos via milissegundos)
                const hours = Math.floor((diffMs % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((diffMs % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((diffMs % (1000 * 60)) / 1000);

                // 3. Atualiza o DOM
                document.getElementById('years').innerText = years.toString().padStart(2, '0');
                document.getElementById('months').innerText = months.toString().padStart(2, '0');
                document.getElementById('days').innerText = days.toString().padStart(2, '0');
                document.getElementById('hours').innerText = hours.toString().padStart(2, '0');
                document.getElementById('minutes').innerText = minutes.toString().padStart(2, '0');
                document.getElementById('seconds').innerText = seconds.toString().padStart(2, '0');
            }


            setInterval(updateCounter, 1000);
            updateCounter();


            const flowers = ['🌻', '🌹', '♧', '♡'];

            function createFlower() {
                const flower = document.createElement('div');
                flower.classList.add('flower');

                // Escolhe aleatoriamente entre Girassol e Rosa
                flower.innerText = flowers[Math.floor(Math.random() * flowers.length)];

                // Posição aleatória na tela (evitando o centro onde está o card)
                flower.style.left = Math.random() * 100 + 'vw';
                flower.style.top = Math.random() * 100 + 'vh';

                // Variação no tamanho e tempo de animação para ficar mais natural
                const size = Math.random() * 1.5 + 1; // Entre 1rem e 2.5rem
                flower.style.fontSize = size + 'rem';
                flower.style.animationDuration = (Math.random() * 3 + 3) + 's'; // Entre 3s e 6s
                flower.style.color = "#ffff"

                document.body.appendChild(flower);

                // Remove a flor do DOM após a animação para não sobrecarregar a memória
                setTimeout(() => {
                    flower.remove();
                }, 6000);
            }

            // Gera uma nova flor a cada 400 milissegundos
            // setInterval(createFlower, 400);


            const titulo = document.getElementById('titulo');
            const audio = document.getElementById('musica-fundo');
            const audioBtn = document.getElementById('controles-audio');
            const alterarDataBtn = document.getElementById('alterar_data_btn');
            const iconeSom = document.getElementById('icone-som');
            const conteudoPrincipal = document.getElementById('conteudo-principal');

            // Variável para controlar se é a primeira vez que clicam
            let primeiraInteracao = true;

            audioBtn.addEventListener('click', () => {

                // 1. Lógica do Primeiro Clique (A "Surpresa")
                if (primeiraInteracao) {
                    // Define o tempo de início (ex: 45 segundos)
                    audio.currentTime = 0;
                    audio.play();

                    // Mostra o contador principal


                    // Inicia as flores e o contador (funções que já criamos antes)

                    updateCounter(); // Atualização inicial do tempo
                    setInterval(createFlower, 400);
                    // Remove a animação de pulso do botão, pois o objetivo foi alcançado
                    // audioBtn.style.animation = 'none';
                    iconeSom.classList.remove('fa-volume-mute');
                    iconeSom.classList.add('fa-volume-up');
                    // Define que não é mais a primeira vez
                }

                // 2. Lógica de Alternância de Ícone (Toggle Mute/Unmute)
                if (audio.paused) {
                    // Se estava pausado, dá play e muda para ícone de som alto
                    audio.play();

                    iconeSom.classList.remove('fa-volume-mute');
                    iconeSom.classList.add('fa-volume-up');
                } else if (primeiraInteracao) {
                    audio.play();
                    primeiraInteracao = false;
                } else {
                    // Se estava tocando, pausa e volta para o ícone riscado
                    audio.pause();
                    console.log('else pausado')
                    iconeSom.classList.remove('fa-volume-up');
                    iconeSom.classList.add('fa-volume-mute');
                }
            });


            alterarDataBtn.addEventListener('click', () => {


                isContagemRegressiva = !isContagemRegressiva;
                titulo.style.opacity = '0';
                setTimeout(() => {
                    if (isContagemRegressiva) {
                        titulo.innerHTML = "Tempo até o próximo dia 05";
                        alterarDataBtn.innerHTML = "NOSSO TEMPO";
                    } else {
                        titulo.innerHTML = "Tempo de ♧♡";
                        alterarDataBtn.innerHTML = "E O PRÓXIMO DIA 5?";
                    }

                    // Atualiza a matemática do tempo enquanto o texto está escondido
                    updateCounter();

                    // 3. Inicia o "Fade In" mostrando o novo título
                    titulo.style.opacity = '1';

                }, 250); // 300ms de espera
            });
        </script>

    </body>

    </html>