<?php

/*
|--------------------------------------------------------------------------
| ERP Kaowz — estrutura do menu
|--------------------------------------------------------------------------
|
| Os grupos seguem o caminho do pedido descrito na "Lista de requisitos do
| ERP Kaowz" (pedido → lote → produção → expedição → envio → pós-venda) e
| incluem as "Melhorias do ERP Kaowz".
|
| Cada item tem:
|   - 'rota'      => nome da rota da tela, quando ela já existe; ou
|   - 'fase'      => fase do plano em que a tela entra (1 a 6), enquanto não existe.
|   - 'requisitos'=> o que a tela precisa fazer (resumo dos documentos). Aparece
|                    na janela "em desenvolvimento" e serve de checklist.
|   - 'melhoria'  => true quando o item vem do documento de Melhorias.
|
*/

return [

    /*
    | Administrador inicial do servidor (EasyPanel). Criado uma única vez pelo
    | UsuarioInicialSeeder quando ADMIN_PASSWORD estiver definido no ambiente.
    */
    'admin_inicial' => [
        'nome' => env('ADMIN_NAME', 'Administrador'),
        'usuario' => env('ADMIN_USERNAME', 'admin'),
        'email' => env('ADMIN_EMAIL'),
        'senha' => env('ADMIN_PASSWORD'),
    ],

    'fases' => [
        1 => 'Base',
        2 => 'Produção',
        3 => 'Expedição e Bling',
        4 => 'Estoque e terceiros',
        5 => 'Pós-venda',
        6 => 'Painel e IA',
    ],

    'menu' => [

        [
            'id' => 'pedidos',
            'titulo' => 'Pedidos e clientes',
            'icone' => 'M6 2h9l5 5v15H6zM14 2v6h6M9 13h8M9 17h8',
            'itens' => [
                ['id' => 'pedidos', 'titulo' => 'Pedidos', 'fase' => 1, 'requisitos' => [
                    'Pedido com vários itens; cada faca é um item com status próprio, que só avança.',
                    'Pedido do site com o ID do Shopify como chave única; WhatsApp, Instagram, eventos e marcas parceiras com número próprio do ERP.',
                    'Campos: data, canal, valor, forma e status de pagamento, cupom, prazo, tipo e mensagem original da venda.',
                    'Até dois vendedores por pedido, base da comissão e dos indicadores.',
                    'Pedido misto sai junto quando o último item fica pronto; item de estoque fica reservado desde a venda.',
                ]],
                ['id' => 'lancar-pedido', 'titulo' => 'Lançar pedido', 'fase' => 1, 'requisitos' => [
                    'Lançamento manual com o número do site como chave, enquanto a entrada automática não estiver ligada.',
                    'Itens sempre escolhidos no catálogo; nada de item digitado à mão.',
                    'Personalização por posição (dorso, dorso superior, lateral, caixa), caixa, nome no certificado e bainha em campos próprios.',
                    'Na hora de lançar, mostra as vagas de cada lote e o primeiro prazo disponível.',
                    'Bainha e personalização sem o adicional correspondente geram alerta de cobrança.',
                ]],
                ['id' => 'clientes', 'titulo' => 'Clientes', 'rota' => 'clientes.index'],
                ['id' => 'fila-revisao', 'titulo' => 'Fila de revisão', 'fase' => 1, 'requisitos' => [
                    'Pedido pago com item sem SKU conhecido entra aqui em vez de entrar errado.',
                    'Adicional sem cobrança e pedido do Bling que não bate com o do ERP também entram na fila.',
                ]],
            ],
        ],

        [
            'id' => 'catalogo',
            'titulo' => 'Catálogo e SKU',
            'icone' => 'M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z',
            'itens' => [
                ['id' => 'modelos', 'titulo' => 'Modelos', 'rota' => 'catalogo.index', 'parametros' => ['tipo' => 'modelos']],
                ['id' => 'acos', 'titulo' => 'Aços', 'rota' => 'catalogo.index', 'parametros' => ['tipo' => 'acos']],
                ['id' => 'acabamentos', 'titulo' => 'Acabamentos', 'rota' => 'catalogo.index', 'parametros' => ['tipo' => 'acabamentos']],
                ['id' => 'empunhaduras', 'titulo' => 'Empunhaduras', 'rota' => 'catalogo.index', 'parametros' => ['tipo' => 'empunhaduras']],
                ['id' => 'bainhas', 'titulo' => 'Bainhas', 'rota' => 'catalogo.index', 'parametros' => ['tipo' => 'bainhas']],
                ['id' => 'cores-bainha', 'titulo' => 'Cores de bainha', 'rota' => 'catalogo.index', 'parametros' => ['tipo' => 'cores-bainha']],
                ['id' => 'caixas', 'titulo' => 'Caixas', 'rota' => 'catalogo.index', 'parametros' => ['tipo' => 'caixas']],
                ['id' => 'skus', 'titulo' => 'SKUs', 'fase' => 1, 'requisitos' => [
                    'SKU obrigatório em todo item, no formato MODELO-AÇO-ACABAMENTO-EMPUNHADURA (ex.: PDC-SVK-SW-G10).',
                    'O SKU é a chave: o nome da variante pode mudar, o SKU nunca.',
                    'Origem do SKU decide o caminho: produção própria vai para o lote; estoque reserva; terceiro reserva ou gera pedido de compra.',
                    'Melhoria: gerar todas as combinações válidas por modelo, com dados fiscais (NCM, origem, unidade, peso).',
                    'Melhoria: criar e atualizar o mesmo SKU no Shopify e no Bling; SKU sem dado fiscal completo não é publicado.',
                ]],
                ['id' => 'kits', 'titulo' => 'Kits', 'fase' => 1, 'requisitos' => [
                    'Kit é um produto próprio, com a lista de componentes no ERP.',
                ]],
                ['id' => 'fichas-tecnicas', 'titulo' => 'Fichas técnicas', 'fase' => 1, 'requisitos' => [
                    'Quantidade de cada insumo por modelo: blank, chapa de empunhadura, kydex ou couro, parafusos, embalagem e espuma.',
                    'Melhoria: em que máquina sai cada peça e os arquivos de desenho da lâmina e da empunhadura, versionados.',
                    'Melhoria: tempo padrão de corte por modelo, aço e espessura; operações de usinagem com tempo padrão.',
                ]],
            ],
        ],

        [
            'id' => 'producao',
            'titulo' => 'Lotes e produção',
            'icone' => 'M12 3l9 4.5v9L12 21l-9-4.5v-9zM3 7.5l9 4.5 9-4.5M12 12v9',
            'itens' => [
                ['id' => 'lotes', 'titulo' => 'Lotes', 'fase' => 2, 'requisitos' => [
                    'Lote semanal (segunda a domingo) com capacidade de 45 facas, editável na tela.',
                    'A faca entra sozinha no lote da semana do prazo; antecedência mínima editável (hoje 110 dias).',
                    'Lote cheio manda a faca para o próximo lote, com alerta; duas vendas simultâneas não ficam com a mesma vaga.',
                    'Fechamento numera na ordem Acetinada, SW, Black SW, Tactical e atribui o número L (maior lote fechado + 1).',
                    'Lotes de urgência e evento manuais, com códigos URG, SLS e SP; gestão fecha e reabre.',
                ]],
                ['id' => 'checkpoints', 'titulo' => 'Checkpoints', 'fase' => 2, 'requisitos' => [
                    'CP1 após o desbaste inicial; CP2 após a têmpera; CP3 após desbaste e acabamento final; CP4 após a gravação; CP5 antes da entrega.',
                    'Os checkpoints são portões: a faca só avança com o checkpoint marcado, com data e responsável.',
                    'Marcação com um toque ou pela leitura do QR da faca no setor, inclusive sem conexão.',
                ]],
                ['id' => 'canivetes', 'titulo' => 'Canivetes', 'fase' => 2, 'requisitos' => [
                    'Canivetes ficam fora dos lotes, com fluxo próprio.',
                ]],
                ['id' => 'alteracoes', 'titulo' => 'Alterações de pedido', 'fase' => 2, 'requisitos' => [
                    'Pedido de alteração notifica o gestor, que autoriza ou recusa; o item só muda depois da autorização.',
                    'Grava quem pediu, quem autorizou, o que mudou e quando.',
                    'A IA indica quais alterações ainda cabem no tempo do lote (ex.: personalização só antes do CP4).',
                ]],
                ['id' => 'maquinas', 'titulo' => 'Máquinas', 'fase' => 2, 'melhoria' => true, 'requisitos' => [
                    'Cadastro das máquinas (centro de usinagem e as que cortam peças), com as horas disponíveis por semana.',
                    'Aviso quando o tempo do lote passa do que a máquina tem na semana do corte.',
                ]],
            ],
        ],

        [
            'id' => 'pasta-lote',
            'titulo' => 'Pasta do lote',
            'icone' => 'M3 6h6l2 2h10v11H3zM3 10h18',
            'itens' => [
                ['id' => 'plano-aco', 'titulo' => 'Plano de corte de aço', 'fase' => 2, 'requisitos' => [
                    'Quantidade de lâminas por modelo e aço, somando as facas do lote, a partir da ficha técnica.',
                    'Planos na ordem do prazo, o lote mais próximo primeiro; a usinagem baixa o plano e marca o corte entregue.',
                    'Melhoria: tempo de corte de cada faca (lâmina, usinagem), somado por lote, máquina e tipo de corte.',
                ]],
                ['id' => 'plano-empunhadura', 'titulo' => 'Plano de corte de empunhadura', 'fase' => 2, 'requisitos' => [
                    'Quantidade por modelo, material e cor, a partir do SKU de cada faca.',
                    'Melhoria: tempo de corte da empunhadura por material.',
                ]],
                ['id' => 'gravacao', 'titulo' => 'Gravação laser', 'fase' => 2, 'requisitos' => [
                    'Arquivo de gravação de cada faca, com modelo, posição e texto, identificado pelo pedido e pela faca.',
                    'A sala de gravação baixa a pasta do lote e marca a gravação no CP4.',
                ]],
                ['id' => 'espuma', 'titulo' => 'Corte de espuma', 'fase' => 2, 'requisitos' => [
                    'Plano de corte e gravação da caixa de cada faca (tipo de caixa, nome gravado e status).',
                ]],
                ['id' => 'necessidade-material', 'titulo' => 'Necessidade de material', 'fase' => 2, 'requisitos' => [
                    'Soma o aço e a empunhadura que o lote consome, abate do estoque disponível e aponta o que comprar.',
                ]],
                ['id' => 'central-corte', 'titulo' => 'Central de planos de corte', 'fase' => 2, 'melhoria' => true, 'requisitos' => [
                    'Envia à central a lista de peças do lote, com desenho, material, espessura e chapas disponíveis.',
                    'Recebe o encaixe por chapa, o aproveitamento, o tempo de máquina, as sobras e o arquivo da máquina.',
                    'Se a central não responder, o plano sai com o tempo padrão e o lote não trava.',
                ]],
            ],
        ],

        [
            'id' => 'certificados',
            'titulo' => 'Certificados',
            'icone' => 'M5 3h14v13l-7 5-7-5zM9 9h6M9 12h4',
            'itens' => [
                ['id' => 'series', 'titulo' => 'Séries', 'fase' => 2, 'requisitos' => [
                    '13 séries com contador e arte próprios: Ferramentas, Canivetes, Kits, Cintos, EDC Brasil, AKV Venom, Cris Hunt, Shiv, Shank, Facas HQ, Facas HQ Butcher, InfoArmas e Freedom.',
                    'O contador de cada série começa no maior número já usado, sem repetir.',
                    'Série de marca parceira aponta para o cliente empresa; o certificado dela sai sem nome.',
                ]],
                ['id' => 'certificados-emitidos', 'titulo' => 'Certificados emitidos', 'fase' => 2, 'requisitos' => [
                    'Certificado ligado ao item do pedido, gerado no fechamento do lote, com série, número e nome.',
                    'Status do arquivo: sem arquivo, criado ou gravado. Data de emissão sempre com ano.',
                    'O número do certificado localiza a faca, para garantia e manutenção.',
                ]],
            ],
        ],

        [
            'id' => 'expedicao',
            'titulo' => 'Expedição',
            'icone' => 'M3 7h11v10H3zM14 10h4l3 3v4h-7M7 20a2 2 0 100-4 2 2 0 000 4zM17 20a2 2 0 100-4 2 2 0 000 4z',
            'itens' => [
                ['id' => 'pasta-expedicao', 'titulo' => 'Pasta de expedição', 'fase' => 3, 'requisitos' => [
                    'Pasta por lote com folha, nota fiscal e etiqueta, agrupadas por pedido na ordem do lote.',
                    'Pedido incompleto mostra o que falta; o que está completo já imprime. O lote inteiro vira um PDF só.',
                    'Folha com cliente, número do site e do Bling, NF, rastreio e um bloco por faca.',
                ]],
                ['id' => 'conferencia-qr', 'titulo' => 'Conferência por QR', 'fase' => 3, 'requisitos' => [
                    'Conferência item a item pela câmera do celular; nada fecha a caixa sem o QR de cada item.',
                    'Faca trocada é barrada; cada item conferido fica registrado.',
                ]],
                ['id' => 'pronta-entrega', 'titulo' => 'Pronta entrega do dia', 'fase' => 3, 'requisitos' => [
                    'Pronta entrega e terceiros entram numa pasta do dia.',
                    'Limite de envio de 3 dias úteis, com alerta antes de vencer.',
                ]],
                ['id' => 'envios', 'titulo' => 'Envios', 'fase' => 3, 'requisitos' => [
                    'Situação de cada envio: NF emitida, etiqueta emitida, conferido e enviado.',
                    'O envio grava data, responsável e rastreio no pedido.',
                    'Melhoria: pedir a NF ao Bling quando o pedido entra na pasta; NF rejeitada gera alerta com o motivo.',
                ]],
            ],
        ],

        [
            'id' => 'estoque',
            'titulo' => 'Estoque e compras',
            'icone' => 'M3 9l9-6 9 6v11H3zM9 20v-6h6v6',
            'itens' => [
                ['id' => 'saldos', 'titulo' => 'Saldos', 'fase' => 4, 'requisitos' => [
                    'Três saldos por item e por local: físico, reservado e disponível. Ninguém edita o saldo direto.',
                    'Locais Matriz e Filial, com mínimo por item e por local.',
                ]],
                ['id' => 'movimentacoes', 'titulo' => 'Movimentações', 'fase' => 4, 'requisitos' => [
                    'Entrada, saída, transferência, reserva e baixa por pedido, com local de origem e destino, responsável, pedido ou lote e data.',
                    'A baixa acontece na conferência da expedição.',
                ]],
                ['id' => 'itens-estoque', 'titulo' => 'Itens de estoque', 'fase' => 4, 'requisitos' => [
                    'Código, grupo, tipo, subclasse, especificações, unidade, SKU do Shopify e ativo.',
                    'Grupos: insumo de produção, semiacabado, embalagem, brinde e colecionável, produto pronto.',
                    'Melhoria: chapas e sobras com material, espessura e medidas.',
                ]],
                ['id' => 'lista-compras', 'titulo' => 'Lista de compras', 'fase' => 4, 'requisitos' => [
                    'Item, quantidade, unidade, canal, link, previsão, status e data de recebimento.',
                    'Item abaixo do mínimo e necessidade por lote geram sugestão de compra com a data limite.',
                ]],
                ['id' => 'pedidos-compra', 'titulo' => 'Pedidos de compra', 'fase' => 4, 'requisitos' => [
                    'Compra recebida é conferida com a NF de compra no Bling e gera o movimento de entrada.',
                    'Terceiro sob encomenda: a venda gera o pedido de compra ligado ao pedido do cliente.',
                    'Fornecedor atrasado gera alerta para quem compra.',
                ]],
                ['id' => 'terceiros', 'titulo' => 'Terceiros e canivetes', 'fase' => 4, 'requisitos' => [
                    'Política por modelo: em estoque (saldo, mínimo e reserva por SKU) ou sob encomenda.',
                    'Prazo ao cliente: até 3 dias úteis em estoque; prazo do fornecedor + folga sob encomenda.',
                ]],
                ['id' => 'previsao', 'titulo' => 'Cobertura e previsão', 'fase' => 4, 'melhoria' => true, 'requisitos' => [
                    'Histórico de compras por item; custo médio, último custo e variação de preço.',
                    'Consumo médio e previsto; até que data o saldo atende e a data limite para comprar.',
                    'Prazo real de cada fornecedor e data prevista de envio ao cliente.',
                ]],
                ['id' => 'contagem', 'titulo' => 'Contagem inicial', 'fase' => 4, 'requisitos' => [
                    'Saldo inicial vindo de uma contagem completa (Matriz e Filial, incluindo as facas de pronta entrega), lançada como entrada por item.',
                ]],
            ],
        ],

        [
            'id' => 'pos-venda',
            'titulo' => 'Pós-venda',
            'icone' => 'M4 5h16v11H8l-4 4zM8 9h8M8 12h5',
            'itens' => [
                ['id' => 'ocorrencias', 'titulo' => 'Ocorrências', 'fase' => 5, 'requisitos' => [
                    'Toda ocorrência pertence a um pedido (e à faca); ocorrência sem pedido não salva.',
                    'Origem, tipo e causa em listas fechadas; severidade de 1 a 5.',
                    'Melhoria: ações exigidas com responsável, prazo e status; só fecha com todas executadas.',
                    'Upsell vira item novo do pedido; bonificação vira adicional com desconto e registra o custo.',
                ]],
                ['id' => 'ordens-servico', 'titulo' => 'Ordens de serviço', 'fase' => 5, 'requisitos' => [
                    'OS aberta pelo pós-venda, com a faca localizada pelo número do certificado.',
                    'Checkpoints: Chegada, Encaminhada para produção, Pendente, Faca pendente e Concluído, cada um com prazo.',
                    'Prazo de 21 dias úteis contados da chegada; OS perto do prazo gera alerta ao supervisor.',
                ]],
                ['id' => 'custo-pos-venda', 'titulo' => 'Custo do pós-venda', 'fase' => 5, 'requisitos' => [
                    'Soma bonificações, brindes, retratativos e reversas por ocorrência e por OS.',
                    'Total e média por tipo, causa, origem e mês; porcentagem do faturamento; ranking das causas.',
                ]],
                ['id' => 'retorno-cliente', 'titulo' => 'Retorno ao cliente (IA)', 'fase' => 5, 'melhoria' => true, 'requisitos' => [
                    'A IA lê a ocorrência e o pedido e escreve o retorno adequado; o pós-venda aprova antes de enviar.',
                    'Nunca promete prazo além da previsão do ERP nem compensação fora da tratativa.',
                    'O retorno aprovado sai pelo Salesforce e fica registrado no cliente e na ocorrência.',
                ]],
            ],
        ],

        [
            'id' => 'painel',
            'titulo' => 'Painel e IA',
            'icone' => 'M4 20V10M10 20V4M16 20v-7M22 20H2',
            'itens' => [
                ['id' => 'indicadores', 'titulo' => 'Indicadores', 'fase' => 6, 'requisitos' => [
                    'Realizado calculado do ERP, sem digitação; qualquer período calculado na hora.',
                    'Tempo médio entre checkpoints, lotes em risco, vagas por lote, estoque reservado e abaixo do mínimo, brindes por vendedor, ocorrências por causa.',
                    'Indicadores do projeto antes e depois da implantação.',
                ]],
                ['id' => 'metas', 'titulo' => 'Metas', 'fase' => 6, 'requisitos' => [
                    'O planejado (metas) continua digitado, por categoria, período e lote.',
                ]],
                ['id' => 'produtividade', 'titulo' => 'Produtividade por setor', 'fase' => 6, 'melhoria' => true, 'requisitos' => [
                    'Todos os setores lado a lado: meta, realizado, porcentagem e fila.',
                    'Entregas no prazo por lote e por mês; atraso médio e em que setor aconteceu.',
                ]],
                ['id' => 'alertas', 'titulo' => 'Alertas', 'fase' => 6, 'requisitos' => [
                    'Todos com prazo ajustável na tela.',
                    'Faca ou OS parada no checkpoint, lote acima da capacidade, pronta entrega perto do limite, fornecedor atrasado, 24 h sem dados do Shopify ou do Bling.',
                ]],
                ['id' => 'assistente', 'titulo' => 'Assistente IA', 'fase' => 6, 'requisitos' => [
                    'Responde perguntas da equipe, como "em que etapa está a faca deste pedido?".',
                    'Acompanha prazos e tarefas e aponta o que está atrasado. Só lê e sugere.',
                ]],
            ],
        ],

        [
            'id' => 'integracoes',
            'titulo' => 'Integrações',
            'icone' => 'M8 12h8M5 8a4 4 0 000 8h3M19 8a4 4 0 010 8h-3',
            'itens' => [
                ['id' => 'shopify', 'titulo' => 'Shopify', 'fase' => 1, 'requisitos' => [
                    'Webhook de pedido pago cria o pedido no ERP, sem duplicar.',
                    'Leitura do catálogo e do SKU das variantes.',
                    'Prazo publicado no site: metafield da loja, exibição no tema e atributo do carrinho.',
                ]],
                ['id' => 'bling', 'titulo' => 'Bling', 'fase' => 3, 'requisitos' => [
                    'API v3: pedido de venda pelo número da loja, NF-e (número, chave, DANFE, XML), etiqueta e rastreio, NF de compra.',
                    'Renovação automática do token (OAuth 2).',
                    'Melhoria: cadastrar produtos e pedir a emissão da NF.',
                ]],
                ['id' => 'salesforce', 'titulo' => 'Salesforce', 'fase' => 5, 'requisitos' => [
                    'O registro no Salesforce guarda o ID do pedido do Shopify.',
                    'Etapas de produção e envio vindas do ERP para avisar o cliente.',
                ]],
                ['id' => 'log-integracoes', 'titulo' => 'Log de integrações', 'fase' => 1, 'requisitos' => [
                    'Erro em qualquer integração gera alerta e fica registrado.',
                ]],
            ],
        ],

        [
            'id' => 'sistema',
            'titulo' => 'Sistema',
            'icone' => 'M12 15a3 3 0 100-6 3 3 0 000 6zM19 12l2-1-1-3-2 .5-1.5-1.5.5-2-3-1-1 2h-2l-1-2-3 1 .5 2L6 7.5 4 7 3 10l2 1v2l-2 1 1 3 2-.5 1.5 1.5-.5 2 3 1 1-2h2l1 2 3-1-.5-2 1.5-1.5 2 .5 1-3-2-1z',
            'itens' => [
                ['id' => 'usuarios', 'titulo' => 'Usuários e papéis', 'fase' => 1, 'requisitos' => [
                    'Login só da equipe, com código por e-mail; sem cadastro aberto.',
                    'Papéis: gestão, vendas, produção, usinagem, gravação laser, expedição e pós-venda.',
                ]],
                ['id' => 'parametros', 'titulo' => 'Parâmetros', 'fase' => 1, 'requisitos' => [
                    'Capacidade, prazos, vagas mínimas e prazos de alerta editáveis na tela, sem mexer no código.',
                ]],
                ['id' => 'historico', 'titulo' => 'Histórico de alterações', 'fase' => 1, 'requisitos' => [
                    'Quem mudou, o quê e quando, em todos os pedidos.',
                ]],
                ['id' => 'importacao', 'titulo' => 'Importação de planilhas', 'fase' => 1, 'requisitos' => [
                    'Importação pela API do Google Sheets, sempre lendo cópias.',
                    'Tabela de apelidos leva grafias diferentes ao valor canônico; cada importação gera relatório.',
                ]],
                ['id' => 'notificacoes', 'titulo' => 'Notificações', 'rota' => 'notificacoes.index'],
                ['id' => 'perfil', 'titulo' => 'Meu perfil', 'rota' => 'perfil.index'],
            ],
        ],
    ],
];
