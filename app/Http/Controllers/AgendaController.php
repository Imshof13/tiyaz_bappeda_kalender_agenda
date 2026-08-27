<?php 
 
namespace App\Http\Controllers; 
 
use App\Models\Agenda; 
use Illuminate\Http\Request; 
 
class AgendaController extends Controller 
{ 
    public function index(Request $request) 
    { 
        $keyword = $request->get('q'); 
 
        $agendas = Agenda::query() 
            ->when($keyword, function ($query, $keyword) { 
                return $query->where('agenda_name', 'like', '%' . $keyword . '%'); 
            }) 
            ->get() 
            ->map(function ($item) { 
                return [ 
                    'id'    => $item->id, 
                    'title' => $item->agenda_name, 
                    'start' => $item->start_date, 
                    'end'   => $item->end_date, 
                    'description' => $item->description,
                ]; 
            }); 
 
        return response()->json([ 
            'code' => 200, 
            'msg'  => 'Data berhasil diambil', 
            'data' => $agendas 
        ]); 
    } 
} 