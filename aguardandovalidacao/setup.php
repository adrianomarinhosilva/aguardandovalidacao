<?php

function plugin_init_aguardandovalidacao() {
    global $PLUGIN_HOOKS;
    
    $PLUGIN_HOOKS['csrf_compliant']['aguardandovalidacao'] = true;
    
    if (Session::getLoginUserID()) {
        Plugin::registerClass('PluginAguardandovalidacaoMenu');
        
        $PLUGIN_HOOKS['menu_toadd']['aguardandovalidacao'] = [
            'helpdesk' => 'PluginAguardandovalidacaoMenu'
        ];
    }
}

function plugin_version_aguardandovalidacao() {
    return [
        'name' => 'Aguardando Validação',
        'version' => '1.0.0',
        'author' => 'Sistema',
        'license' => 'GPL v3+',
        'homepage' => '',
        'requirements' => [
            'glpi' => [
                'min' => '10.0'
            ]
        ]
    ];
}

function plugin_aguardandovalidacao_check_prerequisites() {
    if (version_compare(GLPI_VERSION, '10.0', 'lt')) {
        return false;
    }
    return true;
}

function plugin_aguardandovalidacao_check_config() {
    return true;
}
?>