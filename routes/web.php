<?php

use App\Http\Controllers\DispatchController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\WorkerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix("admin")->group(function () {
    Route::middleware("guest")->group(function () {
        Route::get("/", [LoginController::class, "login"])->name("login");
        Route::post("/check", [LoginController::class, "check"])->name("check");
    });
    Route::middleware(["auth", "cache.headers:no_store"])->group(function () {
        Route::get("/home", function () {
            return view("home");
        })->name("home");
        Route::get("/logout", [LoginController::class, "logout"])->name("logout");

        Route::prefix("event")->group(function () {
            Route::get("/", [EventController::class, "index"])->name("event_index");
            Route::get("/create", [EventController::class, "create"])->name("event_create");
            Route::post("/store", [EventController::class, "store"])->name("event_store");
            Route::get("/edit/{id}", [EventController::class, "edit"])->name("event_edit");
            Route::post("/update/{id}", [EventController::class, "update"])->name("event_update");
            Route::post("/destroy/{id}", [EventController::class, "destroy"])->name("event_destroy");
        });

        Route::prefix("worker")->group(function () {
            Route::get("/", [WorkerController::class, "index"])->name("worker_index");
            Route::get("/create", [WorkerController::class, "create"])->name("worker_create");
            Route::post("/store", [WorkerController::class, "store"])->name("worker_store");
            Route::get("/edit/{id}", [WorkerController::class, "edit"])->name("worker_edit");
            Route::post("/update/{id}", [WorkerController::class, "update"])->name("worker_update");
            Route::post("/destroy/{id}", [WorkerController::class, "destroy"])->name("worker_destroy");
        });

        Route::prefix("dispatch")->group(function () {
            Route::get("/", [DispatchController::class, "index"])->name("dispatch_index");
            Route::get("/create", [DispatchController::class, "create"])->name("dispatch_create");
            Route::post("/store", [DispatchController::class, "store"])->name("dispatch_store");
            Route::get("/edit/{id}", [DispatchController::class, "edit"])->name("dispatch_edit");
            Route::post("/update/{id}", [DispatchController::class, "update"])->name("dispatch_update");
            Route::post("/destroy/{id}", [DispatchController::class, "destroy"])->name("dispatch_destroy");
        });
    });
});
