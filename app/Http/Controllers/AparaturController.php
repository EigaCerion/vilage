<?php

namespace App\Http\Controllers;

use App\Models\Aparatur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManagerStatic as Image;

class AparaturController extends Controller
{
    /**
     * Public listing of aparatur (frontend)
     */
    public function index()
    {
        $staff = Aparatur::orderBy('name')->get();

        // Jika field 'group' diisi, gunakan itu untuk pengelompokan; sebaliknya fallback ke kata kunci posisi
        $groups = [];

        foreach ($staff as $person) {
            $key = $person->group ?: null;
            if (!$key) {
                $pos = strtolower($person->position ?? '');
                if (str_contains($pos, 'kepala')) {
                    $key = 'Kepala Desa';
                } elseif (str_contains($pos, 'sekretaris') || str_contains($pos, 'sekretariat')) {
                    $key = 'Sekretariat';
                } elseif (str_contains($pos, 'kepala urusan') || str_contains($pos, 'urusan')) {
                    $key = 'Urusan';
                } else {
                    $key = 'Lainnya';
                }
            }

            $groups[$key][] = $person;
        }

        // urutkan setiap grup berdasarkan sort_order lalu name
        foreach ($groups as $k => $members) {
            usort($members, function ($a, $b) {
                $ao = intval($a->sort_order ?? 0);
                $bo = intval($b->sort_order ?? 0);
                if ($ao === $bo) return strcasecmp($a->name, $b->name);
                return $ao <=> $bo;
            });
            $groups[$k] = $members;
        }

        return view('pages.aparatur.index', compact('staff', 'groups'));
    }

    /**
     * Public single view (optional)
     */
    public function show(Aparatur $aparatur)
    {
        return view('pages.aparatur.show', compact('aparatur'));
    }

    /**
     * Visual organisasi desa (layout hirarki sederhana)
     */
    public function organisasi()
    {
        $staff = Aparatur::orderBy('sort_order')->orderBy('name')->get();

        $groups = [];
        foreach ($staff as $person) {
            $key = $person->group ?: null;
            if (!$key) {
                $pos = strtolower($person->position ?? '');
                if (str_contains($pos, 'kepala')) {
                    $key = 'Kepala Desa';
                } elseif (str_contains($pos, 'sekretaris') || str_contains($pos, 'sekretariat')) {
                    $key = 'Sekretariat';
                } elseif (str_contains($pos, 'kepala urusan') || str_contains($pos, 'urusan')) {
                    $key = 'Urusan';
                } else {
                    $key = 'Lainnya';
                }
            }
            $groups[$key][] = $person;
        }

        // sort members
        foreach ($groups as $k => $members) {
            usort($members, function ($a, $b) {
                $ao = intval($a->sort_order ?? 0);
                $bo = intval($b->sort_order ?? 0);
                if ($ao === $bo) return strcasecmp($a->name, $b->name);
                return $ao <=> $bo;
            });
            $groups[$k] = $members;
        }

        return view('pages.organisasi', compact('groups'));
    }

    // ----- Admin (CRUD) helpers - not routed by default, available if you wire them -----

    public function adminIndex(Request $request)
    {
        $query = Aparatur::query();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where('name', 'like', "%$q%")
                ->orWhere('position', 'like', "%$q%");
        }

        $staff = $query->orderBy('name')->paginate(20);
        return view('admin.aparatur.index', compact('staff'));
    }

    public function create()
    {
        return view('admin.aparatur.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:191',
            'position' => 'nullable|string|max:191',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:191',
            'photo' => 'nullable|image|max:2048',
            'group' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('aparatur', 'public');
            // create thumbnail
            // buat thumbnail jika Intervention tersedia
            if (class_exists(\Intervention\Image\ImageManagerStatic::class)) {
                try {
                    $image = \Intervention\Image\ImageManagerStatic::make($request->file('photo')->getRealPath())
                        ->fit(300, 300);
                    $thumbPath = 'aparatur/thumbs/' . uniqid() . '.jpg';
                    Storage::disk('public')->put($thumbPath, (string) $image->encode('jpg', 80));
                    $data['thumb'] = $thumbPath;
                } catch (\Throwable $e) {
                    // log error (opsional) tapi jangan gagalkan proses upload utama
                    Log::warning('Thumbnail creation failed: ' . $e->getMessage());
                }
            }
        }

        Aparatur::create($data);

        return redirect()->back()->with('success', 'Aparatur ditambahkan.');
    }

    public function edit(Aparatur $aparatur)
    {
        return view('admin.aparatur.edit', compact('aparatur'));
    }

    public function update(Request $request, Aparatur $aparatur)
    {
        $data = $request->validate([
            'name' => 'required|string|max:191',
            'position' => 'nullable|string|max:191',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:191',
            'photo' => 'nullable|image|max:2048',
            'group' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer',
        ]);

        if ($request->hasFile('photo')) {
            // remove old photo/thumb if exists
            if ($aparatur->photo) {
                Storage::disk('public')->delete($aparatur->photo);
            }
            if ($aparatur->thumb) {
                Storage::disk('public')->delete($aparatur->thumb);
            }
            $data['photo'] = $request->file('photo')->store('aparatur', 'public');
            try {
                $image = Image::make($request->file('photo')->getRealPath())->fit(300, 300);
                $thumbPath = 'aparatur/thumbs/' . uniqid() . '.jpg';
                Storage::disk('public')->put($thumbPath, (string) $image->encode('jpg', 80));
                $data['thumb'] = $thumbPath;
            } catch (\Exception $e) {
                // ignore
            }
        }

        $aparatur->update($data);

        return redirect()->back()->with('success', 'Aparatur diperbarui.');
    }

    public function destroy(Aparatur $aparatur)
    {
        if ($aparatur->photo) {
            Storage::disk('public')->delete($aparatur->photo);
        }
        if ($aparatur->thumb) {
            Storage::disk('public')->delete($aparatur->thumb);
        }

        $aparatur->delete();

        return redirect()->back()->with('success', 'Aparatur dihapus.');
    }
}
