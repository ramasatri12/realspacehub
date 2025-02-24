<?php

namespace App\Repositories;
use App\Interfaces\TransactionRepositoryInterface;
use App\Models\Transaction;
use App\Models\Room;

class TransactionRepository implements TransactionRepositoryInterface {

    public function getTransactionDataFromSession() {
        return session()->get('transaction');
    }

    public function saveTransactionDataToSession($data) {
        $transaction = session()->get('transaction', []);

        foreach($data as $key => $value) {
            $transaction[$key] = $value;
        }

        session()->put('transaction', $transaction);
    }

    public function saveTransaction($data) {
        $room = Room::find($data['room_id']);
        $data = $this->prepareTransactionData($data, $room);

        $transaction = Transaction::create($data);
        session()->forget('transaction');

        return $transaction;
    }

    private function prepareTransactionData($data, $room) {
        $data['code'] = $this->generateTransactionCode();
        $data['payment_status'] = 'pending';
        $data['transaction_date'] = now();

        $total = $this->calculateTotalAmount($room->price_per_month, $data['duration']);
        $data['total_amount'] = intval($this->calculatePaymentAmount($total, $data['payment_method']));

        return $data;
    }

    private function generateTransactionCode() {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $numbers = '0123456789';
        $randomString = '';
        
        // Generate random letters
        for ($i = 0; $i < 3; $i++) {
            $randomString .= $characters[rand(0, strlen($characters) - 1)];
        }
        
        // Generate random numbers
        for ($i = 0; $i < 4; $i++) {
            $randomString .= $numbers[rand(0, strlen($numbers) - 1)];
        }
    
        return 'RSH' . $randomString;
    }

    private function calculateTotalAmount($pricePerMonth, $duration) {
        $subTotal = $pricePerMonth * $duration;
        $tax = $subTotal * 0.11;
        $insurance =  $subTotal * 0.1;
        return $subTotal + $tax + $insurance;
    }

    private function calculatePaymentAmount($total, $paymentMethod) {
        return $paymentMethod === 'full_payment' ? $total : $total * 0.3;
    }

    public function getTransactionByCode($code) {
        return Transaction::where('code', $code)->first();
    }

    public function getTransactionByCodeEmailPhone($code, $email, $phone) {
        return Transaction::where('code', $code)->where('email', $email)->where('phone_number', $phone)->first();
    }


}

?>