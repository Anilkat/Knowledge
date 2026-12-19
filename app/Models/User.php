<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['name', 'email', 'photo', 'password', 'phone', 'member_id', 'approval_status', 'approved_at', 'approved_by', 'rejection_reason', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /** @use HasFactory<UserFactory> */

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'         => 'hashed',
            'approved_at'      => 'datetime',
            'is_active'        => 'boolean',
        ];
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    public function getFormattedMemberIdAttribute(): string
    {
        if (!empty($this->attributes['member_id'])) {
            return $this->attributes['member_id'];
        }

        $prefix = 'LIB';
        if ($this->relationLoaded('roles') && $this->roles->isNotEmpty()) {
            $role = strtolower($this->roles->first()->name);
            $prefix = match($role) {
                'student' => 'STU',
                'faculty' => 'FAC',
                'staff'   => 'STF',
                'admin'   => 'ADM',
                default   => 'LIB',
            };
        }

        return $prefix . '-' . date('Y', strtotime($this->created_at ?? 'now')) . '-' . str_pad($this->id, 4, '0', STR_PAD_LEFT);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function hasRole($role)
    {
        $this->loadMissing('roles');

        if (is_array($role)) {
            return $this->roles->whereIn('name', $role)->isNotEmpty();
        }

        return $this->roles->contains('name', $role);
    }

    public function hasPermission($permission)
    {
        return $this->roles()->whereHas('permissions', function($q) use ($permission) {
            $q->where('name', $permission);
        })->exists();
    }

    public function student(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    public function isCivilEngineeringStudent(): bool
    {
        $student = $this->student 
            ?? Student::where('user_id', $this->id)->first() 
            ?? Student::where('email', $this->email)->first();
        return $student?->isCivilEngineering() ?? false;
    }

    public function isComputerEngineeringStudent(): bool
    {
        $student = $this->student 
            ?? Student::where('user_id', $this->id)->first() 
            ?? Student::where('email', $this->email)->first();
        return $student?->isComputerEngineering() ?? false;
    }


    public function faculty(): HasOne
    {
        return $this->hasOne(Faculty::class);
    }

    public function staff(): HasOne
    {
        return $this->hasOne(Staff::class);
    }

    public function staffCourses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'staff_courses', 'user_id', 'course_id');
    }

    public function learningResources(): HasMany
    {
        return $this->hasMany(LearningResource::class, 'uploaded_by');
    }

    public function getVerificationUrlAttribute(): string
    {
        return route('members.verify', $this->formatted_member_id);
    }

    public function getQrCodePayloadAttribute(): string
    {
        $roleName = $this->roles->first()?->name ?? 'member';
        $department = $this->student?->department ?? $this->faculty?->department ?? $this->staff?->department ?? 'General';
        $semester = $this->student?->semester ?? null;

        $data = [
            'type'        => 'LIBRARY_MEMBER_ID',
            'member_id'   => $this->formatted_member_id,
            'user_id'     => $this->id,
            'name'        => $this->name,
            'email'       => $this->email,
            'role'        => ucfirst($roleName),
            'department'  => $department,
            'status'      => $this->approval_status,
            'verify_url'  => $this->verification_url,
        ];

        if ($semester) {
            $data['semester'] = $semester;
        }

        return json_encode($data, JSON_UNESCAPED_SLASHES);
    }

    public function getQrCodeUrlAttribute(): string
    {
        // Encodes the verification URL so scanning with phone camera opens verify page directly
        return 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=' . urlencode($this->verification_url);
    }

    /**
     * Send the password reset notification to the registered user email.
     *
     * @param string $token
     * @return void
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new \App\Notifications\ResetPasswordNotification($token));
    }
}

