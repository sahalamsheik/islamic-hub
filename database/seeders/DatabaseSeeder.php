<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\IslamicContent;
use App\Models\NamazTiming;
use App\Models\Masjid;
use App\Models\Notice;
use App\Models\QA;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create test users (admin, imam, user)
        $admin = User::firstOrCreate(['email'=>'admin@example.com'], [
            'name'=>'Admin User','password'=>Hash::make('password'),'role'=>'admin','approved'=>1
        ]);
        $imam = User::firstOrCreate(['email'=>'imam@example.com'], [
            'name'=>'Imam User','password'=>Hash::make('password'),'role'=>'imam','approved'=>1
        ]);
        $user = User::firstOrCreate(['email'=>'user@example.com'], [
            'name'=>'Normal User','password'=>Hash::make('password'),'role'=>'user','approved'=>1
        ]);

        // Islamic content: namaz steps (sample)
        IslamicContent::updateOrCreate(['type'=>'namaz_steps_male','order'=>1],[
            'title'=>'Standing (Qiyam)','content'=>'Stand and recite Surah Al-Fatiha'
        ]);
        IslamicContent::updateOrCreate(['type'=>'dua','title'=>'Dua after prayer'],[
            'content'=>'SubhanAllah...'
        ]);

        // Namaz timings sample (for NP and IN)
        NamazTiming::updateOrCreate(['country_code'=>'NP'],[
            'timings_json' => [
                'Fajr'=>'04:45','Dhuhr'=>'12:10','Asr'=>'15:30','Maghrib'=>'18:10','Isha'=>'19:30',
                'sunnat'=>'Before Fajr','nafil'=>'After Dhuhr'
            ]
        ]);
        NamazTiming::updateOrCreate(['country_code'=>'IN'],[
            'timings_json' => [
                'Fajr'=>'04:30','Dhuhr'=>'12:00','Asr'=>'15:00','Maghrib'=>'18:00','Isha'=>'19:15',
                'sunnat'=>'Before Fajr','nafil'=>'After Dhuhr'
            ]
        ]);

        // Sample masjid
        Masjid::updateOrCreate(['name'=>'Central Masjid'],[
            'address'=>'Some address','contact_number'=>'9812345678','committee_info'=>'Local committee','latitude'=>27.7038,'longitude'=>85.3206,'added_by'=>$imam->id
        ]);

        // Sample notice
        Notice::updateOrCreate(['title'=>'Jummah Prayer Notice'], [
            'body'=>'Jummah prayer at 1:15 PM','country'=>'NP','posted_by'=>$imam->id
        ]);

        // Sample QA
        QA::updateOrCreate(['question'=>'What is wudu?'], [
            'asked_by'=>$user->id,'answer'=>'Wudu is partial ablution','answered_by'=>$imam->id,'status'=>'answered'
        ]);
    }
}
