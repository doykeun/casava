<?php

namespace App\Http\Controllers;

use App\Support\ResponApi;

/**
 * Controller dasar. Semua controller API mewarisi kelas ini
 * agar bisa memakai fungsi bantuan untuk membalas JSON (trait ResponApi).
 */
abstract class Controller
{
    use ResponApi;
}
