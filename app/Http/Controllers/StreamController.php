<?php

namespace App\Http\Controllers;

use App\Models\Stream;
use Illuminate\Http\Request;

class StreamController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:40'],
            'code' => ['nullable', 'string', 'max:10'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        Stream::create($data);

        return back()->with('success', 'Stream added.');
    }

    public function update(Request $request, Stream $stream)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:40'],
            'code' => ['nullable', 'string', 'max:10'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $stream->update($data);

        return back()->with('success', 'Stream updated.');
    }

    public function destroy(Stream $stream)
    {
        if ($stream->classes()->exists()) {
            return back()->with('error', 'Cannot delete a stream that is used by classes.');
        }

        $stream->delete();

        return back()->with('success', 'Stream deleted.');
    }
}
