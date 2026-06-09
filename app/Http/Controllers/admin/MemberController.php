<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::with('user')->orderBy('tanggal_daftar', 'desc')->get();
        return view('admin.member.index', compact('members'));
    }

    public function update(Request $request, Member $member)
    {
        $request->validate([
            'no_hp'  => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $member->update($request->only('no_hp', 'alamat', 'status'));
        return back()->with('success', 'Data member berhasil diupdate!');
    }

    public function destroy(Member $member)
    {
        $member->user->delete();
        return back()->with('success', 'Member berhasil dihapus!');
    }
}