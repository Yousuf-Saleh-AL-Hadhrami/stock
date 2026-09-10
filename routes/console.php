<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Artisan::command('welcome', function () {
    $this->comment('Welcome Yousuf AL Hadhrami!');
})->purpose('Display Welcome Message');



//Validation in The Command Line 

// Artisan::command('laracon', function(){

// $name = text('What is Your Name?', validate: [
 
//   'name' => ['required','min:3','max:6']]);

//          $this->line('Your Name is : ' . $name);
// });




Schedule::call(function () {
    
return 'Hello World';

})->hourly();
