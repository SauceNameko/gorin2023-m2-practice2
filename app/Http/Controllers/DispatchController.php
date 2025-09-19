<?php

namespace App\Http\Controllers;

use App\Models\Dispatch;
use App\Models\Event;
use App\Models\Worker;
use Illuminate\Http\Request;

class DispatchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $dispatches = Dispatch::all();
        return view("dispatch.index", compact("dispatches"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $events = Event::query()->get();
        $workers = Worker::query()->get();
        return view("dispatch.create", compact("events", "workers"));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            "event" => "required",
            "workers" => "required",
            "memo" => "required",
        ], [
            "event.required" => "エラーが発生しました",
            "workers.required" => "エラーが発生しました",
            "memo.required" => "エラーが発生しました",
        ]);

        $workers_id = $request->workers;
        foreach ($workers_id as $worker) {
            Dispatch::query()->create([
                "event_id" => $request->event,
                "worker_id" => $worker,
                "flag" => 0,
                "memo" => $request->memo
            ]);
        }
        return redirect(route("dispatch_create"))->with(["message" => "派遣情報が登録されました"]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $dispatch = Dispatch::query()->find($id);
        $events = Event::query()->get();
        $workers = Worker::query()->get();
        return view("dispatch.edit", compact("dispatch", "events", "workers"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $dispatch = Dispatch::query()->find($id);
        $request->validate([
            "event" => "required",
            "worker" => "required",
            "memo" => "required",
        ], [
            "event.required" => "エラーが発生しました",
            "worker.required" => "エラーが発生しました",
            "memo.required" => "エラーが発生しました",
        ]);

        $dispatch->update([
            "event_id" => $request->event,
            "worker_id" => $request->worker,
            "flag" => $request->checkbox == "on" ? 1 : 0,
            "memo" => $request->memo
        ]);
        return redirect(route("dispatch_edit", ["id" => $dispatch->id]))->with(["message" => "派遣情報が更新されました"]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $dispatch = Dispatch::query()->find($id);
        $dispatch->delete();
        return redirect(route("dispatch_index"));
    }
}
