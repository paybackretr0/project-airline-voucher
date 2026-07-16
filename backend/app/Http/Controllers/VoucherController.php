<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckVoucherRequest;
use App\Http\Requests\GenerateVoucherRequest;
use App\Http\Resources\VoucherResource;
use App\Models\Voucher;
use App\Services\SeatGeneratorService;

class VoucherController extends Controller
{
    public function __construct(
        private readonly SeatGeneratorService $seatGenerator
    ) {}

    public function check(CheckVoucherRequest $request)
    {
        $exists = Voucher::where('flight_number', $request->input('flightNumber'))
            ->where('flight_date', $request->input('date'))
            ->exists();

        return response()->json(['exists' => $exists]);
    }

    public function generate(GenerateVoucherRequest $request)
    {
        $exists = Voucher::where('flight_number', $request->input('flightNumber'))
            ->where('flight_date', $request->input('date'))
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Vouchers have already been generated for this flight and date.',
            ], 409);
        }

        $seats = $this->seatGenerator->generate($request->input('aircraft'));

        $voucher = Voucher::create([
            'crew_name' => $request->input('name'),
            'crew_id' => $request->input('id'),
            'flight_number' => $request->input('flightNumber'),
            'flight_date' => $request->input('date'),
            'aircraft_type' => $request->input('aircraft'),
            'seat1' => $seats[0],
            'seat2' => $seats[1],
            'seat3' => $seats[2],
        ]);

        return new VoucherResource($voucher);
    }
}