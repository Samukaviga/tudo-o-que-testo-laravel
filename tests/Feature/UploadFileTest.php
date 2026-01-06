<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\post;

it('shoudl be able to uploado an file', function () {

    Storage::fake('avatar');

    $user = User::factory()->create();

    actingAs($user);

    $file = UploadedFile::fake()->image('image.jpg');


    post(route('upload-avatar', ['file' => $file]))->assertSuccessful();


    Storage::disk('avatar')->assertExists($file->hashName());



});
