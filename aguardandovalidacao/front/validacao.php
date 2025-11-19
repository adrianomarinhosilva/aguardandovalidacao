<?php
include ('../../../inc/includes.php');

Session::checkRight('ticket', READ);

// Obter o usuário logado
$user_id = Session::getLoginUserID();

// Montar os parâmetros da URL
$params = [
    'is_deleted' => '0',
    'as_map' => '0', 
    'browse' => '0',
    'criteria[0][field]' => '55',
    'criteria[0][searchtype]' => 'equals',
    'criteria[0][value]' => '2',
    'criteria[0][link]' => 'AND',
    'criteria[1][field]' => '59',
    'criteria[1][searchtype]' => 'equals',
    'criteria[1][value]' => $user_id,
    'criteria[1][link]' => 'AND',
    'criteria[2][field]' => '12',
    'criteria[2][searchtype]' => 'equals',
    'criteria[2][value]' => 'old',
    'criteria[2][link]' => 'AND NOT',
    'criteria[3][field]' => '52',
    'criteria[3][searchtype]' => 'equals',
    'criteria[3][value]' => '2',
    'criteria[3][link]' => 'AND',
    'itemtype' => 'Ticket',
    'start' => '0',
    'sort[]' => '19',
    'order[]' => 'DESC',
    'reset' => 'reset'
];

// Gerar token CSRF
$params['_glpi_csrf_token'] = Session::getNewCSRFToken();

// Redirecionar para a página de tickets com filtros
$url = $CFG_GLPI['root_doc'] . '/front/ticket.php?' . http_build_query($params);
Html::redirect($url);
?>