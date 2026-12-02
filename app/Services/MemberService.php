<?php

namespace App\Services;

use App\Models\Member;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class MemberService
{
    /**
     * Members for the listing page, newest first.
     */
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return Member::latest()->paginate($perPage);
    }

    /**
     * Every member, ordered by name for use in dropdowns.
     */
    public function listForSelection(): Collection
    {
        return Member::orderBy('last_name')
            ->orderBy('first_name')
            ->get();
    }

    public function count(): int
    {
        return Member::count();
    }

    public function create(array $data): Member
    {
        return Member::create($data);
    }

    public function update(Member $member, array $data): Member
    {
        $member->update($data);

        return $member;
    }

    public function delete(Member $member): void
    {
        $member->delete();
    }
}
