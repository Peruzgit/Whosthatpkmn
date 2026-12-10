<?php
// Portuguese texts: same keys as it.php.
return [
    'site.tagline' => 'Minigames Pokémon · Gerações I–V',
    'site.footer'  => 'Jogo não oficial feito por fãs · Dados da PokeAPI · Pokémon é marca registrada da Nintendo, Game Freak e The Pokémon Company',
    'site.kofi'    => 'Me pague um café no Ko-fi',
    'nav.home'     => 'Início',
    'nav.aria'     => 'Minigames',
    'header.language' => 'Idioma',
    'header.kofi'     => 'Apoie',

    'settings.button'    => 'Configurações',
    'settings.title'     => 'Configurações',
    'settings.music'     => 'Música de fundo',
    'settings.music_vol' => 'Volume da música',
    'settings.sfx'       => 'Efeitos sonoros',
    'settings.sfx_vol'   => 'Volume dos efeitos',
    'settings.anim'      => 'Animações',
    'settings.cb'        => 'Cores para daltônicos',
    'settings.cb_note'   => '(azul e laranja em vez de verde e vermelho)',
    'settings.stats'     => 'Estatísticas',
    'settings.reset'     => 'Zerar estatísticas',
    'settings.note'      => 'A música é uma composição original em estilo 8 bits. As configurações ficam salvas neste navegador.',
    'settings.close'     => 'Fechar',

    'games.classic.title'    => 'Clássico',
    'games.classic.desc'     => 'Adivinhe o Pokémon pelas pistas: tipos, geração, cor, estágio, altura e peso.',
    'games.silhouette.title' => 'Silhueta',
    'games.silhouette.desc'  => 'Quem está escondido atrás da sombra?',
    'games.anagram.title'    => 'Anagrama',
    'games.anagram.desc'     => 'Coloque as letras do nome de volta na ordem.',
    'games.effective.title'  => 'Super efetivo',
    'games.effective.desc'   => 'Quanto dano esse golpe causa? Teste sua tabela de tipos.',
    'games.grid.title'       => 'Grade',
    'games.grid.desc'        => 'Preencha a grade 3×3 com Pokémon que combinem com a linha e a coluna.',
    'games.groups.title'     => 'Grupos',
    'games.groups.desc'      => '16 Pokémon, 4 grupos escondidos: descubra o que eles têm em comum.',

    'game.daily'     => 'Diário',
    'game.practice'  => 'Treino',
    'game.help_aria' => 'Como jogar',
    'game.new_round' => 'Novo jogo',
    'game.give_up'   => 'Desistir',
    'game.hints'     => 'Dicas',
    'game.got_it'    => 'Entendi',
    'game.name_aria' => 'Nome do Pokémon',

    'home.today'        => 'Desafios de hoje',
    'home.done'         => '{done} de {total} concluídos',
    'home.all_done'     => ' — mandou bem!',
    'home.soon'         => 'Em breve',
    'home.badge_won_1'  => 'Hoje: resolvido em 1 tentativa',
    'home.badge_won_n'  => 'Hoje: resolvido em {n} tentativas',
    'home.badge_lost'   => 'Hoje: não resolvido',
    'home.badge_doing'  => 'Hoje: em andamento',
    'home.badge_todo'   => 'Hoje: a jogar',
    'home.streak'       => 'Sequência',
    'home.best_streak'  => 'Melhor sequência',
    'home.average'      => 'Média',
    'home.record'       => 'Recorde',

    'classic.placeholder' => 'Digite o nome de um Pokémon…',
    'classic.col.pokemon' => 'Pokémon', 'classic.col.type1' => 'Tipo 1', 'classic.col.type2' => 'Tipo 2', 'classic.col.gen' => 'Ger.',
    'classic.col.color' => 'Cor', 'classic.col.stage' => 'Estágio', 'classic.col.height' => 'Altura', 'classic.col.weight' => 'Peso',
    'silhouette.placeholder' => 'Quem é esse Pokémon?',
    'silhouette.alt'         => 'Silhueta do Pokémon misterioso',
    'anagram.placeholder'    => 'Digite o nome…',
    'anagram.try'            => 'Tentar',
    'anagram.shuffle'        => 'Embaralhar',
    'anagram.letters_aria'   => 'Letras para desembaralhar',
    'effective.move'         => 'Um golpe do tipo',
    'effective.versus'       => 'contra',
    'effective.answers_aria' => 'Efetividade',
    'grid.aria'              => 'Grade 3 por 3',
    'grid.cancel'            => 'Cancelar',
    'groups.aria'            => 'Pokémon para agrupar',
    'groups.mix'             => 'Embaralhar',
    'groups.clear'           => 'Desmarcar',
    'groups.send'            => 'Enviar',

    'help.title' => 'Como jogar',
    'help.classic' => <<<'HTML'
        <p>Adivinhe o Pokémon secreto (do nº 1 ao nº 649). Depois de cada palpite, cada casa ganha uma cor:</p>
        <ul>
          <li><b class="chip ok">Verde</b> valor correto</li>
          <li><b class="chip part">Amarelo</b> o tipo está lá, mas na outra posição</li>
          <li><b class="chip no">Vermelho</b> valor errado</li>
          <li>▲ / ▼ o valor do Pokémon secreto é maior / menor</li>
        </ul>
        <p>Com 3, 6 e 9 erros, algumas dicas são liberadas: você só as vê se clicar nelas.</p>
        <p>Os tipos são os de Pokémon Black e White (sem o tipo Fada). O estágio de evolução também conta as formas bebê (ex.: Clefairy = estágio 2).</p>
        <p><b>Diário</b>: o mesmo Pokémon para todos, muda à meia-noite (horário da Itália). <b>Treino</b>: partidas ilimitadas, e você pode escolher as gerações.</p>
        HTML,
    'help.silhouette' => <<<'HTML'
        <p>Adivinhe o Pokémon pela silhueta (do nº 1 ao nº 649). Ela começa ampliada em um detalhe: a cada erro, a visão se abre mais. As tentativas são ilimitadas.</p>
        <p>Com 3, 5 e 7 erros, algumas dicas são liberadas: tipo, geração e primeira letra. Você só as vê se clicar nelas.</p>
        <p><b>Diário</b>: a mesma silhueta para todos, muda à meia-noite (horário da Itália). <b>Treino</b>: partidas ilimitadas, e você pode escolher as gerações.</p>
        HTML,
    'help.anagram' => <<<'HTML'
        <p>As letras do nome de um Pokémon (do nº 1 ao nº 649) foram embaralhadas: coloque-as de volta na ordem e digite o nome. Enquanto você digita, as letras usadas se apagam.</p>
        <p>Espaços, pontos e hífens não contam: <b>Mr. Mime</b> vira MRMIME. Não há Pokémon com números ou símbolos no nome.</p>
        <p>Com 2, 4 e 6 erros, algumas dicas são liberadas: tipo, primeira letra e silhueta. Você só as vê se clicar nelas.</p>
        <p><b>Diário</b>: o mesmo anagrama para todos, muda à meia-noite (horário da Itália). <b>Treino</b>: partidas ilimitadas, e você pode escolher as gerações.</p>
        HTML,
    'help.effective' => <<<'HTML'
        <p>Em cada pergunta, escolha o quão efetivo o golpe é contra o Pokémon: <b>×0</b> (sem efeito), <b>×¼</b>, <b>×½</b> (não é muito efetivo), <b>×1</b>, <b>×2</b> ou <b>×4</b> (super efetivo).</p>
        <p>Se o Pokémon tiver dois tipos, os multiplicadores se multiplicam: Fogo contra Planta/Metálico = ×2 × ×2 = ×4.</p>
        <p>Você tem 3 tentativas por pergunta: <b>3 pontos</b> se acertar na primeira, 2 na segunda, 1 na terceira. A cada erro, uma dica sobre a pergunta é liberada.</p>
        <p>A tabela de tipos é a da Geração V: sem o tipo Fada, e Metálico também resiste a Fantasma e Sombrio.</p>
        <p><b>Diário</b>: 10 perguntas, iguais para todos (no máximo 30 pontos). <b>Treino</b>: perguntas sem fim, até você errar uma pergunta 3 vezes.</p>
        HTML,
    'help.grid' => <<<'HTML'
        <p>Preencha as 9 casas: cada uma pede um Pokémon (do nº 1 ao nº 649) que combine com a sua <b>linha</b> e a sua <b>coluna</b>. Por exemplo <i>Tipo Fogo</i> × <i>Geração I</i>: Charmander, Vulpix, Ponyta…</p>
        <p>Cada Pokémon só pode ser usado uma vez. As tentativas são ilimitadas: a pontuação é quantas você usa (9 = perfeito).</p>
        <p>Alguns critérios: <b>Forma base</b> = primeiro estágio de uma linha que evolui; <b>Evolução final</b> = já evoluiu e não evolui mais; <b>Não evolui</b> = não tem nenhuma evolução. Formas bebê contam como formas base. Tipos, pesos e alturas são os da Geração V.</p>
        <p>Com 2, 4 e 6 erros, algumas dicas são liberadas: quantas respostas cada casa tem, primeiras letras, uma resposta.</p>
        <p><b>Diário</b>: a mesma grade para todos, muda à meia-noite (horário da Itália). <b>Treino</b>: grades ilimitadas.</p>
        HTML,
    'help.groups' => <<<'HTML'
        <p>São 16 Pokémon divididos em <b>4 grupos escondidos</b> de 4: descubra o que eles têm em comum. Selecione 4 Pokémon e aperte <b>Enviar</b>; se forem um grupo, o nome dele aparece.</p>
        <p>Os grupos vão do mais fácil ao mais difícil:
          <span class="lv lv1">amarelo</span> <span class="lv lv2">verde</span> <span class="lv lv3">azul</span> <span class="lv lv4">roxo</span>.
          Alguns são simples (mesmo tipo, mesma geração), outros são mais traiçoeiros: evoluem com pedra ou por troca, são iniciais, fósseis, bebês, só fêmeas…</p>
        <p>Cada Pokémon pertence a um único grupo. Se você acertar 3 de 4, a gente avisa. Você tem <b>4 erros</b>: a cada um, o nome de um grupo é liberado, começando pelo mais difícil.</p>
        <p>Dados da Geração V. <b>Diário</b>: o mesmo desafio para todos. <b>Treino</b>: desafios ilimitados.</p>
        HTML,

    'err.unknown_game'   => 'Jogo ou modo desconhecido.',
    'err.round_over'     => 'A partida acabou.',
    'err.practice_only'  => 'Apenas no modo Treino.',
    'err.unknown_action' => 'Ação desconhecida.',
    'err.hint_missing'   => 'Esta dica não existe.',
    'err.hint_locked'    => 'Esta dica ainda está bloqueada.',
    'err.not_found'      => 'Pokémon não encontrado.',
    'err.already_tried'  => 'Você já tentou esse.',
    'err.type_name'      => 'Digite o nome do Pokémon.',
    'err.invalid_answer' => 'Resposta inválida.',
    'err.answer_tried'   => 'Você já tentou essa resposta.',
    'err.pick_cell'      => 'Escolha uma casa.',
    'err.cell_full'      => 'Esta casa já está preenchida.',
    'err.in_grid'        => '{name} já está na grade: cada Pokémon só pode ser usado uma vez.',
    'err.select4'        => 'Selecione 4 Pokémon.',
    'err.only_free'      => 'Selecione apenas Pokémon ainda em jogo.',
    'err.combo_tried'    => 'Você já tentou essa combinação.',

    'hint.initial'        => 'Primeira letra',
    'hint.name_length'    => 'Tamanho do nome',
    'hint.silhouette'     => 'Silhueta',
    'hint.type'           => 'Tipo',
    'hint.generation'     => 'Geração',
    'hint.pokemon_types'  => 'Tipos do Pokémon',
    'hint.per_type'       => 'Efeito em cada tipo',
    'hint.counts'         => 'Quantas respostas',
    'hint.initials'       => 'Primeiras letras',
    'hint.one_solution'   => 'Uma resposta',
    'hint.group1'         => 'Um grupo',
    'hint.group2'         => 'Outro grupo',
    'hint.group3'         => 'Um terceiro grupo',
    'hint.starts_with'    => 'O nome começa com “{letter}”',
    'hint.letters'        => 'O nome tem {n} letras',
    'hint.attack_on'      => '{attack} contra {type} {mult}',
    'hint.counts_text'    => 'Cada casa vazia mostra quantas respostas válidas ela tem',
    'hint.initials_text'  => 'Cada casa vazia mostra a primeira letra de uma resposta',
    'hint.goes_in'        => '“{name}” vai em {row} × {col}',
    'hint.no_empty'       => 'Nenhuma casa vazia',

    'score.tries'  => 'tentativas',
    'score.points' => 'pontos',
    'score.errors' => 'erros',

    'type.normal' => 'Normal', 'type.fire' => 'Fogo', 'type.water' => 'Água', 'type.grass' => 'Planta', 'type.electric' => 'Elétrico',
    'type.ice' => 'Gelo', 'type.fighting' => 'Lutador', 'type.poison' => 'Venenoso', 'type.ground' => 'Terrestre', 'type.flying' => 'Voador',
    'type.psychic' => 'Psíquico', 'type.bug' => 'Inseto', 'type.rock' => 'Pedra', 'type.ghost' => 'Fantasma', 'type.dragon' => 'Dragão',
    'type.dark' => 'Sombrio', 'type.steel' => 'Metálico', 'type.none' => 'Nenhum',
    'color.black' => 'Preto', 'color.blue' => 'Azul', 'color.brown' => 'Marrom', 'color.gray' => 'Cinza', 'color.green' => 'Verde',
    'color.pink' => 'Rosa', 'color.purple' => 'Roxo', 'color.red' => 'Vermelho', 'color.white' => 'Branco', 'color.yellow' => 'Amarelo',

    'crit.type'       => 'Tipo {type}',
    'crit.gen'        => 'Geração {gen}',
    'crit.color'      => 'Cor: {color}',
    'crit.initial'    => 'Nome começa com {letter}',
    'crit.stage1'     => 'Forma base',
    'crit.stage2'     => 'Estágio 2',
    'crit.stage3'     => 'Estágio 3',
    'crit.final'      => 'Evolução final',
    'crit.noevo'      => 'Não evolui',
    'crit.legendary'  => 'Lendário ou mítico',
    'crit.legendaries'=> 'Lendários e míticos',
    'crit.mono'       => 'Tipo único',
    'crit.dual'       => 'Dois tipos',
    'crit.heavy100'   => 'Pesa 100 kg ou mais',
    'crit.light5'     => 'Pesa menos de 5 kg',
    'crit.tall2'      => '2 m de altura ou mais',
    'crit.small50'    => 'Menos de 50 cm de altura',
    'crit.starter'    => 'Iniciais e suas evoluções',
    'crit.eevee'      => 'Eevee e suas evoluções',
    'crit.wings'      => 'Têm asas',
    'crit.quadruped'  => 'Andam sobre quatro patas',
    'crit.nolimbs'    => 'Sem braços e sem pernas',
    'crit.baby'       => 'Pokémon bebês',
    'crit.fossil'     => 'Revividos de um fóssil',
    'crit.stone'      => 'Evoluem com pedra',
    'crit.heavy200'   => 'Pesam 200 kg ou mais',
    'crit.trade'      => 'Evoluem por troca',
    'crit.friendship' => 'Evoluem por amizade',
    'crit.genderless' => 'Sem gênero',
    'crit.female'     => 'Só fêmeas',
    'crit.male'       => 'Só machos',
    'crit.pseudo'     => 'Linhas pseudolendárias',
    'crit.tiny'       => '30 cm de altura ou menos',

    'js.connection_error' => 'Erro de conexão.',
    'js.tries'            => 'Tentativas: {n}',
    'js.errors'           => 'Erros: {e}/{max}',
    'js.unlock_1'         => 'Liberada após 1 erro',
    'js.unlock_n'         => 'Liberada após {n} erros',
    'js.left_1'           => 'Falta 1',
    'js.left_n'           => 'Faltam {n}',
    'js.click_reveal'     => 'Clique para revelar',
    'js.was_won'          => 'Era {name}!',
    'js.was_lost'         => 'Era {name}…',
    'js.won'              => 'Você conseguiu!',
    'js.lost'             => 'Que pena!',
    'js.solved_1'         => 'Resolvido em 1 tentativa.',
    'js.solved_n'         => 'Resolvido em {n} tentativas.',
    'js.not_this_time'    => 'Não foi desta vez.',
    'js.copy_result'      => 'Copiar resultado',
    'js.play_again'       => 'Jogar de novo',
    'js.next_in'          => 'Próximo desafio em {time}',
    'js.streak'           => 'Sequência',
    'js.best_streak'      => 'Melhor sequência',
    'js.games'            => 'Partidas',
    'js.average'          => 'Média de {label}',
    'js.record'           => 'Recorde',
    'js.chart_title'      => 'Partidas por número de {label}',
    'js.copied'           => 'Copiado!',
    'js.copy_failed'      => 'Não foi possível copiar',
    'js.share_tries'      => '{n} tentativas',
    'js.giveup_confirm'   => 'Quer mesmo desistir? A resposta será revelada.',
    'js.generations'      => 'Gerações:',
    'js.reset_confirm'    => 'Zerar todas as estatísticas (sequências, médias, recordes) de todos os jogos?',
    'js.kofi'             => 'Curtindo o site? Me pague um café',

    'js.eff.status_daily'    => 'Pergunta {n} de {total} · {points} pontos',
    'js.eff.status_practice' => 'Pergunta {n} · {points} pontos',
    'js.eff.right'           => 'Certo! {attack} contra {name}: {label} (+{points})',
    'js.eff.wrong'           => 'Era {label}: {attack} contra {name}',
    'js.eff.master'          => 'Mestre dos tipos!',
    'js.eff.great'           => 'Muito bem!',
    'js.eff.over'            => 'Fim de jogo',
    'js.eff.line_daily'      => 'Você fez {p} pontos de {max}.',
    'js.eff.line_practice_1' => '{p} pontos em 1 pergunta.',
    'js.eff.line_practice_n' => '{p} pontos em {n} perguntas.',
    'js.eff.share'           => '{p}/{max} pontos',
    'js.eff.question'        => 'Pergunta {n}',

    'js.grid.right'       => '{name}: correto!',
    'js.grid.wrong'       => '{name} não serve: não é {fails}.',
    'js.grid.nor'         => ' nem ',
    'js.grid.perfect'     => 'Grade perfeita!',
    'js.grid.completed'   => 'Grade completa!',
    'js.grid.done_in'     => 'Completa em {n} tentativas.',
    'js.grid.done_perfect'=> 'Completa em 9 tentativas, sem erros.',
    'js.grid.lost_line'   => 'Você preencheu {n} casas de 9. As outras mostram uma resposta de exemplo.',
    'js.grid.possible'    => '{n} possíveis',
    'js.grid.solutions_1' => '1 resposta',
    'js.grid.solutions_n' => '{n} respostas',
    'js.grid.cell_aria'   => '{row} e {col}',

    'js.groups.found'     => 'Grupo encontrado!',
    'js.groups.one_away'  => 'Falta só um!',
    'js.groups.not_group' => 'Não é um grupo.',
    'js.groups.lives'     => 'Erros restantes:',
    'js.groups.perfect'   => 'Perfeito!',
    'js.groups.all_found' => 'Todos os grupos encontrados!',
    'js.groups.no_errors' => 'Sem erros.',
    'js.groups.errors_1'  => 'Com 1 erro.',
    'js.groups.errors_n'  => 'Com {n} erros.',
    'js.groups.lost_line' => 'Você encontrou {n} grupos de 4.',
    'js.groups.share'     => '{n} erros',

    // --- Link-preview description, privacy page, 404 page
    'site.description' => 'Adivinhe o Pokémon do dia! Seis minigames grátis sobre Pokémon das gerações I–V: clássico, silhueta, anagrama, super efetivo, grade e grupos.',
    'footer.privacy'   => 'Privacidade e cookies',
    'privacy.title'    => 'Privacidade e cookies',
    'privacy.updated'  => 'Última atualização: {date}',
    'privacy.body'     => <<<'HTML'
      <p>Este site é um jogo de fã não oficial e gratuito. Nunca pedimos que você se cadastre, nem seu nome ou e-mail.
         Veja, em palavras simples, quais dados ele usa e por quê.</p>

      <h2>Cookies</h2>
      <p>Usamos apenas <strong>cookies técnicos</strong>, necessários para o site funcionar. Não usamos cookies de perfil, de análise
         nem de publicidade, por isso não pedimos o seu consentimento.</p>
      <table>
        <tr><th>Nome</th><th>Para que serve</th><th>Duração</th></tr>
        <tr><td><code>wtp</code></td><td>Um código aleatório que liga o seu navegador às suas partidas e estatísticas. Só é criado quando você joga.</td><td>1 ano</td></tr>
        <tr><td><code>lang</code></td><td>Lembra o idioma que você escolheu no menu de bandeiras.</td><td>1 ano</td></tr>
      </table>
      <p>Suas configurações (música, volume, animações, cores) ficam no seu navegador (<em>localStorage</em>) e nunca são enviadas ao servidor.</p>

      <h2>Dados salvos no servidor</h2>
      <p>Para os desafios diários, as sequências e os recordes funcionarem, o servidor salva suas partidas e estatísticas em um arquivo ligado apenas
         ao código aleatório do cookie <code>wtp</code>. Esse arquivo não contém nada que identifique você.
         Ele é apagado automaticamente após um ano sem jogar.</p>
      <p>Como qualquer site, o serviço de hospedagem registra o endereço IP, o navegador e as páginas visitadas em seus logs técnicos,
         por segurança e para o funcionamento do servidor. Esses logs são tratados pela hospedagem conforme sua própria política de privacidade.
         Algumas hospedagens também podem definir o próprio cookie técnico para se proteger de bots.</p>

      <p>Também contamos, de forma anônima, quantas partidas são jogadas por dia em cada jogo, para saber quais jogos fazem mais sucesso. Essas contagens não contêm dados pessoais nem endereços IP e não permitem reconhecer um jogador de um dia para o outro.</p>

      <h2>Serviços externos</h2>
      <p>As páginas não carregam nada de outros sites: nada de fontes, scripts, anúncios ou análises de terceiros.
         O botão do <strong>Ko-fi</strong> é um simples link: só se você clicar nele é que abre o site do Ko-fi, que tem sua própria política.</p>

      <h2>Seus direitos</h2>
      <ul>
        <li>Você pode zerar suas estatísticas a qualquer momento em <strong>Configurações → Zerar estatísticas</strong>.</li>
        <li>Você pode apagar os cookies nas configurações do seu navegador: vai perder suas partidas e estatísticas.</li>
        <li>Você tem os direitos previstos no Regulamento Geral sobre a Proteção de Dados da UE (RGPD) e pode entrar em contato com a autoridade
            de proteção de dados do seu país.</li>
        <li>Para qualquer dúvida, você pode nos escrever pela nossa página no <a href="https://ko-fi.com/peruz" target="_blank" rel="noopener">Ko-fi</a>.</li>
      </ul>

      <h2>Marcas registradas</h2>
      <p>Pokémon e todos os nomes e imagens relacionados são marcas registradas da Nintendo, Game Freak e The Pokémon Company.
         Este site não é afiliado a elas nem endossado por elas. Os dados dos Pokémon vêm da PokeAPI. A música é uma faixa original.</p>
      HTML,
    'notfound.title'   => 'Página não encontrada',
    'notfound.text'    => 'Este Pokémon fugiu! A página que você procura não existe ou foi movida.',
    'notfound.home'    => 'Voltar ao início',
];
