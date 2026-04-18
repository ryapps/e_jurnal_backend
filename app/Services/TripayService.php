<?php

namespace App\Services;

use App\Contracts\Interfaces\PremiumPackageInterface;
use App\Contracts\Interfaces\TransactionInterface;
use App\Enums\TransactionEnum;
use App\Http\Resources\DefaultResource;
use App\Models\Profile;
use App\Models\QuotaPremium;
use App\Models\Transaction;
use App\Events\Payment\TransactionPaidEvent;
use DateInterval;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Response;
use App\Models\PremiumPackage;
use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TripayService
{
    private string $api_key;
    private string $private_key;
    private string $merchant_code;
    private string $uri;
    private string $merchant_ref;
    private int $expired_time;
    private $transactionRepository;
    private $premiumPackageRepository;

    public function __construct( TransactionInterface $transactionRepository, PremiumPackageInterface $premiumPackageRepository)
    {
        $this->api_key = config('services.tripay.api_key') ?? '';
        $this->private_key = config('services.tripay.private_key') ?? '';
        $this->merchant_code = config('services.tripay.merchant') ?? '';
        $this->uri = config('services.tripay.base_uri') ?? '';
        $this->merchant_ref = 'INV_'.date('Ymdhms').'_JM';
        $this->expired_time = config('services.tripay.expired_time') ?? 1800;
        $this->transactionRepository = $transactionRepository;
        $this->premiumPackageRepository = $premiumPackageRepository;
    }

    private function generateSignature(string $channel, ?int $amount)
    {
        if(!$amount) $signature = hash_hmac('sha256', $this->merchant_code.$channel.$this->merchant_ref, $this->private_key);
        else $signature = hash_hmac('sha256', $this->merchant_code.$this->merchant_ref.$amount, $this->private_key);

        return $signature;
    }

    public function getPaymentInstruction(array $payload)
    {
        try{
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->api_key,
            ])->get($this->uri. 'payment/instruction', $payload);

            return json_decode($response->body(), true);
        } catch(\Throwable $th){
            return [
                "success" => false,
                "message" => $th->getMessage()
            ];
        }
    }

    public function getPaymentChannel()
    {
        try{
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->api_key,
            ])->get($this->uri. '/merchant/payment-channel');

            return json_decode($response->body(), true);
        } catch(\Throwable $th){
            return [
                "success" => false,
                "message" => $th->getMessage()
            ];
        }
    }

    /**
    *  page	int	1
    *  per_page	int	50
    *  sort	string	desc
    *  reference	string	T0001000000455HFGRY
    *  merchant_ref	string	INV57564
    *  method	string	BRIVA
    *  status string PAID
     */
    public function getTransaction(array $payload)
    {
        try{
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->api_key,
            ])->get($this->uri. '/merchant/transactions', $payload);

            return json_decode($response->body(), true);
        } catch(\Throwable $th){
            return [
                "success" => false,
                "message" => $th->getMessage()
            ];
        }
    }

    public function closedTransaction(array $payload): array
    {
        try {
            // Ambil paket premium
            $package = $this->premiumPackageRepository->find($payload['premium_package_id']);
            if (!$package) {
                throw new \Exception('Premium package tidak ditemukan');
            }

            // Tentukan amount
            $amount = (int) $package->price;

            // Generate merchant_ref
            $merchantRef = 'INV_' . now()->format('YmdHis');

            // Generate signature
            $signature = hash_hmac(
                'sha256',
                $this->merchant_code . $merchantRef . $amount,
                $this->private_key
            );

            // Payload ke Tripay
            $tripayPayload = [
                'method'         => $payload['method'],
                'merchant_ref'   => $merchantRef,
                'amount'         => $amount,
                'customer_name'  => $payload['customer_name'],
                'customer_email' => $payload['customer_email'],
                'customer_phone' => $payload['customer_phone'],
                'order_items'    => [
                    [
                        'sku'      => $package->id,
                        'name'     => $package->name,
                        'price'    => $amount,
                        'quantity' => 1,
                    ]
                ],
                'expired_time' => $this->expired_time,
                'signature'    => $signature,
            ];

            // 6️Kirim ke Tripay
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->api_key,
            ])->post($this->uri . 'transaction/create', $tripayPayload);

            $result = json_decode($response->body(), true);

            if (!($result['success'] ?? false)) {
                throw new \Exception($result['message'] ?? 'Tripay error');
            }

            // SIMPAN KE DATABASE
            $this->transactionRepository->store([
                'user_id'              => auth()->id(),
                'premium_package_id'   => $package->id,

                'reference'            => $result['data']['reference'],
                'merchant_ref'         => $merchantRef,

                'payment_selection_type'=> $result['data']['payment_selection_type'],
                'payment_method'       => $result['data']['payment_method'],
                'payment_name'         => $result['data']['payment_name'],

                'customer_name'        => $payload['customer_name'],
                'customer_email'       => $payload['customer_email'],
                'customer_phone'       => $payload['customer_phone'],

                'amount'               => $amount,
                'fee_merchant'         => $result['data']['fee_merchant'],
                'fee_customer'         => $result['data']['fee_customer'],
                'total_fee'            => $result['data']['total_fee'],
                'amount_received'      => $result['data']['amount_received'],

                'pay_code'             => $result['data']['pay_code'],
                'pay_url'              => $result['data']['pay_url'],
                'checkout_url'         => $result['data']['checkout_url'],

                'status'               => 'UNPAID',
                'expired_time'         => date('Y-m-d H:i:s', $result['data']['expired_time']),
                'order_items'          => $result['data']['order_items'],
            ]);

            return $result;

        } catch (\Throwable $th) {
            throw new \Exception($th->getMessage());
        }
    }


    public function closedTransactionCheckStatus(string $reference)
    {
        $payload = ['reference' => $reference];
        try{
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->api_key,
            ])->get($this->uri. 'transaction/check-status', $payload);

            $result = json_decode($response->body(), true);

            if (!isset($result['success']) || !$result['success']) {
                \Log::warning('Tripay Check Status Failed', [
                    'reference' => $reference,
                    'response' => $result
                ]);
                return [
                    'success' => false,
                    'message' => $result['message'] ?? 'Failed to check transaction status',
                    'data' => null
                ];
            }

            return [
                'success' => true,
                'message' => $result['message'] ?? 'Success',
                'data' => $result['data'] ?? ['status_message' => $result['message']]
            ];
        } catch(\Throwable $th){
            \Log::error('Tripay Check Status Error', [
                'reference' => $reference,
                'error' => $th->getMessage(),
                'trace' => $th->getTraceAsString()
            ]);
            return [
                'success' => false,
                'message' => $th->getMessage(),
                'data' => null
            ];
        }
    }

    public function openTransaction(array $payload)
    {
        try{
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->api_key,
            ])->post($this->uri. '/open-payment/create', $payload);

            return json_decode($response->body(), true);
        } catch(\Throwable $th){
            return [
                "success" => false,
                "message" => $th->getMessage()
            ];
        }
    }

    public function openTransactionDetail(string $uuid)
    {
        try{
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->api_key,
            ])->get($this->uri. '/open-payment/'.$uuid.'/detail');

            return json_decode($response->body(), true);
        } catch(\Throwable $th){
            return [
                "success" => false,
                "message" => $th->getMessage()
            ];
        }
    }

    public function openTransactionCheckStatus(string $uuid)
    {
        try{
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->api_key,
            ])->get($this->uri. '/open-payment/'.$uuid.'/transactions');

            return json_decode($response->body(), true);
        } catch(\Throwable $th){
            return [
                "success" => false,
                "message" => $th->getMessage()
            ];
        }
    }

   public function callback(Request $request)
    {
            $callbackSignature = $request->server('HTTP_X_CALLBACK_SIGNATURE');
            $json = $request->getContent();
            $signature = hash_hmac('sha256', $json, $this->private_key);

            if ($signature !== (string) $callbackSignature) {
                throw new \Exception('Invalid signature', 403);
            }

            if ('payment_status' !== (string) $request->server('HTTP_X_CALLBACK_EVENT')) {
                throw new \Exception('Unsupported callback event', 400);
            }

            $data = json_decode($json);
            if (JSON_ERROR_NONE !== json_last_error() || ! is_object($data)) {
                throw new \Exception('Invalid JSON payload', 400);
            }
            
            if (!isset($data->merchant_ref, $data->reference, $data->status)) {
                Log::error('Missing required fields in callback data');
                throw new \Exception('Missing required fields in callback data', 400);
            }

            $invoiceId = $data->merchant_ref;
            $tripayReference = $data->reference;
            $status = strtoupper((string) ($data->status ?? ''));



            DB::transaction(function () use ($invoiceId, $tripayReference, $status){
                $invoice = Transaction::where('merchant_ref', $invoiceId)
                    ->where('reference', $tripayReference)
                    ->lockForUpdate()
                    ->first();

                if (! $invoice) {
                    Log::warning('Callback: invoice not found', [
                        'merchant_ref' => $invoiceId,
                        'reference'    => $tripayReference,
                    ]);
                    return;
                }

                if ($invoice->status !== TransactionEnum::UNPAID) {
                    Log::info('Callback ignored (already processed)', [
                        'merchant_ref'   => $invoiceId,
                        'reference'      => $tripayReference,
                        'current_status' => $invoice->status,
                    ]);
                    return;
                }

                if ($status === 'PAID') {
                    $jsonItems = $invoice->order_items;

                    $profile = Profile::with('classrooms')
                        ->where('user_id', $invoice->user_id)
                        ->first();

                    if (!$profile || empty($jsonItems)) {
                        throw new \Exception('Profile / order items not found');
                    }

                    $firstItem = $jsonItems[0] ?? null;
                    $item = is_array($firstItem) ? $firstItem : (array) $firstItem;
                    $sku = $item['sku'] ?? null;
                    if (!$sku) {
                        throw new \Exception('SKU not found');
                    }

                    $package = $this->premiumPackageRepository->find($sku);
                    if (!$package) {
                        throw new \Exception('Premium package not found');
                    }

                    $durationValue = (int) $package->duration_value;

                    $currentExpired = $profile->premium_expired_at
                        ? Carbon::parse($profile->premium_expired_at)
                        : null;

                    $now = now();

                    $baseDate = ($currentExpired && $currentExpired->gt($now))
                        ? $currentExpired->copy()
                        : $now->copy();

                    $expiredDate = $baseDate->copy()->addMonthsNoOverflow($durationValue);
                    $packageType = $package->package_type;

                    //Update invoice status
                    $invoice->update(['status' => TransactionEnum::PAID]);

                    Log::info('Callback processed successfully', [
                            'merchant_ref' => $invoiceId,
                            'reference'    => $tripayReference,
                            'user_id'      => $invoice->user_id,
                            'new_status'   => TransactionEnum::PAID,
                    ]);

                    //Update profile premium
                    $profile->update([
                        'is_premium' => 1,
                        'is_premium_school'  => $packageType === 'school',
                        'is_premium_private' => $packageType !== 'school',
                        'premium_expired_at' => $expiredDate,
                    ]);

                    if ($profile->classrooms->count() > 0) {
                        $profile->classrooms()
                            ->where('is_locked', 1)
                            ->update(['is_locked' => 0]);
                    }

                    Subscription::updateOrCreate(
                        ['merchant_ref' => $invoice->merchant_ref],
                        [
                            'profile_id' => $profile->id,
                            'premium_package_id' => $package->id,
                            'type' => strtoupper($packageType),
                            'start_date' => $now,
                            'expired_date' => $expiredDate,
                        ]
                    );

                    QuotaPremium::updateOrCreate(
                        ['merchant_ref' => $invoice->merchant_ref],
                        [
                            'user_id' => $invoice->user_id,
                            'quantity' => 1,
                            'expired_date' => $expiredDate,
                            'time' => $durationValue,
                        ]
                    );

                     event(new TransactionPaidEvent($invoice));

                } elseif ($status === 'EXPIRED') {
                    $invoice->update(['status' => TransactionEnum::EXPIRED]);
                } elseif ($status === 'FAILED') {
                    $invoice->update(['status' => TransactionEnum::FAILED]);
                } else {
                    throw new \Exception('Unrecognized payment status: '.$status);
                }
            });
            return [
                    'merchant_ref' => $invoiceId,
                    'reference' => $tripayReference,
                    'status' => $status,
                ];
    }
}
