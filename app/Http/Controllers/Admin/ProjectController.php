<?php

namespace App\Http\Controllers\Admin;

use App\Models\Project;

class ProjectController extends PublishedContentController
{
    protected string $model = Project::class;

    protected string $section = 'projects';

    protected string $label = 'Dokumentasi Proyek';

    protected string $textField = 'description';
}
