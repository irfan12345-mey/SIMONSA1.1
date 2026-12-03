<?php

namespace App\Actions\Jetstream;

use App\Models\Pengguna;
use Laravel\Jetstream\Contracts\DeletesUsers;

class DeleteUser implements DeletesUsers
{
    public function delete(Pengguna $user): void
    {
        // Hapus foto profil
        $user->deleteProfilePhoto();
        
        // Hapus user dari database
        $user->delete();
    }
}