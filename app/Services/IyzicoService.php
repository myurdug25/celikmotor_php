<?php

namespace App\Services;

/**
 * iyzico ödeme servisi.
 * Composer ile iyzico/iyzipay-php kurulduktan sonra kullanılır.
 * .env: IYZICO_API_KEY, IYZICO_SECRET_KEY, IYZICO_BASE_URL
 */

class IyzicoService
{
    public static function isConfigured(): bool
    {
        return !empty(config('services.iyzico.api_key')) && !empty(config('services.iyzico.secret_key'));
    }

    public static function getOptions(): ?Options
    {
        if (!self::isConfigured()) return null;
        $options = new Options();
        $options->setApiKey(config('services.iyzico.api_key'));
        $options->setSecretKey(config('services.iyzico.secret_key'));
        $options->setBaseUrl(config('services.iyzico.base_url', 'https://sandbox-api.iyzipay.com'));
        return $options;
    }

    /**
     * iyzico ile tek çekim ödeme. Paket yüklüyse ve config doğruysa çalışır.
     * $basketItems: [['id'=>'1','name'=>'Ürün','category1'=>'Ürün','price'=>100.00], ...]
     */
    public static function createPayment(
        string $conversationId,
        float $totalPrice,
        float $paidPrice,
        string $cardHolderName,
        string $cardNumber,
        string $expireMonth,
        string $expireYear,
        string $cvc,
        string $buyerName,
        string $buyerSurname,
        string $buyerEmail,
        string $buyerGsm,
        string $buyerAddress,
        string $buyerCity,
        array $basketItems
    ): array {
        if (!self::isConfigured()) {
            return ['success' => false, 'error' => 'Ödeme altyapısı yapılandırılmamış. .env dosyasında IYZICO_* değerlerini ayarlayın.', 'paymentId' => null];
        }
        try {
            $options = self::getOptions();
            // iyzico/iyzipay-php paketi kuruluysa burada CreatePaymentRequest kullanılır
            return ['success' => false, 'error' => 'iyzico entegrasyonu için IyzicoService::createPayment metodunu iyzico/iyzipay-php paketine göre güncelleyin.', 'paymentId' => null];
        } catch (\Throwable $e) {
            return ['success' => false, 'error' => 'Ödeme sırasında bir hata oluştu.', 'paymentId' => null];
        }
    }
}
