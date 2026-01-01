<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;

class CreateProductCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create-product {title?} {userId?}'; //? deixa ele opcional

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $title = $this->argument('title');
        $userId = $this->argument('userId');

        if(!$userId) {
            $userId = $this->components->ask('Please, provide a valid user id');
        }

        if(!$title) {
           $title = $this->components->ask('Please, provide a title for product');
        }

        Product::query()->create(['title' => $title, 'owner_id' => $userId]);

        $this->components->info('Product created!!');


    }
}
