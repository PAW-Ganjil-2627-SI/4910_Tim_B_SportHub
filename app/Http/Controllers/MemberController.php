<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Controller resource untuk pengelolaan data pelanggan & member SportHub.
 */
class MemberController extends Controller
{
    /**
     * Menampilkan daftar member dengan filter query string, pagination, dan ringkasan statistik.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $level  = trim((string) $request->query('level', ''));

        $query = Member::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('telepon', 'like', "%{$search}%");
            });
        }

        if ($level !== '' && in_array($level, Member::LEVEL, true)) {
            $query->where('level_member', $level);
        } else {
            $level = '';
        }

        $members = $query->orderByDesc('id')->paginate(10)->withQueryString();

        $stats = [
            'total' => Member::count(),
            'vip'   => Member::where('level_member', 'VIP')->count(),
            'gold'  => Member::where('level_member', 'Gold')->count(),
            'basic' => Member::where('level_member', 'Basic')->count(),
        ];

        return view('member.index', compact('members', 'stats', 'search', 'level'));
    }

    /**
     * Menampilkan form tambah member baru (khusus admin).
     */
    public function create()
    {
        return view('member.create');
    }

    /**
     * Menyimpan data member baru ke database.
     */
    public function store(Request $request)
    {
        $data = $this->validateMember($request);

        Member::create($data);

        return redirect()->route('member.index')
            ->with('success', 'Data member berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail lengkap satu member.
     */
    public function show(Member $member)
    {
        return view('member.show', compact('member'));
    }

    /**
     * Menampilkan form edit data member (khusus admin).
     */
    public function edit(Member $member)
    {
        return view('member.edit', compact('member'));
    }

    /**
     * Memperbarui data member yang dipilih di database.
     */
    public function update(Request $request, Member $member)
    {
        $data = $this->validateMember($request, $member);

        $member->update($data);

        return redirect()->route('member.index')
            ->with('success', 'Data member berhasil diperbarui!');
    }

    /**
     * Menghapus data member dari database.
     */
    public function destroy(Member $member)
    {
        $member->delete();

        return redirect()->route('member.index')
            ->with('success', 'Data member berhasil dihapus!');
    }

    /**
     * Memvalidasi input data member untuk proses store dan update.
     */
    private function validateMember(Request $request, ?Member $member = null): array
    {
        $emailRule = Rule::unique('members', 'email');
        if ($member !== null) {
            $emailRule->ignore($member->id);
        }

        return $request->validate([
            'nama'         => 'required|string|max:255',
            'email'        => ['required', 'email', 'max:255', $emailRule],
            'telepon'      => 'required|string|max:20',
            'level_member' => ['required', Rule::in(Member::LEVEL)],
            'alamat'       => 'required|string|max:255',
        ]);
    }
}
