<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\{User, Property, Unit, Lead, Followup, SiteVisit, Booking, Payment, Commission, Activity, Document, PropertyImage};
use Carbon\Carbon;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        // Users
        $builder = User::create([
            'name'=>'Rajesh Mehta','email'=>'builder@demo.com','password'=>Hash::make('password'),
            'role'=>'builder','phone'=>'+91 98765 43210','is_active'=>true,'commission_rate'=>0,
        ]);
        $mainAgent = User::create([
            'name'=>'Priya Sharma','email'=>'agent@demo.com','password'=>Hash::make('password'),
            'role'=>'agent','phone'=>'+91 98765 11111','is_active'=>true,'commission_rate'=>2.5,
        ]);
        $agents = collect([$mainAgent]);
        foreach ([
            ['Amit Kumar','amit@demo.com','+91 98765 22222',2.0],
            ['Neha Singh','neha@demo.com','+91 98765 33333',2.5],
            ['Vikram Patel','vikram@demo.com','+91 98765 44444',3.0],
        ] as [$n,$e,$p,$cr]) {
            $agents->push(User::create([
                'name'=>$n,'email'=>$e,'password'=>Hash::make('password'),
                'role'=>'agent','phone'=>$p,'is_active'=>true,'commission_rate'=>$cr,
            ]));
        }

        // Properties
        $propsData = [
            ['Skyline Heights','Bandra West, Mumbai','Plot 12, Linking Road, Bandra West, Mumbai - 400050','Premium 3BHK & 4BHK apartments with sea view',['Pool','Gym','Garden','Clubhouse','24/7 Security','Power Backup'],'₹2.5Cr - ₹4.8Cr'],
            ['Green Valley Residency','Whitefield, Bangalore','Survey 45, ITPL Main Road, Whitefield, Bangalore - 560066','2BHK & 3BHK family apartments near tech parks',['Pool','Gym','Kids Play Area','Jogging Track','EV Charging'],'₹85L - ₹1.6Cr'],
            ['Royal Orchid Villas','Sector 50, Gurgaon','Sector 50, Sohna Road, Gurgaon - 122018','Luxury 4BHK villas with private gardens',['Private Pool','Garden','Servant Quarter','Smart Home'],'₹3.2Cr - ₹5.5Cr'],
            ['Sunrise Apartments','Andheri East, Mumbai','J B Nagar, Andheri East, Mumbai - 400059','Affordable 1BHK & 2BHK near metro',['Lift','Power Backup','CCTV','Parking'],'₹65L - ₹1.1Cr'],
            ['Lake View Towers','Hinjewadi, Pune','Phase 2, Hinjewadi, Pune - 411057','3BHK lakefront apartments',['Lake View','Pool','Gym','Clubhouse'],'₹95L - ₹1.8Cr'],
        ];
        $properties = collect();
        foreach ($propsData as [$name,$loc,$addr,$desc,$am,$pr]) {
            $p = Property::create([
                'builder_id'=>$builder->id,'name'=>$name,'location'=>$loc,'address'=>$addr,
                'description'=>$desc,'amenities'=>$am,'price_range'=>$pr,'status'=>'active','total_units'=>0,
            ]);
            $properties->push($p);
        }

        // Units
        $unitTypes = [['1BHK',650,6500000],['2BHK',950,9500000],['3BHK',1450,15500000],['4BHK',2100,28000000],['Villa',3500,42000000]];
        foreach ($properties as $prop) {
            $count = 0;
            foreach (range(1,3) as $floor) {
                foreach (range(1,4) as $i) {
                    $type = $unitTypes[array_rand($unitTypes)];
                    Unit::create([
                        'property_id'=>$prop->id,
                        'unit_number'=>chr(64+$floor).sprintf('%02d', $i),
                        'floor'=>$floor,'block'=>'A','type'=>$type[0],
                        'size_sqft'=>$type[1] + rand(-50,100),
                        'price'=>$type[2] + rand(-500000,1000000),
                        'status'=>['available','available','available','hold','sold'][rand(0,4)],
                        'features'=>'Modular kitchen, balcony, vitrified flooring',
                    ]);
                    $count++;
                }
            }
            $prop->update(['total_units'=>$count]);
        }

        // Leads
        $clients = [
            ['Arjun Reddy','+91 99887 76543','arjun.reddy@gmail.com'],
            ['Sneha Desai','+91 99887 76544','sneha.d@yahoo.com'],
            ['Rahul Verma','+91 99887 76545','rahul.verma@outlook.com'],
            ['Pooja Iyer','+91 99887 76546','pooja.iyer@gmail.com'],
            ['Karan Malhotra','+91 99887 76547','karan.m@gmail.com'],
            ['Anjali Nair','+91 99887 76548','anjali.n@gmail.com'],
            ['Sanjay Gupta','+91 99887 76549','sanjay.g@gmail.com'],
            ['Meera Joshi','+91 99887 76550','meera.j@gmail.com'],
            ['Rohit Khanna','+91 99887 76551','rohit.k@gmail.com'],
            ['Divya Bansal','+91 99887 76552','divya.b@gmail.com'],
            ['Aakash Saxena','+91 99887 76553','aakash.s@gmail.com'],
            ['Tanvi Shah','+91 99887 76554','tanvi.s@gmail.com'],
            ['Nikhil Rao','+91 99887 76555','nikhil.r@gmail.com'],
            ['Ritu Agarwal','+91 99887 76556','ritu.a@gmail.com'],
            ['Manish Tiwari','+91 99887 76557','manish.t@gmail.com'],
            ['Kavita Pillai','+91 99887 76558','kavita.p@gmail.com'],
            ['Suresh Bhat','+91 99887 76559','suresh.b@gmail.com'],
            ['Lakshmi Menon','+91 99887 76560','lakshmi.m@gmail.com'],
            ['Deepak Chopra','+91 99887 76561','deepak.c@gmail.com'],
            ['Smita Roy','+91 99887 76562','smita.r@gmail.com'],
            ['Ajay Bhalla','+91 99887 76563','ajay.b@gmail.com'],
            ['Pratiksha Kumar','+91 99887 76564','pratiksha.k@gmail.com'],
            ['Varun Khurana','+91 99887 76565','varun.k@gmail.com'],
            ['Isha Kapoor','+91 99887 76566','isha.k@gmail.com'],
            ['Mohit Aggarwal','+91 99887 76567','mohit.a@gmail.com'],
            ['Shreya Bose','+91 99887 76568','shreya.b@gmail.com'],
            ['Yash Mittal','+91 99887 76569','yash.m@gmail.com'],
            ['Aditi Sen','+91 99887 76570','aditi.s@gmail.com'],
            ['Harsh Vardhan','+91 99887 76571','harsh.v@gmail.com'],
            ['Nisha Pandey','+91 99887 76572','nisha.p@gmail.com'],
            ['Gaurav Sinha','+91 99887 76573','gaurav.s@gmail.com'],
            ['Komal Jain','+91 99887 76574','komal.j@gmail.com'],
        ];
        $sources = ['facebook','google','website','referral','walk_in','other'];
        $statuses = ['new','contacted','site_visit','negotiation','booked','closed_won','closed_lost'];
        $reqs = ['Looking for ready-to-move apartment','Need 3BHK with parking','Investment purpose','Wants vastu compliant','First home buyer','Budget flexible for right property','Wants south-facing','NRI buyer','Loan pre-approved'];

        $leads = collect();
        foreach ($clients as $i => [$n,$ph,$em]) {
            $bMin = [3000000,5000000,8000000,15000000][rand(0,3)];
            $lead = Lead::create([
                'agent_id'=>$agents[$i % $agents->count()]->id,
                'client_name'=>$n,'client_phone'=>$ph,'client_email'=>$em,
                'property_id'=>$properties[rand(0,$properties->count()-1)]->id,
                'budget_min'=>$bMin,'budget_max'=>$bMin + rand(2000000,5000000),
                'source'=>$sources[array_rand($sources)],
                'status'=>$statuses[rand(0,5)],
                'requirements'=>$reqs[array_rand($reqs)],
                'created_at'=>now()->subDays(rand(0,60)),
            ]);
            $leads->push($lead);
            Activity::create(['lead_id'=>$lead->id,'user_id'=>$lead->agent_id,'action'=>'lead_created','description'=>'Lead added from '.$lead->source,'created_at'=>$lead->created_at,'updated_at'=>$lead->created_at]);
            if (in_array($lead->status, ['contacted','site_visit','negotiation','booked','closed_won']))
                Activity::create(['lead_id'=>$lead->id,'user_id'=>$lead->agent_id,'action'=>'contacted','description'=>'First contact made']);
        }

        // Followups
        foreach ($leads->take(20) as $l) {
            foreach (range(1, rand(1,3)) as $_) {
                Followup::create([
                    'lead_id'=>$l->id,'agent_id'=>$l->agent_id,
                    'followup_date'=>now()->addDays(rand(-5,7))->setTime(rand(9,18),0),
                    'type'=>['call','meeting','whatsapp','email'][rand(0,3)],
                    'note'=>'Discuss pricing and possession date',
                    'is_completed'=>(bool)rand(0,1),
                ]);
            }
        }

        // Site Visits
        foreach ($leads->where('status','!=','new')->take(15) as $l) {
            SiteVisit::create([
                'lead_id'=>$l->id,'property_id'=>$l->property_id,'agent_id'=>$l->agent_id,
                'visit_date'=>now()->addDays(rand(-15,15))->setTime(rand(10,17),0),
                'status'=>['scheduled','completed','completed','cancelled'][rand(0,3)],
                'feedback'=>'Client liked the layout and amenities. Considering 2 units.',
            ]);
        }

        // Bookings + Payments + Commissions
        foreach ($leads->whereIn('status',['booked','closed_won'])->take(8) as $l) {
            $unit = Unit::where('property_id',$l->property_id)->where('status','!=','sold')->first();
            if (!$unit) continue;
            $total = $unit->price;
            $paid = $total * (rand(20,80)/100);
            $b = Booking::create([
                'lead_id'=>$l->id,'property_id'=>$l->property_id,'unit_id'=>$unit->id,'agent_id'=>$l->agent_id,
                'total_amount'=>$total,'paid_amount'=>$paid,
                'booking_date'=>now()->subDays(rand(5,90)),
                'status'=>['confirmed','confirmed','pending'][rand(0,2)],
            ]);
            $unit->update(['status'=>'sold']);

            // Payment milestones
            $milestones = [['booking',0.10],['construction',0.60],['possession',0.30]];
            foreach ($milestones as $i => [$m,$pct]) {
                $amt = $total * $pct;
                $due = $b->booking_date->copy()->addMonths($i*4);
                $isPaid = $i==0 || ($i==1 && rand(0,1));
                Payment::create([
                    'booking_id'=>$b->id,'milestone'=>$m,'amount'=>$amt,
                    'due_date'=>$due,
                    'paid_date'=>$isPaid ? $due : null,
                    'status'=>$isPaid ? 'paid' : ($due->isPast() ? 'overdue' : 'pending'),
                    'payment_method'=>$isPaid ? 'bank_transfer' : null,
                    'transaction_id'=>$isPaid ? 'TXN'.strtoupper(uniqid()) : null,
                ]);
            }

            // Commission
            $agent = User::find($l->agent_id);
            $rate = $agent->commission_rate;
            Commission::create([
                'agent_id'=>$l->agent_id,'booking_id'=>$b->id,
                'percentage'=>$rate,'amount'=>$total * ($rate/100),
                'status'=>$b->status==='confirmed' ? (rand(0,1)?'paid':'pending') : 'pending',
                'paid_date'=>$b->status==='confirmed' && rand(0,1) ? now() : null,
            ]);

            Activity::create(['lead_id'=>$l->id,'user_id'=>$l->agent_id,'action'=>'booked','description'=>'Booking '.$b->booking_number.' created']);
        }

        echo "Seed complete!\n";
        echo "Builder: builder@demo.com / password\n";
        echo "Agent: agent@demo.com / password\n";
    }
}
