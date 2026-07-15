<?php

namespace App\Models\Prompt;

use App\Models\Item\ItemCategory;
use App\Models\Model;

class PromptItemCategory extends Model {
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'prompt_id', 'item_category_id',
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'prompt_item_categories';
    /**
     * Validation rules for creation.
     *
     * @var array
     */
    public static $createRules = [
        'prompt_id'          => 'required',
        'item_category_id'   => 'required',
    ];

    /**
     * Validation rules for updating.
     *
     * @var array
     */
    public static $updateRules = [
        'prompt_id'          => 'required',
        'item_category_id'   => 'required',
    ];

    /**********************************************************************************************

        RELATIONS

    **********************************************************************************************/

    /**
     * Get the item.
     */
    public function itemCategory() {
        return $this->belongsTo(ItemCategory::class, 'item_category_id');
    }

    /**
     * Get the prompt.
     */
    public function prompt() {
        return $this->belongsTo(Prompt::class, 'prompt_id');
    }
}
