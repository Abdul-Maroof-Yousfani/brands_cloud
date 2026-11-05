<?php

// Location Master Routes (Country, State, City)
Route::group(['middleware' => ['auth']], function () {

    // Cities
    Route::get('location/cities', 'LocationMasterController@cities')->name('location.cities');
    Route::get('location/city/create', 'LocationMasterController@createCity')->name('location.city.create');
    Route::post('location/city/store', 'LocationMasterController@storeCity')->name('location.city.store');
    Route::get('location/city/edit/{id}', 'LocationMasterController@editCity')->name('location.city.edit');
    Route::post('location/city/update/{id}', 'LocationMasterController@updateCity')->name('location.city.update');
    Route::get('location/city/destroy/{id}', 'LocationMasterController@destroyCity')->name('location.city.destroy');

    // States
    Route::get('location/states', 'LocationMasterController@states')->name('location.states');
    Route::get('location/state/create', 'LocationMasterController@createState')->name('location.state.create');
    Route::post('location/state/store', 'LocationMasterController@storeState')->name('location.state.store');
    Route::get('location/state/edit/{id}', 'LocationMasterController@editState')->name('location.state.edit');
    Route::post('location/state/update/{id}', 'LocationMasterController@updateState')->name('location.state.update');
    Route::get('location/state/destroy/{id}', 'LocationMasterController@destroyState')->name('location.state.destroy');

    // Countries
    Route::get('location/countries', 'LocationMasterController@countries')->name('location.countries');
    Route::get('location/country/create', 'LocationMasterController@createCountry')->name('location.country.create');
    Route::post('location/country/store', 'LocationMasterController@storeCountry')->name('location.country.store');
    Route::get('location/country/edit/{id}', 'LocationMasterController@editCountry')->name('location.country.edit');
    Route::post('location/country/update/{id}', 'LocationMasterController@updateCountry')->name('location.country.update');
    Route::get('location/country/destroy/{id}', 'LocationMasterController@destroyCountry')->name('location.country.destroy');

    // AJAX Linked Dropdowns
    Route::get('location/ajax/get-states-by-country', 'LocationMasterController@ajaxGetStates')->name('location.ajax.states');
    Route::get('location/ajax/get-cities-by-state', 'LocationMasterController@ajaxGetCities')->name('location.ajax.cities');
});
