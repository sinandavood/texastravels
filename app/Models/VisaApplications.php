<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaApplications extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'application_id',
        'user_id',
        'visa_pack_id',
        'visa_pack',
        'amount',
        'f_name',
        'l_name',
        'gender',
        'dob',
        'nationality',
        'passport_no',
        'pp_doe',
        'passport_doc',
        'photo_doc',
        'bank_doc',
        'doc_four',
        'doc_five',
        'contact_no',
        'email_id',
        'payment_method',
        'manual_payment_id',
        'payment_reference',
        'payment_status',
        'application_status',
        'payment_log_id',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function visaPack()
    {
        return $this->belongsTo(VisaPacks::class, 'visa_pack_id');
    }
    public function paymentLog(){
        return $this->belongsTo(PaymentLogs::class, 'payment_log_id');
    }
    public function manualPayment(){
        return $this->belongsTo(ManualPayments::class, 'manual_payment_id');
    }
    public function approval(){
        return $this->hasOne(VisaApplicationApprovals::class, 'application_id');
    }
    public function rejection(){
        return $this->hasOne(VisaApplicationRejections::class, 'application_id');
    }
}
