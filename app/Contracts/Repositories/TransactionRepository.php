<?php
namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\TransactionInterface;
use App\Enums\TransactionEnum;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;

class TransactionRepository extends BaseRepository implements TransactionInterface
{
    public function __construct(Transaction $model)
    {
        $this->model = $model;
    }

    /**
     * Store a newly created resource in storage.
     * @param array $data
     * @return mixed
     */
    public function get(): mixed
    {
        return $this->model->get();
    }

    public function getByUserId()
    {
        $id = auth()->user()->id;
        return $this->model->where('user_id', $id)->get();
    }

    /**
     * Store a newly created resource in storage.
     * @param array $data
     * @return mixed
     */
    public function getWhere(array $data, int $pagination = 10, int $page = 1): mixed
    {
        return $this->model->query()
            ->when(! empty($data['search']), function ($query) use ($data) {
                $search = $data['search'];
                $query->where(function ($q) use ($search) {
                    $q->where('customer_name', 'LIKE', "%{$search}%");
                });
            })
            ->when(! empty($data['status'] ?? null), function ($q) use ($data) {
                $q->where('status', $data['status']);
            })
            ->when(! empty($data['start_date']) && ! empty($data['end_date']), function ($q) use ($data) {
                $q->whereDate('created_at', '>=', $data['start_date'])
                    ->whereDate('created_at', '<=', $data['end_date']);
            })
            ->when(! empty($data['start_date']) && empty($data['end_date']), function ($q) use ($data) {
                $q->whereDate('created_at', '>=', $data['start_date']);
            })
            ->when(empty($data['start_date']) && ! empty($data['end_date']), function ($q) use ($data) {
                $q->whereDate('created_at', '<=', $data['end_date']);
            })
            ->with(['user' => function ($query) {
                $query->with('profile');
            }])
            ->when(count($data) > 0, function ($query) use ($data) {
                $reference    = null;
                $merchant_ref = null;
                $method       = null;
                $status       = null;
                $user_id      = null;
                try { $reference = $data['reference'];} catch (\Throwable $th) {}
                try { $merchant_ref = $data['merchant_ref'];} catch (\Throwable $th) {}
                try { $method = $data['method'];} catch (\Throwable $th) {}
                try { $status = $data['status'];} catch (\Throwable $th) {}
                try { $user_id = $data['user_id'];} catch (\Throwable $th) {}

                if ($reference) {
                    $query->where('reference', $reference);
                }

                if ($merchant_ref) {
                    $query->where('merchant_ref', $merchant_ref);
                }

                if ($method) {
                    $query->where('method', $method);
                }

                if ($status) {
                    $query->where('status', $status);
                }

                if ($user_id) {
                    $query->where('user_id', $user_id);
                }
            })->paginate($pagination);
    }

    /**
     * Store a newly created resource in storage.
     * @param array $data
     * @return mixed
     */
    public function customPaginate(Request $request, int $pagination = 10): LengthAwarePaginator
    {
        return $this->model->query()
            ->when(count($request->all()) > 0, function ($query) use ($request) {
                if ($request->reference) {
                    $query->where('reference', $request->reference);
                }

                if ($request->merchant_ref) {
                    $query->where('merchant_ref', $request->merchant_ref);
                }

                if ($request->method) {
                    $query->where('method', $request->method);
                }

                if ($request->status) {
                    $query->where('status', $request->status);
                }

            })
            ->fastPaginate($pagination);
    }

    /**
     * Store a newly created resource in storage.
     * @param array $data
     * @return mixed
     */
    public function customPaginateV2(Request $request, int $pagination = 10, int $page = 1): mixed
    {
        return $this->model->query()
            ->with('premiumPackage')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('reference', 'like', "%{$search}%")
                        ->orWhereHas('premiumPackage', function ($pq) use ($search) {
                            $pq->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when(count($request->all()) > 0, function ($query) use ($request) {
                if ($request->reference) {
                    $query->where('reference', 'like', '%' . $request->reference . '%');
                }

                if ($request->merchant_ref) {
                    $query->where('merchant_ref', 'like', '%' . $request->merchant_ref . '%');
                }

                if ($request->method) {
                    $query->where('method', $request->method);
                }

                if ($request->status) {
                    $query->where('status', $request->status);
                }

                if ($request->user_id) {
                    $query->where('user_id', $request->user_id);
                }

                if ($request->start_date) {
                    $query->whereDate('created_at', '>=', $request->start_date);
                }

                if ($request->end_date) {
                    $query->whereDate('created_at', '<=', $request->end_date);
                }
            })
            ->paginate($pagination);
    }

    /**
     * Store a newly created resource in storage.
     * @param array $data
     * @return mixed
     */
    public function store(array $data): mixed
    {
        return $this->model->create($data);
    }

    public function getWhereData(array $data): mixed
    {
        return $this->model->query()
            ->with(['user.profile'])
            ->when(isset($data['reference']), fn($q) =>
                $q->where('reference', $data['reference'])
            )
            ->when(isset($data['merchant_ref']), fn($q) =>
                $q->where('merchant_ref', $data['merchant_ref'])
            )
            ->when(isset($data['method']), fn($q) =>
                $q->where('method', $data['method'])
            )
            ->when(isset($data['status']), fn($q) =>
                $q->where('status', $data['status'])
            )
            ->when(isset($data['user_id']), fn($q) =>
                $q->where('user_id', $data['user_id'])
            )
            ->latest()
            ->get();
    }

    public function getDataExpired(array $data = []): mixed
    {
        return $this->model->query()
            ->where('status', TransactionEnum::UNPAID)
            ->where('expired_time', '<', now())
            ->latest()
            ->get();
    }
}
