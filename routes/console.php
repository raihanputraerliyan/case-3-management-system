<?php

use App\Jobs\ProcessCacheCleanup;
use Illuminate\Support\Facades\Schedule;

Schedule::job(new ProcessCacheCleanup)->daily();