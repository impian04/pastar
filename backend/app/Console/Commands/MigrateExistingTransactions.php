<?php

namespace App\Console\Commands;

use App\Models\Payment;
use App\Models\Transaksi;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MigrateExistingTransactions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'transactions:migrate-to-payments';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate existing transactions without PaymentID to payment groups';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting migration of existing transactions...');

        // Get all transactions without PaymentID
        $transactions = Transaksi::whereNull('PaymentID')
            ->orderBy('UserID')
            ->orderBy('created_at')
            ->get();

        if ($transactions->isEmpty()) {
            $this->info('No transactions to migrate.');
            return 0;
        }

        $this->info("Found {$transactions->count()} transactions without PaymentID");

        // Group transactions by UserID and date (same day = same payment)
        $grouped = $transactions->groupBy(function ($transaksi) {
            return $transaksi->UserID . '_' . $transaksi->created_at->format('Y-m-d');
        });

        $paymentCount = 0;
        $transactionCount = 0;

        foreach ($grouped as $key => $group) {
            $firstTransaction = $group->first();
            $totalHarga = $group->sum('TransaksiTotalHarga');

            // Generate payment number
            $year = $firstTransaction->created_at->format('Y');
            $month = $firstTransaction->created_at->format('m');
            $lastPayment = Payment::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->orderBy('id', 'desc')
                ->first();

            $nextNumber = $lastPayment ? intval(substr($lastPayment->PaymentNomor, -5)) + 1 : 1;
            $paymentNumber = sprintf('PAY/%s/%s/%05d', $year, $month, $nextNumber);

            // Create payment
            $payment = Payment::create([
                'UserID' => $firstTransaction->UserID,
                'PaymentNomor' => $paymentNumber,
                'PaymentTotalHarga' => $totalHarga,
                'PaymentStatus' => $firstTransaction->TransaksiStatus === 'Pending' ? 'Pending' : 'Paid',
                'PaymentTipePembayaran' => $firstTransaction->TransaksiTipePembayaran,
                'PaymentGambarBukti' => $firstTransaction->TransaksiGambarBuktiPembayaran ? basename($firstTransaction->TransaksiGambarBuktiPembayaran) : null,
                'created_at' => $firstTransaction->created_at,
                'updated_at' => $firstTransaction->updated_at,
            ]);

            // Update all transactions in this group
            foreach ($group as $transaksi) {
                $transaksi->update(['PaymentID' => $payment->id]);
                $transactionCount++;
            }

            $paymentCount++;
            $this->info("Created payment {$paymentNumber} with {$group->count()} transactions");
        }

        $this->info("✅ Migration completed!");
        $this->info("Created {$paymentCount} payments for {$transactionCount} transactions");

        return 0;
    }
}
