<?php

namespace DgFuadmhnr\BilingualCategories\Models;

use DgFuadmhnr\BilingualCore\Concerns\HasOptionalActivityLog;
use DgFuadmhnr\BilingualCore\Concerns\HasParentChildTranslations;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasOptionalActivityLog;
    use HasParentChildTranslations;

    protected $fillable = [
        'name',
        'slug',
        'language',
        'description',
        'parent_id',
    ];

    public function getTable(): string
    {
        return config('bilingual-categories.table_name', parent::getTable());
    }

    public function isParentCategory(): bool
    {
        return $this->isParentRecord();
    }

    public function isChildCategory(): bool
    {
        return $this->isChildRecord();
    }
}
