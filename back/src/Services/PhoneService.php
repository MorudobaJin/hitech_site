<?php
namespace App\Services;

use libphonenumber\PhoneNumberUtil;
use libphonenumber\PhoneNumberFormat;
use libphonenumber\NumberParseException;
use Symfony\Component\Intl\Countries;

final class PhoneService
{
    private PhoneNumberUtil $util;

    public function __construct()
    {
        $this->util = PhoneNumberUtil::getInstance();
    }

    /**
     * @param string $rawPhone
     * @return array ['success'=>bool, 'e164'=>string|null, 'region'=>string|null, 'country'=>string|null, 'error'=>string|null]
     */
    public function validate(string $rawPhone): array
    {
        $rawPhone = trim($rawPhone);
        if ($rawPhone === '') {
            return ['success' => false, 'error' => 'Empty phone'];
        }

        // safety: limit length of input
        if (mb_strlen($rawPhone) > 64) {
            return ['success' => false, 'error' => 'Phone too long'];
        }

        try {
            $numberProto = $this->util->parse($rawPhone, null);
        } catch (NumberParseException $e) {

            return ['success' => false, 'error' => 'Parse error: ' . $e->getMessage()];
        }

        $isValid = $this->util->isValidNumber($numberProto);
        if (!$isValid) {
            return ['success' => false, 'error' => 'Invalid phone number'];
        }

        $e164 = $this->util->format($numberProto, PhoneNumberFormat::E164);
        $regionCode = $this->util->getRegionCodeForNumber($numberProto);

        $countryName = null;
        if ($regionCode) {
            try {
                $countryName = Countries::getName($regionCode, 'ru');
            } catch (\Exception $ex) {
                try {
                    $countryName = Countries::getName($regionCode, 'en');
                } catch (\Exception $e) {
                    $countryName = $regionCode;
                }
            }
        }

        return [
            'success' => true,
            'e164' => $e164,
            'region' => $regionCode,
            'country' => $countryName,
        ];
    }
}
