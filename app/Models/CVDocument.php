<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CVDocument extends Model
{
    use HasFactory;

    protected $table = 'cv_documents';

    protected $fillable = [
        'user_id',
        'candidate_name',
        'candidate_email',
        'candidate_phone',
        'position_applied',
        'company',
        'file_path',
        'file_type',
        'original_filename',
        'file_size',
        'status',
        'notes',
        'application_date',
    ];

    protected $casts = [
        'application_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationship: CV belongs to a user (HR user who uploaded it)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get formatted file size
     */
    public function getFormattedFileSizeAttribute()
    {
        $bytes = $this->file_size;
        
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }

    /**
     * Check if file is an image
     */
    public function isImage()
    {
        return in_array(strtolower($this->file_type), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
    }

    /**
     * Check if file is a PDF
     */
    public function isPdf()
    {
        return strtolower($this->file_type) === 'pdf';
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'New' => 'primary',
            'Reviewed' => 'info',
            'Shortlisted' => 'success',
            'Rejected' => 'danger',
            'Interview Scheduled' => 'warning',
            'Hired' => 'success',
            default => 'secondary'
        };
    }
    public static function getCompanies()
    {
        return ['Loudimc', 'Dacademy', 'Bizzatom'];
    }
}