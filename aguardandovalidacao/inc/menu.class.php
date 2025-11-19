<?php

class PluginAguardandovalidacaoMenu extends CommonGLPI {
    
    public static function getMenuName() {
        return __('Chamados a serem Validados', 'aguardandovalidacao');
    }
    
    public static function getMenuContent() {
        global $CFG_GLPI;
        
        $menu = [];
        
        if (Session::haveRight('ticket', READ)) {
            $plugin_url = Plugin::getWebDir('aguardandovalidacao') . '/front/validacao.php';
            
            $menu['title'] = self::getMenuName();
            $menu['page'] = $plugin_url;
            $menu['icon'] = 'fas fa-clock';
            $menu['links']['search'] = $plugin_url;
            
            $menu['options']['aguardandovalidacao'] = [
                'title' => __('Chamados a serem Validados', 'aguardandovalidacao'),
                'page' => $plugin_url,
                'icon' => 'fas fa-clock',
                'links' => [
                    'search' => $plugin_url
                ]
            ];
        }
        
        return $menu;
    }
}
?>