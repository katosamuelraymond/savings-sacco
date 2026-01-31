<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'saving_id',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
        'attachment_type', // 'receipt', 'id_copy', 'signature', 'other'
        'description',
        'uploaded_by',
    ];

    protected $casts = [
        'file_size' => 'integer',
    ];

    // Relationships
    public function saving()
    {
        return $this->belongsTo(Saving::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    // Scopes
    public function scopeReceipts($query)
    {
        return $query->where('attachment_type', 'receipt');
    }

    public function scopeSignatures($query)
    {
        return $query->where('attachment_type', 'signature');
    }

    public function scopeByTransaction($query, $savingId)
    {
        return $query->where('saving_id', $savingId);
    }

    // Helpers
    public function getFileUrl()
    {
        return asset('storage/' . $this->file_path);
    }

    public function getFileSizeFormatted()
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = $this->file_size;
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);

        return round($bytes, 2) . ' ' . $units[$pow];
    }

    public function isReceipt()
    {
        return $this->attachment_type === 'receipt';
    }

    public function isSignature()
    {
        return $this->attachment_type === 'signature';
    }

    public function isImage()
    {
        return str_starts_with($this->file_type, 'image/');
    }
}
