<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MidtransController extends Controller
{
    /**
     * Resolusi konfigurasi paket dan harga resmi.
     *
     * @return array{tier: string, amount: int, name: string, is_slot: bool}
     */
    private function resolvePackageConfig(string $packageTier): array
    {
        return match ($packageTier) {
            'basic_slot' => [
                'tier' => 'basic_slot',
                'amount' => 10000,
                'name' => 'Pembuatan 1 Undangan Basic Baru (5 Tamu & 5 Lagu)',
                'is_slot' => true,
            ],
            'premium_slot' => [
                'tier' => 'premium_slot',
                'amount' => 59000,
                'name' => 'Pembuatan 1 Undangan Premium Baru (Tamu & Lagu Tak Terbatas)',
                'is_slot' => true,
            ],
            'basic_addon_1' => [
                'tier' => 'basic_addon_1',
                'amount' => 17000,
                'name' => 'Add-On Paket Basic 1 (12 Tamu & 10 Lagu)',
                'is_slot' => false,
            ],
            'basic_addon_2' => [
                'tier' => 'basic_addon_2',
                'amount' => 25000,
                'name' => 'Add-On Paket Basic 2 (17 Tamu & 20 Lagu)',
                'is_slot' => false,
            ],
            default => [
                'tier' => 'premium',
                'amount' => 59000,
                'name' => 'Paket Premium (Tamu & Lagu Tak Terbatas)',
                'is_slot' => false,
            ],
        };
    }

    /**
     * Create a Midtrans Snap transaction with a fresh order_id on every click and return snap_token.
     */
    public function createInvoice(Request $request, ?Invitation $invitation = null): JsonResponse
    {
        $user = $request->user();
        $packageTier = (string) $request->input('package_tier', 'premium');
        $packageConfig = $this->resolvePackageConfig($packageTier);

        if ($invitation && $invitation->exists) {
            if ($invitation->user_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki hak akses untuk undangan ini.',
                ], 403);
            }
        } else {
            $invitationId = $request->input('invitation_id');
            if ($invitationId) {
                $invitation = Invitation::where('user_id', $user->id)->find($invitationId);
            } elseif (! $packageConfig['is_slot']) {
                $invitation = $user->invitations()->latest()->first();
            }
        }

        if (! $packageConfig['is_slot'] && in_array($packageConfig['tier'], ['basic_addon_1', 'basic_addon_2'], true) && ! $invitation) {
            return response()->json([
                'success' => false,
                'message' => 'Pilih undangan yang ingin di-upgrade terlebih dahulu.',
            ], 422);
        }

        if ($invitation) {
            $currentInvTier = $invitation->getPackageTier();
            if ($packageConfig['tier'] === 'basic_addon_1' && in_array($currentInvTier, ['basic_addon_2', 'premium'], true)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Undangan ini sudah menggunakan paket yang setara atau lebih tinggi dari Add-On Basic 1.',
                ], 422);
            }
            if ($packageConfig['tier'] === 'basic_addon_2' && $currentInvTier === 'premium') {
                return response()->json([
                    'success' => false,
                    'message' => 'Undangan ini sudah berstatus Paket Premium.',
                ], 422);
            }
            if ($packageConfig['tier'] === 'basic_slot' && $invitation->getPaymentStatusKey() !== 'unpaid') {
                return response()->json([
                    'success' => false,
                    'message' => 'Undangan ini sudah aktif atau dibayar.',
                ], 422);
            }
        }

        $serverKey = (string) config('services.midtrans.server_key');
        $isProduction = (bool) config('services.midtrans.is_production', false);

        if ($serverKey === '') {
            return response()->json([
                'success' => false,
                'message' => 'Konfigurasi Midtrans Server Key belum diatur.',
            ], 500);
        }

        $snapApiUrl = $isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $amount = $packageConfig['amount'];
        $actualTier = $packageConfig['tier'];
        $invIdPrefix = $invitation ? $invitation->id : 'USR-'.$user->id;
        $orderId = 'INV-'.$invIdPrefix.'-'.time().'-'.random_int(100, 999);

        $userEmail = $user->email ?? 'customer@simpultemu.test';
        $userName = $user->name ?? 'Pelanggan SimpulTemu';
        $invTitle = $invitation ? ($invitation->title ?: $invitation->groom_nickname.' & '.$invitation->bride_nickname) : 'Slot Undangan Baru';
        $itemName = mb_substr($packageConfig['name'].' - '.$invTitle, 0, 50);

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $amount,
            ],
            'item_details' => [
                [
                    'id' => $actualTier,
                    'price' => $amount,
                    'quantity' => 1,
                    'name' => $itemName,
                ],
            ],
            'customer_details' => [
                'first_name' => mb_substr($userName, 0, 50),
                'email' => $userEmail,
            ],
        ];

        try {
            $response = Http::withOptions([
                'force_ip_resolve' => 'v4',
            ])->timeout(25)
                ->connectTimeout(20)
                ->withBasicAuth($serverKey, '')
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])->post($snapApiUrl, $payload);

            $result = $response->json();

            if ($response->successful() && ! empty($result['token'])) {
                $snapToken = (string) $result['token'];
                $redirectUrl = $result['redirect_url'] ?? null;

                $transaction = Transaction::create([
                    'user_id' => $user->id,
                    'invitation_id' => $invitation?->id,
                    'merchant_order_id' => $orderId,
                    'amount' => $amount,
                    'package_tier' => $actualTier,
                    'status' => 'pending',
                    'reference' => $snapToken,
                    'payment_url' => $redirectUrl,
                    'response_payload' => $result,
                ]);

                return response()->json([
                    'success' => true,
                    'snap_token' => $snapToken,
                    'redirect_url' => $redirectUrl,
                    'order_id' => $orderId,
                    'merchant_order_id' => $orderId,
                    'amount' => $amount,
                    'package_tier' => $actualTier,
                    'transaction_id' => $transaction->id,
                    'message' => 'Token pembayaran Midtrans berhasil dibuat.',
                ]);
            }

            Log::error('Midtrans Snap create transaction failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            $errorMessage = is_array($result['error_messages'] ?? null)
                ? implode(', ', $result['error_messages'])
                : ($result['status_message'] ?? 'Gagal membuat transaksi pembayaran ke Midtrans.');

            return response()->json([
                'success' => false,
                'message' => $errorMessage,
                'error' => $result,
            ], 400);
        } catch (\Throwable $e) {
            Log::error('Midtrans exception: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem saat menghubungi Midtrans: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Terapkan paket/slot secara idempoten (satu kali) pada transaksi sukses.
     *
     * @param  array<string, mixed>  $extraPayload
     */
    private function applyTransactionEntitlement(Transaction $transaction, array $extraPayload = [], ?string $paymentMethod = null, ?string $reference = null): void
    {
        DB::transaction(function () use ($transaction, $extraPayload, $paymentMethod, $reference): void {
            $lockedTx = Transaction::lockForUpdate()->find($transaction->id);
            if (! $lockedTx) {
                return;
            }

            $alreadyCredited = ($lockedTx->credited_at !== null);
            $packageTier = $lockedTx->package_tier ?: 'premium';

            $lockedTx->update([
                'status' => 'success',
                'paid_at' => $lockedTx->paid_at ?? now(),
                'credited_at' => $lockedTx->credited_at ?? now(),
                'payment_method' => $paymentMethod ?? $lockedTx->payment_method,
                'reference' => $reference ?: $lockedTx->reference,
                'response_payload' => array_merge((array) $lockedTx->response_payload, $extraPayload),
            ]);

            if ($alreadyCredited) {
                return;
            }

            $this->applyEntitlementDirectly($lockedTx->user_id, $lockedTx->invitation, $packageTier);
        });
    }

    /**
     * Terapkan hak paket ke undangan spesifik atau kredit slot undangan baru akun.
     */
    private function applyEntitlementDirectly(int $userId, ?Invitation $invitation, string $packageTier): void
    {
        $config = $this->resolvePackageConfig($packageTier);

        if ($invitation) {
            $lockedInv = Invitation::lockForUpdate()->find($invitation->id);
            if (! $lockedInv) {
                return;
            }

            $tierPriority = [
                'basic' => 1,
                'basic_slot' => 1,
                'basic_addon_1' => 2,
                'basic_addon_2' => 3,
                'premium' => 4,
                'premium_slot' => 4,
            ];

            $currentTier = $lockedInv->is_premium ? 'premium' : ($lockedInv->package_tier ?: 'basic');
            $targetInvTier = match ($config['tier']) {
                'basic_slot' => 'basic',
                'premium_slot' => 'premium',
                default => $config['tier'],
            };

            $nextTier = (($tierPriority[$targetInvTier] ?? 1) >= ($tierPriority[$currentTier] ?? 1))
                ? $targetInvTier
                : $currentTier;

            $isPremium = ($nextTier === 'premium');
            $newPaidAmount = max((int) $lockedInv->paid_amount, $config['amount']);
            if ($lockedInv->payment_status === 'paid' && in_array($config['tier'], ['basic_addon_1', 'basic_addon_2', 'premium'], true) && $lockedInv->paid_amount > 0 && $lockedInv->paid_amount < 59000) {
                $newPaidAmount = ($nextTier === 'premium')
                    ? max(59000, (int) $lockedInv->paid_amount)
                    : ((int) $lockedInv->paid_amount + $config['amount']);
            }

            $lockedInv->update([
                'package_tier' => $nextTier,
                'is_premium' => $isPremium,
                'payment_status' => 'paid',
                'paid_amount' => $newPaidAmount,
                'paid_at' => $lockedInv->paid_at ?? now(),
            ]);

            return;
        }

        $lockedUser = User::lockForUpdate()->find($userId);
        if (! $lockedUser) {
            return;
        }

        if (in_array($config['tier'], ['premium_slot', 'premium'], true)) {
            $lockedUser->increment('premium_invitation_credits');
        } else {
            $lockedUser->increment('basic_invitation_credits');
        }
    }

    /**
     * Webhook callback from Midtrans (POST /api/midtrans/callback).
     */
    public function callback(Request $request): JsonResponse
    {
        $orderId = (string) $request->input('order_id');
        $statusCode = (string) $request->input('status_code');
        $grossAmount = (string) $request->input('gross_amount');
        $signatureKey = (string) $request->input('signature_key');
        $transactionStatus = (string) $request->input('transaction_status');
        $fraudStatus = (string) $request->input('fraud_status', '');
        $paymentType = $request->input('payment_type');
        $midtransTransactionId = $request->input('transaction_id');

        $serverKey = (string) config('services.midtrans.server_key');
        $expectedSignature = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);

        if ($signatureKey === '' || ! hash_equals(strtolower($expectedSignature), strtolower($signatureKey))) {
            Log::warning('Midtrans callback invalid signature', [
                'order_id' => $orderId,
                'received_signature' => $signatureKey,
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Invalid signature.',
            ], 403);
        }

        $transaction = Transaction::where('merchant_order_id', $orderId)->first();

        $isPaid = ($transactionStatus === 'settlement')
            || ($transactionStatus === 'capture' && ($fraudStatus === '' || $fraudStatus === 'accept'));

        if ($isPaid) {
            if ($transaction) {
                $this->applyTransactionEntitlement(
                    $transaction,
                    ['callback' => $request->all()],
                    $paymentType ?: $transaction->payment_method,
                    $midtransTransactionId ?: null
                );
            } elseif (preg_match('/^INV-(\d+)-/', $orderId, $matches)) {
                $invitation = Invitation::find((int) $matches[1]);
                if ($invitation) {
                    DB::transaction(function () use ($invitation): void {
                        $this->applyEntitlementDirectly($invitation->user_id, $invitation, 'premium');
                    });
                }
            }

            Log::info("Midtrans payment SUCCESS for order: {$orderId} (status: {$transactionStatus})");

            return response()->json(['status' => 'ok'], 200);
        }

        if (in_array($transactionStatus, ['deny', 'cancel', 'expire', 'failure'], true)) {
            if ($transaction && $transaction->status !== 'success') {
                $transaction->update([
                    'status' => 'failed',
                    'response_payload' => array_merge((array) $transaction->response_payload, [
                        'callback' => $request->all(),
                    ]),
                ]);
            }
        }

        Log::info("Midtrans callback processed ({$transactionStatus}) for order: {$orderId}");

        return response()->json(['status' => 'ok'], 200);
    }

    /**
     * Check transaction status.
     */
    public function checkStatus(Invitation $invitation): JsonResponse
    {
        if ($invitation->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'success' => true,
            'is_premium' => (bool) $invitation->is_premium,
            'package_tier' => $invitation->getPackageTier(),
            'package_label' => $invitation->getPackageLabel(),
            'payment_status' => $invitation->getPaymentStatusKey(),
            'payment_status_label' => $invitation->getPaymentStatusLabel(),
            'guest_limit' => $invitation->getGuestLimit(),
            'song_limit' => $invitation->getSongLimit(),
            'guests_count' => $invitation->guests()->count(),
        ]);
    }

    /**
     * Simulasi pelunasan (settlement) khusus mode Sandbox dan akun penguji simpultemu2026@gmail.com.
     */
    public function simulateSettlement(Request $request): JsonResponse
    {
        $isProduction = (bool) config('services.midtrans.is_production', false);
        $user = $request->user();

        if ($isProduction || ! $user || strtolower((string) $user->email) !== 'simpultemu2026@gmail.com') {
            return response()->json([
                'success' => false,
                'message' => 'Akses simulasi sandbox ditolak.',
            ], 403);
        }

        $orderId = (string) $request->input('order_id');
        if ($orderId === '') {
            return response()->json([
                'success' => false,
                'message' => 'Order ID tidak ditemukan.',
            ], 422);
        }

        $transaction = Transaction::where('merchant_order_id', $orderId)
            ->where('user_id', $user->id)
            ->first();

        if (! $transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan.',
            ], 404);
        }

        $this->applyTransactionEntitlement($transaction, [
            'transaction_status' => 'settlement',
            'simulated_sandbox' => true,
            'simulated_at' => now()->toIso8601String(),
        ], 'sandbox_simulation', $transaction->reference);

        $redirectUrl = $transaction->invitation_id
            ? route('dashboard.invitations.edit', $transaction->invitation_id)
            : route('dashboard.invitations.create');

        return response()->json([
            'success' => true,
            'message' => 'Simulasi settlement berhasil! Paket telah diaktifkan.',
            'order_id' => $transaction->merchant_order_id,
            'package_tier' => $transaction->package_tier,
            'invitation_id' => $transaction->invitation_id,
            'redirect_url' => $redirectUrl,
        ]);
    }

    /**
     * Confirm a successful payment transaction (from Midtrans Snap onSuccess or sandbox simulation).
     */
    public function confirmPayment(Request $request, ?Invitation $invitation = null): JsonResponse
    {
        $user = $request->user();
        $packageTier = (string) $request->input('package_tier', 'premium');
        $config = $this->resolvePackageConfig($packageTier);

        if ($invitation && $invitation->exists) {
            if ($invitation->user_id !== $user->id) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
        } else {
            $invitationId = $request->input('invitation_id');
            if ($invitationId) {
                $invitation = Invitation::where('user_id', $user->id)->find($invitationId);
            }
        }

        $orderId = $request->input('order_id') ?? $request->input('merchant_order_id');
        $reference = $request->input('reference');

        $transaction = null;
        if ($orderId) {
            $transaction = Transaction::where('merchant_order_id', $orderId)->where('user_id', $user->id)->first();
        }
        if (! $transaction && $reference) {
            $transaction = Transaction::where('reference', $reference)->where('user_id', $user->id)->first();
        }
        if (! $transaction && $invitation && ! $config['is_slot']) {
            $transaction = Transaction::where('invitation_id', $invitation->id)
                ->where('user_id', $user->id)
                ->where('package_tier', $config['tier'])
                ->latest()
                ->first();
        }

        $isSandbox = ! (bool) config('services.midtrans.is_production', false)
            || app()->environment(['local', 'testing']);

        if (! $transaction && ! $isSandbox) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi pembayaran tidak ditemukan.',
            ], 422);
        }

        if ($transaction) {
            $this->applyTransactionEntitlement($transaction, [
                'confirmed_via_client' => true,
                'confirmed_at' => now()->toIso8601String(),
            ]);
        } else {
            DB::transaction(function () use ($user, $invitation, $config, $orderId, $reference): void {
                $tx = null;
                if ($orderId) {
                    $tx = Transaction::firstOrCreate(
                        ['merchant_order_id' => $orderId],
                        [
                            'user_id' => $user->id,
                            'invitation_id' => $invitation?->id,
                            'amount' => $config['amount'],
                            'package_tier' => $config['tier'],
                            'status' => 'pending',
                            'reference' => $reference ?: 'SIM-'.time(),
                        ]
                    );
                }

                if ($tx) {
                    $lockedTx = Transaction::lockForUpdate()->find($tx->id);
                    if ($lockedTx && $lockedTx->credited_at === null) {
                        $lockedTx->update([
                            'status' => 'success',
                            'paid_at' => now(),
                            'credited_at' => now(),
                        ]);
                        $this->applyEntitlementDirectly($user->id, $invitation, $config['tier']);
                    }
                } else {
                    $this->applyEntitlementDirectly($user->id, $invitation, $config['tier']);
                }
            });
        }

        $freshUser = $user->fresh();
        $freshInvitation = $invitation?->fresh();
        $isPremium = $freshInvitation ? (bool) $freshInvitation->is_premium : in_array($config['tier'], ['premium', 'premium_slot'], true);

        $message = match ($config['tier']) {
            'basic_slot' => 'Pembayaran Rp 10.000 berhasil! Anda mendapatkan 1 slot undangan Basic baru.',
            'premium_slot' => 'Pembayaran Rp 59.000 berhasil! Anda mendapatkan 1 slot undangan Premium baru.',
            'basic_addon_1' => 'Add-On Paket Basic 1 berhasil aktif untuk undangan ini (Total 12 Tamu & 10 Lagu)!',
            'basic_addon_2' => 'Add-On Paket Basic 2 berhasil aktif untuk undangan ini (Total 17 Tamu & 20 Lagu)!',
            default => 'Pembayaran berhasil dikonfirmasi. Fitur Premium untuk undangan ini telah aktif!',
        };

        return response()->json([
            'success' => true,
            'message' => $message,
            'is_premium' => $isPremium,
            'package_tier' => $freshInvitation ? $freshInvitation->getPackageTier() : $config['tier'],
            'payment_status' => $freshInvitation ? $freshInvitation->getPaymentStatusKey() : 'paid',
            'invitation_id' => $freshInvitation?->id,
            'basic_invitation_credits' => (int) $freshUser->basic_invitation_credits,
            'premium_invitation_credits' => (int) $freshUser->premium_invitation_credits,
        ]);
    }
}
