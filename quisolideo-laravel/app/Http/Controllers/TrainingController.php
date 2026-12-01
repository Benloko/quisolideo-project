<?php

namespace App\Http\Controllers;

use App\Models\Training;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TrainingController extends Controller
{
    public function index(Request $request)
    {
        // Deux onglets : Entrepreneuriat (formations + parcours LIME/EQD) et EDBA.
        // Les deux panneaux sont rendus d'un coup ; le basculement est animé côté
        // client, les URLs restant valides sans JavaScript.
        $tab = $request->query('tab') === 'edba' ? 'edba' : 'entrepreneuriat';

        $all = Training::query()->latest()->take(50)->get();

        $programmes = $all->filter(fn (Training $training) => Str::startsWith((string) $training->slug, 'lime-eqd-'))->values();
        $formations = $all->reject(fn (Training $training) => Str::startsWith((string) $training->slug, 'lime-eqd-'))->values();

        $trainings = $all;

        return view('trainings.index', compact('trainings', 'formations', 'programmes', 'tab'));
    }

    public function show($slug)
    {
        $training = Training::where('slug', $slug)
            ->with(['images', 'videos'])
            ->firstOrFail();
        return view('trainings.show', compact('training'));
    }
}
