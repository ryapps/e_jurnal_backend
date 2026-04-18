<?php

namespace App\Http\Controllers;

use App\Contracts\Interfaces\PaymentChannelInterface;
use App\Contracts\Interfaces\TransactionInterface;
use App\Contracts\Interfaces\User\UserInterface;
use App\Helpers\BaseDatatable;
use App\Helpers\PaymentResponseHelper;
use App\Http\Requests\Payment\ClosedTransactionRequest;
use App\Http\Resources\DefaultResource;
use App\Services\TripayService;
use Illuminate\Http\Request;
use App\Helpers\ResponseHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class PaymentController extends Controller
{
    private TripayService $tripayService;
    private PaymentChannelInterface $paymentChannel;
    private TransactionInterface $transaction;
    private UserInterface $user;

    public function __construct(
        TripayService $tripayService,
        PaymentChannelInterface $paymentChannel,
        TransactionInterface $transaction,
        UserInterface $user
    ) {
        $this->tripayService = $tripayService;
        $this->paymentChannel = $paymentChannel;
        $this->transaction = $transaction;
        $this->user = $user;
    }

    public function instruction(Request $request): JsonResponse
    {
        try {
            if (!$request->code) {
                throw new \Throwable('Field "code" harus diisi');
            }

            $result = $this->tripayService->getPaymentInstruction([
                'code'     => $request->code,
                'pay_code' => $request->pay_code ?? '-'
            ]);

            if (!isset($result['success']) || !$result['success']) {
                throw new \Throwable($result['message'] ?? 'Invalid payment instruction');
            }

            return ResponseHelper::success(
                $result['data'],
                'Berhasil mengambil instruksi pembayaran'
            );

        } catch (\Throwable $th) {
            return ResponseHelper::error(
                'Gagal mengambil instruksi pembayaran: ' . $th->getMessage(),
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    public function paymentChannel(Request $request): JsonResponse
    {
        try {
            $data = $this->paymentChannel->get();

            return ResponseHelper::success(
                $data,
                'Berhasil mengambil channel pembayaran'
            );

        } catch (\Throwable $th) {
            return ResponseHelper::error(
                'Gagal mengambil data channel pembayaran: ' . $th->getMessage(),
            );
        }
    }

    public function listTransaction(Request $request)
    {
        try {
            $payload = [
                "page" => $request->page ?? 1,
                "per_page" => $request->per_page ?? 10,
                "sort" => $request->sort ?? "desc"
            ];

            if ($request->reference) $payload["reference"] = $request->reference;
            if ($request->merchant_ref) $payload["merchant_ref"] = $request->merchant_ref;
            if ($request->method) $payload["method"] = $request->method;
            if ($request->status) $payload["status"] = $request->status;

            $data = $this->tripayService->getPaymentInstruction($payload);

            if ($data["success"]) {
                return (DefaultResource::make([
                    'code' => 200,
                    'message' => 'Berhasil mengambil instruksi pembayaran',
                    'data' => [
                        "pagination" => $data["pagination"],
                        "data" => $data["data"]
                    ]
                ]))->response()->setStatusCode(200);
            } else {
                return (DefaultResource::make([
                    'code' => 500,
                    'message' => $data["message"] ?? "Invalid payment instruction",
                    'data' => null
                ]))->response()->setStatusCode(500);
            }
        } catch (\Throwable $th) {
            return (DefaultResource::make([
                'code' => 500,
                'message' => $th->getMessage(),
                'data' => null
            ]))->response()->setStatusCode(500);
        }
    }

    public function listTransactionV2(Request $request)
    {
        try {
            $perPage = ($request->per_page ?? 10);
            $data = $request->all();

            $transaction = $this->transaction->getWhere($data,$perPage);

            return ResponseHelper::success($transaction, 'Berhasil mengambil data transaksi');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil data transaksi: ' . $th->getMessage());
        }
    }

    public function listTransactionV3(Request $request)
    {
        try {
            $per_page = ($request->per_page ?? 10);
            $page = ($request->page ?? 1);

            $data = $this->transaction->customPaginateV2($request, $per_page, $page);

            return (DefaultResource::make([
                'code' => 200,
                'message' => 'Berhasil mengambil instruksi pembayaran',
                'data' => $data
            ]))->response()->setStatusCode(200);
        } catch (\Throwable $th) {
            return (DefaultResource::make([
                'code' => 500,
                'message' => $th->getMessage(),
                'data' => null
            ]))->response()->setStatusCode(500);
        }
    }

    public function listTransactionV4(Request $request)
    {
        try {
            $payload = [
                "page" => $request->page ?? 1,
                "per_page" => $request->per_page ?? 10,
                "sort" => $request->sort ?? "desc"
            ];

            if ($request->reference) $payload["reference"] = $request->reference;
            if ($request->merchant_ref) $payload["merchant_ref"] = $request->merchant_ref;
            if ($request->method) $payload["method"] = $request->method;
            if ($request->status) $payload["status"] = $request->status;
            if ($request->user_id) $payload["user_id"] = $request->user_id;

            $data = $this->transaction->getWhere($payload);

            return (DefaultResource::make([
                'code' => 200,
                'message' => 'Berhasil mengambil instruksi pembayaran',
                'data' => $data
            ]))->response()->setStatusCode(200);
        } catch (\Throwable $th) {
            return (DefaultResource::make([
                'code' => 500,
                'message' => $th->getMessage(),
                'data' => null
            ]))->response()->setStatusCode(500);
        }
    }

    public function closedTransaction(Request $request): JsonResponse
    {
        try {
            $data = $this->tripayService->closedTransaction($request->all());

            return ResponseHelper::success(
                $data,
                'Berhasil membuat transaksi'
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(
                $th->getMessage(),
                400
            );
        }
    }

    //Callback
public function callbackTransaction(Request $request)
{
    try {
        $this->tripayService->callback($request);

        return PaymentResponseHelper::success();

    } catch (\Throwable $th) {
           \Log::error('Tripay Callback Error: ' . $th->getMessage(), [
                'trace' => $th->getTraceAsString(),
                'request' => $request->all()
            ]);
            return PaymentResponseHelper::success();
    }
}

    public function checkStatusTransaction(Request $request)
    {
        if (!$request->reference) return (DefaultResource::make([
            'code' => 400,
            'message' => 'Field "reference" harus di isi',
            'data' => null
        ]))->response()->setStatusCode(400);

        $result = $this->tripayService->closedTransactionCheckStatus($request->reference);
        if (isset($result["success"]) && $result["success"]) {
            return (DefaultResource::make([
                'code' => 200,
                'message' => 'Berhasil mengambil status pembayaran',
                'data' => $result["data"] ?? null
            ]))->response()->setStatusCode(200);
        } else {
            return (DefaultResource::make([
                'code' => 500,
                'message' => $result["message"] ?? "Failed check status",
                'data' => null
            ]))->response()->setStatusCode(500);
        }
    }

    public function detailClosedTransaction(mixed $merchant_reference)
    {
        $data = $this->transaction->getWhere(["merchant_ref" => $merchant_reference]);
        if (count($data) == 0) {
            abort(404);
        } else {
            $data = $data->first();
            return view('pages.users.transactions.detail', compact("data"));
        }
    }

    public function detailClosedTransactionMobile(mixed $reference)
    {
        // Try to find by reference first (dari Tripay)
        $data = $this->transaction->getWhere(["reference" => $reference]);

        // If not found, try by merchant_ref (dari app)
        if (count($data) == 0) {
            $data = $this->transaction->getWhere(["merchant_ref" => $reference]);
        }

        if (count($data) == 0) {
            return (DefaultResource::make([
                'code' => 404,
                'message' => "Detail transaksi tidak ditemukan",
                'data' => null
            ]))->response()->setStatusCode(404);
        } else {
            return (DefaultResource::make([
                'code' => 200,
                'message' => 'Berhasil mengambil detail transaksi',
                'data' => $data->first()
            ]))->response()->setStatusCode(200);
        }
    }

    // Ambil data transaksi By Id User
    public function getTransaction()
    {
        try {
            $data = $this->transaction->getByUserId();
            return ResponseHelper::success($data, 'Berhasil mengambil data transaksi');
        } catch (\Throwable $th) {
            return ResponseHelper::error('Gagal mengambil data transaksi: ' . $th->getMessage());
        }

    }
}

