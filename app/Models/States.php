<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class States extends Model{
	protected $connection = 'mysql';
	protected $table = 'states';
	protected $fillable = ['name','country_id','status'];
	protected $primaryKey = 'id';
	public $timestamps = false;

	public function country(){
		return $this->belongsTo(Countries::class, 'country_id', 'id');
	}

	public function cities(){
		return $this->hasMany(Cities::class, 'state_id', 'id');
	}
}
