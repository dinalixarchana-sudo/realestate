<?php
use Illuminate\Support\Facades\Artisan;
Artisan::command('inspire', function (): void { $this->comment('HomeKey: find your next home.'); })->purpose('Display an inspiring message');
