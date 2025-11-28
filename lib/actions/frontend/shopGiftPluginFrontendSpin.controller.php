<?php

class shopGiftPluginFrontendSpinController extends waJsonController
{
    public function execute()
    {
        $plugin = wa('shop')->getPlugin('gift');
        $ids_string = trim((string)$plugin->getSettings('product_ids'));

        $ids = preg_split('/\s*,\s*/', $ids_string, -1, PREG_SPLIT_NO_EMPTY);
        $ids = array_unique(array_filter(array_map('intval', $ids)));

        $product_id = $ids[array_rand($ids)];

        $product_model = new shopProductModel();
        $product = $product_model->getById($product_id);

        $url = wa()->getRouteUrl(
            'shop/frontend/product',
            array('product_url' => $product['url']),
            true
        );

        $this->response = array(
            'product' => array(
                'id'    => (int)$product['id'],
                'name'  => $product['name'],
                'price' => $product['price'],
                'url'   => $url,
            ),
        );
    }
}
