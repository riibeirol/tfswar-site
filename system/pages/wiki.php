<?php
defined('MYAAC') or die('Direct access not allowed!');
$title = 'Wiki - Design do Servidor';

$sections = [
    ['title' => 'Visão Geral', 'content' => '
        <p>TFS War é um <strong>servidor de guerra PvP enforced</strong> para Tibia 8.6, construído sobre o Nekiro TFS 1.5 Downgrade.<br>
        O objetivo: <strong>cada ação alimenta a guerra</strong>. Não é um deathmatch monótono, mas uma experiência estratégica, dinâmica e baseada em objetivos que nunca existiu antes na cena OTS.</p>
        <p>Servidores de war tradicionais são deathmatches glorificados: guildas declaram guerra, contam frags, quem matar mais vence. Sem estratégia, sem profundidade, sem motivo pra logar entre as brigas. <strong>O TFS War muda isso.</strong></p>
    '],
    ['title' => 'Conceito Central', 'content' => '
        <p>Três pilares interconectados:</p>
        <ul>
            <li><strong>Controle de Território</strong> — zonas do mapa que as guildas capturam e dominam</li>
            <li><strong>Objetivos</strong> — monstros, bosses e eventos que forçam o conflito</li>
            <li><strong>Economia de Guerra</strong> — War Tokens financiam upgrades e sabotagem</li>
        </ul>
        <p>O loop:</p>
        <pre>Kill → War Tokens → Upgrades de Guilda → Vantagem na Zona → Mais Monstros → Mais Tokens</pre>
        <p>O player nunca fica parado. Tudo que ele faz alimenta a máquina de guerra.</p>
    '],
    ['title' => 'Sistema de Território', 'content' => '
        <p>O mapa é dividido em zonas nomeadas (Montanha do Norte, Cavernas do Sul, Porto Leste, etc.).</p>
        <ul>
            <li>Um <strong>Shrine</strong> — altar físico capturado ficando próximo por X segundos</li>
            <li><strong>Bônus passivos</strong> para a guilda que controla (exp%, loot%, spawn exclusivo)</li>
            <li>Um <strong>Guardião</strong> — boss da zona que precisa ser morto antes de capturar o Shrine</li>
        </ul>
        <p>Zonas podem ser contestadas a qualquer momento. Nenhuma zona é verdadeiramente segura.</p>
    '],
    ['title' => 'Monstros — Caos, Não Conteúdo', 'content' => '
        <p>Monstros dão quase nenhum exp e loot mínimo. Eles existem para <strong>bagunçar o campo de batalha</strong>, não para serem farmados.</p>
        <br>
        <p><strong>Disruptores de Campo</strong> — spawnados nas zonas, criam caos passivo:</p>
        <table class="TableContent" style="width:100%">
            <tr><th>Monstro</th><th>Função</th></tr>
            <tr><td>Fire Devil</td><td>Dano AoE de fogo — pune grupos empilhados</td></tr>
            <tr><td>Demon Skeleton</td><td>Rápido, persegue longe — atrapalha fugas</td></tr>
            <tr><td>Hellfire Fighter</td><td>Ataques em área — quebra formações de push</td></tr>
            <tr><td>Frost Dragon</td><td>Paralyze + dano — bloqueia movimentação</td></tr>
            <tr><td>Warlock</td><td>Drena mana — desliga magos no meio do combate</td></tr>
        </table>
        <br>
        <p><strong>Guardiões de Zona</strong> — Shrine bloqueado enquanto o Guardião estiver vivo:</p>
        <table class="TableContent" style="width:100%">
            <tr><th>Zona</th><th>Guardião</th><th>Habilidade Especial</th></tr>
            <tr><td>Caverna do Norte</td><td>Demon</td><td>Invoca Fire Devils durante a luta</td></tr>
            <tr><td>Porto Leste</td><td>Sea Serpent</td><td>Slow em área — força o grupo a se separar</td></tr>
            <tr><td>Floresta Central</td><td>Ancient Druid</td><td>Cura os monstros de campo próximos</td></tr>
            <tr><td>Montanha do Sul</td><td>Dragon Lord</td><td>AoE de fogo massivo — impede de stackar</td></tr>
            <tr><td>Ruínas do Oeste</td><td>Lich</td><td>Drena mana — destrói o suporte da guilda</td></tr>
        </table>
        <br>
        <p><strong>World Bosses</strong> — zonas neutras, ciclo fixo, qualquer guilda pode disputar:</p>
        <table class="TableContent" style="width:100%">
            <tr><th>Boss</th><th>Frequência</th><th>Recompensa</th></tr>
            <tr><td>Demon Overlord</td><td>24h</td><td>Tokens + buff de ataque por 2h para a guilda</td></tr>
            <tr><td>Hellgate Lord</td><td>48h</td><td>Controle de zona neutra sem contestação por 6h</td></tr>
            <tr><td>Ancient Dragon</td><td>72h</td><td>Título temporário [Dragonslayer] no personagem</td></tr>
        </table>
    '],
    ['title' => 'Economia de Guerra — War Tokens', 'content' => '
        <p>Moeda vinculada à guilda. Ganha por kills, controle de zonas, bosses e eventos.</p>
        <table class="TableContent" style="width:100%">
            <tr><th>Compra</th><th>Custo</th><th>Efeito</th></tr>
            <tr><td>NPC Mercenário</td><td>100 tokens</td><td>NPC defensivo na base da guilda</td></tr>
            <tr><td>Buff de Ataque</td><td>80 tokens</td><td>+20% de dano para todos os membros por 30min</td></tr>
            <tr><td>Upgrade do Shrine</td><td>200 tokens</td><td>Shrine leva 2x mais tempo para ser capturado</td></tr>
            <tr><td>Armadilha</td><td>40 tokens</td><td>Tile invisível de slow/dano na zona inimiga</td></tr>
            <tr><td>Invasão de Monstros</td><td>50-80 tokens</td><td>Pack de monstros na zona inimiga por 10min</td></tr>
        </table>
        <br>
        <p><strong>Monstros Invocáveis (Sabotagem):</strong></p>
        <table class="TableContent" style="width:100%">
            <tr><th>Invocação</th><th>Custo</th><th>Efeito</th></tr>
            <tr><td>Pack de Hellfire Fighters</td><td>50 tokens</td><td>5x Hellfire Fighters por 10min na zona inimiga</td></tr>
            <tr><td>Enxame de Fire Devils</td><td>30 tokens</td><td>8x Fire Devils — atrapalha qualquer atividade</td></tr>
            <tr><td>Frost Dragon</td><td>80 tokens</td><td>1x Frost Dragon — bloqueia captura por 5min</td></tr>
        </table>
    '],
    ['title' => 'Funções na Guilda', 'content' => '
        <table class="TableContent" style="width:100%">
            <tr><th>Função</th><th>Limite</th><th>Habilidade Especial</th></tr>
            <tr><td>Warlord</td><td>1 por guilda</td><td>Ativa buff de guerra da guilda por 5min (cooldown 1h)</td></tr>
            <tr><td>Scout</td><td>2 por guilda</td><td>Vê zonas contestadas no minimapa em tempo real</td></tr>
            <tr><td>Saboteur</td><td>2 por guilda</td><td>Planta armadilhas invisíveis no território inimigo</td></tr>
            <tr><td>Medic</td><td>2 por guilda</td><td>Cura aumentada nas zonas de guerra</td></tr>
        </table>
    '],
    ['title' => 'Pontuação de Guerra', 'content' => '
        <p>O ranking não é só contagem de frags:</p>
        <pre>Score = Kills (40%) + Zonas Controladas (35%) + Boss Kills (15%) + Quests de Guerra (10%)</pre>
        <p>Ranking ao vivo no site e dentro do jogo via <strong>!warrank</strong>.</p>
    '],
    ['title' => 'Eventos', 'content' => '
        <p><strong>Castle War (24h / 48h)</strong><br>
        Castelo central: Portão → Torre Norte + Torre Sul → Trono.<br>
        Controlar o Trono acumula pontos por segundo. Quem tiver mais pontos ao final vence.<br>
        Recompensa: War Tokens + título [Senhor do Castelo].</p>
        <hr>
        <p><strong>Battlefield</strong><br>
        Zona de guerra com tempo fixo (1h). Layout: [BASE AZUL] — Checkpoint A — Bandeira Central — Checkpoint B — [BASE VERMELHA]<br>
        Capture checkpoints para empurrar a linha de frente. Segure a Bandeira Central por 3min para vencer.<br>
        Monstros spawnando nos checkpoints. Sem respawn local — morreu, volta para a base.</p>
        <hr>
        <p><strong>Siege Night</strong> (semanal — Sábado 21h)<br>
        Uma guilda defende o castelo, outra ataca. 30min para tomar o Trono. Papéis rotacionam semanalmente.</p>
        <hr>
        <p><strong>King of the Hill</strong><br>
        Zona neutra. Quem tiver mais players vivos dentro da área após 20min vence. Monstros spawnando constantemente. Todos contra todos.</p>
        <hr>
        <p><strong>Convoy</strong><br>
        Uma guilda escolta um NPC do ponto A ao B. A outra precisa impedir. Se o carregador morrer, qualquer um pode pegar o item e continuar.</p>
        <hr>
        <p><strong>Contratos de Assassino</strong> (a cada 12h)<br>
        1 player de cada guilda é marcado aleatoriamente como alvo. Matar o alvo vale 5x War Tokens. Alvo aparece marcado no minimapa inimigo.</p>
        <hr>
        <p><strong>Resource War</strong> (diário)<br>
        Caixas de suprimento spawnando em zonas especiais. Entregar na base gera tokens. Pode ser interceptado e roubado.</p>
        <hr>
        <p><strong>War Storm</strong> (mensal, 3h)<br>
        Todas as zonas contestadas simultaneamente. Monstros de elite em cada Shrine. Toda pontuação vale 3x. Evento climático da temporada.</p>
    '],
    ['title' => 'Calendário de Eventos', 'content' => '
        <table class="TableContent" style="width:100%">
            <tr><th>Frequência</th><th>Evento</th></tr>
            <tr><td>Contínuo</td><td>Controle de Território, Guardiões de Zona</td></tr>
            <tr><td>Diário</td><td>Contratos de Assassino, Resource War</td></tr>
            <tr><td>A cada 24h</td><td>Castle War (curto), World Boss Demon Overlord</td></tr>
            <tr><td>Semanal (Sáb 21h)</td><td>Siege Night, Battlefield</td></tr>
            <tr><td>A cada 48h</td><td>Castle War (longo), World Boss Hellgate Lord</td></tr>
            <tr><td>A cada 72h</td><td>World Boss Ancient Dragon</td></tr>
            <tr><td>Variável</td><td>King of the Hill, Convoy</td></tr>
            <tr><td>Mensal</td><td>War Storm (clímax da temporada)</td></tr>
        </table>
    '],
    ['title' => 'Sistema de Temporadas', 'content' => '
        <p>Temporadas duram <strong>30 dias</strong>. Ao final:</p>
        <ul>
            <li>Ranking permanente no Hall of Fame do site</li>
            <li>Guilda vencedora ganha título em todos os personagens dos membros</li>
            <li>Personagens, zonas e economia são resetados</li>
            <li>Campeões de temporadas anteriores mantêm um cosmético permanente exclusivo</li>
        </ul>
        <p>As temporadas dão motivo para lutar forte todo mês e sempre voltar.</p>
    '],
    ['title' => 'Stack Técnico', 'content' => '
        <ul>
            <li><strong>Engine:</strong> Nekiro TFS 1.5 Downgrade (branch 8.60)</li>
            <li><strong>Compilação:</strong> GCC 14 — fix em lockfree.h (LockfreePoolingAllocator rebind struct)</li>
            <li><strong>Banco:</strong> MariaDB — schema tfswar</li>
            <li><strong>Site:</strong> MyAAC 0.8.16, template tibiacom, Apache porta 8086</li>
            <li><strong>Portas:</strong> Login 7173 / Game 7174 — PvP enforced</li>
        </ul>
        <br>
        <table class="TableContent" style="width:100%">
            <tr><th>Sistema</th><th>Implementação</th><th>Dificuldade</th></tr>
            <tr><td>Território / Shrine</td><td>Lua (eventos + timer)</td><td>Média</td></tr>
            <tr><td>War Tokens</td><td>Lua + tabela no banco</td><td>Fácil</td></tr>
            <tr><td>NPCs Mercenários</td><td>Lua (script de spawn)</td><td>Média</td></tr>
            <tr><td>Funções de Guilda</td><td>Lua + banco</td><td>Fácil</td></tr>
            <tr><td>Armadilhas</td><td>Lua (efeito de tile)</td><td>Média</td></tr>
            <tr><td>World Boss</td><td>Lua (spawn + evento)</td><td>Fácil</td></tr>
            <tr><td>Battlefield / Castelo</td><td>Lua (eventos de zona)</td><td>Média</td></tr>
            <tr><td>Temporadas</td><td>Lua + banco + MyAAC</td><td>Alta</td></tr>
            <tr><td>Ranking ao vivo (!warrank)</td><td>Lua + página MyAAC</td><td>Média</td></tr>
            <tr><td>Monstros Invocáveis</td><td>Lua (doSummonCreature + timer)</td><td>Fácil</td></tr>
        </table>
    '],
];

$html = '<div style="padding: 10px;">';
foreach ($sections as $section) {
    $html .= '<br>';
    ob_start();
    $twig->display('tables.headline.html.twig', [
        'title' => $section['title'],
        'content' => $section['content'],
    ]);
    $html .= ob_get_clean();
}
$html .= '</div>';
echo $html;
