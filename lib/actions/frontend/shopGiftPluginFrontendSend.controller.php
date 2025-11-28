<?php

class shopGiftPluginFrontendSendController extends waJsonController
{
    public function execute()
    {
        $email = trim(waRequest::post('email', '', 'string'));
        $product_id = waRequest::post('product_id', 0, waRequest::TYPE_INT);

        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->response = array(
                'error' => 'Укажите корректный email',
            );
            return;
        }

        $product_model = new shopProductModel();
        $product = $product_model->getById($product_id);


        $url = wa()->getRouteUrl(
            'shop/frontend/product',
            array('product_url' => $product['url']),
            true
        );

        $subject = 'Ваш подарок!';
        $body = "Здравствуйте!\n\n";
        $body .= "Ваш подарок — товар: \"" . $product['name'] . "\"\n\n";
        $body .= "Цена: " . $product['price'] . "\n";
        $body .= "Ссылка: " . $url . "\n\n";
        $body .= "Спасибо, что участвуете в акции!";

        $message = new waMailMessage($subject, $body);
        $message->setTo($email);

        try {
            $message->send();
            $this->response = array(
                'success' => true,
            );
        } catch (Exception $e) {
            $this->response = array(
                'error' => 'Не удалось отправить письмо',
            );
        }
    }
}