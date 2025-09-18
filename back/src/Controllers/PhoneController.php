<?php
namespace App\Controllers;

use App\Http\Request;
use App\Http\Response;
use App\Services\PhoneService;

final class PhoneController
{
    private PhoneService $service;

    public function __construct()
    {
        $this->service = new PhoneService();
    }

    public function validate(Request $request): Response
    {
        $data = $request->all();
        $phone = $data['phone'] ?? '';

        if ($phone === '') {
            return Response::json(['success' => false, 'error' => 'Phone is required'], 422);
        }

        $result = $this->service->validate($phone);

        if (!$result['success']) {
            return Response::json(['success' => false, 'error' => $result['error']], 422);
        }

        return Response::json([
            'success' => true,
            'e164' => $result['e164'],
            'region' => $result['region'],
            'country' => $result['country']
        ]);
    }
}
