<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    protected $fillable = [
        'device_brand_id',
        'device_model_id',
        'serial_number',
        'status',
        'notes',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // الجهاز يتبع موديل واحد
    public function model()
    {
        return $this->belongsTo(DeviceModel::class, 'device_model_id');
    }

   
    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isDamaged()
    {
        return $this->status === 'damaged';
    }

    public function isInRepair()
    {
        return $this->status === 'in_repair';
    }

    public function isLost()
    {
        return $this->status === 'lost';
    }

    /*
    |--------------------------------------------------------------------------
    | Device Name
    |--------------------------------------------------------------------------
    */

    protected function name(): Attribute
    {
        return Attribute::make(
            get: function () {
                return ($this->model->name ?? 'Unknown')
                    . ' - ' .
                    ($this->serial_number ?? 'No SN');
            }
        );
    }


    /*
|--------------------------------------------------------------------------
| Relationships
|--------------------------------------------------------------------------
*/

// جميع حركات الجهاز
public function movements()
{
    return $this->hasMany(DeviceMovement::class);
}

// آخر حركة للجهاز
public function latestMovement()
{
    return $this->hasOne(DeviceMovement::class)
        ->latestOfMany('moved_at');
}

}
