<?php
use Illuminate\Support\Facades\Route;
use App\Jobs\ProcessTask;

Route::get('/dispatch-job', function () {
    ProcessTask::dispatch();
    return 'Job dispatched successfully!';
});
