<?php
declare(strict_types=1);

namespace App\Service;

use App\Dto\Requests\External1c\External1cSendOrderRequest;
use App\Dto\Response\ActionFailedResponse;
use App\Dto\Response\External1c\CommonGetProductItemResponse;
use App\Dto\Response\External1c\External1cSendOrderResponse;
use App\Dto\Response\External1c\GetProductsResponse;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use JsonException;

/**
 * Сервис интеграции с 1c
 */
class External1cService {

    private readonly ObjectManager $entityManager;

    public function __construct(
        private readonly ManagerRegistry $managerRegistry,
        private readonly string $external1cApiUrl,
        private readonly string $external1cLogin,
        private readonly string $external1cPassword,
    ) {
        $this->entityManager   = $this->managerRegistry->getManager();
    }


    /**
     * Отправить Заказ в 1с
     *
     *
     */
    public function sendOrder(External1cSendOrderRequest $request): External1cSendOrderResponse|ActionFailedResponse
    {
        $endpoint = rtrim($this->external1cApiUrl, '/') . '/SendNewOrder';
        $json = json_encode($request, JSON_THROW_ON_ERROR);

        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_USERPWD, $this->external1cLogin . ':' . $this->external1cPassword);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Content-Length: ' . strlen($json)
            ]
        );

        $curlResponse = curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($curlError || 200 !== $httpCode) {
            $response = new ActionFailedResponse();
            $response->message = $curlError ?: 'External 1C API request failed';
            $response->error = $curlError ?: 'HTTP status ' . $httpCode;
            $response->responseRaw = $curlResponse;

            return $response;
        }

        $curlResponseJson = json_decode($curlResponse, null, 512, JSON_THROW_ON_ERROR);

        $response = new External1cSendOrderResponse();
        $response->number = $curlResponseJson->number;
        $response->UUID = $curlResponseJson->UUID;

        return $response;
    }

    /**
     * Вернуть товары из выгрузки 1с
     *
     * @return GetProductsResponse|ActionFailedResponse
     * @throws JsonException
     */
    public function getProductsRemains(): GetProductsResponse|ActionFailedResponse
    {
        $endpoint = rtrim($this->external1cApiUrl, '/') . '/GetGoods';

        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_USERPWD, $this->external1cLogin . ':' . $this->external1cPassword);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $curlResponse = curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($curlError || 200 !== $httpCode) {
            $response = new ActionFailedResponse();
            $response->message = $curlError ?: 'External 1C API request failed';
            $response->error = $curlError ?: 'HTTP status ' . $httpCode;
            $response->raw = $curlResponse;

            return $response;
        }

        $curlResponse = $this->removeBOM($curlResponse);
        $jsonResponse = json_decode($curlResponse, null, 512, JSON_THROW_ON_ERROR);

        $response = new GetProductsResponse;
        $response->products = [];
        foreach ($jsonResponse as $product) {
            $getProductItem = new CommonGetProductItemResponse();

            $getProductItem->productName = $product->GoodName;
            $getProductItem->productGUID = $product->GoodGUID;
            $getProductItem->productSku  = $product->GoodArtikul;
            $getProductItem->productCode = $product->GoodCode;
            $getProductItem->price       = (int) $product->Price;
            $getProductItem->amount      = (int) $product->Amount;

            $response->products[] = $getProductItem;
        }
        $response->totalProducts = count($response->products);

        return $response;
    }

    /**
     * Удалить лишние символы (BOM)
     *
     * @todo: вынести куда-нибудь или удалить, когда поправят со стороны 1с
     *
     * @var string $string - исходный текст
     */
    public function removeBOM(string $string = ""): string
    {
        if(substr($string, 0, 3) == pack('CCC', 0xef, 0xbb, 0xbf)) {
            $string= substr($string, 3);
        }
        return $string;
    }

}
