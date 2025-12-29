<?php



it('product :: title should be required', function () {


    $this->post(route('product.store'), ['title' => ''])->assertInvalid(['title' => 'required']);

});

test('product :: title should have a max 255 characteres', function () {

       $this->post(route('product.store'), ['title' => str_repeat('*', 256)])->assertInvalid(['title' => trans('validation.max.string', ['attribute' => 'title', 'max' => 255])]);

});

