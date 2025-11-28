<?php

class shopGiftPluginFrontendGiftAction extends shopFrontendAction
{
    public function execute()
    {
        $plugin = wa('shop')->getPlugin('gift');
        $settings = $plugin->getSettings();

        $spin_url = wa()->getRouteUrl('shop/frontend/spin');
        $send_url = wa()->getRouteUrl('shop/frontend/send');

        $this->view->assign('has_products', !empty($settings['product_ids']));
        $this->view->assign('spin_url', $spin_url);
        $this->view->assign('send_url', $send_url);
    }
}
