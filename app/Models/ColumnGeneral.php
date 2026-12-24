<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ColumnGeneral extends Model
{
    
    use SoftDeletes;

    protected $fillable = [
        'section_column_id',
        'input_type_id',
        'bg_color_id',
        'title',
        'title_arabic',
        'text',
        'text_arabic',
        'gallery_id',
        'video',
        'percentage',
        'button_value',
        'button_value_arabic',
        'button_shape_id',
        'button_hover_shape_id',
        'button_color_id',
        'button_hover_color_id',
        'button_bg_color_id',
        'button_hover_bg_color_id',
        'button_link',
        'button_link_arabic',
        'fb_event',
        'list_order',
    ];

    /**
     * Meta Pixel standard events selectable for a button.
     * Every button click is also tracked as a custom "ButtonClick" event.
     */
    public const FB_EVENTS = [
        'Lead',
        'Donate',
        'Contact',
        'CompleteRegistration',
        'SubmitApplication',
        'Subscribe',
        'Schedule',
        'ViewContent',
        'Search',
        'FindLocation',
    ];

    public function column()
    {
        return $this->belongsTo(SectionColumns::class, 'section_column_id', 'id');
    }

    public function bgColor()
    {
        return $this->hasOne(Colors::class, 'id', 'bg_color_id');
    }

    public function inputType()
    {
        return $this->hasOne(InputTypes::class, 'id', 'input_type_id');
    }

    public function gallery()
    {
        return $this->hasOne(Gallery::class, 'id', 'gallery_id');
    }

    public function shape()
    {
        return $this->hasOne(Shapes::class, 'id', 'button_shape_id');
    }

    public function shapeHover()
    {
        return $this->hasOne(Shapes::class, 'id', 'button_hover_shape_id');
    }

    public function buttonColor()
    {
        return $this->hasOne(Colors::class, 'id', 'button_color_id');
    }

    public function buttonhoverColor()
    {
        return $this->hasOne(Colors::class, 'id', 'button_hover_color_id');
    }

    public function buttonBgColor()
    {
        return $this->hasOne(Colors::class, 'id', 'button_bg_color_id');
    }

    public function buttonhoverBgColor()
    {
        return $this->hasOne(Colors::class, 'id', 'button_hover_bg_color_id');
    }

}
