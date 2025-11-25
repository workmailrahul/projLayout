<?php

namespace App\Http\Resources;

use App\Models\Role;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class RoleListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'guard_name'=>$this->guard_name,
            'created_at' => Carbon::parse($this->created_at)->format('M-d-Y'),
            'permissions'=> $this->permissions->count()  . " " . Str::plural("permission",$this->permissions->count()),
        ];
    }
}
