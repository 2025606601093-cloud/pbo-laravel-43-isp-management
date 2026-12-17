<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('subscriptions:auto-suspend')->daily();

Schedule::command('invoices:generate-monthly')->daily();