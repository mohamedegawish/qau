<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProgramCourseResource extends JsonResource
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
            'program_specification_id' => $this->program_specification_id,
            'course' => new CourseResource($this->whenLoaded('course')),
            'course_type' => $this->whenLoaded('courseType'),
            'program_level' => $this->whenLoaded('programLevel'),
            'semester' => $this->semester,
            'hours_theory' => $this->hours_theory,
            'hours_exercise' => $this->hours_exercise,
            'hours_practical' => $this->hours_practical,
            'total_credits' => $this->total_credits,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
