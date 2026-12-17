protected function schedule(Schedule $schedule)
{
    // Run every 5 minutes to check for upcoming appointments
    $schedule->command('appointments:check')->everyFiveMinutes();
}