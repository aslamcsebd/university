<?php

namespace App\Http\Controllers;

use App\Support\AdminDisplaySettings;

abstract class Controller
{
    protected function adminRowsPerPage(): int
    {
        return AdminDisplaySettings::rowsPerPage(AdminDisplaySettings::layout()[AdminDisplaySettings::ROWS_PER_PAGE_KEY] ?? null);
    }
}
