<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Dispatch;
use App\Models\Event;
use Illuminate\Http\Request;

use function PHPUnit\Framework\isEmpty;

class EventController extends Controller
{
    //
    public function index(Request $request)
    {
        $worker_id = $request->worker_id;
        $date = $request->date;
        $place = $request->place;
        $title = $request->title;
        $events = [];
        $results = [];
        if (!$worker_id) {
            return response()->json(["error" => "エラーが発生しました"], 404);
        }
        $dispatches = Dispatch::query()->where("worker_id", $worker_id)->get();
        if ($dispatches->isEmpty()) {
            return response()->json(["error" => "エラーが発生しました"], 404);
        }
        foreach ($dispatches as $dispatch) {
            $events[] = Event::query()->find($dispatch->event_id);
        }
        foreach ($events as $event) {
            $query = Event::query();
            if ($date) {
                $query->where("date", $date);
            }
            if ($place) {
                $query->where("place", $place);
            }
            if ($title) {
                $query->where("name", "like", "%" . $title . "%");
            }
            if (!empty($query->find($event->id))) {
                $results[] = $query->find($event->id);
            }
        }
        if (empty($results)) {
            return response()->json(["error" => "エラーが発生しました"], 404);
        }

        return response()->json($results, 200);
    }

    public function store(Request $request)
    {
        $event_id = $request->event_id;
        $worker_id = $request->worker_id;
        if (!$event_id) {
            return response()->json(["error" => "エラーが発生しました"], 404);
        }
        if (!$worker_id) {
            return response()->json(["error" => "エラーが発生しました"], 404);
        }
        $query = Dispatch::query();
        $query->where("event_id", $event_id)->where("worker_id", $worker_id);
        $result = $query->first();
        if (empty($result)) {
            return response()->json(["error" => "エラーが発生しました"], 404);
        }
        $result->update([
            "flag" => 1
        ]);
        return response()->json("", 204);
    }
}
